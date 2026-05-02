<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware {
    public function handle(Request $request, Closure $next, string ...$roles): mixed {
        if (!in_array($request->user()?->role, $roles)) {
            if (!$request->expectsJson()) {
                abort(403, 'You do not have access to this area.');
            }

            return response()->json(['message' => 'Unauthorized'], 403);
        }
        return $next($request);
    }
}
