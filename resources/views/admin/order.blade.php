@extends('account.layout')

@section('title', 'Order ' . $order->number)
@section('heading', 'Order ' . $order->number)
@section('crumb', $order->number)

@section('heading-actions')
    <a href="{{ route('homepage/orders') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left me-1"></i>All orders</a>
@endsection

@section('account')
    <div class="surface surface-pad mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="small text-muted">Placed {{ $order->created_at->format('F j, Y · g:i A') }}</div>
            <div class="mt-1">@include('account.partials.status', ['order' => $order])</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @foreach (config('store.order_statuses') as $key => $label)
                @continue($order->status_key === $key)
                <form action="{{ route('order_status', [$key, $order->id]) }}" method="POST"
                    @if ($key === 'cancelled') data-confirm="The order will be cancelled and its books returned to stock." data-confirm-title="Cancel order {{ $order->number }}?" data-confirm-button="Cancel order" data-confirm-danger @endif>
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $key === 'cancelled' ? 'btn-ghost text-rose' : 'btn-outline-brand' }}">Mark {{ strtolower($label) }}</button>
                </form>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="surface surface-pad h-100">
                <h2 class="h5 mb-3">Items</h2>
                @forelse ($order->items as $item)
                    <div class="mini-line">
                        <span class="thumb"><img src="{{ $item->image_url }}" alt=""><span class="qty">{{ $item->qty }}</span></span>
                        <span class="min-w-0">
                            <span class="t">{{ $item->title }}</span>
                            <span class="small text-muted d-block">{{ $item->author }} · {{ $item->condition }} · {{ $item->qty }} × @money($item->unit_price)</span>
                        </span>
                        <span class="fw-semibold small">@money($item->line_total)</span>
                    </div>
                @empty
                    <p class="text-muted small">Legacy order without item details ({{ $order->item_qty }} items).</p>
                @endforelse
                <div class="divider mt-2 pt-2">
                    <div class="summary-row"><span>Subtotal</span><span>@money($order->display_subtotal)</span></div>
                    @if ($order->discount > 0)<div class="summary-row"><span>Discount</span><span class="discount">−@money($order->discount)</span></div>@endif
                    <div class="summary-row"><span>Shipping</span><span>{{ $order->shipping_fee > 0 ? \App\Services\Money::format($order->shipping_fee) : 'Free' }}</span></div>
                    <div class="summary-row total"><span>Total</span><span>@money($order->total_order)</span></div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="surface surface-pad h-100">
                <h2 class="h5 mb-3">Customer</h2>
                <p class="mb-1 fw-semibold">{{ $order->name }}</p>
                <p class="small text-muted">{{ $order->email }}<br>{{ $order->phone }}</p>
                <h2 class="h5 mb-2 mt-4">Ship to</h2>
                <p class="small text-muted">{{ $order->full_address }}</p>
                @if ($order->notes)<p class="small"><strong>Instructions:</strong> {{ $order->notes }}</p>@endif
                <h2 class="h5 mb-2 mt-4">Payment</h2>
                <p class="small mb-0">{{ $order->payment_label }}@if ($order->payment_reference) · Ref. <strong>{{ $order->payment_reference }}</strong>@endif</p>
            </div>
        </div>
    </div>
@endsection
