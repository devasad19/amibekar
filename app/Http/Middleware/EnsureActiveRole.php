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

        // বর্তমানে নির্বাচিত Active Role খুঁজুন
        $currentRole = $user->activeRoles()
            ->where('roles.id', $activeRoleId)
            ->first();

        // বর্তমান Role অনুমোদিত না হলে প্রয়োজনীয় Role নির্বাচন করুন
        if (
            !$currentRole ||
            (!empty($roles) && !in_array($currentRole->slug, $roles, true))
        ) {
            $permittedRole = null;

            if (!empty($roles)) {
                $permittedRole = $user->activeRoles()
                    ->whereIn('roles.slug', $roles)
                    ->first();
            }

            if ($permittedRole) {
                session([
                    'active_role_id' => $permittedRole->id,
                ]);

                $currentRole = $permittedRole;
            } else {
                if (!$currentRole) {
                    session()->forget('active_role_id');

                    return redirect()
                        ->route('dashboard.roles.index')
                        ->with('error', 'অনুগ্রহ করে একটি সক্রিয় Role নির্বাচন করুন।');
                }

                abort(403, 'এই অংশে প্রবেশের অনুমতি আপনার নেই।');
            }
        }

        return $next($request);
    }
}
