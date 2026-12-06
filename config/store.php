<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Store identity
    |--------------------------------------------------------------------------
    */
    'name' => env('STORE_NAME', 'MS-O-Books'),
    'tagline' => 'Brand-new and pre-loved books for curious minds',
    'email' => env('STORE_EMAIL', 'hello@msobooks.ph'),
    'phone' => env('STORE_PHONE', '+63 987 654 3210'),
    'address' => 'Manila · Cebu · Davao, Philippines',
    'currency_symbol' => '₱',

    /*
    |--------------------------------------------------------------------------
    | Shipping
    |--------------------------------------------------------------------------
    | A flat fee per order, waived once the order subtotal reaches the threshold.
    */
    'shipping_fee' => (float) env('STORE_SHIPPING_FEE', 120),
    'free_shipping_threshold' => (float) env('STORE_FREE_SHIPPING_THRESHOLD', 2000),

    /*
    |--------------------------------------------------------------------------
    | Catalogue
    |--------------------------------------------------------------------------
    */
    'per_page' => 12,
    'max_qty_per_item' => 20,

    /*
    |--------------------------------------------------------------------------
    | Payment methods
    |--------------------------------------------------------------------------
    | Only enabled methods are offered at checkout and accepted by the server.
    | Cash on Delivery needs nothing else. GCash and Bank Transfer are manual
    | payments: the customer pays to the account below and submits the
    | reference number, and an admin verifies it before shipping. Enable them
    | in .env once the account details are real.
    */
    'payment_methods' => [
        'cod' => [
            'enabled' => true,
            'label' => 'Cash on Delivery',
            'description' => 'Pay in cash when your books arrive.',
            'icon' => 'bi-cash-coin',
            'requires_reference' => false,
        ],
        'gcash' => [
            'enabled' => (bool) env('STORE_GCASH_ENABLED', false),
            'label' => 'GCash',
            'description' => 'Send payment via GCash, then enter the reference number.',
            'icon' => 'bi-phone',
            'requires_reference' => true,
            'account_name' => env('STORE_GCASH_NAME'),
            'account_number' => env('STORE_GCASH_NUMBER'),
        ],
        'bank_transfer' => [
            'enabled' => (bool) env('STORE_BANK_ENABLED', false),
            'label' => 'Bank Transfer',
            'description' => 'Transfer to our bank account, then enter the reference number.',
            'icon' => 'bi-bank',
            'requires_reference' => true,
            'bank_name' => env('STORE_BANK_NAME'),
            'account_name' => env('STORE_BANK_ACCOUNT_NAME'),
            'account_number' => env('STORE_BANK_ACCOUNT_NUMBER'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Order statuses (in fulfilment order)
    |--------------------------------------------------------------------------
    | Keys match the values stored by the original app ("pending", "Shipped",
    | "Delivered", "Completed") compared case-insensitively.
    */
    'order_statuses' => [
        'pending' => 'Order placed',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ],
];
