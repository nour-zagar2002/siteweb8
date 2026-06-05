<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Book;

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
        // Share new books count with all student views
        View::composer('student.*', function ($view) {
            $newBooksCount = Book::where('created_at', '>=', now()->subDays(7))->count();
            $view->with('newBooksCount', $newBooksCount);
        });
    }
}
