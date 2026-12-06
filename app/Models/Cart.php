<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $table = 'cart';
    protected $primarykey = 'cart_id';
    protected $fillable = [
        'book_id',
        'users_id',
    ];
}
