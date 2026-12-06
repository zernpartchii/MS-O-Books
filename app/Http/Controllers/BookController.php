<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Support\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * "Sell a book": customers list their own books (brand new or pre-loved) and
 * admins can manage every listing. Every route here sits behind isLoggedIn.
 */
class BookController extends Controller
{
    public function myBooks(Request $request)
    {
        $books = Book::query()
            ->withStoreStats()
            ->when(! Customer::isAdmin() || ! $request->boolean('all'), fn ($q) => $q->where('users_id', Customer::id()))
            ->latest('id')
            ->paginate(10)->withQueryString();

        return view('account.listings', ['books' => $books, 'showingAll' => Customer::isAdmin() && $request->boolean('all')]);
    }

    public function addbook()
    {
        return view('account.listing-form', ['book' => new Book(['bookType' => 'BN', 'stock' => 1, 'language' => 'English', 'format' => 'Paperback'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);

        $book = new Book($data);
        $book->users_id = Customer::id();
        $book->image = $this->upload($request->file('image'));
        $book->gallery = $this->uploadGallery($request) ?: null;
        $book->save();

        return redirect()->route('homepage/myBooks')->with('success', "“{$book->title}” is now listed in the store.");
    }

    public function editbook($id)
    {
        return view('account.listing-form', ['book' => $this->ownedBook($id)]);
    }

    public function updateBook(Request $request)
    {
        $book = $this->ownedBook($request->input('book_id'));
        $data = $this->validated($request, false);

        $book->fill($data);
        if ($request->hasFile('image')) {
            $book->image = $this->upload($request->file('image'));
        }

        $gallery = collect($book->gallery ?? [])->reject(fn ($file) => in_array($file, (array) $request->input('remove_gallery', []), true));
        $book->gallery = $gallery->merge($this->uploadGallery($request))->values()->all() ?: null;
        $book->save();

        return redirect()->route('homepage/myBooks')->with('success', 'Listing updated.');
    }

    public function deleteMybook($id)
    {
        $book = $this->ownedBook($id);
        $book->delete();

        return redirect()->route('homepage/myBooks')->with('success', "“{$book->title}” was removed from the store.");
    }

    /* ------------------------------------------------------------------ */

    /** Sellers may only touch their own listings; admins may touch any. */
    private function ownedBook($id): Book
    {
        $book = Book::findOrFail($id);

        if (! Customer::isAdmin() && (int) $book->users_id !== Customer::id()) {
            abort(403, 'You can only manage your own listings.');
        }

        return $book;
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'isbn' => ['required', 'string', 'max:20', 'regex:/^[0-9Xx\-\s]{10,20}$/'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'publisher' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery' => ['nullable', 'array', 'max:6'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'bookType' => ['required', Rule::in([Book::TYPE_BRAND_NEW, Book::TYPE_SECOND_HAND])],
            'book_condition' => ['nullable', Rule::in(['Like New', 'Good', 'Used'])],
            'condition_notes' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:1', 'max:999999'],
            'original_price' => ['nullable', 'numeric', 'gt:price', 'max:999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'pages' => ['nullable', 'integer', 'min:1', 'max:20000'],
            'language' => ['required', 'string', 'max:60'],
            'format' => ['required', Rule::in(Book::FORMATS)],
            'edition' => ['nullable', 'string', 'max:60'],
            'published_year' => ['nullable', 'integer', 'min:1450', 'max:' . (date('Y') + 1)],
            'table_of_contents' => ['nullable', 'string', 'max:5000'],
            'is_featured' => ['nullable', 'boolean'],
        ], [
            'isbn.regex' => 'Enter a valid ISBN (10 or 13 digits, hyphens allowed).',
            'original_price.gt' => 'The original price must be higher than the selling price.',
        ]);

        unset($data['image'], $data['gallery']);

        // Brand-new books have no wear grade.
        if ($data['bookType'] === Book::TYPE_BRAND_NEW) {
            $data['book_condition'] = null;
        } else {
            $data['book_condition'] ??= 'Used';
        }

        // Only admins can feature books on the homepage.
        if (Customer::isAdmin()) {
            $data['is_featured'] = $request->boolean('is_featured');
        } else {
            unset($data['is_featured']);
        }

        return $data;
    }

    private function upload(UploadedFile $file): string
    {
        $name = time() . '.' . Str::random(6) . '.' . strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $file->move(public_path('uploads'), $name);

        return $name;
    }

    /** @return string[] */
    private function uploadGallery(Request $request): array
    {
        return array_map(fn (UploadedFile $file) => $this->upload($file), $request->file('gallery', []));
    }
}
