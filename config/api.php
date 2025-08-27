<?php

return [
    
    

    'debug_details' => env('API_DEBUG_DETAILS', false),

    'show_trace' => env('API_SHOW_TRACE', false),

    'default_role_id' => env('User_Role_Id', 4),
    'version' => env('api_version', '1.0'),

    'url' => env('APP_URL', 'http://localhost'),

        'aliases' => [
            // ... other aliases
            'Pdf' => Barryvdh\DomPDF\Facade\Pdf::class,
        ],
];
