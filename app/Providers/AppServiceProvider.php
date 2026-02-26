<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $categories = Category::where('is_active', 1)->get();   // Impotents
        view()->share('categories', $categories);   // Impotents

        Paginator::useBootstrap();

        // Load custom helpers
        require_once app_path('Libraries/Helpers.php');
    }
}
