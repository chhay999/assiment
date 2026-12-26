<?php

namespace App\Providers;

use App\Models\Room;
use Illuminate\Mail\Markdown;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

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
        Paginator::useBootstrapFive();

        // Names typed by users must not become links in emails.
        Markdown::withSecuredEncoding();

        Route::bind('bookableRoom', fn (string $id): Room => Room::query()
            ->bookable()
            ->with(['roomType', 'property'])
            ->findOrFail($id));
    }
}
