<?php

return [

    /*
    |--------------------------------------------------------------------------
    | External Service Credentials
    |--------------------------------------------------------------------------
    |
    | This file stores API keys and credentials for external services like
    | email providers (Mailgun, Postmark, AWS) and social login providers
    | (GitHub, Google, Facebook). Keep your secrets safe!
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Email Services
    |--------------------------------------------------------------------------
    | Configuration for services used to send emails from your app.
    |
    */
    'mailgun_service' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark_service' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'aws_ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Social Login Services
    |--------------------------------------------------------------------------
    | Configuration for social login APIs like GitHub, Google, and Facebook.
    | Used with Laravel Socialite to authenticate users.
    |
    */
    'github_oauth' => [
        'client_id' => '24fbd0edd46019058da7', // GitHub API key
        'client_secret' => '4500e6ab7a9bb70608600fbdee37969276bb0685', // GitHub secret
        'redirect' => 'http://localhost:8000/login/github/callback',
    ],

    'google_oauth' => [
        'client_id' => '122886334250-fsfd8ugugkr0hjrkakukbgnnruomjn95.apps.googleusercontent.com', // Google API
        'client_secret' => 'eyuwbzXGBgbebzPXNiqSOods', // Google secret
        'redirect' => 'http://localhost:8000/login/google/callback',
    ],

    'facebook_oauth' => [
        'client_id' => '1494792524037846', // Facebook API
        'client_secret' => '1bf13c2faf680f4ae2b97bdafa92c7d2', // Facebook secret
        'redirect' => 'http://localhost:8000/login/facebook/callback',
    ],

];
