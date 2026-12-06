<?php

namespace App\Http\View\Composers;

use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class DashboardSidebarComposer
{
    public function compose($view): void
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        $activeRoleId = (int) session('active_role_id');

        $role = $user->activeRoles
            ->firstWhere('id', $activeRoleId);

        if (!$role) {
            $role = $user->activeRoles->first();
        }

        if (!$role) {
            $view->with([
                'sidebarRole' => null,
                'sidebarGroups' => collect(),
            ]);

            return;
        }

        $modules = $role->modules()
            ->wherePivot('can_view', true)
            ->where('modules.is_active', true)
            ->orderByPivot('sort_order')
            ->orderBy('modules.sort_order')
            ->get();

        $groups = $modules->whereNull('parent_id');

        foreach ($groups as $group) {
            $children = $modules->where(
                'parent_id',
                $group->id
            )->values();

            $group->setRelation('visibleChildren', $children);
        }

        $view->with([
            'sidebarRole' => $role,
            'sidebarGroups' => $groups->values(),
        ]);
    }
}
