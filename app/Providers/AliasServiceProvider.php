<?php

namespace App\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\ServiceProvider;

class AliasServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $loader = AliasLoader::getInstance();
        $loader->alias('Alert', \App\Helpers\Alert::class);
        $loader->alias('Gravatar', \App\Helpers\Gravatar::class);
        $loader->alias('Settings', \App\Helpers\Settings::class);
        //$loader->alias('Facade', \App\Facades\Example::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
