@extends('account.layout')

@section('title', 'Order ' . $order->number)
@section('heading', 'Order ' . $order->number)
@section('crumb', $order->number)

@section('heading-actions')
    <a href="{{ route('account.orders') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left me-1"></i>All orders</a>
@endsection

@php
    $steps = ['pending' => ['Placed', 'bi-receipt'], 'processing' => ['Processing', 'bi-box-seam'], 'shipped' => ['Shipped', 'bi-truck'], 'delivered' => ['Delivered', 'bi-house-check'], 'completed' => ['Completed', 'bi-star']];
    $keys = array_keys($steps);
    $currentIndex = array_search($order->status_key, $keys, true);
    $fill = $currentIndex === false ? 0 : ($currentIndex / (count($keys) - 1)) * 84;
@endphp

@section('account')
    <div class="surface surface-pad mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <div class="small text-muted">Placed {{ $order->created_at->format('F j, Y · g:i A') }}</div>
                <div class="mt-1">@include('account.partials.status', ['order' => $order])</div>
            </div>
            @if ($order->can_be_cancelled)
                <form action="{{ route('account.orders.cancel', $order->id) }}" method="POST"
                    data-confirm="Your order will be cancelled and the books returned to stock. This cannot be undone." data-confirm-title="Cancel this order?" data-confirm-button="Yes, cancel order" data-confirm-danger>
                    @csrf
                    <button type="submit" class="btn btn-outline-brand btn-sm text-rose"><i class="bi bi-x-circle me-1"></i>Cancel order</button>
                </form>
            @endif
        </div>

        @if ($order->is_cancelled)
            <div class="alert alert-danger mb-0 d-flex gap-2"><i class="bi bi-x-octagon mt-1"></i><div>This order was cancelled. If you paid online, any payment will be refunded.</div></div>
        @else
            <ol class="tracker" aria-label="Order progress">
                <li class="fill" style="width: {{ $fill }}%" aria-hidden="true"></li>
                @foreach ($steps as $key => [$label, $icon])
                    @php($i = array_search($key, $keys, true))
                    <li class="{{ $i < $currentIndex ? 'done' : ($i === $currentIndex ? 'current' : '') }}" @if ($i === $currentIndex) aria-current="step" @endif>
                        <span class="dot"><i class="bi {{ $i < $currentIndex ? 'bi-check-lg' : $icon }}"></i></span>{{ $label }}
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="surface surface-pad h-100">
                <h2 class="h5 mb-3">Items</h2>
                @forelse ($order->items as $item)
                    <div class="mini-line" style="grid-template-columns: 52px 1fr auto">
                        <span class="thumb"><img src="{{ $item->image_url }}" alt=""><span class="qty">{{ $item->qty }}</span></span>
                        <span class="min-w-0">
                            @if ($item->book)
                                <a href="{{ route('book.show', $item->book_id) }}" class="t text-reset">{{ $item->title }}</a>
                            @else
                                <span class="t">{{ $item->title }}</span>
                            @endif
                            <span class="small text-muted d-block">{{ $item->author }} · {{ $item->condition }} · {{ $item->qty }} × @money($item->unit_price)</span>
                            @if ($item->book && in_array($order->status_key, ['delivered', 'completed']))
                                <a href="{{ route('book.show', $item->book_id) }}#reviews" class="small fw-semibold"><i class="bi bi-star me-1"></i>Write a review</a>
                            @endif
                        </span>
                        <span class="fw-semibold small">@money($item->line_total)</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">This order was placed before item details were recorded. It contained {{ $order->item_qty }} {{ \Illuminate\Support\Str::plural('item', $order->item_qty) }}.</p>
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
                <h2 class="h5 mb-3">Delivery</h2>
                <p class="mb-1 fw-semibold">{{ $order->name }}</p>
                <p class="small text-muted">{{ $order->phone }} @if ($order->email)· {{ $order->email }}@endif<br>{{ $order->full_address }}</p>
                @if ($order->notes)<p class="small"><strong>Instructions:</strong> {{ $order->notes }}</p>@endif
                <h2 class="h5 mb-2 mt-4">Payment</h2>
                <p class="small mb-0">{{ $order->payment_label }}@if ($order->payment_reference) · Ref. {{ $order->payment_reference }}@endif</p>
                <h2 class="h5 mb-2 mt-4">Need help?</h2>
                <p class="small text-muted mb-0">Questions about this order? <a href="{{ route('contact') }}">Contact us</a> and mention <strong>{{ $order->number }}</strong>.</p>
            </div>
        </div>
    </div>
@endsection
