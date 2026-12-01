<?php

namespace App\Providers;

use App\Models\Cat;
use App\Observers\CatObserver;
use Illuminate\Support\ServiceProvider;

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
