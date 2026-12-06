<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    /** The fulfilment steps shown on the tracking timeline. */
    public const TRACKING_STEPS = ['pending', 'processing', 'shipped', 'delivered', 'completed'];

    protected $table = 'orders';

    protected $fillable = [
        'name', 'email', 'phone', 'address', 'city', 'province', 'zip_code', 'country', 'notes',
        'subtotal', 'discount', 'shipping_fee', 'total_order', 'payment_method', 'payment_reference',
        'item_qty', 'status', 'users_id',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'discount' => 'float',
        'shipping_fee' => 'float',
        'total_order' => 'float',
        'item_qty' => 'integer',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function getNumberAttribute(): string
    {
        return 'MSO-' . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    /** Normalised status key; the original app stored "pending" and "Shipped" etc. */
    public function getStatusKeyAttribute(): string
    {
        $key = strtolower(trim((string) $this->status));

        return array_key_exists($key, config('store.order_statuses')) ? $key : 'pending';
    }

    public function getStatusLabelAttribute(): string
    {
        return config('store.order_statuses')[$this->status_key];
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->status_key === 'cancelled';
    }

    public function getCanBeCancelledAttribute(): bool
    {
        return in_array($this->status_key, ['pending', 'processing'], true);
    }

    public function getPaymentLabelAttribute(): string
    {
        $methods = config('store.payment_methods');
        $key = strtolower((string) $this->payment_method);

        return $methods[$key]['label'] ?? $this->payment_method;
    }

    /** Subtotal at original prices, for orders made before the breakdown existed. */
    public function getDisplaySubtotalAttribute(): float
    {
        return $this->subtotal ?? (float) $this->total_order;
    }

    public function getFullAddressAttribute(): string
    {
        return collect([$this->address, $this->city, $this->province, $this->zip_code, $this->country])
            ->filter()->implode(', ');
    }
}
