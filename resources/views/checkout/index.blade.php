@extends('layouts.store')

@section('title', 'Checkout')

@php
    $provinces = ['Metro Manila', 'Abra', 'Agusan del Norte', 'Agusan del Sur', 'Aklan', 'Albay', 'Antique', 'Apayao', 'Aurora', 'Basilan', 'Bataan', 'Batanes', 'Batangas', 'Benguet', 'Biliran', 'Bohol', 'Bukidnon', 'Bulacan', 'Cagayan', 'Camarines Norte', 'Camarines Sur', 'Camiguin', 'Capiz', 'Catanduanes', 'Cavite', 'Cebu', 'Cotabato', 'Davao de Oro', 'Davao del Norte', 'Davao del Sur', 'Davao Occidental', 'Davao Oriental', 'Dinagat Islands', 'Eastern Samar', 'Guimaras', 'Ifugao', 'Ilocos Norte', 'Ilocos Sur', 'Iloilo', 'Isabela', 'Kalinga', 'La Union', 'Laguna', 'Lanao del Norte', 'Lanao del Sur', 'Leyte', 'Maguindanao del Norte', 'Maguindanao del Sur', 'Marinduque', 'Masbate', 'Misamis Occidental', 'Misamis Oriental', 'Mountain Province', 'Negros Occidental', 'Negros Oriental', 'Northern Samar', 'Nueva Ecija', 'Nueva Vizcaya', 'Occidental Mindoro', 'Oriental Mindoro', 'Palawan', 'Pampanga', 'Pangasinan', 'Quezon', 'Quirino', 'Rizal', 'Romblon', 'Samar', 'Sarangani', 'Siquijor', 'Sorsogon', 'South Cotabato', 'Southern Leyte', 'Sultan Kudarat', 'Sulu', 'Surigao del Norte', 'Surigao del Sur', 'Tarlac', 'Tawi-Tawi', 'Zambales', 'Zamboanga del Norte', 'Zamboanga del Sur', 'Zamboanga Sibugay'];
    $addr = $defaultAddress;
    $hasBlockingIssue = $items->contains(fn ($l) => $l['qty'] === 0);
    $field = fn ($name, $fallback = '') => old($name, $fallback);
@endphp

