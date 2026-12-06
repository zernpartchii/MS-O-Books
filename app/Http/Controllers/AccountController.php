<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Book;
use App\Models\Order;
use App\Support\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

/**
 * Customer dashboard. Every route here sits behind the isLoggedIn middleware.
 */
class AccountController extends Controller
{
    public function index()
    {
        $user = Customer::user();
        $orders = $user->orders()->with('items')->latest()->get();

        return view('account.index', [
            'user' => $user,
            'recentOrders' => $orders->take(3),
            'stats' => [
                'orders' => $orders->count(),
                'active' => $orders->whereIn('status_key', ['pending', 'processing', 'shipped'])->count(),
                'spent' => $orders->where('status_key', '!=', 'cancelled')->sum('total_order'),
                'listings' => $user->books()->count(),
            ],
            'defaultAddress' => $user->addresses()->orderByDesc('is_default')->first(),
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Orders                                                             */
    /* ------------------------------------------------------------------ */

    public function orders(Request $request)
    {
        $status = $request->query('status');
        $orders = Customer::user()->orders()
            ->with('items')
            ->when($status && array_key_exists($status, config('store.order_statuses')),
                fn ($q) => $q->whereRaw('LOWER(status) = ?', [$status]))
            ->latest()->paginate(8)->withQueryString();

        return view('account.orders', ['orders' => $orders, 'status' => $status]);
    }

    public function showOrder(int $id)
    {
        $order = Order::with('items.book')->where('users_id', Customer::id())->findOrFail($id);

        return view('account.order', ['order' => $order]);
    }

    public function cancelOrder(int $id)
    {
        $order = Order::with('items')->where('users_id', Customer::id())->findOrFail($id);

        if (! $order->can_be_cancelled) {
            return back()->with('fail', 'This order can no longer be cancelled because it has already shipped.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'cancelled']);
            foreach ($order->items as $item) {
                if ($item->book_id) {
                    Book::where('id', $item->book_id)->increment('stock', $item->qty);
                }
            }
        });

        return back()->with('success', "Order {$order->number} has been cancelled.");
    }

    /* ------------------------------------------------------------------ */
    /* Profile & password                                                 */
    /* ------------------------------------------------------------------ */

    public function profile()
    {
        return view('account.profile', ['user' => Customer::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Customer::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
        ], ['phone.regex' => 'Enter a valid contact number.']);

        $user->update([...$data, 'email' => strtolower($data['email'])]);
        Customer::refreshSession($user);

        return back()->with('success', 'Your profile has been updated.');
    }

    public function updatePassword(Request $request)
    {
        $user = Customer::user();

        $request->validate([
            'current_password' => ['required', function ($attribute, $value, $fail) use ($user) {
                if (! Hash::check($value, $user->password)) {
                    $fail('Your current password is not correct.');
                }
            }],
            'password' => ['required', 'confirmed', 'different:current_password', PasswordRule::min(8)->letters()->numbers()],
        ], ['password.different' => 'Choose a password different from your current one.']);

        $user->update(['password' => Hash::make($request->input('password'))]);

        return back()->with('success', 'Your password has been changed.');
    }

    /* ------------------------------------------------------------------ */
    /* Addresses                                                          */
    /* ------------------------------------------------------------------ */

    public function addresses()
    {
        return view('account.addresses', [
            'addresses' => Customer::user()->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function storeAddress(Request $request)
    {
        $userId = Customer::id();
        $data = $this->validateAddress($request);
        $isFirst = ! Address::where('users_id', $userId)->exists();
        $makeDefault = $isFirst || $request->boolean('is_default');

        DB::transaction(function () use ($userId, $data, $makeDefault) {
            if ($makeDefault) {
                Address::where('users_id', $userId)->update(['is_default' => false]);
            }
            Address::create([...$data, 'users_id' => $userId, 'is_default' => $makeDefault]);
        });

        return back()->with('success', 'Address saved.');
    }

    public function updateAddress(Request $request, int $id)
    {
        $address = Address::where('users_id', Customer::id())->findOrFail($id);
        $address->update($this->validateAddress($request));

        return back()->with('success', 'Address updated.');
    }

    public function defaultAddress(int $id)
    {
        $userId = Customer::id();
        $address = Address::where('users_id', $userId)->findOrFail($id);

        DB::transaction(function () use ($userId, $address) {
            Address::where('users_id', $userId)->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('success', "“{$address->label}” is now your default address.");
    }

    public function destroyAddress(int $id)
    {
        $userId = Customer::id();
        $address = Address::where('users_id', $userId)->findOrFail($id);
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            Address::where('users_id', $userId)->latest()->first()?->update(['is_default' => true]);
        }

        return back()->with('success', 'Address removed.');
    }

    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:40'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'address_line' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'regex:/^[0-9]{4}$/'],
        ], [
            'phone.regex' => 'Enter a valid contact number.',
            'postal_code.regex' => 'Postal codes in the Philippines have 4 digits.',
        ]);
    }
}
