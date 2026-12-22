<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;
use Throwable;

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
        View::composer(['layouts.partials.header', 'layouts.partials.footer'], function (ViewInstance $view): void {
            static $healthTopics = null;

            try {
                $healthTopics ??= Category::active()->root()->orderBy('order')->get(['id', 'name', 'slug', 'description']);
            } catch (Throwable) {
                // Error pages must still render when the database is unavailable.
                $healthTopics = new Collection;
            }

            $view->with('healthTopics', $healthTopics);
        });
    }
}
