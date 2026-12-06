@extends('account.layout')

@section('title', $showingAll ? 'All listings' : 'My listings')
@section('heading', $showingAll ? 'All listings' : 'My listings')
@section('crumb', 'Listings')

@section('heading-actions')
    <a href="{{ route('homepage/addbook') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i>List a book</a>
@endsection

@section('account')
    @if ($books->isEmpty())
        <div class="surface empty-state">
            <div class="icon"><i class="bi bi-journal-plus"></i></div>
            <h3>You haven't listed any books</h3>
            <p>Sell brand-new or pre-loved books to readers across the Philippines. It takes about two minutes.</p>
            <a href="{{ route('homepage/addbook') }}" class="btn btn-brand">List your first book</a>
        </div>
    @else
        <div class="surface">
            <div class="table-responsive">
                <table class="table table-store table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Book</th>
                            <th>Condition</th>
                            <th class="text-end">Price</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center">Sold</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $book->image_url }}" alt="" class="table-thumb">
                                        <div class="min-w-0" style="max-width: 280px">
                                            <a href="{{ route('book.show', $book->id) }}" class="fw-semibold text-reset d-block text-truncate">{{ $book->title }}</a>
                                            <span class="small text-muted">{{ $book->author }} · ISBN {{ $book->isbn }}</span>
                                            @if ($book->is_featured)<span class="badge-soft badge-featured ms-1">Featured</span>@endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-soft badge-condition cond-{{ $book->condition_slug }}">{{ $book->condition_label }}</span></td>
                                <td class="text-end text-nowrap">
                                    <span class="fw-semibold">@money($book->price)</span>
                                    @if ($book->is_discounted)<br><span class="price-old ms-0">@money($book->original_price)</span>@endif
                                </td>
                                <td class="text-center"><span class="stock stock-{{ $book->stock_level }}">{{ $book->stock }}</span></td>
                                <td class="text-center">{{ (int) $book->sales_count }}</td>
                                <td class="text-end pe-4 text-nowrap">
                                    <a href="{{ route('editbook', $book->id) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
                                    <form action="{{ route('deleteMybook', $book->id) }}" method="POST" class="d-inline"
                                        data-confirm="“{{ $book->title }}” will be removed from the store. Existing orders are not affected." data-confirm-title="Delete this listing?" data-confirm-button="Delete" data-confirm-danger>
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose" aria-label="Delete {{ $book->title }}"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @if ($books->hasPages())
            <div class="d-flex justify-content-center mt-4">{{ $books->links() }}</div>
        @endif
    @endif
@endsection
