<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * The cart is open to guests (session) and customers (database) alike.
 * Every action answers JSON for the AJAX UI and redirects for plain forms.
 */
class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function index()
    {
        $items = $this->cart->items();

        return view('cart.index', [
            'items' => $items,
            'totals' => $this->cart->totals($items),
        ]);
    }

    public function summary(): JsonResponse
    {
        return response()->json($this->cart->summary());
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:' . config('store.max_qty_per_item')],
        ]);

        $book = Book::findOrFail($data['book_id']);
        $wanted = (int) ($data['qty'] ?? 1);

        if (! $book->in_stock) {
            return $this->respond($request, 'Sorry, this book is out of stock.', 422);
        }

        $before = $this->cart->qtyFor($book->id);
        $now = $this->cart->add($book, $wanted);

        if ($now === $before) {
            return $this->respond($request, "You already have the last available " . ($book->stock === 1 ? 'copy' : 'copies') . ' of this book in your cart.', 422);
        }

        $message = $now - $before < $wanted
            ? "Only {$book->max_order_qty} available. Your cart now has {$now}."
            : "“{$book->title}” was added to your cart.";

        return $this->respond($request, $message, 200, ['book_id' => $book->id, 'qty' => $now]);
    }

    public function update(Request $request, int $bookId): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:' . config('store.max_qty_per_item')],
        ]);

        $book = Book::findOrFail($bookId);
        $now = $this->cart->set($book, (int) $data['qty']);

        $message = match (true) {
            $now === 0 => 'Removed from your cart.',
            $now < (int) $data['qty'] => "Only {$now} available for this book.",
            default => 'Cart updated.',
        };

        return $this->respond($request, $message, 200, ['book_id' => $book->id, 'qty' => $now]);
    }

    public function destroy(Request $request, int $bookId): JsonResponse|RedirectResponse
    {
        $this->cart->remove($bookId);

        return $this->respond($request, 'Removed from your cart.', 200, ['book_id' => $bookId, 'qty' => 0]);
    }

    private function respond(Request $request, string $message, int $status = 200, array $extra = []): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(array_merge(
                ['message' => $message, 'ok' => $status < 400, 'cart' => $this->cart->summary()],
                $extra
            ), $status);
        }

        return back()->with($status < 400 ? 'success' : 'fail', $message);
    }
}
