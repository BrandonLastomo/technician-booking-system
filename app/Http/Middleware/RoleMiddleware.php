<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Usage in routes/web.php or routes/api.php:
     *   ->middleware('role:user')
     *   ->middleware('role:admin,technician')
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $roles  Comma separated roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $roles)
    {
        // Ensure user is authenticated first
        $user = $request->user();

        if (! $user) {
            // For API/AJAX expect JSON, return JSON unauthenticated
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            // For web, let Authenticate middleware redirect to login (or redirect here)
            return redirect()->route('login');
        }

        // Normalize allowed roles into array
        $allowed = array_map('trim', explode(',', $roles));

        // If user's role matches any allowed -> ok
        if (in_array($user->role, $allowed, true)) {
            return $next($request);
        }

        // Not authorized
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        // Optionally redirect back with message for web
        abort(403, 'Unauthorized');
    }
}
