@extends('account.layout')

@php
    $editing = $book->exists;
    $v = fn ($field, $default = null) => old($field, $book->{$field} ?? $default);
    $categories = \App\Models\Book::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
@endphp

@section('title', $editing ? 'Edit listing' : 'List a book')
@section('heading', $editing ? 'Edit listing' : 'List a book')
@section('crumb', $editing ? 'Edit listing' : 'List a book')

@section('account')
    @if ($errors->any())
        <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle me-1"></i>Please fix the highlighted fields below.</div>
    @endif

    <form method="POST" action="{{ $editing ? route('updateBook') : route('books.store') }}" enctype="multipart/form-data" data-validate novalidate>
        @csrf
        @if ($editing)<input type="hidden" name="book_id" value="{{ $book->id }}">@endif

        <div class="surface mb-4">
            <section class="checkout-section">
                <h2><span class="n">1</span>About the book</h2>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label" for="bk-title">Title</label>
                        <input id="bk-title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ $v('title') }}" required maxlength="255">
                        <div class="invalid-feedback">@error('title'){{ $message }}@else Enter the book title. @enderror</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="bk-isbn">ISBN</label>
                        <input id="bk-isbn" name="isbn" class="form-control @error('isbn') is-invalid @enderror" value="{{ $v('isbn') }}" required pattern="[0-9Xx\-\s]{10,20}" placeholder="978-…">
                        <div class="invalid-feedback">@error('isbn'){{ $message }}@else Enter a valid ISBN. @enderror</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="bk-author">Author(s)</label>
                        <input id="bk-author" name="author" class="form-control @error('author') is-invalid @enderror" value="{{ $v('author') }}" required maxlength="255">
                        <div class="invalid-feedback">@error('author'){{ $message }}@else Enter the author. @enderror</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="bk-publisher">Publisher</label>
                        <input id="bk-publisher" name="publisher" class="form-control @error('publisher') is-invalid @enderror" value="{{ $v('publisher') }}" required maxlength="255">
                        <div class="invalid-feedback">@error('publisher'){{ $message }}@else Enter the publisher. @enderror</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="bk-category">Category / genre</label>
                        <input id="bk-category" name="category" list="categoryList" class="form-control @error('category') is-invalid @enderror" value="{{ $v('category') }}" required maxlength="80">
                        <datalist id="categoryList">@foreach ($categories as $c)<option value="{{ $c }}">@endforeach</datalist>
                        <div class="invalid-feedback">@error('category'){{ $message }}@else Choose or type a category. @enderror</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="bk-year">Publication year</label>
                        <input id="bk-year" type="number" name="published_year" class="form-control @error('published_year') is-invalid @enderror" value="{{ $v('published_year') }}" min="1450" max="{{ date('Y') + 1 }}">
                        <div class="invalid-feedback">@error('published_year'){{ $message }}@else Enter a valid year. @enderror</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="bk-edition">Edition</label>
                        <input id="bk-edition" name="edition" class="form-control" value="{{ $v('edition') }}" maxlength="60" placeholder="e.g. 2nd Edition">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="bk-format">Format</label>
                        <select id="bk-format" name="format" class="form-select" required>
                            @foreach (\App\Models\Book::FORMATS as $format)
                                <option value="{{ $format }}" @selected($v('format', 'Paperback') === $format)>{{ $format }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="bk-pages">Pages</label>
                        <input id="bk-pages" type="number" name="pages" class="form-control @error('pages') is-invalid @enderror" value="{{ $v('pages') }}" min="1">
                        <div class="invalid-feedback">@error('pages'){{ $message }}@else Enter a valid page count. @enderror</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="bk-language">Language</label>
                        <input id="bk-language" name="language" class="form-control" value="{{ $v('language', 'English') }}" required maxlength="60">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="bk-description">Description / synopsis</label>
                        <textarea id="bk-description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required minlength="20">{{ $v('description') }}</textarea>
                        <div class="invalid-feedback">@error('description'){{ $message }}@else Write at least 20 characters. @enderror</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="bk-toc">Table of contents <span class="text-muted fw-normal">(optional, one chapter per line)</span></label>
                        <textarea id="bk-toc" name="table_of_contents" rows="4" class="form-control" maxlength="5000">{{ $v('table_of_contents') }}</textarea>
                    </div>
                </div>
            </section>

            <section class="checkout-section">
                <h2><span class="n">2</span>Condition &amp; photos</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="bk-type">Type</label>
                        <select id="bk-type" name="bookType" class="form-select" required onchange="document.getElementById('conditionFields').hidden = this.value !== 'SH'">
                            <option value="BN" @selected($v('bookType', 'BN') === 'BN')>Brand new</option>
                            <option value="SH" @selected($v('bookType') === 'SH')>Pre-loved (second hand)</option>
                        </select>
                    </div>
                    <div class="col-12" id="conditionFields" @if ($v('bookType', 'BN') !== 'SH') hidden @endif>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="bk-condition">Condition grade</label>
                                <select id="bk-condition" name="book_condition" class="form-select">
                                    @foreach (['Like New' => 'Like New: looks unread', 'Good' => 'Good: minor wear', 'Used' => 'Used: visible wear, fully readable'] as $value => $label)
                                        <option value="{{ $value }}" @selected($v('book_condition', 'Good') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="bk-notes">Condition notes</label>
                                <textarea id="bk-notes" name="condition_notes" rows="2" class="form-control" maxlength="1000" placeholder="Describe any highlighting, notes, creases or cover wear so buyers know what to expect.">{{ $v('condition_notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="bk-image">Cover image @if ($editing)<span class="text-muted fw-normal">(leave empty to keep current)</span>@endif</label>
                        <input id="bk-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror" @if (! $editing) required @endif>
                        <div class="invalid-feedback">@error('image'){{ $message }}@else Upload a cover image (JPG, PNG or WebP, max 4 MB). @enderror</div>
                        @if ($editing)
                            <img src="{{ $book->image_url }}" alt="Current cover" class="table-thumb mt-2" style="width:64px;height:88px">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="bk-gallery">Extra photos <span class="text-muted fw-normal">(optional, up to 6)</span></label>
                        <input id="bk-gallery" type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp" class="form-control @error('gallery.*') is-invalid @enderror">
                        <div class="invalid-feedback">@error('gallery.*'){{ $message }}@else Images only, max 4 MB each. @enderror</div>
                        <div class="form-text">Show the spine, pages and any wear, which is especially helpful for pre-loved books.</div>
                        @if ($editing && $book->gallery)
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($book->gallery as $file)
                                    <label class="text-center small">
                                        <img src="{{ asset('uploads/' . $file) }}" alt="" class="table-thumb d-block mb-1">
                                        <input type="checkbox" class="form-check-input" name="remove_gallery[]" value="{{ $file }}"> Remove
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <section class="checkout-section">
                <h2><span class="n">3</span>Price &amp; stock</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="bk-price">Selling price (₱)</label>
                        <input id="bk-price" type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ $v('price') }}" required min="1">
                        <div class="invalid-feedback">@error('price'){{ $message }}@else Enter the selling price. @enderror</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="bk-original">Original price (₱) <span class="text-muted fw-normal">(optional)</span></label>
                        <input id="bk-original" type="number" step="0.01" name="original_price" class="form-control @error('original_price') is-invalid @enderror" value="{{ $v('original_price') }}" min="1">
                        <div class="invalid-feedback">@error('original_price'){{ $message }}@else Must be higher than the selling price. @enderror</div>
                        <div class="form-text">Shown struck through to highlight a discount.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="bk-stock">Copies in stock</label>
                        <input id="bk-stock" type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ $v('stock', 1) }}" required min="0">
                        <div class="invalid-feedback">@error('stock'){{ $message }}@else Enter how many copies you have. @enderror</div>
                    </div>
                    @if ($currentCustomer->is_admin)
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_featured" value="1" id="bk-featured" @checked($v('is_featured'))>
                                <label class="form-check-label" for="bk-featured">Feature this book on the homepage</label>
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-brand btn-lg" data-loading-text="Saving…">{{ $editing ? 'Save changes' : 'Publish listing' }}</button>
            <a href="{{ route('homepage/myBooks') }}" class="btn btn-outline-brand btn-lg">Cancel</a>
        </div>
    </form>
@endsection
