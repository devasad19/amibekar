<?php

namespace App\Http\Controllers;

use App\Models\WorkPost;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LocalWorkController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        $stats = [
            'my_posts' => WorkPost::where('posted_by', $userId)->count(),

            'published' => WorkPost::where('posted_by', $userId)
                ->where('status', 'published')->count(),

            'applications_received' => \App\Models\WorkApplication::whereHas(
                'workPost',
                fn ($q) => $q->where('posted_by', $userId)
            )->count(),

            'my_applications' => auth()->user()
                ->workApplications()->count(),
        ];

        $recentPosts = WorkPost::where('posted_by', $userId)
            ->withCount('applications')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.worker.index', compact(
            'stats',
            'recentPosts'
        ));
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'work_type' => ['nullable', 'string', 'max:50'],
            'location_id' => ['nullable', 'integer'],
            'payment_type' => ['nullable', 'in:fixed,daily,hourly,negotiable'],
        ]);

        $works = WorkPost::published()
            ->with(['poster', 'location', 'category'])
            ->withCount('applications')

            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })

            ->when($filters['work_type'] ?? null, function ($query, $type) {
                $query->where('work_type', $type);
            })

            ->when($filters['location_id'] ?? null, function ($query, $locationId) {
                $query->where('location_id', $locationId);
            })

            ->when($filters['payment_type'] ?? null, function ($query, $type) {
                $query->where('payment_type', $type);
            })

            ->where(function ($query) {
                $query->whereNull('application_deadline')
                    ->orWhereDate('application_deadline', '>=', today());
            })

            ->latest()
            ->paginate(12)
            ->withQueryString();

        $locations = Location::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.worker.works.index', compact(
            'works',
            'locations',
            'filters'
        ));
    }

    public function show(WorkPost $work)
    {
        abort_unless($work->status === 'published', 404);

        $work->increment('views');

        $work->load([
            'poster',
            'location',
            'category',
            'applications',
        ]);

        $hasApplied = $work->applications()
            ->where('user_id', auth()->id())
            ->exists();

        $isOwner = $work->posted_by === auth()->id();

        return view('dashboard.worker.works.show', compact(
            'work',
            'hasApplied',
            'isOwner'
        ));
    }

    public function create()
    {
        $categories = Category::where('type', 'work')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $locations = Location::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.worker.my-works.create', compact(
            'categories',
            'locations'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateWork($request);

        $validated['posted_by'] = auth()->id();
        $validated['organization_id'] = null;
        $validated['slug'] = Str::slug($validated['title'])
            . '-' . Str::lower(Str::random(6));
        $validated['status'] = 'published';

        WorkPost::create($validated);

        return redirect()
            ->route('dashboard.worker.my-works.index')
            ->with('success', 'আপনার কাজের পোস্ট সফলভাবে প্রকাশিত হয়েছে।');
    }

    public function myWorks()
    {
        $works = WorkPost::where('posted_by', auth()->id())
            ->withCount('applications')
            ->latest()
            ->paginate(15);

        return view('dashboard.worker.my-works.index', compact('works'));
    }

    public function edit(WorkPost $work)
    {
        $this->authorizeOwner($work);

        $categories = Category::where('type', 'work')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $locations = Location::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.worker.my-works.edit', compact(
            'work',
            'categories',
            'locations'
        ));
    }

    public function update(Request $request, WorkPost $work)
    {
        $this->authorizeOwner($work);

        $validated = $this->validateWork($request);

        $work->update($validated);

        return redirect()
            ->route('dashboard.worker.my-works.index')
            ->with('success', 'কাজের পোস্ট আপডেট হয়েছে।');
    }

    public function destroy(WorkPost $work)
    {
        $this->authorizeOwner($work);

        $work->delete();

        return back()->with('success', 'কাজের পোস্ট মুছে ফেলা হয়েছে।');
    }

    private function authorizeOwner(WorkPost $work): void
    {
        abort_unless(
            (int) $work->posted_by === (int) auth()->id(),
            403
        );
    }

    private function validateWork(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],

            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],

            'location_id' => [
                'nullable',
                'exists:locations,id',
            ],

            'work_type' => [
                'nullable',
                'in:daily,part_time,full_time,contract,project,service',
            ],

            'payment_type' => [
                'required',
                'in:fixed,daily,hourly,negotiable',
            ],

            'payment_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'workers_needed' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],

            'work_date' => [
                'nullable',
                'date',
            ],

            'application_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'contact_phone' => [
                'nullable',
                'string',
                'max:20',
            ],
        ], [
            'title.required' => 'কাজের শিরোনাম লিখুন।',
            'description.required' => 'কাজের বিস্তারিত বিবরণ লিখুন।',
            'description.min' => 'বিবরণ কমপক্ষে ২০ অক্ষরের হতে হবে।',
            'payment_type.required' => 'পারিশ্রমিকের ধরন নির্বাচন করুন।',
            'workers_needed.required' => 'কতজন কর্মী প্রয়োজন তা লিখুন।',
            'application_deadline.after_or_equal' => 'আবেদনের শেষ তারিখ আজকের আগের হতে পারবে না।',
        ]);
    }
}
