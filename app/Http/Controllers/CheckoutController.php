<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Support\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Checkout. Every route here sits behind the isLoggedIn middleware.
 */
class CheckoutController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function show()
    {
        $items = $this->cart->items();

        if ($items->where('qty', '>', 0)->isEmpty()) {
            return redirect()->route('cart.index')->with('info', 'Your cart is empty. Add a book to check out.');
        }

        $customer = Customer::user();
        $addresses = $customer->addresses()->orderByDesc('is_default')->latest()->get();

        return view('checkout.index', [
            'items' => $items,
            'totals' => $this->cart->totals($items),
            'customer' => $customer,
            'addresses' => $addresses,
            'defaultAddress' => $addresses->first(),
            'paymentMethods' => self::enabledPaymentMethods(),
        ]);
    }

    public function store(Request $request)
    {
        $methods = self::enabledPaymentMethods();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'zip_code' => ['required', 'string', 'regex:/^[0-9]{4}$/'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(array_keys($methods))],
            'payment_reference' => [
                Rule::requiredIf(fn () => $methods[$request->input('payment_method')]['requires_reference'] ?? false),
                'nullable', 'string', 'max:60',
            ],
            'save_address' => ['nullable', 'boolean'],
        ], [
            'phone.regex' => 'Enter a valid contact number.',
            'zip_code.regex' => 'Postal codes in the Philippines have 4 digits.',
            'payment_reference.required' => 'Enter the reference number of your payment.',
        ]);

        $customer = Customer::user();
        $quantities = $this->cart->quantities();

        if (! $quantities) {
            return redirect()->route('cart.index')->with('info', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($data, $customer, $quantities) {
            // Lock the rows so two customers cannot buy the last copy at once.
            $books = Book::whereIn('id', array_keys($quantities))->lockForUpdate()->get()->keyBy('id');

            $lines = [];
            foreach ($quantities as $bookId => $qty) {
                $book = $books->get($bookId);
                if (! $book) {
                    continue;
                }
                if ($qty > $book->stock) {
                    throw ValidationException::withMessages([
                        'cart' => $book->stock > 0
                            ? "Only {$book->stock} of “{$book->title}” left. Please update your cart."
                            : "“{$book->title}” just sold out. Please remove it from your cart.",
                    ]);
                }
                $lines[] = [$book, (int) $qty];
            }

            if (! $lines) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $merchandise = 0.0;
            $subtotal = 0.0;
            $qtyTotal = 0;
            foreach ($lines as [$book, $qty]) {
                $merchandise += $book->price * $qty;
                $subtotal += ($book->is_discounted ? $book->original_price : $book->price) * $qty;
                $qtyTotal += $qty;
            }
            $shipping = $merchandise >= (float) config('store.free_shipping_threshold') ? 0.0 : (float) config('store.shipping_fee');

            $order = Order::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'zip_code' => $data['zip_code'],
                'country' => 'Philippines',
                'notes' => $data['notes'] ?? null,
                'subtotal' => round($subtotal, 2),
                'discount' => round($subtotal - $merchandise, 2),
                'shipping_fee' => $shipping,
                'total_order' => round($merchandise + $shipping, 2),
                'payment_method' => $data['payment_method'],
                'payment_reference' => $data['payment_reference'] ?? null,
                'item_qty' => $qtyTotal,
                'status' => 'pending',
                'users_id' => $customer->id,
            ]);

            foreach ($lines as [$book, $qty]) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'image' => $book->image,
                    'condition' => $book->condition_label,
                    'unit_price' => $book->price,
                    'original_price' => $book->is_discounted ? $book->original_price : null,
                    'qty' => $qty,
                ]);
                $book->decrement('stock', $qty);
            }

            if (! empty($data['save_address'])) {
                $this->rememberAddress($customer->id, $data);
            }

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('checkout.confirmation', $order->id)
            ->with('success', 'Thank you! Your order has been placed.');
    }

    public function confirmation(int $id)
    {
        $order = Order::with('items')->where('users_id', Customer::id())->findOrFail($id);

        return view('checkout.confirmation', [
            'order' => $order,
            'payment' => config('store.payment_methods')[strtolower($order->payment_method)] ?? null,
        ]);
    }

    /** @return array<string, array> Payment methods the server will accept. */
    public static function enabledPaymentMethods(): array
    {
        return array_filter(config('store.payment_methods'), fn ($method) => $method['enabled']);
    }

    private function rememberAddress(int $userId, array $data): void
    {
        $exists = Address::where('users_id', $userId)
            ->where('address_line', $data['address'])->where('city', $data['city'])
            ->where('postal_code', $data['zip_code'])->exists();

        if ($exists) {
            return;
        }

        $isFirst = ! Address::where('users_id', $userId)->exists();

        Address::create([
            'users_id' => $userId,
            'label' => $isFirst ? 'Home' : 'Address ' . (Address::where('users_id', $userId)->count() + 1),
            'recipient_name' => $data['name'],
            'phone' => $data['phone'],
            'address_line' => $data['address'],
            'city' => $data['city'],
            'province' => $data['province'],
            'postal_code' => $data['zip_code'],
            'is_default' => $isFirst,
        ]);
    }
}
