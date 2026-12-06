@extends('layouts.store')

@php
    $heading = match (true) {
        (bool) $filters['q'] => 'Results for “' . $filters['q'] . '”',
        (bool) $filters['category'] => $filters['category'],
        (bool) $filters['author'] => 'Books by ' . $filters['author'],
        (bool) $filters['publisher'] => $filters['publisher'],
        $filters['condition'] === 'brand-new' => 'Brand new books',
        (bool) $filters['condition'] => \App\Models\Book::CONDITIONS[$filters['condition']] . ' books',
        (bool) $filters['type'] => 'Pre-loved books',
        $filters['on_sale'] => 'Special offers',
        default => 'All books',
    };
    $filterCount = count($activeFilters) - ($filters['q'] ? 1 : 0);
@endphp

@section('title', $heading)

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item {{ $heading === 'All books' ? 'active' : '' }}">
                        @if ($heading === 'All books') Books @else <a href="{{ route('catalog') }}">Books</a> @endif
                    </li>
                    @if ($heading !== 'All books')
                        <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($heading, 40) }}</li>
                    @endif
                </ol>
            </nav>
            <h1>{{ $heading }}</h1>
            <p class="text-muted mb-0 mt-1">
                {{ $books->total() }} {{ \Illuminate\Support\Str::plural('book', $books->total()) }}
                @if ($filters['on_sale']) at reduced prices @elseif ($filters['type'] || in_array($filters['condition'], ['like-new', 'good', 'used'])) graded and ready to ship @else to explore @endif
            </p>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-4 g-xl-5">
            {{-- Filters --}}
            <aside class="col-lg-3">
                <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="filtersPanel" aria-labelledby="filtersLabel">
                    <div class="offcanvas-header border-bottom">
                        <h2 class="h5 mb-0" id="filtersLabel">Filter books</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filtersPanel" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body d-block">
                        <form id="filterForm" action="{{ route('catalog') }}" method="GET" class="filters" data-autosubmit>
                            @if ($filters['q'])
                                <input type="hidden" name="q" value="{{ $filters['q'] }}">
                            @endif
                            @if ($filters['type'])
                                <input type="hidden" name="type" value="SH">
                            @endif

                            <div class="filter-group">
                                <div class="filter-title">Category</div>
                                <ul class="filter-list">
                                    <li>
                                        <label class="filter-option {{ ! $filters['category'] ? 'active' : '' }}">
                                            <input type="radio" name="category" value="" {{ ! $filters['category'] ? 'checked' : '' }}> All categories
                                        </label>
                                    </li>
                                    @foreach ($options['categories'] as $cat)
                                        <li>
                                            <label class="filter-option {{ $filters['category'] === $cat->category ? 'active' : '' }}">
                                                <input type="radio" name="category" value="{{ $cat->category }}" {{ $filters['category'] === $cat->category ? 'checked' : '' }}>
                                                <span>{{ $cat->category }}</span><span class="count">{{ $cat->books_count }}</span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="filter-group">
                                <div class="filter-title">Condition</div>
                                <ul class="filter-list">
                                    <li>
                                        <label class="filter-option {{ ! $filters['condition'] && ! $filters['type'] ? 'active' : '' }}">
                                            <input type="radio" name="condition" value="" {{ ! $filters['condition'] ? 'checked' : '' }}> Any condition
                                        </label>
                                    </li>
                                    @foreach (\App\Models\Book::CONDITIONS as $slug => $label)
                                        <li>
                                            <label class="filter-option {{ $filters['condition'] === $slug ? 'active' : '' }}">
                                                <input type="radio" name="condition" value="{{ $slug }}" {{ $filters['condition'] === $slug ? 'checked' : '' }}>
                                                <span>{{ $label }}</span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="filter-group">
                                <div class="filter-title">Price (₱)</div>
                                <div class="d-flex align-items-center gap-2">
                                    <label class="visually-hidden" for="minPrice">Minimum price</label>
                                    <input id="minPrice" type="number" class="form-control form-control-sm" name="min_price" min="0" step="50" placeholder="Min" value="{{ $filters['min_price'] !== null ? (int) $filters['min_price'] : '' }}" data-no-autosubmit>
                                    <span class="text-muted">–</span>
                                    <label class="visually-hidden" for="maxPrice">Maximum price</label>
                                    <input id="maxPrice" type="number" class="form-control form-control-sm" name="max_price" min="0" step="50" placeholder="{{ $options['priceMax'] }}" value="{{ $filters['max_price'] !== null ? (int) $filters['max_price'] : '' }}" data-no-autosubmit>
                                </div>
                                <button type="submit" class="btn btn-outline-brand btn-sm w-100 mt-2">Apply price</button>
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    @foreach ([[0, 800], [800, 1200], [1200, null]] as [$lo, $hi])
                                        <a class="chip py-1 px-2" href="{{ route('catalog', array_filter(array_merge(request()->except('page'), ['min_price' => $lo ?: null, 'max_price' => $hi]), fn ($v) => $v !== null && $v !== '')) }}">
                                            {{ $hi ? ($lo ? '₱' . number_format($lo) . '–' . number_format($hi) : 'Under ₱' . number_format($hi)) : '₱' . number_format($lo) . '+' }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="filter-group">
                                <label class="filter-title d-block" for="authorFilter">Author</label>
                                <select id="authorFilter" name="author" class="form-select form-select-sm">
                                    <option value="">All authors</option>
                                    @foreach ($options['authors'] as $author)
                                        <option value="{{ $author }}" @selected($filters['author'] === $author)>{{ $author }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="filter-group">
                                <label class="filter-title d-block" for="publisherFilter">Publisher</label>
                                <select id="publisherFilter" name="publisher" class="form-select form-select-sm">
                                    <option value="">All publishers</option>
                                    @foreach ($options['publishers'] as $publisher)
                                        <option value="{{ $publisher }}" @selected($filters['publisher'] === $publisher)>{{ $publisher }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="filter-group">
                                <label class="filter-title d-block" for="yearFilter">Publication year</label>
                                <select id="yearFilter" name="year" class="form-select form-select-sm">
                                    <option value="">Any year</option>
                                    @foreach ($options['years'] as $year)
                                        <option value="{{ $year }}" @selected($filters['year'] === $year)>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="filter-group">
                                <div class="filter-title">Customer rating</div>
                                <ul class="filter-list">
                                    <li>
                                        <label class="filter-option {{ ! $filters['rating'] ? 'active' : '' }}">
                                            <input type="radio" name="rating" value="" {{ ! $filters['rating'] ? 'checked' : '' }}> Any rating
                                        </label>
                                    </li>
                                    @foreach ([4, 3, 2, 1] as $stars)
                                        <li>
                                            <label class="filter-option {{ $filters['rating'] === $stars ? 'active' : '' }}">
                                                <input type="radio" name="rating" value="{{ $stars }}" {{ $filters['rating'] === $stars ? 'checked' : '' }}>
                                                <span><x-stars :rating="$stars" /> <span class="small">&amp; up</span></span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="filter-group">
                                <div class="filter-title">Availability</div>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="inStock" name="in_stock" value="1" @checked($filters['in_stock'])>
                                    <label class="form-check-label" for="inStock">In stock only</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="onSale" name="on_sale" value="1" @checked($filters['on_sale'])>
                                    <label class="form-check-label" for="onSale">On sale</label>
                                </div>
                            </div>

                            <noscript><button type="submit" class="btn btn-brand w-100 mt-3">Apply filters</button></noscript>
                            @if ($filterCount > 0)
                                <a href="{{ route('catalog', array_filter(['q' => $filters['q']])) }}" class="btn btn-ghost btn-sm w-100 mt-3"><i class="bi bi-x-circle me-1"></i>Clear all filters</a>
                            @endif
                        </form>
                    </div>
                </div>
            </aside>

            {{-- Results --}}
            <div class="col-lg-9" data-results>
                <div class="catalog-toolbar">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-outline-brand btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filtersPanel" aria-controls="filtersPanel">
                            <i class="bi bi-sliders me-1"></i>Filters @if ($filterCount > 0)<span class="badge rounded-pill text-bg-dark ms-1">{{ $filterCount }}</span>@endif
                        </button>
                        <span class="text-muted small d-none d-sm-inline">
                            @if ($books->total())
                                Showing {{ $books->firstItem() }}–{{ $books->lastItem() }} of {{ $books->total() }}
                            @endif
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <label for="sortSelect" class="small text-muted text-nowrap">Sort by</label>
                        <select id="sortSelect" name="sort" form="filterForm" class="form-select form-select-sm" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
                            @foreach (\App\Models\Book::SORTS as $value => $label)
                                <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if ($activeFilters)
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach ($activeFilters as $chip)
                            <a class="chip" href="{{ $chip['url'] }}" aria-label="Remove filter {{ $chip['label'] }}">{{ $chip['label'] }} <i class="bi bi-x"></i></a>
                        @endforeach
                    </div>
                @endif

                @if ($books->isEmpty())
                    <div class="surface empty-state">
                        <div class="icon"><i class="bi bi-search"></i></div>
                        <h3>No books match your search</h3>
                        <p>Try a different keyword, check the spelling, or remove some filters to see more titles.</p>
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="{{ route('catalog') }}" class="btn btn-brand">Clear search &amp; filters</a>
                            <a href="{{ route('catalog', ['sort' => 'popular']) }}" class="btn btn-outline-brand">See popular books</a>
                        </div>
                    </div>
                @else
                    <div class="book-grid">
                        @foreach ($books as $book)
                            <x-book-card :book="$book" />
                        @endforeach
                    </div>

                    @if ($books->hasPages())
                        <div class="d-flex justify-content-center mt-5">
                            {{ $books->onEachSide(1)->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
