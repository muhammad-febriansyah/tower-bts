<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission - Single permission or multiple separated by |
     * @param  string  $type - 'any' (default) or 'all'
     */
    public function handle(Request $request, Closure $next, string $permission, string $type = 'any'): Response
    {
        // Check if user is authenticated
        if (!$request->user()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated',
                ], 401);
            }
            return redirect()->route('login');
        }

        // Split multiple permissions by |
        $permissions = explode('|', $permission);

        // Check permissions based on type
        $hasAccess = false;

        if ($type === 'all') {
            // User must have ALL permissions
            $hasAccess = $request->user()->hasAllPermissions($permissions);
        } else {
            // User must have ANY of the permissions (default)
            $hasAccess = $request->user()->hasAnyPermission($permissions);
        }

        // Deny access if user doesn't have required permissions
        if (!$hasAccess) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized. You do not have the required permission.',
                    'required_permissions' => $permissions,
                    'type' => $type,
                ], 403);
            }

            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
