<?php

use Monolog\Handler\NullHandler as EmptyHandler;
use Monolog\Handler\StreamHandler as StreamLogger;
use Monolog\Handler\SyslogUdpHandler as UdpLogger;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Channel for Logs
    |--------------------------------------------------------------------------
    |
    | This is the main channel your app will use for logging.
    | It must point to one of the channels listed in "streams".
    |
    */

    'primary_log' => env('LOG_CHANNEL', 'grouped'),

    /*
    |--------------------------------------------------------------------------
    | Log Streams
    |--------------------------------------------------------------------------
    |
    | Here you can define different log outputs (streams).
    | Laravel uses Monolog behind the scenes.
    |
    | Supported drivers: single, daily, slack, syslog, errorlog,
    |                    monolog, custom, stack
    |
    */

    'streams' => [

        'grouped' => [
            'driver' => 'stack',
            'targets' => ['file_once'],
            'ignore_errors' => false,
        ],

        'file_once' => [
            'driver' => 'single',
            'location' => storage_path('logs/laravel.log'),
            'severity' => 'debug',
        ],

        'file_rotate' => [
            'driver' => 'daily',
            'location' => storage_path('logs/laravel.log'),
            'severity' => 'debug',
            'retain_for_days' => 14,
        ],

        'slack_notifier' => [
            'driver' => 'slack',
            'hook' => env('LOG_SLACK_WEBHOOK_URL'),
            'sender' => 'Laravel Logger',
            'icon' => ':boom:',
            'severity' => 'critical',
        ],

        'papertrail_remote' => [
            'driver' => 'monolog',
            'severity' => 'debug',
            'handler' => UdpLogger::class,
            'handler_config' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
            ],
        ],

        'stderr_pipe' => [
            'driver' => 'monolog',
            'handler' => StreamLogger::class,
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'config' => [
                'stream' => 'php://stderr',
            ],
        ],

        'system_log' => [
            'driver' => 'syslog',
            'severity' => 'debug',
        ],

        'php_error_log' => [
            'driver' => 'errorlog',
            'severity' => 'debug',
        ],

        'blackhole' => [
            'driver' => 'monolog',
            'handler' => EmptyHandler::class,
        ],

        'last_resort' => [
            'locat
ion' => storage_path('logs/laravel.log'),
            'driver' => 'single',
            'severity' => 'debug',
        ],
    ],
];