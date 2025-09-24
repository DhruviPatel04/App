<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;

class RedirectIfAuthenticatedMiddleware
{
    public function handle($incomingRequest, Closure $next, $guard = null)
    {
        $currentGuard = $guard ?? null;

        if (Auth::guard($currentGuard)->check()) {
            return redirect()->route(RouteServiceProvider::HOME);
        }

        return $next($incomingRequest);
    }
}
