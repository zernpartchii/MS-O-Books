@extends('layouts.store')

@section('title', 'About us')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About</li>
                </ol>
            </nav>
            <h1>About MS-O-Books</h1>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="eyebrow">Our story</span>
                    <h2 class="mt-2 mb-3">An online bookstore for builders, learners and the endlessly curious.</h2>
                    <div class="prose">
                        <p>MS-O-Books started as an online programming bookstore: a place where students and developers could find the technical books they needed without hunting through crowded shelves.</p>
                        <p>Today we sell both brand-new and pre-loved books. Readers can buy, and they can also give their own books a second life by listing them in our store. Every pre-loved copy is graded honestly, from <em>Like New</em> to <em>Used</em>, with notes on any wear, so you always know what you're getting.</p>
                        <p>Search by title, author or ISBN, compare prices and conditions, add books to your cart, and check out with cash on delivery anywhere in the Philippines.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ route('catalog') }}" class="btn btn-brand">Browse books</a>
                        <a href="{{ route('homepage/addbook') }}" class="btn btn-outline-brand">Sell your books</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6"><div class="surface stat-card text-center py-4"><div class="value">{{ $bookCount }}</div><div class="label">Titles in our catalogue</div></div></div>
                        <div class="col-6"><div class="surface stat-card text-center py-4"><div class="value">{{ $authorCount }}</div><div class="label">Authors</div></div></div>
                        <div class="col-6"><div class="surface stat-card text-center py-4"><div class="value">{{ $publisherCount }}</div><div class="label">Publishers</div></div></div>
                        <div class="col-6"><div class="surface stat-card text-center py-4"><div class="value">3</div><div class="label">Cities: Manila, Cebu, Davao</div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-sm">
        <div class="container">
            <div class="row g-3">
                @foreach ([
                    ['bi-patch-check', 'Honest grading', 'Each pre-loved book is inspected and described with its real condition before it is listed.'],
                    ['bi-tags', 'Fair prices', 'Compare new and pre-loved copies side by side and pick what suits your budget.'],
                    ['bi-truck', 'Nationwide delivery', 'We ship across the Philippines, free for orders over ' . \App\Services\Money::format(config('store.free_shipping_threshold')) . '.'],
                    ['bi-recycle', 'Second life for books', 'Selling books you have finished keeps them in circulation and in readers\' hands.'],
                ] as [$icon, $title, $text])
                    <div class="col-sm-6 col-lg-3">
                        <div class="surface surface-pad h-100">
                            <div class="perk p-0 mb-3"><i class="bi {{ $icon }}"></i></div>
                            <h3 class="h6">{{ $title }}</h3>
                            <p class="small text-muted mb-0">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
