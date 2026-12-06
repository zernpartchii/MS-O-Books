<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Cart;
use App\Support\Customer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * One cart API for everyone.
 *
 * Guests: the cart lives in the session as [book_id => qty], so it survives
 * page loads and the redirect to sign-in. Signed-in customers: the cart lives
 * in the existing `cart` table, one row per book. On sign-in the guest cart is
 * merged into the account (see mergeGuestCartInto).
 *
 * Prices always come from the books table; nothing from the browser is
 * trusted for totals.
 */
class CartService
{
    private const SESSION_KEY = 'guest_cart';

    /** @var array<int, int>|null */
    private ?array $quantities = null;

    /**
     * Book id => qty for the current visitor.
     *
     * @return array<int, int>
     */
    public function quantities(): array
    {
        if ($this->quantities !== null) {
            return $this->quantities;
        }

        $userId = Customer::id();

        if (! $userId) {
            return $this->quantities = array_map('intval', Session::get(self::SESSION_KEY, []));
        }

        // The original app could store the same book in several rows; fold them.
        $rows = Cart::where('users_id', $userId)
            ->select('book_id', DB::raw('SUM(qty) as qty'))
            ->groupBy('book_id')
            ->pluck('qty', 'book_id');

        return $this->quantities = $rows->map(fn ($qty) => (int) $qty)->all();
    }

    public function count(): int
    {
        return array_sum($this->quantities());
    }

    public function qtyFor(int $bookId): int
    {
        return $this->quantities()[$bookId] ?? 0;
    }

    /**
     * Cart lines with live book data, capped to available stock.
     *
     * @return Collection<int, array{book: Book, qty: int, requested: int, line_total: float, line_original: float, adjusted: bool}>
     */
    public function items(): Collection
    {
        $quantities = $this->quantities();
        if (! $quantities) {
            return collect();
        }

        $books = Book::whereIn('id', array_keys($quantities))->get()->keyBy('id');

        return collect($quantities)
            ->filter(fn ($qty, $bookId) => $books->has($bookId))
            ->map(function ($requested, $bookId) use ($books) {
                $book = $books[$bookId];
                $qty = min($requested, $book->max_order_qty);

                return [
                    'book' => $book,
                    'qty' => $qty,
                    'requested' => $requested,
                    'line_total' => round($book->price * $qty, 2),
                    'line_original' => round(($book->is_discounted ? $book->original_price : $book->price) * $qty, 2),
                    'adjusted' => $qty !== $requested,
                ];
            })
            ->values();
    }

    /**
     * @return array{items: int, subtotal: float, discount: float, merchandise: float, shipping: float, total: float, free_shipping_remaining: float}
     */
    public function totals(?Collection $items = null): array
    {
        $items ??= $this->items();
        $purchasable = $items->filter(fn ($line) => $line['qty'] > 0);

        $merchandise = round($purchasable->sum('line_total'), 2);   // what the customer pays for books
        $subtotal = round($purchasable->sum('line_original'), 2);   // at original prices
        $discount = round($subtotal - $merchandise, 2);

        $threshold = (float) config('store.free_shipping_threshold');
        $shipping = $merchandise <= 0 || $merchandise >= $threshold ? 0.0 : (float) config('store.shipping_fee');

        return [
            'items' => (int) $purchasable->sum('qty'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'merchandise' => $merchandise,
            'shipping' => $shipping,
            'total' => round($merchandise + $shipping, 2),
            'free_shipping_remaining' => $merchandise > 0 ? max(0, round($threshold - $merchandise, 2)) : $threshold,
        ];
    }

    /** Adds to the existing quantity. Returns the quantity now in the cart. */
    public function add(Book $book, int $qty = 1): int
    {
        return $this->set($book, $this->qtyFor($book->id) + max(1, $qty));
    }

    /** Sets the quantity (0 removes). Returns the quantity now in the cart. */
    public function set(Book $book, int $qty): int
    {
        $qty = max(0, min($qty, $book->max_order_qty));
        $userId = Customer::id();

        if ($userId) {
            Cart::where('users_id', $userId)->where('book_id', $book->id)->delete();
            if ($qty > 0) {
                Cart::create(['users_id' => $userId, 'book_id' => $book->id, 'qty' => $qty]);
            }
        } else {
            $cart = Session::get(self::SESSION_KEY, []);
            if ($qty > 0) {
                $cart[$book->id] = $qty;
            } else {
                unset($cart[$book->id]);
            }
            Session::put(self::SESSION_KEY, $cart);
        }

        $this->quantities = null;

        return $qty;
    }

    public function remove(int $bookId): void
    {
        $userId = Customer::id();

        if ($userId) {
            Cart::where('users_id', $userId)->where('book_id', $bookId)->delete();
        } else {
            $cart = Session::get(self::SESSION_KEY, []);
            unset($cart[$bookId]);
            Session::put(self::SESSION_KEY, $cart);
        }

        $this->quantities = null;
    }

    public function clear(): void
    {
        $userId = Customer::id();

        if ($userId) {
            Cart::where('users_id', $userId)->delete();
        }
        Session::forget(self::SESSION_KEY);

        $this->quantities = null;
    }

    /**
     * Moves the guest cart into the account. Quantities for a book already in
     * the account cart are added together, capped at stock.
     */
    public function mergeGuestCartInto(int $userId): void
    {
        $guest = array_map('intval', Session::pull(self::SESSION_KEY, []));
        $this->quantities = null;

        if (! $guest) {
            return;
        }

        $books = Book::whereIn('id', array_keys($guest))->get()->keyBy('id');

        DB::transaction(function () use ($guest, $books, $userId) {
            foreach ($guest as $bookId => $qty) {
                $book = $books->get($bookId);
                if (! $book || $qty < 1) {
                    continue;
                }

                $existing = (int) Cart::where('users_id', $userId)->where('book_id', $bookId)->sum('qty');
                $merged = min($existing + $qty, $book->max_order_qty);

                Cart::where('users_id', $userId)->where('book_id', $bookId)->delete();
                if ($merged > 0) {
                    Cart::create(['users_id' => $userId, 'book_id' => $bookId, 'qty' => $merged]);
                }
            }
        });
    }

    /** JSON-friendly snapshot used by the AJAX cart endpoints. */
    public function summary(): array
    {
        $items = $this->items();
        $totals = $this->totals($items);

        return [
            'count' => $this->count(),
            'totals' => $totals,
            'formatted' => array_map(fn ($value) => Money::format($value), array_intersect_key($totals, array_flip([
                'subtotal', 'discount', 'merchandise', 'shipping', 'total', 'free_shipping_remaining',
            ]))),
            'free_shipping_threshold' => (float) config('store.free_shipping_threshold'),
            'lines' => $items->mapWithKeys(fn ($line) => [$line['book']->id => [
                'qty' => $line['qty'],
                'line_total' => Money::format($line['line_total']),
                'adjusted' => $line['adjusted'],
            ]]),
        ];
    }
}
