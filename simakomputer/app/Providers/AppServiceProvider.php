<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view): void {
            $cart = auth()->check() && ! auth()->user()->isAdmin() ? session('cart', []) : [];
            $view->with('cartCount', is_array($cart) ? array_sum($cart) : 0);
        });

        View::composer('admin.*', function ($view): void {
            $view->with('adminNavCounts', [
                'products' => Product::count(),
                'banners' => Banner::count(),
                'pending_orders' => Order::where('status', 'menunggu')->count(),
                'users' => User::count(),
            ]);
        });
    }
}
