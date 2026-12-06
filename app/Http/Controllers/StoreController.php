<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\OrderItem;
use App\Models\Review;
use App\Services\CartService;
use App\Support\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Public storefront: everything here is open to guests.
 */
class StoreController extends Controller
{
    public function home()
    {
        $base = fn () => Book::query()->withStoreStats();

        // Staff picks first, topped up with the best-selling titles to fill a row of four.
        $featured = $base()->where('is_featured', true)->latest('id')->take(4)->get();
        if ($featured->count() < 4) {
            $featured = $featured->concat(
                $base()->whereNotIn('id', $featured->pluck('id'))->where('stock', '>', 0)
                    ->applySort('popular')->take(4 - $featured->count())->get()
            );
        }

        $offers = $base()->whereColumn('original_price', '>', 'price')->where('stock', '>', 0)
            ->orderByRaw('(original_price - price) / original_price DESC')->take(4)->get();

        return view('store.home', [
            'hero' => $featured->first(),
            'featured' => $featured,
            'bestSellers' => $base()->applySort('popular')->take(8)->get(),
            'newArrivals' => $base()->applySort('newest')->take(8)->get(),
            'offers' => $offers,
            'recommended' => $this->recommendedBooks(),
            'authors' => $this->popularAuthors(),
            'categories' => $this->categoryCounts(),
            'bookCount' => Book::count(),
        ]);
    }

    public function catalog(Request $request)
    {
        $filters = $this->catalogFilters($request);

        $books = Book::query()
            ->withStoreStats()
            ->search($filters['q'])
            ->when($filters['category'], fn (Builder $q, $v) => $q->where('category', $v))
            ->when($filters['author'], fn (Builder $q, $v) => $q->where('author', $v))
            ->when($filters['publisher'], fn (Builder $q, $v) => $q->where('publisher', $v))
            ->when($filters['year'], fn (Builder $q, $v) => $q->where('published_year', $v))
            ->when($filters['condition'], fn (Builder $q, $v) => $q->condition($v))
            ->when($filters['type'], fn (Builder $q) => $q->where('bookType', Book::TYPE_SECOND_HAND))
            ->when($filters['min_price'] !== null, fn (Builder $q) => $q->where('price', '>=', $filters['min_price']))
            ->when($filters['max_price'] !== null, fn (Builder $q) => $q->where('price', '<=', $filters['max_price']))
            ->when($filters['rating'], fn (Builder $q, $v) => $q->whereRaw(
                '(SELECT AVG(rating) FROM reviews WHERE reviews.book_id = books.id) >= ?', [$v]
            ))
            ->when($filters['in_stock'], fn (Builder $q) => $q->where('stock', '>', 0))
            ->when($filters['on_sale'], fn (Builder $q) => $q->whereColumn('original_price', '>', 'price'))
            ->applySort($filters['sort'])
            ->paginate(config('store.per_page'))
            ->withQueryString();

        return view('store.catalog', [
            'books' => $books,
            'filters' => $filters,
            'activeFilters' => $this->activeFilterChips($filters),
            'options' => [
                'categories' => $this->categoryCounts(),
                'authors' => Book::query()->distinct()->orderBy('author')->pluck('author'),
                'publishers' => Book::query()->distinct()->orderBy('publisher')->pluck('publisher'),
                'years' => Book::query()->whereNotNull('published_year')->distinct()->orderByDesc('published_year')->pluck('published_year'),
                'priceMax' => (int) ceil((float) Book::max('price')),
            ],
        ]);
    }

    public function show(int $id, CartService $cart)
    {
        $book = Book::query()->withStoreStats()->findOrFail($id);

        $reviews = Review::with('user:id,name')->where('book_id', $book->id)->latest()->get();
        $verifiedBuyers = OrderItem::where('book_id', $book->id)
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->pluck('orders.users_id')->unique()->all();

        $related = Book::query()->withStoreStats()
            ->where('id', '!=', $book->id)
            ->where(fn (Builder $q) => $q->where('category', $book->category)->orWhere('author', $book->author)->orWhere('publisher', $book->publisher))
            ->applySort('popular')->take(4)->get();

        $customer = Customer::user();

        return view('store.book', [
            'book' => $book,
            'reviews' => $reviews,
            'verifiedBuyers' => $verifiedBuyers,
            'ratingBreakdown' => collect(range(5, 1))->mapWithKeys(fn ($star) => [$star => $reviews->where('rating', $star)->count()]),
            'related' => $related,
            'inCart' => $cart->qtyFor($book->id),
            'myReview' => $customer ? $reviews->firstWhere('users_id', $customer->id) : null,
        ]);
    }

    public function publishers()
    {
        $publishers = Book::query()
            ->select('publisher', DB::raw('COUNT(*) as books_count'), DB::raw('MIN(price) as from_price'))
            ->groupBy('publisher')->orderBy('publisher')->get();

        return view('store.publishers', compact('publishers'));
    }

