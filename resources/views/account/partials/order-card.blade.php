<article class="surface order-card">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('account.orders.show', $order->id) }}" class="fw-bold text-reset">{{ $order->number }}</a>
                @include('account.partials.status', ['order' => $order])
            </div>
            <div class="small text-muted mt-1">Placed {{ $order->created_at->format('M j, Y · g:i A') }} · {{ $order->item_qty }} {{ \Illuminate\Support\Str::plural('item', $order->item_qty) }} · {{ $order->payment_label }}</div>
        </div>
        <div class="text-end">
            <div class="price">@money($order->total_order)</div>
        </div>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">
        <div class="d-flex align-items-center gap-3 min-w-0">
            @if ($order->relationLoaded('items') && $order->items->isNotEmpty())
                <div class="order-covers">
                    @foreach ($order->items->take(4) as $item)
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" title="{{ $item->title }}">
                    @endforeach
                </div>
                <span class="small text-muted text-truncate">{{ $order->items->pluck('title')->implode(', ') }}</span>
            @endif
        </div>
        <a href="{{ route('account.orders.show', $order->id) }}" class="btn btn-outline-brand btn-sm">View details</a>
    </div>
</article>
