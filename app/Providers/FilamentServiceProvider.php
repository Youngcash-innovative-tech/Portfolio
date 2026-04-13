<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Forms\Components\FileUpload;

class FilamentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Globally configure FileUpload to use the public disk
        FileUpload::configureUsing(fn (FileUpload $component) => $component
            ->disk('public')
            ->visibility('public')
        );
    }
}
