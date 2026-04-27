<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Usage in routes:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,receptionist')   // any of these roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        foreach ($roles as $role) {
            if ($this->userHasRole($user, $role)) {
                return $next($request);
            }
        }

        return response()->json([
            'message' => 'Forbidden. Required role: ' . implode(' or ', $roles),
        ], 403);
    }

    private function userHasRole($user, string $role): bool
    {
        return match ($role) {
            'admin'       => (bool) $user->is_admin,
            'receptionist'=> (bool) $user->is_receptionist,
            'staff'       => (bool) $user->is_admin || (bool) $user->is_receptionist,
            'customer'    => ! $user->is_admin && ! $user->is_receptionist,
            default       => false,
        };
    }
}
