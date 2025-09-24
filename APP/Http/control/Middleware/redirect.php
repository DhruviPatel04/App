<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;

class RedirectAuthenticatedMiddleware
{
    public function process($incoming, Closure $forward, $securityGuard = null)
    {
        $selectedGuard = $securityGuard ?? null;

        if (Auth::guard($selectedGuard)->check()) {
            return redirect()->route(RouteServiceProvider::HOME);
        }

        return $forward($incoming);
    }
}
