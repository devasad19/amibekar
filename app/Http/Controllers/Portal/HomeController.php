<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Job;
use App\Models\WorkPost;

class HomeController extends Controller
{
    public function index()
    {
        $latestJobs = Job::with(['organization', 'location', 'category'])
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('application_deadline')
                    ->orWhereDate('application_deadline', '>=', today());
            })
            ->latest()
            ->take(6)
            ->get();

        $latestWorks = WorkPost::with(['poster', 'location', 'category'])
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('application_deadline')
                    ->orWhereDate('application_deadline', '>=', today());
            })
            ->latest()
            ->take(6)
            ->get();

        $jobCount = Job::where('status', 'published')->count();

        $workCount = WorkPost::where('status', 'published')->count();

        $jobCategories = Category::where('type', 'job')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->withCount('jobs')
            ->orderBy('name')
            ->take(8)
            ->get();

        return view('portal.home', compact(
            'latestJobs',
            'latestWorks',
            'jobCount',
            'workCount',
            'jobCategories'
        ));
    }
}