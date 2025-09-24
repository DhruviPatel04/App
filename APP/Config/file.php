<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Main Storage Disk
    |--------------------------------------------------------------------------
    |
    | This sets the main storage system Laravel will use by default.
    | Options include "local" (server storage) or cloud services.
    |
    */

    'main_storage' => env('FILE_DRIVER', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Cloud Storage Disk
    |--------------------------------------------------------------------------
    |
    | If you want to use both local and cloud storage, this defines the
    | default cloud disk (for example: Amazon S3).
    |
    */

    'cloud_storage' => env('FILE_CLOUD', 's3'),

    /*
    |--------------------------------------------------------------------------
    | Available Storage Disks
    |--------------------------------------------------------------------------
    |
    | You can set up as many storage "disks" as you like. Each disk is just
    | a storage location with its own driver and settings.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'storages' => [

        'local_store' => [
            'driver' => 'local',
            'root_dir' => storage_path('app'),
        ],

        'public_store' => [
            'driver' => 'local',
            'root_dir' => storage_path('app/public'),
            'base_url' => env('APP_URL').'/storage',
            'access' => 'public',
        ],

        's3_bucket' => [
            'driver'   => 's3',
            'api_key'  => env('AWS_ACCESS_KEY_ID'),
            'api_secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region'   => env('AWS_DEFAULT_REGION'),
            'bucket'   => env('AWS_BUCKET'),
            'cdn_url'  => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | These are shortcuts (links) that point from the "public" folder
    | to the "storage" folder, so files can be accessed via browser.
    |
    */

    'shortcuts' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
