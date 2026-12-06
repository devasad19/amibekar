<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ModuleController extends Controller
{
    public function show(Request $request, Module $module)
    {
        $user = $request->user();

        $activeRole = $user->activeRoles->firstWhere(
            'id',
            (int) session('active_role_id')
        );

        if (!$activeRole) {
            return redirect()->route('dashboard.roles.index');
        }

        if (!$module->is_active) {
            abort(404);
        }

        $hasAccess = $activeRole->modules()
            ->where('modules.id', $module->id)
            ->wherePivot('can_view', true)
            ->exists();

        if (!$hasAccess || $module->parent_id === null) {
            throw new AccessDeniedHttpException(
                'এই মডিউল ব্যবহারের অনুমতি নেই।'
            );
        }

        return view('dashboard.modules.show', [
            'user' => $user,
            'currentRole' => $activeRole,
            'module' => $module,
            'content' => $module->page_content ?? [],
            'design' => $module->design_settings ?? [],
        ]);
    }
}
