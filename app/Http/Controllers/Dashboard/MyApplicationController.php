<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\BusinessApplication;
use Illuminate\Http\Request;

class MyApplicationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // চাকরির আবেদন
        $jobApplications = JobApplication::with(['job.organization'])
            ->where('user_id', $user->id)
            ->latest('applied_at')
            ->paginate(10, ['*'], 'jobs_page')
            ->withQueryString();

        // ব্যবসার সুযোগ ও পার্টনারশিপের আবেদন
        $businessApplications = BusinessApplication::with([
                'businessPost.category',
            ])
            ->where('user_id', $user->id)
            ->latest('applied_at')
            ->paginate(10, ['*'], 'business_page')
            ->withQueryString();

        $jobCounts = JobApplication::where('user_id', $user->id)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN status = 'shortlisted' THEN 1 ELSE 0 END) as shortlisted")
            ->selectRaw("SUM(CASE WHEN status = 'selected' THEN 1 ELSE 0 END) as selected")
            ->selectRaw("SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected")
            ->first();

        $businessCounts = BusinessApplication::where('user_id', $user->id)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN status = 'reviewed' THEN 1 ELSE 0 END) as reviewed")
            ->selectRaw("SUM(CASE WHEN status = 'shortlisted' THEN 1 ELSE 0 END) as shortlisted")
            ->selectRaw("SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as accepted")
            ->selectRaw("SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected")
            ->first();

        return view('dashboard.my-applications.index', compact(
            'jobApplications',
            'businessApplications',
            'jobCounts',
            'businessCounts'
        ));
    }
}
