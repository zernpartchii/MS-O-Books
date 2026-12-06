@extends('layouts.store')

@section('title', $book->title)
@section('description', \Illuminate\Support\Str::limit(strip_tags($book->description), 155))

@php
    $images = $book->image_urls;
    $conditionLevels = ['Used' => 1, 'Good' => 2, 'Like New' => 3, 'Brand New' => 4];
    $level = $conditionLevels[$book->condition_label] ?? 1;
    $specs = array_filter([
        'Author' => $book->author,
        'Publisher' => $book->publisher,
        'ISBN' => $book->isbn,
        'Published' => $book->published_year,
        'Edition' => $book->edition,
        'Format' => $book->format,
        'Pages' => $book->pages ? number_format($book->pages) : null,
        'Language' => $book->language,
        'Category' => $book->category,
        'Condition' => $book->condition_label,
    ]);
    $toc = $book->table_of_contents_list;
    $maxQty = max(1, $book->max_order_qty);
@endphp

@section('content')
    <div class="container pt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Books</a></li>
                @if ($book->category)
                    <li class="breadcrumb-item"><a href="{{ route('catalog', ['category' => $book->category]) }}">{{ $book->category }}</a></li>
                @endif
                <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width: 18rem">{{ $book->title }}</li>
            </ol>
        </nav>
    </div>

    <section class="container pb-5">
        <div class="row g-4 g-xl-5">
            {{-- Gallery --}}
            <div class="col-lg-5">
                <div class="gallery-main">
                    <img src="{{ $images[0] }}" alt="Cover of {{ $book->title }}" data-gallery-main>
                </div>
                @if (count($images) > 1)
                    <div class="gallery-thumbs" aria-label="More photos">
                        @foreach ($images as $i => $url)
                            <button type="button" class="{{ $i === 0 ? 'active' : '' }}" data-gallery-thumb="{{ $url }}" aria-label="Show photo {{ $i + 1 }}">
                                <img src="{{ $url }}" alt="">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Summary & purchase --}}
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge-soft badge-condition cond-{{ $book->condition_slug }}">
                        @if ($book->is_brand_new)<i class="bi bi-patch-check-fill"></i>@endif{{ $book->condition_label }}
                    </span>
                    @if ($book->is_featured)<span class="badge-soft badge-featured"><i class="bi bi-award"></i>Staff pick</span>@endif
                    @if ($book->category)<a href="{{ route('catalog', ['category' => $book->category]) }}" class="eyebrow ms-1">{{ $book->category }}</a>@endif
                </div>

                <h1 class="book-hero-title">{{ $book->title }}</h1>
                <p class="mb-2">by <a href="{{ route('catalog', ['author' => $book->author]) }}" class="fw-semibold">{{ $book->author }}</a>
                    <span class="text-muted">· {{ $book->publisher }}@if ($book->published_year), {{ $book->published_year }}@endif</span></p>

                <a href="#reviews" class="d-inline-flex align-items-center gap-2 text-reset mb-3" onclick="document.getElementById('tab-reviews')?.click()">
                    <x-stars :rating="$book->rating" :count="$book->review_count" size=".95rem" />
                    @if ($book->review_count === 0)<span class="small text-walnut fw-semibold">Be the first to review</span>@endif
                </a>

                <div class="row g-4">
                    <div class="col-xl-7">
                        <div class="prose mb-3">
                            <p class="mb-2">{{ \Illuminate\Support\Str::limit($book->description, 280) }}</p>
                            @if (mb_strlen($book->description) > 280)
                                <a href="#details" class="small fw-semibold" onclick="document.getElementById('tab-description')?.click()">Read full description</a>
                            @endif
                        </div>

                        {{-- Condition --}}
                        <div class="condition-card mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="small text-uppercase" style="letter-spacing:.08em">Book condition</strong>
                                <span class="fw-semibold {{ $book->is_brand_new ? 'text-sage' : 'text-walnut' }}">{{ $book->condition_label }}</span>
                            </div>
                            <div class="condition-scale" aria-hidden="true">
                                @for ($i = 1; $i <= 4; $i++)<span class="{{ $i <= $level ? 'on' : '' }}"></span>@endfor
                            </div>
                            <p class="small mb-0 text-muted">{{ $book->condition_description }}</p>
                        </div>

                        <dl class="spec-list small">
                            <div><dt>ISBN</dt><dd>{{ $book->isbn }}</dd></div>
                            <div><dt>Format</dt><dd>{{ $book->format }}</dd></div>
                            @if ($book->pages)<div><dt>Pages</dt><dd>{{ number_format($book->pages) }}</dd></div>@endif
                            <div><dt>Language</dt><dd>{{ $book->language }}</dd></div>
                        </dl>
                    </div>

                    <div class="col-xl-5">
                        <div class="surface surface-pad purchase-box" data-buy-box>
                            <div class="d-flex align-items-baseline flex-wrap gap-2">
                                <span class="price-lg">@money($book->price)</span>
                                @if ($book->is_discounted)
                                    <span class="price-old fs-6">@money($book->original_price)</span>
                                @endif
                            </div>
                            @if ($book->is_discounted)
                                <span class="save-pill d-inline-block mt-1">Save @money($book->original_price - $book->price) ({{ $book->discount_percent }}%)</span>
                            @endif

                            <div class="mt-3 mb-3">
                                <span class="stock stock-{{ $book->stock_level }}">{{ $book->stock_label }}</span>
                                @if ($book->in_stock && $book->stock > 3)
                                    <span class="small text-muted">· {{ $book->stock }} available</span>
                                @endif
                            </div>

                            @if ($book->in_stock)
                                <form action="{{ route('cart.store') }}" method="POST" data-cart-add data-cart-url="{{ route('cart.index') }}">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <label class="form-label small" for="qty">Quantity</label>
                                    <div class="qty-control mb-3" data-qty>
                                        <button type="button" data-qty-minus aria-label="Decrease quantity"><i class="bi bi-dash"></i></button>
                                        <input id="qty" type="number" name="qty" value="1" min="1" max="{{ $maxQty }}" inputmode="numeric">
                                        <button type="button" data-qty-plus aria-label="Increase quantity"><i class="bi bi-plus"></i></button>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-brand btn-lg" data-loading-text="Adding…"><i class="bi bi-bag-plus me-2"></i>Add to cart</button>
                                        <button type="submit" class="btn btn-accent btn-lg" data-buy-now data-loading-text="One moment…"><i class="bi bi-lightning-charge me-1"></i>Checkout now</button>
                                    </div>
                                </form>
                                <p class="small text-muted mt-2 mb-0" data-in-cart-note @if (! $inCart) hidden @endif>
                                    <i class="bi bi-bag-check text-sage me-1"></i><span data-in-cart-qty>{{ $inCart }}</span> already in your cart · <a href="{{ route('cart.index') }}">View cart</a>
                                </p>
                            @else
                                <div class="alert alert-light border mb-0 small">
                                    <i class="bi bi-hourglass-split me-1"></i>This book is currently out of stock.
                                    <a href="{{ route('catalog', ['category' => $book->category]) }}">Browse similar titles</a>.
                                </div>
                            @endif

                            <ul class="trust-list mt-3 pt-3 border-top">
                                <li><i class="bi bi-truck"></i><span>Free shipping on orders over @money(config('store.free_shipping_threshold'))</span></li>
                                <li><i class="bi bi-shield-check"></i><span>Browse freely; sign in only when you check out</span></li>
                                <li><i class="bi bi-arrow-counterclockwise"></i><span>Cancel free of charge until your order ships</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tabs --}}
    <section class="container pb-4" id="details">
        <ul class="nav nav-tabs-book" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-description" data-bs-toggle="tab" data-bs-target="#pane-description" type="button" role="tab" aria-controls="pane-description" aria-selected="true">Description</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-specs" data-bs-toggle="tab" data-bs-target="#pane-specs" type="button" role="tab" aria-controls="pane-specs" aria-selected="false">Book details</button>
            </li>
            @if ($toc)
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-toc" data-bs-toggle="tab" data-bs-target="#pane-toc" type="button" role="tab" aria-controls="pane-toc" aria-selected="false">Table of contents</button>
                </li>
            @endif
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-reviews" data-bs-toggle="tab" data-bs-target="#pane-reviews" type="button" role="tab" aria-controls="pane-reviews" aria-selected="false">Reviews ({{ $book->review_count }})</button>
            </li>
        </ul>

        <div class="tab-content surface surface-pad border-top-0" style="border-top-left-radius:0;border-top-right-radius:0">
            <div class="tab-pane fade show active" id="pane-description" role="tabpanel" aria-labelledby="tab-description" tabindex="0">
                <div class="row">
                    <div class="col-lg-8 prose">
                        <h2 class="h4 mb-3">About this book</h2>
                        @foreach (preg_split('/\n{2,}/', trim($book->description)) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <div class="col-lg-4">
                        <div class="condition-card">
                            <h3 class="h6 mb-2"><i class="bi bi-search me-1"></i>Quality check</h3>
                            <p class="small text-muted mb-2">{{ $book->condition_description }}</p>
                            <ul class="trust-list small mb-0">
                                <li><i class="bi bi-check2"></i>All pages present and readable</li>
                                <li><i class="bi bi-check2"></i>Condition graded before listing</li>
                                <li><i class="bi bi-check2"></i>Packed with protective wrapping</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-specs" role="tabpanel" aria-labelledby="tab-specs" tabindex="0">
                <h2 class="h4 mb-4">Book details</h2>
                <dl class="spec-list">
                    @foreach ($specs as $label => $value)
                        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </div>

            @if ($toc)
                <div class="tab-pane fade" id="pane-toc" role="tabpanel" aria-labelledby="tab-toc" tabindex="0">
                    <h2 class="h4 mb-3">Table of contents</h2>
                    <ol class="toc-list">
                        @foreach ($toc as $chapter)
                            <li>{{ $chapter }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <div class="tab-pane fade" id="pane-reviews" role="tabpanel" aria-labelledby="tab-reviews" tabindex="0">
                <div id="reviews" class="row g-4 g-lg-5">
                    <div class="col-lg-4">
                        <h2 class="h4 mb-3">Customer reviews</h2>
                        <div class="rating-summary d-flex align-items-center gap-3 mb-3">
                            <span class="big">{{ $book->review_count ? number_format($book->rating, 1) : '–' }}</span>
                            <div>
                                <x-stars :rating="$book->rating" size="1rem" />
                                <div class="small text-muted">{{ $book->review_count }} {{ \Illuminate\Support\Str::plural('review', $book->review_count) }}</div>
                            </div>
                        </div>
                        @foreach ($ratingBreakdown as $star => $count)
                            <div class="rating-bar mb-1">
                                <span style="width:2.6rem">{{ $star }} <i class="bi bi-star-fill text-amber"></i></span>
                                <span class="bar"><span style="width: {{ $book->review_count ? round($count / $book->review_count * 100) : 0 }}%"></span></span>
                                <span class="text-muted" style="width:1.5rem">{{ $count }}</span>
                            </div>
                        @endforeach

                        <div class="mt-4">
                            @if ($currentCustomer)
                                <h3 class="h6">{{ $myReview ? 'Update your review' : 'Write a review' }}</h3>
                                <form action="{{ route('reviews.store', $book->id) }}" method="POST" data-validate novalidate>
                                    @csrf
                                    <fieldset class="mb-2">
                                        <legend class="form-label">Your rating</legend>
                                        <div class="star-input">
                                            @for ($s = 5; $s >= 1; $s--)
                                                <input type="radio" name="rating" id="rate{{ $s }}" value="{{ $s }}" @checked((int) old('rating', $myReview?->rating) === $s) required>
                                                <label for="rate{{ $s }}" title="{{ $s }} {{ \Illuminate\Support\Str::plural('star', $s) }}"><i class="bi bi-star-fill"></i></label>
                                            @endfor
                                        </div>
                                        @error('rating')<div class="text-rose small">{{ $message }}</div>@enderror
                                    </fieldset>
                                    <div class="mb-2">
                                        <label class="form-label" for="reviewTitle">Headline <span class="text-muted fw-normal">(optional)</span></label>
                                        <input id="reviewTitle" name="title" class="form-control" maxlength="120" value="{{ old('title', $myReview?->title) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="reviewComment">Your review</label>
                                        <textarea id="reviewComment" name="comment" rows="4" class="form-control @error('comment') is-invalid @enderror" minlength="10" maxlength="2000" required>{{ old('comment', $myReview?->comment) }}</textarea>
                                        <div class="invalid-feedback">@error('comment'){{ $message }}@else Please write at least 10 characters. @enderror</div>
                                    </div>
                                    <button class="btn btn-brand w-100" type="submit" data-loading-text="Posting…">{{ $myReview ? 'Update review' : 'Post review' }}</button>
                                </form>
                                @if ($myReview)
                                    <form action="{{ route('reviews.destroy', $book->id) }}" method="POST" class="mt-2 text-center" data-confirm="Your review will be removed from this book." data-confirm-title="Delete your review?" data-confirm-button="Delete" data-confirm-danger>
                                        @csrf @method('DELETE')
                                        <button class="btn btn-link btn-sm text-rose" type="submit">Delete my review</button>
                                    </form>
                                @endif
                            @else
                                <div class="condition-card text-center">
                                    <p class="small mb-2">Read this book? Share your thoughts with other readers.</p>
                                    <a href="{{ route('login') }}" class="btn btn-outline-brand btn-sm" data-open-auth="login" data-redirect="{{ route('book.show', $book->id) }}#reviews" data-reason="Sign in to write a review.">Sign in to review</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-8">
                        @forelse ($reviews as $review)
                            <article class="review">
                                <div class="d-flex gap-3">
                                    <span class="review-avatar">{{ mb_strtoupper(mb_substr($review->user->name ?? 'R', 0, 1)) }}</span>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap justify-content-between gap-2">
                                            <div>
                                                <strong>{{ $review->user->name ?? 'Reader' }}</strong>
                                                @if (in_array($review->users_id, $verifiedBuyers))
                                                    <span class="verified ms-2"><i class="bi bi-patch-check-fill"></i> Verified purchase</span>
                                                @endif
                                            </div>
                                            <span class="small text-muted">{{ $review->created_at->format('M j, Y') }}</span>
                                        </div>
                                        <x-stars :rating="$review->rating" />
                                        @if ($review->title)<h3 class="h6 mt-2 mb-1">{{ $review->title }}</h3>@endif
                                        <p class="mb-0 mt-1">{{ $review->comment }}</p>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="empty-state py-4">
                                <div class="icon"><i class="bi bi-chat-square-heart"></i></div>
                                <h3>No reviews yet</h3>
                                <p>Be the first to tell other readers what you think of this book.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Related --}}
    @if ($related->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Keep exploring</span>
                        <h2>You may also like</h2>
                    </div>
                    <a class="link-arrow" href="{{ route('catalog', ['category' => $book->category]) }}">More in {{ $book->category }} <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="book-grid cols-4">
                    @foreach ($related as $item)
                        <x-book-card :book="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Sticky buy bar on phones --}}
    @if ($book->in_stock)
        <div class="mobile-buy-bar" data-mobile-buy-bar>
            <div class="container d-flex align-items-center gap-3">
                <div class="flex-grow-1 min-w-0">
                    <div class="small text-truncate fw-semibold">{{ $book->title }}</div>
                    <span class="price">@money($book->price)</span>
                </div>
                <form action="{{ route('cart.store') }}" method="POST" data-cart-add data-cart-url="{{ route('cart.index') }}">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" class="btn btn-brand" data-loading-text="Adding…"><i class="bi bi-bag-plus me-1"></i>Add to cart</button>
                </form>
            </div>
        </div>
    @endif
@endsection
