<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Authentication Settings
    |--------------------------------------------------------------------------
    |
    | Defines the default guard and password reset configuration.
    |
    */

    'defaults' => [
        'guard_name' => 'web_guard',
        'password_reset' => 'user_passwords',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Each guard defines how users are authenticated for each request.
    |
    */

    'guards' => [
        'web_guard' => [
            'driver' => 'session',
            'provider' => 'user_provider',
        ],

        'api_guard' => [
            'driver' => 'token',
            'provider' => 'user_provider',
            'hash' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | Defines how user data is retrieved from storage.
    |
    */

    'providers' => [
        'user_provider' => [
            'driver' => 'eloquent',
            'model'  => App\User::class,
        ],

        // Example for database driver
        // 'user_provider' => [
        //     'driver' => 'database',
        //     'table'  => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Reset Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for password reset tokens and expiration.
    |
    */

    'password_resets' => [
        'user_passwords' => [
            'provider' => 'user_provider',
            'table' => 'password_resets',
            'expire_minutes' => 60,
            'throttle_minutes' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Duration in seconds before password confirmation times out.
    |
    */

    'password_confirmation_timeout' => 10800, // 3 hours
];
