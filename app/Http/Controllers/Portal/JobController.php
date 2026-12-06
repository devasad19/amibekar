<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Job;
use App\Models\Location;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with([
            'organization',
            'category',
            'location',
        ])->where('status', 'published');

        // Search by job title or description
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        // Employment type filter
        if ($request->filled('employment_type')) {
            $query->where(
                'employment_type',
                $request->employment_type
            );
        }

        $query->where(function ($q) {
            $q->whereNull('application_deadline')
                ->orWhereDate('application_deadline', '>=', today());
        });

        $jobs = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('type', 'job')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $locations = Location::where('is_active', true)
            ->whereIn('type', ['district', 'upazila'])
            ->orderBy('name')
            ->get();

        return view('portal.jobs.index', compact(
            'jobs',
            'categories',
            'locations'
        ));
    }

    public function show(string $slug)
    {
        $job = Job::with([
            'organization',
            'category',
            'location',
            'poster',
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        if (
            !$job->application_deadline ||
            $job->application_deadline->gte(today())
        ) {
            $job->increment('views');
        }

        return view('portal.jobs.show', compact('job'));
    }
}