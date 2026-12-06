<?php

namespace App\Services;

class Money
{
    public static function format(float|int|string|null $amount): string
    {
        return config('store.currency_symbol', '₱') . number_format((float) $amount, 2);
    }
}
