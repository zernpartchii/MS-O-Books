@props(['book'])

<article class="book-card" {{ $attributes }}>
    <div class="book-cover">
        <img src="{{ $book->image_url }}" alt="Cover of {{ $book->title }}" loading="lazy" width="180" height="270">
        <div class="book-badges">
            <span>
                @if ($book->is_discounted)
                    <span class="badge-soft badge-sale">-{{ $book->discount_percent }}%</span>
                @endif
            </span>
            <span class="badge-soft badge-condition cond-{{ $book->condition_slug }}">
                @if ($book->is_brand_new)<i class="bi bi-patch-check-fill"></i>@endif{{ $book->condition_label }}
            </span>
        </div>
    </div>

    <div class="book-body">
        @if ($book->category)
            <span class="book-category">{{ $book->category }}</span>
        @endif
        <h3 class="book-title"><a href="{{ route('book.show', $book->id) }}">{{ $book->title }}</a></h3>
        <div class="book-author">by {{ $book->author }}</div>

        <div class="book-meta">
            <x-stars :rating="$book->rating" :count="$book->review_count" />
        </div>

        <div class="book-price-row">
            <span class="price">@money($book->price)</span>
            @if ($book->is_discounted)
                <span class="price-old">@money($book->original_price)</span>
            @endif
        </div>
        <span class="stock stock-{{ $book->stock_level }}">{{ $book->stock_label }}</span>

        <div class="book-actions">
            @if ($book->in_stock)
                <form action="{{ route('cart.store') }}" method="POST" data-cart-add data-cart-url="{{ route('cart.index') }}" class="d-flex flex-grow-1">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" class="btn btn-brand w-100" data-loading-text="Adding…" aria-label="Add {{ $book->title }} to cart">
                        <i class="bi bi-bag-plus me-1"></i>Add<span class="d-none d-xl-inline">&nbsp;to cart</span>
                    </button>
                </form>
            @else
                <button type="button" class="btn btn-outline-brand flex-grow-1" disabled>Sold out</button>
            @endif
            <a href="{{ route('book.show', $book->id) }}" class="btn btn-outline-brand btn-details" aria-label="View details of {{ $book->title }}">
                <span class="d-sm-none">View details</span><span class="d-none d-sm-inline">Details</span>
            </a>
        </div>
    </div>
</article>
