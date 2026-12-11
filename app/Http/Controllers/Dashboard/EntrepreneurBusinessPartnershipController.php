<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BusinessPost;
use App\Models\BusinessApplication;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EntrepreneurBusinessPartnershipController extends Controller
{
    private function categories()
    {
        return Category::where('type', 'business_partnership')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function index(Request $request)
    {
        $query = BusinessPost::with('category')
            ->withCount('applications')
            ->where('user_id', auth()->id())
            ->where('post_type', 'partnership');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $posts = $query->latest()->paginate(12)->withQueryString();

        $baseQuery = BusinessPost::where('user_id', auth()->id())
            ->where('post_type', 'partnership');

        $counts = [
            'total' => (clone $baseQuery)->count(),
            'published' => (clone $baseQuery)->where('status', 'published')->count(),
            'draft' => (clone $baseQuery)->where('status', 'draft')->count(),

            'applications' => BusinessApplication::whereHas(
                'businessPost',
                fn ($q) => $q->where('user_id', auth()->id())
                    ->where('post_type', 'partnership')
            )->count(),
        ];

        return view(
            'dashboard.entrepreneur.partnerships.index',
            compact('posts', 'counts')
        );
    }

    public function create()
    {
        $categories = $this->categories();

        return view(
            'dashboard.entrepreneur.partnerships.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);

        $validated['user_id'] = auth()->id();
        $validated['post_type'] = 'partnership';
        $validated['slug'] = $this->generateSlug($validated['title']);
        $validated['investment_required'] = $request->boolean('investment_required');

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        BusinessPost::create($validated);

        return redirect()
            ->route('dashboard.entrepreneur.partnerships.index')
            ->with('success', 'ব্যবসায়িক সহযোগিতার পোস্ট সফলভাবে প্রকাশ করা হয়েছে।');
    }

    public function edit(BusinessPost $businessPost)
    {
        $this->authorizePost($businessPost);

        $categories = $this->categories();

        return view(
            'dashboard.entrepreneur.partnerships.edit',
            compact('businessPost', 'categories')
        );
    }

    public function update(Request $request, BusinessPost $businessPost)
    {
        $this->authorizePost($businessPost);

        $validated = $this->validatePost($request);

        $validated['investment_required'] = $request->boolean('investment_required');

        if ($validated['status'] === 'published' && !$businessPost->published_at) {
            $validated['published_at'] = now();
        }

        $businessPost->update($validated);

        return redirect()
            ->route('dashboard.entrepreneur.partnerships.index')
            ->with('success', 'ব্যবসায়িক সহযোগিতার পোস্ট আপডেট করা হয়েছে।');
    }

    public function updateStatus(Request $request, BusinessPost $businessPost)
    {
        $this->authorizePost($businessPost);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'paused', 'closed']),
            ],
        ]);

        $data = ['status' => $validated['status']];

        if ($validated['status'] === 'published' && !$businessPost->published_at) {
            $data['published_at'] = now();
        }

        $businessPost->update($data);

        return back()->with('success', 'পোস্টের অবস্থা পরিবর্তন করা হয়েছে।');
    }

    public function destroy(BusinessPost $businessPost)
    {
        $this->authorizePost($businessPost);

        if ($businessPost->applications()->exists()) {
            return back()->with(
                'error',
                'এই পোস্টে আবেদন রয়েছে। তাই এটি মুছে ফেলা যাবে না।'
            );
        }

        $businessPost->delete();

        return back()->with('success', 'পোস্টটি মুছে ফেলা হয়েছে।');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(
                    fn ($query) => $query
                        ->where('type', 'business_partnership')
                        ->where('is_active', true)
                ),
            ],

            'title' => ['required', 'string', 'max:200'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:20000'],
            'location' => ['nullable', 'string', 'max:255'],
'contact_name' => ['nullable', 'string', 'max:150'],
'contact_phone' => ['nullable', 'string', 'max:30'],
'contact_whatsapp' => ['nullable', 'string', 'max:30'],
'contact_email' => ['nullable', 'email', 'max:150'],
            'investment_min' => ['nullable', 'numeric', 'min:0'],
            'investment_max' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:investment_min',
            ],

            'investment_required' => ['nullable', 'boolean'],
            'application_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published', 'paused', 'closed']),
            ],
        ], [
            'category_id.required' => 'সহযোগিতার ধরন নির্বাচন করুন।',
            'category_id.exists' => 'সঠিক সহযোগিতার ধরন নির্বাচন করুন।',
            'title.required' => 'পোস্টের শিরোনাম লিখুন।',
            'description.required' => 'বিস্তারিত বিবরণ লিখুন।',
            'investment_max.gte' => 'সর্বোচ্চ বিনিয়োগ সর্বনিম্ন বিনিয়োগের চেয়ে কম হতে পারবে না।',
            'application_deadline.after_or_equal' => 'আবেদনের শেষ তারিখ আজকের আগের হতে পারবে না।',
        ]);
    }

    private function authorizePost(BusinessPost $businessPost): void
    {
        abort_unless(
            $businessPost->user_id === auth()->id()
            && $businessPost->post_type === 'partnership',
            403
        );
    }

    private function generateSlug(string $title): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'partnership';
        }

        $base = 'partnership-' . $base;

        $slug = $base;
        $counter = 1;

        while (BusinessPost::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
