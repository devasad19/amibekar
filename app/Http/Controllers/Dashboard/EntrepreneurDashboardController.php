<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EntrepreneurDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // উদ্যোক্তার Role Profile
        $roleProfile = $user->roleProfiles()
            ->whereHas('role', function ($query) {
                $query->where('slug', 'entrepreneur');
            })
            ->first();

        return view('dashboard.entrepreneur.index', compact(
            'user',
            'roleProfile'
        ));
    }
}
