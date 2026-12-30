<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Reservasi;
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
        // angka di badge menu reservasi, tersedia di semua halaman yang memakai layout admin
        View::composer('layouts.admin', function ($view) {
            $view->with('jumlahPerluVerifikasi', Reservasi::where('status', 'menunggu_konfirmasi')->count());
        });
    }
}
