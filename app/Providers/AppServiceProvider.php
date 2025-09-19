<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Opcodes\LogViewer\Facades\LogViewer;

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
        // Allow admin users to bypass all policies
        Gate::before(function ($user, $ability) {
            if ($user?->hasRole('admin')) {
                return true;
            }
        });

        LogViewer::auth(function ($request) {
            return $request->user()?->hasRole('admin');
        });

        // Define viewTelescope gate
        Gate::define('viewTelescope', function (User $user) {
            return $user?->hasRole('admin');
        });
    }
}
