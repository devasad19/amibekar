<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Role;
use App\Models\RoleProfile;
use Illuminate\Http\Request;

class JobSeekerDashboardController extends Controller
{
    public function index(Request $request)
    {

        $user = $request->user();

        $role = Role::where('slug', 'job-seeker')->firstOrFail();

        // চাকরিপ্রার্থীর প্রোফাইল
        $roleProfile = RoleProfile::where('user_id', $user->id)
            ->where('role_id', $role->id)
            ->first();

        // নিজের সব আবেদন
        $applications = JobApplication::where('user_id', $user->id);

        $totalApplications = (clone $applications)->count();

        $pendingApplications = (clone $applications)
            ->where('status', 'pending')
            ->count();

        $selectedApplications = (clone $applications)
            ->where('status', 'selected')
            ->count();

        // সর্বশেষ আবেদন
        $recentApplications = JobApplication::where('user_id', $user->id)
            ->with(['job.organization'])
            ->latest('applied_at')
            ->latest()
            ->take(5)
            ->get();

        // CV-এর অবস্থা
        $profileData = $roleProfile?->data ?? [];

        $hasCv = !empty($profileData['cv_file']);

        return view('dashboard.roles.dashboards.job-seeker', [
            'user' => $user,
            'role' => $role,
            'roleProfile' => $roleProfile,
            'totalApplications' => $totalApplications,
            'pendingApplications' => $pendingApplications,
            'selectedApplications' => $selectedApplications,
            'recentApplications' => $recentApplications,
            'hasCv' => $hasCv,
        ]);
    }

    // নিজের আবেদনসমূহ
    public function applications(Request $request)
    {
        $applications = JobApplication::where('user_id', $request->user()->id)
            ->with(['job.organization', 'job.category', 'job.location'])
            ->latest('applied_at')
            ->paginate(15);

        return view('dashboard.job-seeker.applications.index', compact(
            'applications'
        ));
    }
}
