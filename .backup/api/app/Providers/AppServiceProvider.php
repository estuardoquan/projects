<?php

namespace App\Providers;

use App\Models;
use App\Observers;
use Carbon\CarbonInterval;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Laravel\Passport\Passport;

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
        Passport::tokensCan([
            'user:read' => 'Retrieve the user info',
            'orders:create' => 'Place orders',
            'orders:read:status' => 'Check order status',
        ]);

        // Passport::personalAccessTokensExpireIn(CarbonInterval::minutes(6));

        Passport::authorizationView(
            function ($parameters) {
                return Inertia::render('auth/AuthorizeView', [
                    'request' => $parameters['request'],
                    'authToken' => $parameters['authToken'],
                    'client' => $parameters['client'],
                    'user' => $parameters['user'],
                    'scopes' => $parameters['scopes'],
                ]);
            }
        );
    }
}
