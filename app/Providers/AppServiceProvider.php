<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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
        Schema::defaultStringLength(191);
        
        // Enable query log only in development/debug mode
        if (!app()->environment('production')) {
            DB::enableQueryLog();
        }
        
        // Close idle connections to prevent max_user_connections error
        app()->terminating(function () {
            try {
                DB::disconnect('mysql');
            } catch (\Exception $e) {
                // Handle disconnection errors silently
            }
        });
    }
}
