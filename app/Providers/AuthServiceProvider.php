<?php

namespace App\Providers;

use App\Models\Admin;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Laravel\Horizon\Horizon;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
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
        Horizon::auth(function (Request $request): bool {
            return $request->user('admin')?->isSuperAdmin() || app()->isLocal();
        });

        \Gate::define('viewPulse', function (Admin $admin): bool {
            return $admin->isSuperAdmin() || app()->isLocal();
        });

        /* @see https://laravel.com/docs/authorization#policy-discovery */
        //\Gate::policy(\App\Models\User::class, \App\Policies\CustomUserPolicy::class);
    }
}
