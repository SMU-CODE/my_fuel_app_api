<?php

namespace App\Http\Kernel;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    // ...

    /**
     * The application's route middleware aliases.
     *
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [
        /* // ... other aliases
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class, // Example, keep your existing ones
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class, // Example, keep your existing ones
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePasswordConfirmation::class, // Example, keep your existing ones
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class, // Example, keep your existing ones

        'auth:sanctum' => \Laravel\Sanctum\Http\Middleware\AuthenticateCsrfToken::class, // THIS IS THE LINE TO ADD FOR LARAVEL 11+
        'sanctum' => \Laravel\Sanctum\Http\Middleware\Authenticate::class, // THIS IS THE LINE TO ADD FOR OLDER LARAVEL (or if auth:sanctum still doesn't work)
 */];

    // ...
}
