<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Order management for administrators (isLoggedIn + isAdmin).
 */
class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $orders = Order::query()
            ->withCount('items')
            ->when($status && array_key_exists($status, config('store.order_statuses')),
                fn ($q) => $q->whereRaw('LOWER(status) = ?', [$status]))
            ->when($search !== '', function ($q) use ($search) {
                $id = (int) preg_replace('/\D/', '', $search);
                $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->when($id > 0, fn ($q) => $q->orWhere('id', $id)));
            })
            ->latest()->paginate(15)->withQueryString();

        $counts = Order::query()->select(DB::raw('LOWER(status) as s'), DB::raw('COUNT(*) as c'))->groupBy('s')->pluck('c', 's');

        return view('admin.orders', compact('orders', 'status', 'search', 'counts'));
    }

    public function show(int $id)
    {
        return view('admin.order', ['order' => Order::with('items', 'user')->findOrFail($id)]);
    }

    public function updateStatus(Request $request, string $status, int $id)
    {
        $status = strtolower($status);
        if (! array_key_exists($status, config('store.order_statuses'))) {
            abort(422, 'Unknown order status.');
        }

        $order = Order::with('items')->findOrFail($id);
        $wasCancelled = $order->is_cancelled;

        DB::transaction(function () use ($order, $status, $wasCancelled) {
            $order->update(['status' => $status]);

            // Keep stock in step when an order is cancelled or revived.
            if ($status === 'cancelled' && ! $wasCancelled) {
                foreach ($order->items as $item) {
                    Book::where('id', $item->book_id)->increment('stock', $item->qty);
                }
            } elseif ($wasCancelled && $status !== 'cancelled') {
                foreach ($order->items as $item) {
                    Book::where('id', $item->book_id)->update([
                        'stock' => DB::raw('CASE WHEN stock > ' . (int) $item->qty . ' THEN stock - ' . (int) $item->qty . ' ELSE 0 END'),
                    ]);
                }
            }
        });

        return back()->with('success', "Order {$order->number} marked as " . config('store.order_statuses')[$status] . '.');
    }
}
