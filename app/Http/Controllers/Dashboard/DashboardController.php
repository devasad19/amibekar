<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $activeRoles = $user->activeRoles;

        $currentRole = $activeRoles->firstWhere(
            'id',
            (int) session('active_role_id')
        );

        if (!$currentRole) {
            $currentRole = $activeRoles->first();

            if ($currentRole) {
                session([
                    'active_role_id' => $currentRole->id
                ]);
            }
        }

        if (!$currentRole) {
            return redirect()->route('dashboard.roles.index');
        }

        $dashboardSetting = $currentRole->dashboardSetting;

        return view('dashboard.index', compact(
            'user',
            'activeRoles',
            'currentRole',
            'dashboardSetting'
        ));
    }
}
