<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        $activeRoleId = session('active_role_id');

        // Check whether selected role is actually assigned and active.
        $currentRole = $user->activeRoles()
            ->where('roles.id', $activeRoleId)
            ->first();

        if (!$currentRole) {
            session()->forget('active_role_id');

            return redirect()
                ->route('dashboard.roles.index')
                ->with('error', 'Please select an active role.');
        }

        // Check permitted role slugs.
        if (!empty($roles) && !in_array($currentRole->slug, $roles, true)) {
            abort(403, 'You are not authorized to access this section.');
        }

        return $next($request);
    }
}
