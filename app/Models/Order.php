<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $table = 'orders';
    protected $primarykey = 'id';
    protected $fillable = [
        'name',
        'address',
        'city',
        'zip_code',
        'country',
        'total_order',
        'payment_method',
        'item_qty',
        'users_id',
    ];
}
