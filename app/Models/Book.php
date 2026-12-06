<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    public const TYPE_BRAND_NEW = 'BN';
    public const TYPE_SECOND_HAND = 'SH';

    /** URL slug => label. "brand-new" maps to bookType BN, the rest to SH + book_condition. */
    public const CONDITIONS = [
        'brand-new' => 'Brand New',
        'like-new' => 'Like New',
        'good' => 'Good',
        'used' => 'Used',
    ];

    public const FORMATS = ['Paperback', 'Hardcover', 'E-book', 'Spiral-bound'];

    public const SORTS = [
        'popular' => 'Most popular',
        'newest' => 'Newest arrivals',
        'rating' => 'Highest rated',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
        'title' => 'Title: A to Z',
    ];

    protected $table = 'books';

    protected $fillable = [
        'isbn', 'title', 'author', 'category', 'image', 'description', 'bookType',
        'book_condition', 'condition_notes', 'price', 'original_price', 'stock',
        'publisher', 'pages', 'language', 'format', 'edition', 'published_year',
        'table_of_contents', 'gallery', 'is_featured', 'users_id',
    ];

    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'stock' => 'integer',
        'pages' => 'integer',
        'published_year' => 'integer',
        'is_featured' => 'boolean',
        'gallery' => 'array',
    ];

    /* ------------------------------------------------------------------ */
    /* Relations                                                          */
    /* ------------------------------------------------------------------ */

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'book_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'book_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    /* ------------------------------------------------------------------ */
    /* Scopes                                                             */
    /* ------------------------------------------------------------------ */

    /** Adds rating average, review count and units sold, used by cards and sorting. */
    public function scopeWithStoreStats(Builder $query): Builder
    {
        return $query
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withSum('orderItems as sales_count', 'qty');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';
        $isbn = preg_replace('/[^0-9Xx]/', '', $term);

        return $query->where(function (Builder $q) use ($like, $isbn) {
            $q->where('title', 'like', $like)
                ->orWhere('author', 'like', $like)
                ->orWhere('publisher', 'like', $like)
                ->orWhere('category', 'like', $like)
                ->orWhere('isbn', 'like', $like)
                ->orWhere('description', 'like', $like);

            // Match ISBNs typed with or without hyphens.
            if (strlen($isbn) >= 4) {
                $q->orWhereRaw("REPLACE(isbn, '-', '') LIKE ?", ['%' . $isbn . '%']);
            }
        });
    }

    public function scopeCondition(Builder $query, ?string $slug): Builder
    {
        return match ($slug) {
            'brand-new' => $query->where('bookType', self::TYPE_BRAND_NEW),
            'like-new', 'good' => $query->where('bookType', self::TYPE_SECOND_HAND)
                ->where('book_condition', self::CONDITIONS[$slug]),
            // Second-hand books without an explicit grade count as "Used".
            'used' => $query->where('bookType', self::TYPE_SECOND_HAND)
                ->where(fn (Builder $q) => $q->whereNull('book_condition')->orWhere('book_condition', 'Used')),
            default => $query,
        };
    }

    public function scopeApplySort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'newest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count')->orderByDesc('id'),
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderBy('id'),
            'title' => $query->orderBy('title'),
            // Popular: units sold, then rating, then featured, then newest.
            default => $query->orderByDesc('sales_count')->orderByDesc('reviews_avg_rating')
                ->orderByDesc('is_featured')->orderByDesc('id'),
        };
    }

    /* ------------------------------------------------------------------ */
    /* Presentation helpers                                               */
    /* ------------------------------------------------------------------ */

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('uploads/' . $this->image) : asset('assets/images/book-placeholder.svg');
    }

    /** @return string[] URLs of the cover plus any extra photos. */
    public function getImageUrlsAttribute(): array
    {
        $extra = array_map(fn ($file) => asset('uploads/' . $file), $this->gallery ?? []);

        return array_values(array_unique(array_merge([$this->image_url], $extra)));
    }

    public function getIsBrandNewAttribute(): bool
    {
        return $this->bookType === self::TYPE_BRAND_NEW;
    }

    public function getConditionLabelAttribute(): string
    {
        if ($this->is_brand_new) {
            return 'Brand New';
        }

        return in_array($this->book_condition, ['Like New', 'Good', 'Used'], true) ? $this->book_condition : 'Used';
    }

    public function getConditionSlugAttribute(): string
    {
        return array_search($this->condition_label, self::CONDITIONS, true) ?: 'used';
    }

    public function getConditionDescriptionAttribute(): string
    {
        if ($this->condition_notes) {
            return $this->condition_notes;
        }

        return match ($this->condition_label) {
            'Brand New' => 'A new, unread copy straight from the publisher.',
            'Like New' => 'Pre-owned but looks unread: no markings, creases, or wear.',
            'Good' => 'Gently read with minor signs of wear. Text is clean and complete.',
            default => 'Pre-owned with visible wear such as notes or creases. Fully readable.',
        };
    }

    public function getIsDiscountedAttribute(): bool
    {
        return $this->original_price !== null && $this->original_price > $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        return $this->is_discounted ? (int) round((1 - $this->price / $this->original_price) * 100) : 0;
    }

    public function getInStockAttribute(): bool
    {
        return $this->stock > 0;
    }

    public function getStockLabelAttribute(): string
    {
        return match (true) {
            $this->stock <= 0 => 'Out of stock',
            $this->stock === 1 => 'Only 1 left',
            $this->stock <= 3 => "Only {$this->stock} left",
            default => 'In stock',
        };
    }

    public function getStockLevelAttribute(): string
    {
        return match (true) {
            $this->stock <= 0 => 'out',
            $this->stock <= 3 => 'low',
            default => 'in',
        };
    }

    public function getRatingAttribute(): float
    {
        $avg = $this->reviews_avg_rating ?? ($this->relationLoaded('reviews') ? $this->reviews->avg('rating') : null);

        return round((float) $avg, 1);
    }

    public function getReviewCountAttribute(): int
    {
        return (int) ($this->reviews_count ?? ($this->relationLoaded('reviews') ? $this->reviews->count() : 0));
    }

    /** Largest quantity a customer may put in the cart. */
    public function getMaxOrderQtyAttribute(): int
    {
        return max(0, min($this->stock, (int) config('store.max_qty_per_item', 20)));
    }

    /** @return string[] */
    public function getTableOfContentsListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->table_of_contents))));
    }
}
