<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Queue Connection
    |--------------------------------------------------------------------------
    |
    | This defines which queue connection will be used by default.
    | You can change it in your .env file using "QUEUE_CONNECTION".
    | Common options: sync, database, redis, etc.
    |
    */

    'default_connection' => env('QUEUE_CONNECTION', 'sync'),

    /*
    |--------------------------------------------------------------------------
    | Queue Connections
    |--------------------------------------------------------------------------
    |
    | You can configure multiple queue connections for different drivers.
    | Each connection can have its own settings depending on the driver.
    |
    | Supported drivers: "sync", "database", "beanstalkd",
    |                    "sqs", "redis", "null"
    |
    */

    'queue_connections' => [

        'sync_connection' => [
            'driver' => 'sync',
        ],

        'database_connection' => [
            'driver'       => 'database',
            'table'        => 'jobs',
            'queue'        => 'default',
            'retry_after'  => 90,
            'after_commit' => false,
        ],

        'beanstalk_connection' => [
            'driver'       => 'beanstalkd',
            'host'         => 'localhost',
            'queue'        => 'default',
            'retry_after'  => 90,
            'block_for'    => 0,
            'after_commit' => false,
        ],

        'sqs_connection' => [
            'driver'       => 'sqs',
            'key'          => env('AWS_ACCESS_KEY_ID'),
            'secret'       => env('AWS_SECRET_ACCESS_KEY'),
            'prefix'       => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue'        => env('SQS_QUEUE', 'default'),
            'suffix'       => env('SQS_SUFFIX'),
            'region'       => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],

        'redis_connection' => [
            'driver'       => 'redis',
            'connection'   => 'default',
            'queue'        => env('REDIS_QUEUE', 'default'),
            'retry_after'  => 90,
            'block_for'    => null,
            'after_commit' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Failed Queue Jobs
    |--------------------------------------------------------------------------
    |
    | Here you can set how failed jobs are stored. By default, failed jobs
    | are stored in a database table. You can change the connection or
    | table name if you want.
    |
    */

    'failed_jobs' => [
        'driver'     => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database'   => env('DB_CONNECTION', 'mysql'),
        'table'      => 'failed_jobs',
    ],

];