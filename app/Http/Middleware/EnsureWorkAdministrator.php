<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureWorkAdministrator
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->hasWorkAdminAccess(), 403, 'This area is for work administrators.');

        return $next($request);
    }
}
