@extends('layouts.store')

@section('title', 'Contact us')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
            <h1>We'd love to hear from you</h1>
            <p class="text-muted mb-0 mt-1">Questions about an order, a book, or selling with us? Send a message.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <div class="d-grid gap-3">
                    <div class="surface surface-pad d-flex gap-3">
                        <div class="perk p-0"><i class="bi bi-telephone"></i></div>
                        <div><strong class="d-block">Phone</strong><a href="tel:{{ preg_replace('/\s+/', '', config('store.phone')) }}">{{ config('store.phone') }}</a><div class="small text-muted">Mon–Sat, 9 AM – 6 PM</div></div>
                    </div>
                    <div class="surface surface-pad d-flex gap-3">
                        <div class="perk p-0"><i class="bi bi-envelope"></i></div>
                        <div><strong class="d-block">Email</strong><a href="mailto:{{ config('store.email') }}">{{ config('store.email') }}</a><div class="small text-muted">We reply within one business day</div></div>
                    </div>
                    <div class="surface surface-pad d-flex gap-3">
                        <div class="perk p-0"><i class="bi bi-geo-alt"></i></div>
                        <div><strong class="d-block">Locations</strong>{{ config('store.address') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="surface surface-pad">
                    <h2 class="h4 mb-3">Send us a message</h2>
                    <form action="{{ route('contact.send') }}" method="POST" data-validate novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="ct-name">Your name</label>
                                <input id="ct-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $currentCustomer?->name) }}" required maxlength="120">
                                <div class="invalid-feedback">@error('name'){{ $message }}@else Enter your name. @enderror</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="ct-email">Email address</label>
                                <input id="ct-email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $currentCustomer?->email) }}" required>
                                <div class="invalid-feedback">@error('email'){{ $message }}@else Enter a valid email address. @enderror</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="ct-phone">Phone <span class="text-muted fw-normal">(optional)</span></label>
                                <input id="ct-phone" type="tel" name="phone" class="form-control" value="{{ old('phone', $currentCustomer?->phone) }}" maxlength="30">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="ct-message">Message</label>
                                <textarea id="ct-message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror" required minlength="10" maxlength="3000" placeholder="If it's about an order, include your order number (e.g. MSO-000123).">{{ old('message') }}</textarea>
                                <div class="invalid-feedback">@error('message'){{ $message }}@else Write at least 10 characters. @enderror</div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-brand btn-lg mt-4" data-loading-text="Sending…"><i class="bi bi-send me-1"></i>Send message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
