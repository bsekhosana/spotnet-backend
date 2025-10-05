<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! $request->user()) {
            return ResponseHelper::unauthorized('Authentication required.');
        }

        $operator = $request->user();

        // Check if operator has any of the required roles
        $hasRole = false;
        foreach ($roles as $role) {
            if ($operator->hasRole($role)) {
                $hasRole = true;
                break;
            }
        }

        if (! $hasRole) {
            return ResponseHelper::forbidden(
                'Insufficient permissions. Required roles: '.implode(', ', $roles)
            );
        }

        return $next($request);
    }
}
