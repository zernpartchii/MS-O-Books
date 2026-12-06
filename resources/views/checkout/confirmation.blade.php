@extends('layouts.store')

@section('title', 'Order confirmed')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="surface surface-pad text-center mb-4">
                    <div class="success-mark mb-3"><i class="bi bi-check-lg"></i></div>
                    <span class="eyebrow">Order {{ $order->number }}</span>
                    <h1 class="h2 mt-2 mb-2">Thank you, {{ explode(' ', $order->name)[0] }}!</h1>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 32rem">
                        Your order has been placed. We'll contact you at <strong>{{ $order->email }}</strong> or {{ $order->phone }} about delivery, and you can follow its progress from your account at any time.
                    </p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="{{ route('account.orders.show', $order->id) }}" class="btn btn-brand"><i class="bi bi-truck me-1"></i>Track this order</a>
                        <a href="{{ route('catalog') }}" class="btn btn-outline-brand">Continue shopping</a>
                    </div>
                </div>

                @if ($payment && $payment['requires_reference'])
                    <div class="alert alert-warning d-flex gap-2">
                        <i class="bi bi-hourglass-split mt-1"></i>
                        <div>We received your {{ $payment['label'] }} reference <strong>{{ $order->payment_reference }}</strong>. Our team will verify the payment of <strong>@money($order->total_order)</strong> before your books ship.</div>
                    </div>
                @endif

                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="surface surface-pad h-100">
                            <h2 class="h5 mb-3">Items ordered</h2>
                            @foreach ($order->items as $item)
                                <div class="mini-line">
                                    <span class="thumb"><img src="{{ $item->image_url }}" alt=""><span class="qty">{{ $item->qty }}</span></span>
                                    <span class="min-w-0">
                                        <span class="t">{{ $item->title }}</span>
                                        <span class="small text-muted d-block text-truncate">{{ $item->author }} · {{ $item->condition }}</span>
                                    </span>
                                    <span class="fw-semibold small">@money($item->line_total)</span>
                                </div>
                            @endforeach
                            <div class="divider mt-2 pt-2">
                                <div class="summary-row"><span>Subtotal</span><span>@money($order->display_subtotal)</span></div>
                                @if ($order->discount > 0)
                                    <div class="summary-row"><span>Discount</span><span class="discount">−@money($order->discount)</span></div>
                                @endif
                                <div class="summary-row"><span>Shipping</span><span>{{ $order->shipping_fee > 0 ? \App\Services\Money::format($order->shipping_fee) : 'Free' }}</span></div>
                                <div class="summary-row total"><span>Total</span><span>@money($order->total_order)</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="surface surface-pad h-100">
                            <h2 class="h5 mb-3">Delivery details</h2>
                            <p class="mb-1 fw-semibold">{{ $order->name }}</p>
                            <p class="small text-muted mb-3">{{ $order->phone }}<br>{{ $order->full_address }}</p>
                            @if ($order->notes)
                                <p class="small mb-3"><strong>Instructions:</strong> {{ $order->notes }}</p>
                            @endif
                            <h3 class="h6 mb-1">Payment</h3>
                            <p class="small text-muted mb-3">{{ $order->payment_label }}</p>
                            <h3 class="h6 mb-1">What happens next?</h3>
                            <ol class="small text-muted ps-3 mb-0">
                                <li>We pack your books with care.</li>
                                <li>You'll see the status change to <em>Shipped</em> in your account.</li>
                                <li>{{ strtolower($order->payment_method) === 'cod' ? 'Pay the courier in cash when your books arrive' : 'Receive your books' }}, and enjoy reading!</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
