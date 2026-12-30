<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Product;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('theme.header', function ($view) {
            $lowStockProducts = Product::with('category')
                ->where('quantity_available', '<', 10)
                ->get();
            
            $view->with('lowStockProducts', $lowStockProducts)
                 ->with('lowStockCount', $lowStockProducts->count());
        });
    }
}
