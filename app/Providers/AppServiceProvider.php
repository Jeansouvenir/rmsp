<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Support\Facades\FilamentView;
use Illuminate\Pagination\Paginator;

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
    //     FilamentView::registerRenderHook(
    //     'panels::head.end',
    //     fn (): string => <<<'HTML'
    //         <style>
    //             /* Make all icons inside Filament buttons white */
    //             .fi-btn .fi-icon {
    //                 color: white !important;
    //             }
    //         </style>
    //     HTML,
    // );
    Paginator::useTailwind();
    //Paginator::useBootstrapFive();
    }
}
