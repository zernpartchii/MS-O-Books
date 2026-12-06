@extends('layouts.store')

@section('title', 'Publishers')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Publishers</li>
                </ol>
            </nav>
            <h1>Shop by publisher</h1>
            <p class="text-muted mb-0 mt-1">Books from {{ $publishers->count() }} trusted publishers.</p>
        </div>
    </section>

    <div class="container py-5">
        @if ($publishers->isEmpty())
            <div class="surface empty-state">
                <div class="icon"><i class="bi bi-building"></i></div>
                <h3>No publishers yet</h3>
                <p>Publishers appear here as books are added to the store.</p>
            </div>
        @else
            <div class="row g-3">
                @foreach ($publishers as $publisher)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <a href="{{ route('catalog', ['publisher' => $publisher->publisher]) }}" class="category-tile">
                            <span class="icon"><i class="bi bi-building"></i></span>
                            <span>
                                <strong>{{ $publisher->publisher }}</strong>
                                <span>{{ $publisher->books_count }} {{ \Illuminate\Support\Str::plural('book', $publisher->books_count) }} · from @money($publisher->from_price)</span>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
