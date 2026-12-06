<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Location;
use App\Models\WorkPost;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkPost::with([
            'poster',
            'organization',
            'category',
            'location',
        ])->where('status', 'published');

        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        if ($request->filled('work_type')) {
            $query->where('work_type', $request->work_type);
        }

        $query->where(function ($q) {
            $q->whereNull('application_deadline')
                ->orWhereDate('application_deadline', '>=', today());
        });

        $works = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('type', 'work')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $locations = Location::where('is_active', true)
            ->whereIn('type', ['district', 'upazila'])
            ->orderBy('name')
            ->get();

        return view('portal.works.index', compact(
            'works',
            'categories',
            'locations'
        ));
    }

    public function show(string $slug)
    {
        $work = WorkPost::with([
            'poster',
            'organization',
            'category',
            'location',
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        if (
            !$work->application_deadline ||
            $work->application_deadline->gte(today())
        ) {
            $work->increment('views');
        }

        return view('portal.works.show', compact('work'));
    }
}