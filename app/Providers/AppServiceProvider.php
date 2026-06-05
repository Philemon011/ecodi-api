<?php

namespace App\Providers;

use App\Models\Audio;
use App\Observers\AudioObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Enregistrer l'observer
        Audio::observe(AudioObserver::class);
    }
}