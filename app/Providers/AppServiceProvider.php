<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

use App\View\Composers\ChuDeComposer;
use App\View\Composers\LoaiSanPhamComposer;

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
        View::composer('*', ChuDeComposer::class);
        View::composer('*', LoaiSanPhamComposer::class);
        Paginator::useBootstrapFive();
    }
}
