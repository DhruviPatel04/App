<?php

use Monolog\Handler\StreamHandler as StreamLogger;
use Monolog\Handler\SyslogUdpHandler as UdpLogger; 
 
return [

    /*
    |--------------------------------------------------------------------------
    | Template Lookup Folders
    |--------------------------------------------------------------------------
    |
    | These are the folders where Laravel will look for Blade view files.
    | By default, it points to "resources/views". You can add more
    | paths here if you store views in multiple locations.
    |
    */

    'view_paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled Templates Location
    |--------------------------------------------------------------------------
    |
    | This is where the compiled Blade files are stored after processing.
    | Normally, it’s inside "storage/framework/views", but you can
    | change this if you want to store them elsewhere.
    |
    */

    'compiled_path' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views'))
    ),

];
 
