<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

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
        // Set Carbon locale based on app locale for translated dates
        Carbon::setLocale(config('app.locale'));
        // Share jumlah pesanan pending ke navbar customer
        View::composer('customer.partials.navbar', function ($view) {
            $count = 0;
            if (Auth::check()) {
                $count = \App\Models\Order::where('user_id', Auth::id())
                    ->where('status', 'pending')
                    ->count();
            }
            $view->with('pendingOrdersCount', (int) $count);
        });
    }
}
