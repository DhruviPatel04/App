<?php

// Create a new Laravel application instance.
// This is like starting your Laravel project and setting up the base path.
$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

// Bind the HTTP Kernel class to the application.
// The HTTP Kernel handles all incoming web requests to your app.
$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

// Bind the Console Kernel class to the application.
// The Console Kernel handles all command-line commands (like artisan commands).
$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

// Bind the Exception Handler class to the application.
// This handles errors and exceptions in your app so you can manage them.
$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

// Return the application instance.
// This is sent back to start processing requests.
return $app;
