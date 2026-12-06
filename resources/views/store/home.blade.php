@extends('layouts.store')

@section('description', 'Shop brand-new and pre-loved programming, web development, mobile and business books. Honest condition grading, nationwide delivery and cash on delivery.')

@php
    $categoryIcons = [
        'Web Development' => 'bi-globe2', 'Mobile Development' => 'bi-phone', 'Programming Languages' => 'bi-code-slash',
        'Business' => 'bi-briefcase', 'Engineering' => 'bi-cpu', 'General' => 'bi-book',
    ];
    $stage = $featured->take(3)->values();
@endphp

@section('content')

    {{-- Hero --}}
    <section class="hero">
        <div class="container hero-inner">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="eyebrow"><i class="bi bi-stars me-1"></i>New &amp; pre-loved books</span>
                    <h1 class="mt-3 mb-3">Find your next <em>great read</em>, for less.</h1>
                    <p class="hero-lead mb-4">Hand-picked programming, technology and business books. Every copy is checked and honestly graded, so you know exactly what arrives at your door.</p>

                    <form class="header-search hero-search mb-4" action="{{ route('catalog') }}" method="GET" role="search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <label for="heroSearch" class="visually-hidden">Search books</label>
                        <input id="heroSearch" class="form-control" type="search" name="q" placeholder="Search by title, author, ISBN or keyword">
                        <button class="btn btn-brand" type="submit">Search</button>
                    </form>

                    <div class="d-flex flex-wrap gap-2 mb-4 pb-2">
                        <a href="{{ route('catalog') }}" class="btn btn-brand btn-lg">Browse the collection</a>
                        <a href="{{ route('catalog', ['on_sale' => 1]) }}" class="btn btn-outline-brand btn-lg"><i class="bi bi-tag me-1"></i>Today's deals</a>
                    </div>

                    <div class="hero-stats">
                        <div><strong>{{ $bookCount }}+</strong><span>titles in stock</span></div>
                        <div><strong>{{ $categories->count() }}</strong><span>categories</span></div>
                        <div><strong>₱{{ number_format(config('store.free_shipping_threshold')) }}</strong><span>free shipping from</span></div>
                    </div>
                </div>

                <div class="col-lg-6">
                    @if ($stage->isNotEmpty())
                        <div class="hero-stage" aria-hidden="true">
                            @foreach ($stage as $i => $book)
                                <img class="hero-cover c{{ $i + 1 }}" src="{{ $book->image_url }}" alt="">
                            @endforeach
                            @if ($hero)
                                <a href="{{ route('book.show', $hero->id) }}" class="hero-tag text-reset" tabindex="-1">
                                    <span class="dot"><i class="bi bi-award"></i></span>
                                    <span class="text-truncate"><strong>Featured:</strong> {{ \Illuminate\Support\Str::limit($hero->title, 34) }}</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Perks --}}
    <section class="perks" aria-label="Why shop with us">
        <div class="container">
            <div class="row row-cols-2 row-cols-lg-4 g-0 gx-3">
                <div class="col"><div class="perk"><i class="bi bi-truck"></i><div><strong>Nationwide delivery</strong><span>Free over @money(config('store.free_shipping_threshold'))</span></div></div></div>
                <div class="col"><div class="perk"><i class="bi bi-patch-check"></i><div><strong>Honest grading</strong><span>Every pre-loved copy inspected</span></div></div></div>
                <div class="col"><div class="perk"><i class="bi bi-cash-coin"></i><div><strong>Cash on delivery</strong><span>Pay when your books arrive</span></div></div></div>
                <div class="col"><div class="perk"><i class="bi bi-arrow-counterclockwise"></i><div><strong>Cancel anytime</strong><span>Free until your order ships</span></div></div></div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="section-sm pt-5">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Browse by genre</span>
                    <h2>Shop by category</h2>
                </div>
                <a class="link-arrow d-none d-sm-inline" href="{{ route('catalog') }}">All books <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-xl-{{ max(3, min(6, $categories->count())) }}">
                @foreach ($categories as $category)
                    <div class="col">
                        <a class="category-tile" href="{{ route('catalog', ['category' => $category->category]) }}">
                            <span class="icon"><i class="bi {{ $categoryIcons[$category->category] ?? 'bi-bookmark' }}"></i></span>
                            <span><strong>{{ $category->category }}</strong><span>{{ $category->books_count }} {{ \Illuminate\Support\Str::plural('title', $category->books_count) }}</span></span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Staff picks</span>
                    <h2>Featured books</h2>
                    <p>Titles our booksellers keep recommending.</p>
                </div>
                <a class="link-arrow" href="{{ route('catalog') }}">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="book-grid cols-4">
                @foreach ($featured as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Special offers --}}
    @if ($offers->isNotEmpty())
        <section class="section-sm">
            <div class="container">
                <div class="promo">
                    <div class="row align-items-center g-4 position-relative" style="z-index:1">
                        <div class="col-lg-6">
                            <span class="eyebrow"><i class="bi bi-tag-fill me-1"></i>Special offers</span>
                            <h2 class="mt-2 mb-2" style="font-size: clamp(1.6rem, 3vw, 2.3rem)">Save up to {{ $offers->max('discount_percent') }}% on selected titles</h2>
                            <p class="mb-4 opacity-75">Limited stock on discounted books, both brand new and pre-loved. When they're gone, they're gone.</p>
                            <a href="{{ route('catalog', ['on_sale' => 1]) }}" class="btn btn-light-on-dark btn-lg">Shop the sale <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                        <div class="col-lg-6">
                            <div class="promo-books">
                                @foreach ($offers as $book)
                                    <a href="{{ route('book.show', $book->id) }}" title="{{ $book->title }}">
                                        <img src="{{ $book->image_url }}" alt="{{ $book->title }}" loading="lazy">
                                        <span class="off">-{{ $book->discount_percent }}% · @money($book->price)</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Best sellers --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Readers' favourites</span>
                    <h2>Best sellers</h2>
                </div>
                <a class="link-arrow" href="{{ route('catalog', ['sort' => 'popular']) }}">See more <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="rail">
                @foreach ($bestSellers->take(4) as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- New arrivals --}}
    <section class="section bg-cream" style="border-block: 1px solid var(--mso-line)">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Fresh on the shelf</span>
                    <h2>New arrivals</h2>
                </div>
                <a class="link-arrow" href="{{ route('catalog', ['sort' => 'newest']) }}">See more <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="rail">
                @foreach ($newArrivals->take(4) as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Recommended --}}
    @if ($recommended->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">{{ $currentCustomer ? 'Picked for you' : 'You might like' }}</span>
                        <h2>Recommended books</h2>
                        <p>{{ $currentCustomer ? 'Based on what you have been reading.' : 'Well-reviewed titles across our shelves.' }}</p>
                    </div>
                </div>
                <div class="book-grid cols-4">
                    @foreach ($recommended as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Popular authors --}}
    <section class="section pt-0">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Meet the writers</span>
                    <h2>Popular authors</h2>
                </div>
            </div>
            <div class="row g-3">
                @foreach ($authors as $author)
                    @php
                        $names = preg_split('/\s+/', trim(explode(',', $author->author)[0]));
                        $initials = mb_strtoupper(mb_substr($names[0], 0, 1) . (count($names) > 1 ? mb_substr(end($names), 0, 1) : ''));
                    @endphp
                    <div class="col-6 col-md-4 col-xl-2">
                        <a href="{{ route('catalog', ['author' => $author->author]) }}" class="author-card">
                            <span class="author-avatar">{{ $initials }}</span>
                            <strong>{{ $author->author }}</strong>
                            <span>{{ $author->books_count }} {{ \Illuminate\Support\Str::plural('book', $author->books_count) }} · {{ $author->category }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Sell your books --}}
    <section class="section-sm">
        <div class="container">
            <div class="surface surface-pad d-flex flex-column flex-md-row align-items-md-center gap-4">
                <div class="perk p-0"><i class="bi bi-recycle"></i></div>
                <div class="flex-grow-1">
                    <h2 class="h4 mb-1">Give your books a second life</h2>
                    <p class="text-muted mb-0">Finished reading? List your brand-new or pre-loved books on MS-O-Books and reach readers nationwide.</p>
                </div>
                @if ($currentCustomer)
                    <a href="{{ route('homepage/addbook') }}" class="btn btn-outline-brand">List a book</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-outline-brand" data-open-auth="register" data-redirect="{{ route('homepage/addbook') }}" data-reason="Create an account to start listing your books.">Start selling</a>
                @endif
            </div>
        </div>
    </section>

    {{-- Newsletter --}}
    <section class="section-sm">
        <div class="container">
            <div class="newsletter">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="eyebrow">The reading list</span>
                        <h2 class="mt-2 mb-2">New arrivals and deals, once a week.</h2>
                        <p class="mb-0 opacity-75">Be first to hear about rare pre-loved finds and member-only offers. No spam, unsubscribe anytime.</p>
                    </div>
                    <div class="col-lg-6">
                        <form class="d-flex flex-column flex-sm-row gap-2" action="{{ route('newsletter.subscribe') }}" method="POST" data-newsletter>
                            @csrf
                            <label for="newsletterEmail" class="visually-hidden">Email address</label>
                            <input id="newsletterEmail" type="email" name="email" class="form-control" placeholder="you@example.com" required>
                            <button class="btn btn-accent btn-lg flex-shrink-0" type="submit" data-loading-text="Subscribing…">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
