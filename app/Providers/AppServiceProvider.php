<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Cat;
use App\Observers\CatObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Cat::observe(CatObserver::class);
    }
}
