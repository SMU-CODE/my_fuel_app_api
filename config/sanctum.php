<?php

use Laravel\Sanctum\Sanctum;

return [
    // Domains allowed for stateful authentication.
    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort()
    ))),

    // Authentication guard.
    'guard' => ['web'],

    // Token expiration in minutes.
    'expiration' => null,

    // Token prefix for security.
    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    // Sanctum middleware stack.
    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => Illuminate\Cookie\Middleware\EncryptCookies::class,
        'validate_csrf_token' => Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ],

    // Custom user model.
    'user_model' => \App\Models\User::class,
];
