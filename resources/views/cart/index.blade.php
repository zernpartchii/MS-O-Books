@extends('layouts.store')

@section('title', 'Shopping cart')

@php
    $threshold = (float) config('store.free_shipping_threshold');
    $progress = $threshold > 0 ? min(100, round($totals['merchandise'] / $threshold * 100)) : 100;
@endphp

@section('content')
    <section class="page-hero">
        <div class="container d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Cart</li>
                    </ol>
                </nav>
                <h1>Your cart</h1>
            </div>
            @if ($items->isNotEmpty())
                <ol class="steps" aria-label="Checkout progress">
                    <li class="current"><span class="n">1</span>Cart</li><li class="sep" aria-hidden="true"></li>
                    <li><span class="n">2</span>{{ $currentCustomer ? 'Delivery' : 'Sign in' }}</li><li class="sep" aria-hidden="true"></li>
                    <li><span class="n">3</span>Place order</li>
                </ol>
            @endif
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        @if ($items->isEmpty())
            <div class="surface empty-state">
                <div class="icon"><i class="bi bi-bag"></i></div>
                <h3>Your cart is empty</h3>
                <p>Looks like you haven't added any books yet. Explore the collection and find your next great read.</p>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ route('catalog') }}" class="btn btn-brand">Browse books</a>
                    <a href="{{ route('catalog', ['on_sale' => 1]) }}" class="btn btn-outline-brand">See special offers</a>
                </div>
            </div>
        @else
            <div class="row g-4 g-xl-5" data-cart-root>
                <div class="col-lg-8">
                    <div class="surface px-3 px-md-4">
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <strong data-cart-count-text>{{ $cartCount }} {{ \Illuminate\Support\Str::plural('item', $cartCount) }}</strong>
                            <a href="{{ route('catalog') }}" class="small fw-semibold"><i class="bi bi-arrow-left me-1"></i>Continue shopping</a>
                        </div>

                        @foreach ($items as $line)
                            @php($book = $line['book'])
                            <div class="cart-line" data-cart-line="{{ $book->id }}" data-update-url="{{ route('cart.update', $book->id) }}">
                                <a href="{{ route('book.show', $book->id) }}" class="cart-thumb">
                                    <img src="{{ $book->image_url }}" alt="Cover of {{ $book->title }}" loading="lazy">
                                </a>
                                <div class="min-w-0">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div class="min-w-0">
                                            <a href="{{ route('book.show', $book->id) }}" class="cart-line-title">{{ $book->title }}</a>
                                            <div class="small text-muted">by {{ $book->author }}</div>
                                            <div class="d-flex flex-wrap gap-2 align-items-center mt-1">
                                                <span class="badge-soft badge-condition cond-{{ $book->condition_slug }}">{{ $book->condition_label }}</span>
                                                <span class="stock stock-{{ $book->stock_level }}">{{ $book->stock_label }}</span>
                                            </div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="price" data-line-total>@money($line['line_total'])</div>
                                            <div class="small text-muted">
                                                @money($book->price) each
                                                @if ($book->is_discounted)<br><span class="price-old ms-0">@money($book->original_price)</span>@endif
                                            </div>
                                        </div>
                                    </div>

                                    @if (! $book->in_stock)
                                        <div class="alert alert-danger small py-2 mt-2 mb-0">This book is sold out. Remove it to continue to checkout.</div>
                                    @elseif ($line['adjusted'])
                                        <div class="alert alert-warning small py-2 mt-2 mb-0">Only {{ $line['qty'] }} available, so we updated your quantity.</div>
                                    @endif

                                    <div class="cart-line-bottom">
                                        @if ($book->in_stock)
                                            <div class="qty-control sm" data-qty>
                                                <button type="button" data-qty-minus aria-label="Decrease quantity of {{ $book->title }}"><i class="bi bi-dash"></i></button>
                                                <input type="number" value="{{ $line['qty'] }}" min="1" max="{{ max(1, $book->max_order_qty) }}" aria-label="Quantity of {{ $book->title }}" inputmode="numeric">
                                                <button type="button" data-qty-plus aria-label="Increase quantity of {{ $book->title }}"><i class="bi bi-plus"></i></button>
                                            </div>
                                        @else
                                            <span></span>
                                        @endif
                                        <form action="{{ route('cart.destroy', $book->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="link-remove" data-cart-remove><i class="bi bi-trash3 me-1"></i>Remove</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="surface surface-pad summary-card">
                        <h2 class="h5 mb-3">Order summary</h2>

                        <div class="mb-3">
                            <div class="small mb-2" data-ship-message>
                                @if ($totals['free_shipping_remaining'] > 0)
                                    Add <strong>@money($totals['free_shipping_remaining'])</strong> more to get <strong>free shipping</strong>.
                                @else
                                    <i class="bi bi-check-circle-fill text-sage me-1"></i>You've unlocked <strong>free shipping</strong>!
                                @endif
                            </div>
                            <div class="ship-progress"><span data-ship-progress style="width: {{ $progress }}%"></span></div>
                        </div>

                        <div class="summary-row"><span>Subtotal</span><span data-cart-total="subtotal">@money($totals['subtotal'])</span></div>
                        <div class="summary-row" data-discount-row @if ($totals['discount'] <= 0) hidden @endif>
                            <span>Discount</span><span class="discount">−<span data-cart-total="discount">@money($totals['discount'])</span></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span data-shipping-label class="{{ $totals['shipping'] == 0 ? 'text-sage' : '' }}">{{ $totals['shipping'] == 0 ? 'Free' : \App\Services\Money::format($totals['shipping']) }}</span>
                        </div>
                        <div class="summary-row total"><span>Total</span><span data-cart-total="total">@money($totals['total'])</span></div>
                        <p class="small text-muted mb-3">Flat @money(config('store.shipping_fee')) shipping anywhere in the Philippines, free on orders over @money($threshold).</p>

                        <a href="{{ route('checkout') }}" class="btn btn-brand btn-lg w-100" data-checkout>
                            <i class="bi bi-lock me-1"></i>Proceed to checkout
                        </a>
                        @unless ($currentCustomer)
                            <p class="small text-muted text-center mt-2 mb-0">You'll sign in or create an account next. Your cart stays saved.</p>
                        @endunless
                        <a href="{{ route('catalog') }}" class="btn btn-ghost w-100 mt-2">Continue shopping</a>

                        <ul class="trust-list mt-3 pt-3 border-top">
                            <li><i class="bi bi-shield-lock"></i><span>Secure checkout. Your details stay private.</span></li>
                            <li><i class="bi bi-cash-coin"></i><span>Cash on delivery available nationwide</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
