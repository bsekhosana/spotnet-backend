<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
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
        //\View::composer('partials.user.breadcrumbs', \App\Views\BreadcrumbComposer::class); // Example

        //\Blade::withoutDoubleEncoding();

        //\Vite::useScriptTagAttributes([
        //    'crossorigin' => 'anonymous',
        //])->useStyleTagAttributes([
        //    'crossorigin' => 'anonymous',
        //]);

        \Illuminate\Pagination\Paginator::useBootstrapFive();
    }
}
