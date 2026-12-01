<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pengaturan identitas sekolah tersedia di semua view sebagai $setting.
        View::composer('*', function ($view) {
            $view->with('setting', Setting::current());
        });
    }
}
