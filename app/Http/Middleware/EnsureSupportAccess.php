<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSupportAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()?->hasSupportAccess()) {
            return redirect()->route('dashboard')->with('support_access_error', 'That area is for support staff.');
        }

        return $next($request);
    }
}
