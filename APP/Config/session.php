<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Main Session Handler
    |--------------------------------------------------------------------------
    |
    | This decides which method will be used to store session data.
    | Default is "file", but you can also use "cookie", "database",
    | "redis", "memcached", etc.
    |
    */

    'handler' => env('SESSION_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Session Timeout (in minutes)
    |--------------------------------------------------------------------------
    |
    | How long a session stays active while the user is idle.
    | Example: 120 = 2 hours. Set "expire_on_browser_close"
    | to true if you want sessions to end when the browser closes.
    |
    */

    'timeout' => env('SESSION_LIFETIME', 120),

    'expire_on_browser_close' => false,

    /*
    |--------------------------------------------------------------------------
    | Encrypt Session Data
    |--------------------------------------------------------------------------
    |
    | If true, all session data will be encrypted before saving.
    | Default is false, meaning session data is stored as plain text.
    |
    */

    'encrypt_data' => false,

    /*
    |--------------------------------------------------------------------------
    | Session Storage Path
    |--------------------------------------------------------------------------
    |
    | If using the "file" session driver, this is where the
    | session files will be stored.
    |
    */

    'storage_path' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Session Database Connection
    |--------------------------------------------------------------------------
    |
    | If using "database" or "redis", this decides which connection
    | from your database config will be used.
    |
    */

    'db_connection' => env('SESSION_CONNECTION', null),

    /*
    |--------------------------------------------------------------------------
    | Session Database Table
    |--------------------------------------------------------------------------
    |
    | The database table name for storing session data.
    | Only used if you are using the "database" session driver.
    |
    */

    'db_table' => 'sessions',

    /*
    |--------------------------------------------------------------------------
    | Cache Store For Sessions
    |--------------------------------------------------------------------------
    |
    | If using cache-based session drivers, choose the cache store here.
    | Must match one of the stores defined in your cache config.
    |
    */

    'cache_store' => env('SESSION_STORE', null),

    /*
    |--------------------------------------------------------------------------
    | Session Garbage Collection
    |--------------------------------------------------------------------------
    |
    | Some drivers (like "file") need old sessions cleaned up.
    | This option decides the odds of cleanup happening per request.
    | Example: [2, 100] = 2% chance.
    |
    */

    'gc_chance' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Cookie Name
    |--------------------------------------------------------------------------
    |
    | The name of the cookie that stores the session ID.
    | By default it is generated from your APP_NAME.
    |
    */

    'cookie_name' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_sid'
    ),

    /*
    |--------------------------------------------------------------------------
    | Cookie Path
    |--------------------------------------------------------------------------
    |
    | Defines which part of the site the cookie applies to.
    | "/" means it’s valid for the whole website.
    |
    */

    'cookie_path' => '/',

    /*
    |--------------------------------------------------------------------------
    | Cookie Domain
    |--------------------------------------------------------------------------
    |
    | Decide which domain the session cookie belongs to.
    | Example: ".myapp.com" to share across subdomains.
    |
    */

    'cookie_domain' => env('SESSION_DOMAIN', null),

    /*
    |--------------------------------------------------------------------------
    | Secure Cookies
    |--------------------------------------------------------------------------
    |
    | If true, cookies will only be sent when using HTTPS.
    |
    */

    'cookie_secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Only Cookies
    |--------------------------------------------------------------------------
    |
    | If true, JavaScript cannot read the cookie.
    | It will only be available through HTTP requests.
    |
    */

    'http_only_cookie' => true,

    /*
    |--------------------------------------------------------------------------
    | Same-Site Cookies
    |--------------------------------------------------------------------------
    |
    | Controls how cookies behave in cross-site requests.
    | Options: "lax", "strict", "none", or null.
    |
    */

    'same_site_policy' => 'lax',

];
