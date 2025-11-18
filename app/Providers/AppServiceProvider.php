<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\User;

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
        try {
            if (\Schema::hasTable('users')) {

                $currentUser = auth()->check() ? auth()->user() : null;

                view()->share('adminP', $currentUser);

            } else {
                view()->share('adminP', null);
            }
        } catch (\Exception $e) {
            view()->share('adminP', null);
        }
    }

}
