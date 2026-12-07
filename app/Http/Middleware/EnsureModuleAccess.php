<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleAccess
{
    /**
     * Allow the request only when the user has the given module right
     * (or the matching role permission / SuperAdmin access).
     */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasModule($module)) {
            abort(403, 'You do not have permission to access this module.');
        }

        return $next($request);
    }
}
