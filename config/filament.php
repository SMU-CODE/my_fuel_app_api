<?php

return [
    // Broadcasting settings.
    'broadcasting' => [],

    // The default filesystem disk for Filament assets.
    'default_filesystem_disk' => env('FILAMENT_FILESYSTEM_DISK', 'public'),

    // The path for Filament assets. Set to null for auto-discovery.
    'assets_path' => null,

    // The cache path for optimized Filament files.
    'cache_path' => base_path('bootstrap/cache/filament'),

    // Livewire loading delay.
    'livewire_loading_delay' => 'default',

    // The URL prefix for the Filament panel.
    'system_route_prefix' => 'filament',

    // Asset caching settings.
    'assets' => [
        'cache' => true,
        'cache_duration' => 86400, // 24 hours.
    ],

    'locale' => 'ar',

    'rtl' => true,

    // User providers for authentication.
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => \App\Models\User::class,
        ],
    ],

    // Authentication settings for Filament.
    'auth' => [
        'guard' => 'filament',
        'provider' => 'users',
    ],

    // Defined authentication guards.
    'guards' => [
        'filament' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    // Note: The 'cache' section is commented out as Filament uses the
    // default cache settings from `config/cache.php`.
    // 'cache' => [
    //     'driver' => 'redis',
    //     'connection' => 'default',
    // ],
];
