<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAuthorizationHeader
{
    /**
     * Handle an incoming request.
     * If the route uses `auth:sanctum` and there's no Authorization header,
     * return JSON `{'message':'unauthenticated'}` with 401.
     */
    public function handle(Request $request, Closure $next)
    {
        $route = $request->route();

        if ($route) {
            try {
                $middlewares = method_exists($route, 'gatherMiddleware') ? $route->gatherMiddleware() : (array)($route->middleware() ?? []);

                if (in_array('auth:sanctum', $middlewares) && !$request->header('Authorization')) {
                    return response()->json(['message' => 'unauthenticated'], 401);
                }
            } catch (\Throwable $e) {
                // If anything goes wrong gathering middleware, don't block the request here.
            }
        }

        return $next($request);
    }
}
