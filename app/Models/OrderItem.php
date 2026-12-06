<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id', 'book_id', 'title', 'author', 'image', 'condition', 'unit_price', 'original_price', 'qty',
    ];

    protected $casts = [
        'unit_price' => 'float',
        'original_price' => 'float',
        'qty' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function getLineTotalAttribute(): float
    {
        return $this->unit_price * $this->qty;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('uploads/' . $this->image) : asset('assets/images/book-placeholder.svg');
    }
}
