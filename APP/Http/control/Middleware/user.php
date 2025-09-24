<?php

namespace App\Http\Middleware;

use Closure;

class CheckUser
{
    public function handle($request, Closure $next)
    {
        if ($request->user()?->role === 'user') {
            return $next($request);
        }

        session()->flash('error', 'Access denied.');
        return redirect()->route($request->user()?->role ?? 'login');
    }
}
