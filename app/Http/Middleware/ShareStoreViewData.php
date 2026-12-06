<?php

namespace App\Http\Middleware;

use App\Models\Book;
use App\Services\CartService;
use App\Support\Customer;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareStoreViewData
{
    /**
     * Shares the cart badge count, the signed-in customer and the category
     * menu with every view rendered during this request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->expectsJson()) {
            View::share([
                'cartCount' => app(CartService::class)->count(),
                'currentCustomer' => Customer::user(),
                'navCategories' => Book::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            ]);
        }

        return $next($request);
    }
}
