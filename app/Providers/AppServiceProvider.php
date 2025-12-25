<?php

namespace App\Providers;

use App\Models\Setting;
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
        // 3. Tambahkan logika ini untuk membagikan data ke semua view 'users.*'
        View::composer('users.*', function ($view) {
            // Ambil semua settings dan format ke dalam array yang mudah diakses
            $settings = Setting::all()->keyBy('key')->map(function ($setting) {
                return $setting->value;
            });

            // Kirim variabel $settings ke view
            $view->with('settings', $settings);
        });
    }
}
