<?php

namespace App\Providers;
ini_set('memory_limit', '-1');
use App\CentralLogics\Helpers;
use App\Models\Order;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        try {
            Helpers::initializeOrUpdateBusinessSettings();
            Paginator::useBootstrap();
            foreach (Helpers::get_view_keys() as $key => $value) {
                view()->share($key, $value);
            }

            // Force HTTPS scheme for URLs in non-local environments
            if (!$this->app->environment('local')) {
                URL::forceScheme('https');
            }
            // Share the pending orders count with all views
            $pendingOrders = Order::where('order_status', 'pending')->count();
            View::share('pendingOrders', $pendingOrders);
        } catch (\Exception $e) {
            // Handle exceptions here if needed
        }
    }
}
