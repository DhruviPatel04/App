<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as BaseAuthenticate;

class AuthenticationMiddleware extends BaseAuthenticate
{
    protected function redirectTo($incomingRequest)
    {
        if (! $incomingRequest->expectsJson()) {
            return route('login');
        }
    }
}
