<?php

namespace App\Providers;

use App\Models\Setting;
use Carbon\Carbon;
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
        Carbon::setLocale('id');

        // Bagikan pengaturan sekolah ke semua view sebagai $site.
        View::composer('*', function ($view) {
            static $site = null;

            if ($site === null) {
                try {
                    $site = Setting::current();
                } catch (\Throwable $e) {
                    $site = new Setting(['school_name' => 'SMK TI DWIGUNA']); // sebelum migrasi dijalankan
                }
            }

            $view->with('site', $site);
        });
    }
}
