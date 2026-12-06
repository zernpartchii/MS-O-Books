<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(CartService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // @money($amount) prints a peso amount, e.g. ₱1,200.00
        Blade::directive('money', fn ($expression) => "<?php echo e(\\App\\Services\\Money::format($expression)); ?>");

        // Defaults so views also render outside the web middleware (e.g. error pages).
        // ShareStoreViewData replaces these with real values on every web request.
        View::share(['cartCount' => 0, 'currentCustomer' => null, 'navCategories' => collect()]);
    }
}
