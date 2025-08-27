<?php

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

return [
    // Application name, from .env.
    'name' => env('APP_NAME', 'تطبيق وقودي'),

    // Application environment (local, production, etc.).
    'env' => env('APP_ENV', 'production'),

    // Application URL, from .env.
    'url' => env('APP_URL', 'http://localhost'),

    // Timezone and language settings.
    'timezone' => 'Asia/Aden',
    'locale' => 'ar',
    'fallback_locale' => 'ar',

    // Encryption settings.
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    // Maintenance mode settings.
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'database'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    // Service providers used by the application.
    'providers' => ServiceProvider::defaultProviders()->merge([
        /*
         * Package Service Providers...
         */

        /*
         * Application Service Providers...
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        // App\Providers\BroadcastServiceProvider::class,
//App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
    ])->toArray(),

    // Class aliases for facades.
    'aliases' => Facade::defaultAliases()->merge([
        // 'Example' => App\Facades\Example::class,
    ])->toArray(),
];
