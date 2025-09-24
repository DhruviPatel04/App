<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Cache Store
    |--------------------------------------------------------------------------
    |
    | This sets which cache driver Laravel will use by default.
    | You can change this in your .env file using "CACHE_DRIVER".
    | Common drivers: file, database, redis, memcached, etc.
    |
    */

    'default_store' => env('CACHE_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Cache Stores
    |--------------------------------------------------------------------------
    |
    | Here you can define multiple cache "stores". Each store can use a
    | different driver. You may even create multiple stores using the
    | same driver with different settings.
    |
    */

    'cache_stores' => [

        'apc_store' => [
            'driver' => 'apc',
        ],

        'array_store' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        'database_store' => [
            'driver' => 'database',
            'table'  => 'cache',
            'connection' => null,
        ],

        'file_store' => [
            'driver' => 'file',
            'path'   => storage_path('framework/cache/data'),
        ],

        'memcached_store' => [
            'driver'  => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [],
            'servers' => [
                [
                    'host'   => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port'   => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        'redis_store' => [
            'driver'     => 'redis',
            'connection' => 'cache',
        ],

        'dynamodb_store' => [
            'driver'   => 'dynamodb',
            'key'      => env('AWS_ACCESS_KEY_ID'),
            'secret'   => env('AWS_SECRET_ACCESS_KEY'),
            'region'   => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table'    => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Key Prefix
    |--------------------------------------------------------------------------
    |
    | This prefix will be added to all cache keys when using drivers like
    | APC, Memcached, or Redis. It helps avoid key conflicts when you
    | are sharing the cache with other applications.
    |
    */

    'key_prefix' => env('CACHE_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_cache'),

];
