<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;
use App\Models\Dokter;
use App\Models\Jadwal;
use App\Models\RiwayatMedis;
use App\Observers\ActivityObserver;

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
        // Set Carbon locale to Indonesian
        Carbon::setLocale('id');

        // Register model observers for automatic activity logging
        Dokter::observe(ActivityObserver::class);
        Jadwal::observe(ActivityObserver::class);
        RiwayatMedis::observe(ActivityObserver::class);
    }
}
