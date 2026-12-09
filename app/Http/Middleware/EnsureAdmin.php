<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user || ! $user->hasAdminAccess()) {
            return redirect()->route('map')->with('admin_access_error', 'That area is for community admins.');
        }

        return $next($request);
    }
}
