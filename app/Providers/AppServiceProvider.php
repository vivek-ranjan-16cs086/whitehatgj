<?php

namespace App\Providers;

use App\Models\StorefrontSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('store.contact', function ($view) {
            $view->with('storeSettings', StorefrontSetting::query()->pluck('setting_value', 'setting_key'));
        });
    }
}
