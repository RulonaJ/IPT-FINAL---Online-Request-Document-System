<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\DocumentRequest;
use App\Observers\DocumentRequestObserver;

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
    DocumentRequest::observe(DocumentRequestObserver::class);
}
}
