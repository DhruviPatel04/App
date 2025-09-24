<?php

namespace App\Http\Middleware;

use Closure;

class AdminMiddleware
{
    public function handle($incomingRequest, Closure $next)
    {
        $currentUser = $incomingRequest->user();

        if ($currentUser && $currentUser->role === 'admin') {
            return $next($incomingRequest);
        }

        session()->flash('error', 'Access denied for your role');
        return redirect()->route($currentUser->role ?? 'login');
    }
}