    public function about()
    {
        return view('store.about', [
            'bookCount' => Book::count(),
            'publisherCount' => Book::distinct('publisher')->count('publisher'),
            'authorCount' => Book::distinct('author')->count('author'),
        ]);
    }

    public function contact()
    {
        return view('store.contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Thanks for reaching out! We will reply within one business day.');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:190']]);

        $subscriber = NewsletterSubscriber::firstOrCreate(['email' => strtolower($data['email'])]);
        $message = $subscriber->wasRecentlyCreated
            ? 'You are subscribed! Watch your inbox for new arrivals and offers.'
            : 'You are already on our list. Thanks for being a reader!';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }

    /** The old POST search forms now land on the catalogue. */
    public function legacySearch(Request $request)
    {
        return redirect()->route('catalog', array_filter(['q' => $request->input('search')]));
    }

    /* ------------------------------------------------------------------ */

    private function catalogFilters(Request $request): array
    {
        $number = fn ($key) => is_numeric($request->query($key)) ? max(0, (float) $request->query($key)) : null;
        $string = fn ($key) => ($v = trim((string) $request->query($key))) !== '' ? mb_substr($v, 0, 190) : null;

        // Legacy links: /books?type=BN or ?type=SH
        $condition = $string('condition');
        if (! $condition && $request->query('type') === 'BN') {
            $condition = 'brand-new';
        }

        $sort = $string('sort');

        return [
            'q' => $string('q'),
            'category' => $string('category'),
            'author' => $string('author'),
            'publisher' => $string('publisher'),
            'year' => is_numeric($request->query('year')) ? (int) $request->query('year') : null,
            'condition' => array_key_exists((string) $condition, Book::CONDITIONS) ? $condition : null,
            'type' => ! $condition && $request->query('type') === 'SH' ? 'SH' : null,
            'min_price' => $number('min_price'),
            'max_price' => $number('max_price'),
            'rating' => in_array((int) $request->query('rating'), [1, 2, 3, 4], true) ? (int) $request->query('rating') : null,
            'in_stock' => $request->boolean('in_stock'),
            'on_sale' => $request->boolean('on_sale'),
            'sort' => array_key_exists((string) $sort, Book::SORTS) ? $sort : 'popular',
        ];
    }

    private function activeFilterChips(array $filters): array
    {
        $chips = [];
        $labels = [
            'q' => fn ($v) => "“{$v}”",
            'category' => fn ($v) => $v,
            'author' => fn ($v) => "By {$v}",
            'publisher' => fn ($v) => $v,
            'year' => fn ($v) => "Published {$v}",
            'condition' => fn ($v) => Book::CONDITIONS[$v],
            'type' => fn () => 'All pre-loved',
            'min_price' => fn ($v) => 'From ₱' . number_format($v),
            'max_price' => fn ($v) => 'Up to ₱' . number_format($v),
            'rating' => fn ($v) => "{$v}★ & up",
            'in_stock' => fn () => 'In stock',
            'on_sale' => fn () => 'On sale',
        ];

        foreach ($labels as $key => $label) {
            if ($filters[$key] !== null && $filters[$key] !== false) {
                $chips[] = [
                    'label' => $label($filters[$key]),
                    'url' => route('catalog', array_filter(
                        array_merge(request()->except('page'), [$key => null], $key === 'condition' ? ['type' => null] : []),
                        fn ($v) => $v !== null && $v !== ''
                    )),
                ];
            }
        }

        return $chips;
    }

    private function categoryCounts()
    {
        return Book::query()
            ->select('category', DB::raw('COUNT(*) as books_count'))
            ->whereNotNull('category')
            ->groupBy('category')->orderByDesc('books_count')->orderBy('category')->get();
    }

    private function popularAuthors()
    {
        return Book::query()
            ->select('author', DB::raw('COUNT(*) as books_count'), DB::raw('MAX(image) as image'), DB::raw('MIN(category) as category'))
            ->groupBy('author')
            ->orderByDesc('books_count')->orderBy('author')
            ->take(6)->get();
    }

    /** Books in the categories a customer has bought from; otherwise the best-rated titles. */
    private function recommendedBooks()
    {
        $query = Book::query()->withStoreStats()->where('stock', '>', 0);
        $customer = Customer::user();

        if ($customer) {
            $bought = OrderItem::whereHas('order', fn ($q) => $q->where('users_id', $customer->id))->pluck('book_id')->filter();
            $categories = Book::whereIn('id', $bought)->pluck('category')->filter()->unique();

            if ($categories->isNotEmpty()) {
                $picks = (clone $query)->whereIn('category', $categories)->whereNotIn('id', $bought)
                    ->applySort('rating')->take(4)->get();
                if ($picks->count() >= 2) {
                    return $picks;
                }
            }
        }

        return $query->applySort('rating')->orderByDesc('is_featured')->inRandomOrder()->take(4)->get();
    }
}
