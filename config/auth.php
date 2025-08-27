<?php

return [
   'defaults' => [
    'guard' => 'web',
    'passwords' => 'users',
],

'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    
    'api' => [
        'driver' => 'sanctum',
        'provider' => 'users',
    ],

    'admin' => [ // For Filament
        'driver' => 'session',
        'provider' => 'users',
    ],
    'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => \App\Models\User::class, 
    ],
],
],
];
