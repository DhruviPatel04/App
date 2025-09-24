<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This defines the default mailer your app will use to send emails.
    | You can set it in your .env file with MAIL_MAILER.
    | Common options: smtp, sendmail, log, ses, etc.
    |
    */
    
    'default_mailer' => env('MAIL_MAILER', 'smtp'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Each mailer here defines how emails are sent. You can configure
    | multiple mailers for different drivers (SMTP, Sendmail, etc.).
    |
    */
    
    'mailers' => [

        'smtp_mailer' => [
            'driver'       => 'smtp',
            'host'         => env('MAIL_HOST', 'smtp.mailtrap.io'),
            'port'         => env('MAIL_PORT', 587),
            'encryption'   => env('MAIL_ENCRYPTION', 'tls'),
            'username'     => env('MAIL_USERNAME'),
            'password'     => env('MAIL_PASSWORD'),
            'timeout'      => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ],

        'sendmail_mailer' => [
            'driver' => 'sendmail',
            'path'   => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs'),
        ],

        'log_mailer' => [
            'driver' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array_mailer' => [
            'driver' => 'array',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | This is the default "from" address used for all outgoing emails.
    | You can set it in your .env file using MAIL_FROM_ADDRESS and MAIL_FROM_NAME.
    |
    */

    'from_address' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name'    => env('MAIL_FROM_NAME', 'Example App'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Global "Reply-To" Address (Optional)
    |--------------------------------------------------------------------------
    |
    | This allows you to specify a default reply-to email address for your
    | outgoing emails.
    |
    */

    'reply_to_address' => [
        'address' => env('MAIL_REPLY_TO_ADDRESS', null),
        'name'    => env('MAIL_REPLY_TO_NAME', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown Mail Settings
    |--------------------------------------------------------------------------
    |
    | If you are using Markdown based emails, you may configure theme
    | and component paths here. This lets you customize email views easily.
    |
    */

    'markdown_settings' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],

];
