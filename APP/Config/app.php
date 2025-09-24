<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Application Info
    |--------------------------------------------------------------------------
    |
    | Basic settings like name, environment, debug mode, and URLs.
    |
    */

    'app_name' => env('APP_NAME', 'Laravel'),
    'environment' => env('APP_ENV', 'production'),
    'debug_mode' => (bool) env('APP_DEBUG', false),
    'base_url' => env('APP_URL', 'http://localhost'),
    'asset_base_url' => env('ASSET_URL', null),
    'timezone' => 'UTC',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',

    /*
    |--------------------------------------------------------------------------
    | Encryption Settings
    |--------------------------------------------------------------------------
    */

    'encryption_key' => env('APP_KEY'),
    'cipher_type' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    |
    | All service providers loaded on each request.
    |
    */

    'service_providers' => [

        /*
         * Laravel Framework Service Providers
         */
        Illuminate\Auth\AuthServiceProvider::class,
        Illuminate\Broadcasting\BroadcastServiceProvider::class,
        Illuminate\Bus\BusServiceProvider::class,
        Illuminate\Cache\CacheServiceProvider::class,
        Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
        Illuminate\Cookie\CookieServiceProvider::class,
        Illuminate\Database\DatabaseServiceProvider::class,
        Illuminate\Encryption\EncryptionServiceProvider::class,
        Illuminate\Filesystem\FilesystemServiceProvider::class,
        Illuminate\Foundation\Providers\FoundationServiceProvider::class,
        Illuminate\Hashing\HashServiceProvider::class,
        Illuminate\Mail\MailServiceProvider::class,
        Illuminate\Notifications\NotificationServiceProvider::class,
        Illuminate\Pagination\PaginationServiceProvider::class,
        Illuminate\Pipeline\PipelineServiceProvider::class,
        Illuminate\Queue\QueueServiceProvider::class,
        Illuminate\Redis\RedisServiceProvider::class,
        Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
        Illuminate\Session\SessionServiceProvider::class,
        Illuminate\Translation\TranslationServiceProvider::class,
        Illuminate\Validation\ValidationServiceProvider::class,
        Illuminate\View\ViewServiceProvider::class,

        /*
         * Third-party Service Providers
         */
        UniSharp\LaravelFilemanager\LaravelFilemanagerServiceProvider::class,
        Intervention\Image\ImageServiceProvider::class,
        Barryvdh\DomPDF\ServiceProvider::class,
        Srmklive\PayPal\Providers\PayPalServiceProvider::class,
        Laravel\Socialite\SocialiteServiceProvider::class,

        /*
         * Application Service Providers
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        App\Providers\BroadcastServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | Aliases used for easier access to Laravel and third-party classes.
    |
    */

    'class_aliases' => [
        'AppFacade' => Illuminate\Support\Facades\App::class,
        'ArrayHelper' => Illuminate\Support\Arr::class,
        'ArtisanCmd' => Illuminate\Support\Facades\Artisan::class,
        'AuthFacade' => Illuminate\Support\Facades\Auth::class,
        'BladeView' => Illuminate\Support\Facades\Blade::class,
        'BroadcastFacade' => Illuminate\Support\Facades\Broadcast::class,
        'BusFacade' => Illuminate\Support\Facades\Bus::class,
        'CacheFacade' => Illuminate\Support\Facades\Cache::class,
        'ConfigFacade' => Illuminate\Support\Facades\Config::class,
        'CookieFacade' => Illuminate\Support\Facades\Cookie::class,
        'CryptFacade' => Illuminate\Support\Facades\Crypt::class,
        'DBFacade' => Illuminate\Support\Facades\DB::class,
        'EloquentModel' => Illuminate\Database\Eloquent\Model::class,
        'EventFacade' => Illuminate\Support\Facades\Event::class,
        'FileFacade' => Illuminate\Support\Facades\File::class,
        'GateFacade' => Illuminate\Support\Facades\Gate::class,
        'HashFacade' => Illuminate\Support\Facades\Hash::class,
        'HttpFacade' => Illuminate\Support\Facades\Http::class,
        'LangFacade' => Illuminate\Support\Facades\Lang::class,
        'LogFacade' => Illuminate\Support\Facades\Log::class,
        'MailFacade' => Illuminate\Support\Facades\Mail::class,
        'NotificationFacade' => Illuminate\Support\Facades\Notification::class,
        'PasswordFacade' => Illuminate\Support\Facades\Password::class,
        'QueueFacade' => Illuminate\Support\Facades\Queue::class,
        'RedirectFacade' => Illuminate\Support\Facades\Redirect::class,
        'RedisFacade' => Illuminate\Support\Facades\Redis::class,
        'RequestFacade' => Illuminate\Support\Facades\Request::class,
        'ResponseFacade' => Illuminate\Support\Facades\Response::class,
        'RouteFacade' => Illuminate\Support\Facades\Route::class,
        'SchemaFacade' => Illuminate\Support\Facades\Schema::class,
        'SessionFacade' => Illuminate\Support\Facades\Session::class,
        'StorageFacade' => Illuminate\Support\Facades\Storage::class,
        'StringHelper' => Illuminate\Support\Str::class,
        'URLFacade' => Illuminate\Support\Facades\URL::class,
        'ValidatorFacade' => Illuminate\Support\Facades\Validator::class,
        'ViewFacade' => Illuminate\Support\Facades\View::class,

        /*
         * Third-party Aliases
         */
        'ImageFacade' => Intervention\Image\Facades\Image::class,
        'PDFFacade' => Barryvdh\DomPDF\Facade::class,
        'PayPalFacade' => Srmklive\PayPal\Facades\PayPal::class,
        'SocialiteFacade' => Laravel\Socialite\Facades\Socialite::class,
    ],

];
    