@section('content')
    <section class="page-hero">
        <div class="container d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Cart</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                    </ol>
                </nav>
                <h1>Checkout</h1>
            </div>
            <ol class="steps" aria-label="Checkout progress">
                <li class="done"><span class="n"><i class="bi bi-check"></i></span>Cart</li><li class="sep" aria-hidden="true"></li>
                <li class="done"><span class="n"><i class="bi bi-check"></i></span>Signed in</li><li class="sep" aria-hidden="true"></li>
                <li class="current"><span class="n">3</span>Delivery &amp; payment</li>
            </ol>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        @error('cart')
            <div class="alert alert-danger d-flex gap-2 align-items-start"><i class="bi bi-exclamation-triangle-fill mt-1"></i><div>{{ $message }} <a href="{{ route('cart.index') }}" class="alert-link">Review your cart</a></div></div>
        @enderror
        @if ($hasBlockingIssue)
            <div class="alert alert-warning">Some books in your cart are no longer available. <a href="{{ route('cart.index') }}" class="alert-link">Update your cart</a> before placing your order.</div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" data-checkout-form data-validate novalidate>
            @csrf
            <div class="row g-4 g-xl-5">
                <div class="col-lg-7 col-xl-8">
                    <div class="surface">
                        {{-- 1. Customer information --}}
                        <section class="checkout-section">
                            <h2><span class="n">1</span>Customer information</h2>
                            <p class="small text-muted mt-n2 mb-3">Signed in as <strong>{{ $customer->email }}</strong>. We'll send order updates here.</p>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label" for="co-name">Full name</label>
                                    <input id="co-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ $field('name', $addr->recipient_name ?? $customer->name) }}" autocomplete="name" required maxlength="120">
                                    <div class="invalid-feedback">@error('name'){{ $message }}@else Enter the recipient's full name. @enderror</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="co-email">Email address</label>
                                    <input id="co-email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $field('email', $customer->email) }}" autocomplete="email" required>
                                    <div class="invalid-feedback">@error('email'){{ $message }}@else Enter a valid email address. @enderror</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="co-phone">Contact number</label>
                                    <input id="co-phone" type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ $field('phone', $addr->phone ?? $customer->phone) }}" autocomplete="tel" required pattern="[0-9+\-\s()]{7,20}">
                                    <div class="invalid-feedback">@error('phone'){{ $message }}@else Enter a valid contact number. @enderror</div>
                                </div>
                            </div>
                        </section>

                        {{-- 2. Delivery --}}
                        <section class="checkout-section">
                            <h2><span class="n">2</span>Delivery information</h2>

                            @if ($addresses->isNotEmpty())
                                <p class="form-label">Deliver to</p>
                                <div class="row g-2 mb-3">
                                    @foreach ($addresses as $a)
                                        <div class="col-md-6">
                                            <label class="option-card">
                                                <input type="radio" name="address_choice" value="{{ $a->id }}" @checked($loop->first && ! old('address'))
                                                    data-address-pick="{{ json_encode(['name' => $a->recipient_name, 'phone' => $a->phone, 'address' => $a->address_line, 'city' => $a->city, 'province' => $a->province, 'zip_code' => $a->postal_code]) }}">
                                                <span class="body align-items-start">
                                                    <i class="bi bi-geo-alt ico"></i>
                                                    <span class="small">
                                                        <strong class="d-block">{{ $a->label }} @if ($a->is_default)<span class="text-muted fw-normal">· Default</span>@endif</strong>
                                                        {{ $a->recipient_name }}<br><span class="text-muted">{{ $a->summary }}</span>
                                                    </span>
                                                    <span class="check"></span>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                    <div class="col-md-6">
                                        <label class="option-card">
                                            <input type="radio" name="address_choice" value="" @checked(old('address') !== null)
                                                data-address-pick="{{ json_encode(['address' => '', 'city' => '', 'province' => '', 'zip_code' => '']) }}">
                                            <span class="body"><i class="bi bi-plus-lg ico"></i><strong class="small">Use a new address</strong><span class="check"></span></span>
                                        </label>
                                    </div>
                                </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="co-address">Complete address</label>
                                    <textarea id="co-address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror" placeholder="House/unit no., street, barangay" autocomplete="street-address" required maxlength="500">{{ $field('address', $addr->address_line ?? '') }}</textarea>
                                    <div class="invalid-feedback">@error('address'){{ $message }}@else Enter your complete delivery address. @enderror</div>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label" for="co-city">City / municipality</label>
                                    <input id="co-city" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ $field('city', $addr->city ?? '') }}" autocomplete="address-level2" required maxlength="120">
                                    <div class="invalid-feedback">@error('city'){{ $message }}@else Enter your city or municipality. @enderror</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="co-province">Province</label>
                                    <input id="co-province" name="province" list="provinceList" class="form-control @error('province') is-invalid @enderror" value="{{ $field('province', $addr->province ?? '') }}" autocomplete="address-level1" required maxlength="120">
                                    <datalist id="provinceList">
                                        @foreach ($provinces as $p)<option value="{{ $p }}">@endforeach
                                    </datalist>
                                    <div class="invalid-feedback">@error('province'){{ $message }}@else Enter your province. @enderror</div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="co-zip">Postal code</label>
                                    <input id="co-zip" name="zip_code" class="form-control @error('zip_code') is-invalid @enderror" value="{{ $field('zip_code', $addr->postal_code ?? '') }}" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" autocomplete="postal-code" required>
                                    <div class="invalid-feedback">@error('zip_code'){{ $message }}@else Enter a 4-digit postal code. @enderror</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="co-notes">Delivery instructions <span class="text-muted fw-normal">(optional)</span></label>
                                    <input id="co-notes" name="notes" class="form-control" value="{{ $field('notes') }}" maxlength="500" placeholder="e.g. Leave with the guard, call before delivery">
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="save_address" value="1" id="co-save" @checked(old('save_address', $addresses->isEmpty()))>
                                        <label class="form-check-label small" for="co-save">Save this address to my account for next time</label>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- 3. Payment --}}
                        <section class="checkout-section">
                            <h2><span class="n">3</span>Payment method</h2>
                            <div class="row g-2">
                                @foreach ($paymentMethods as $key => $method)
                                    <div class="col-md-6">
                                        <label class="option-card">
                                            <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', array_key_first($paymentMethods)) === $key) required>
                                            <span class="body">
                                                <i class="bi {{ $method['icon'] }} ico"></i>
                                                <span><strong class="d-block">{{ $method['label'] }}</strong><span class="small text-muted">{{ $method['description'] }}</span></span>
                                                <span class="check"></span>
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('payment_method')<div class="text-rose small mt-2">{{ $message }}</div>@enderror

                            @foreach ($paymentMethods as $key => $method)
                                @if ($method['requires_reference'])
                                    <div class="condition-card mt-3" data-payment-details="{{ $key }}" hidden>
                                        <p class="small mb-2">
                                            Send <strong>@money($totals['total'])</strong> to
                                            @if (! empty($method['bank_name'])) <strong>{{ $method['bank_name'] }}</strong>, @endif
                                            <strong>{{ $method['account_name'] }}</strong> · <strong>{{ $method['account_number'] }}</strong>, then enter the reference number below.
                                            We'll confirm your payment before shipping.
                                        </p>
                                        <label class="form-label" for="ref-{{ $key }}">Reference number</label>
                                        <input id="ref-{{ $key }}" name="payment_reference" class="form-control @error('payment_reference') is-invalid @enderror" value="{{ old('payment_reference') }}" maxlength="60">
                                        <div class="invalid-feedback">@error('payment_reference'){{ $message }}@else Enter the reference number of your payment. @enderror</div>
                                    </div>
                                @endif
                            @endforeach

                            @if (count($paymentMethods) === 1)
                                <p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>Online payment options are coming soon. For now, pay in cash when your books arrive.</p>
                            @endif
                        </section>
                    </div>
                </div>

                {{-- Summary --}}
                <div class="col-lg-5 col-xl-4">
                    <div class="surface surface-pad summary-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h2 class="h5 mb-0">Order summary</h2>
                            <a href="{{ route('cart.index') }}" class="small fw-semibold">Edit cart</a>
                        </div>

                        <div class="mb-3">
                            @foreach ($items as $line)
                                <div class="mini-line">
                                    <span class="thumb">
                                        <img src="{{ $line['book']->image_url }}" alt="">
                                        <span class="qty">{{ $line['qty'] }}</span>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="t">{{ $line['book']->title }}</span>
                                        <span class="small text-muted d-block text-truncate">{{ $line['book']->author }} · {{ $line['book']->condition_label }}</span>
                                        <span class="small text-muted">{{ $line['qty'] }} × @money($line['book']->price)</span>
                                    </span>
                                    <span class="fw-semibold small">@money($line['line_total'])</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="divider pt-2">
                            <div class="summary-row"><span>Subtotal ({{ $totals['items'] }} {{ \Illuminate\Support\Str::plural('item', $totals['items']) }})</span><span>@money($totals['subtotal'])</span></div>
                            @if ($totals['discount'] > 0)
                                <div class="summary-row"><span>Discount</span><span class="discount">−@money($totals['discount'])</span></div>
                            @endif
                            <div class="summary-row"><span>Shipping fee</span><span class="{{ $totals['shipping'] == 0 ? 'text-sage fw-semibold' : '' }}">{{ $totals['shipping'] == 0 ? 'Free' : \App\Services\Money::format($totals['shipping']) }}</span></div>
                            <div class="summary-row total"><span>Total payment</span><span>@money($totals['total'])</span></div>
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100 mt-3" data-loading-text="Placing your order…" @disabled($hasBlockingIssue)>
                            <i class="bi bi-bag-check me-1"></i>Place order
                        </button>
                        <p class="small text-muted text-center mt-2 mb-0">By placing your order you agree to our terms. You can cancel free of charge until it ships.</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
