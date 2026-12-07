<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Job;
use App\Models\Location;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\RoleProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployerJobController extends Controller
{
    /**
     * Employer-এর Organization এবং Profile যাচাই।
     */
    private function employerOrganization()
    {
        $user = auth()->user();

        $employerRole = Role::where('slug', 'employer')->firstOrFail();

        $isActive = $user->activeRoles()
            ->where('roles.id', $employerRole->id)
            ->exists();

        abort_unless($isActive, 403);

        $profile = RoleProfile::where('user_id', $user->id)
            ->where('role_id', $employerRole->id)
            ->first();

        if (!$profile || empty($profile->data['company_name'])) {
            return redirect()->route('dashboard.roles.setup', [
                'role' => 'employer',
            ]);
        }

        $membership = OrganizationUser::with('organization')
            ->where('user_id', $user->id)
            ->where('role', 'owner')
            ->where('status', 'active')
            ->first();

        if (!$membership || !$membership->organization) {
            return redirect()->route('dashboard.roles.setup', [
                'role' => 'employer',
            ])->with('error', 'প্রতিষ্ঠানের প্রোফাইল সম্পূর্ণ করুন।');
        }

        return $membership->organization;
    }

    /**
     * Job list.
     */
    public function index()
    {
        $organization = $this->employerOrganization();

        if ($organization instanceof \Illuminate\Http\RedirectResponse) {
            return $organization;
        }

        $jobs = Job::where('organization_id', $organization->id)
            ->latest()
            ->paginate(15);

        return view('dashboard.employer.jobs.index', compact(
            'organization',
            'jobs'
        ));
    }

    /**
     * Create form.
     */
    public function create()
    {
        $organization = $this->employerOrganization();

        if ($organization instanceof \Illuminate\Http\RedirectResponse) {
            return $organization;
        }

        $categories = Category::where('type', 'job')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('type', 'job')
                    ->where('is_active', true)
                    ->orderBy('name');
            }])
            ->orderBy('name')
            ->get();

        $locations = Location::where('type', 'district')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.employer.jobs.create', compact(
            'organization',
            'categories',
            'locations'
        ));
    }

    /**
     * Store new job.
     */
    public function store(Request $request)
    {
        $organization = $this->employerOrganization();

        if ($organization instanceof \Illuminate\Http\RedirectResponse) {
            return $organization;
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('type', 'job')
                    ->where('is_active', true),
            ],

            'location_id' => [
                'nullable',
                'integer',
                Rule::exists('locations', 'id')
                    ->where('type', 'district')
                    ->where('is_active', true),
            ],

            'description' => ['required', 'string', 'min:30'],

            'requirements_text' => ['nullable', 'string'],
            'benefits_text' => ['nullable', 'string'],

            'employment_type' => [
                'required',
                Rule::in([
                    'full_time',
                    'part_time',
                    'contract',
                    'temporary',
                    'internship',
                    'daily',
                    'project',
                ]),
            ],

            'workplace_type' => [
                'required',
                Rule::in(['onsite', 'remote', 'hybrid']),
            ],

            'education_level' => ['nullable', 'string', 'max:100'],

            'experience_min_years' => [
                'nullable', 'integer', 'min:0', 'max:60',
            ],

            'experience_max_years' => [
                'nullable', 'integer', 'min:0', 'max:60',
            ],

            'age_min' => ['nullable', 'integer', 'min:14', 'max:100'],
            'age_max' => ['nullable', 'integer', 'min:14', 'max:100'],

            'gender_preference' => [
                'required',
                Rule::in(['any', 'male', 'female']),
            ],

            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0'],

            'salary_period' => [
                'nullable',
                Rule::in([
                    'hourly',
                    'daily',
                    'weekly',
                    'monthly',
                    'yearly',
                ]),
            ],

            'salary_negotiable' => ['nullable', 'boolean'],

            'vacancies' => ['required', 'integer', 'min:1', 'max:10000'],

            'application_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'application_method' => [
                'required',
                Rule::in(['platform', 'email', 'external']),
            ],

            'application_email' => [
                'nullable',
                'required_if:application_method,email',
                'email',
                'max:255',
            ],

            'application_url' => [
                'nullable',
                'required_if:application_method,external',
                'url',
                'max:2048',
            ],

            'application_instructions' => ['nullable', 'string'],

            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],

            'submit_action' => [
                'required',
                Rule::in(['draft', 'review']),
            ],
        ], [
            'title.required' => 'চাকরির পদবির নাম লিখুন।',
            'category_id.required' => 'চাকরির বিভাগ নির্বাচন করুন।',
            'location_id.exists' => 'সঠিক জেলা নির্বাচন করুন।',
            'description.required' => 'চাকরির বিস্তারিত বিবরণ লিখুন।',
            'description.min' => 'চাকরির বিবরণ কমপক্ষে ৩০ অক্ষরের হতে হবে।',
            'employment_type.required' => 'চাকরির ধরন নির্বাচন করুন।',
            'workplace_type.required' => 'কর্মস্থল নির্বাচন করুন।',
            'vacancies.required' => 'পদসংখ্যা লিখুন।',
            'application_deadline.after_or_equal' => 'আবেদনের শেষ তারিখ আজকের আগের হতে পারবে না।',
            'application_email.required_if' => 'আবেদনের ইমেইল ঠিকানা দিন।',
            'application_url.required_if' => 'আবেদনের ওয়েবসাইট লিংক দিন।',
        ]);

        if (
            $validated['experience_min_years'] !== null &&
            $validated['experience_max_years'] !== null &&
            $validated['experience_min_years'] > $validated['experience_max_years']
        ) {
            return back()
                ->withErrors([
                    'experience_max_years' => 'সর্বোচ্চ অভিজ্ঞতা সর্বনিম্ন অভিজ্ঞতার চেয়ে কম হতে পারবে না।',
                ])
                ->withInput();
        }

        if (
            $validated['age_min'] !== null &&
            $validated['age_max'] !== null &&
            $validated['age_min'] > $validated['age_max']
        ) {
            return back()
                ->withErrors([
                    'age_max' => 'সর্বোচ্চ বয়স সর্বনিম্ন বয়সের চেয়ে কম হতে পারবে না।',
                ])
                ->withInput();
        }

        if (
            $validated['salary_min'] !== null &&
            $validated['salary_max'] !== null &&
            $validated['salary_min'] > $validated['salary_max']
        ) {
            return back()
                ->withErrors([
                    'salary_max' => 'সর্বোচ্চ বেতন সর্বনিম্ন বেতনের চেয়ে কম হতে পারবে না।',
                ])
                ->withInput();
        }

        $slugBase = Str::slug($validated['title']) ?: 'job';

        $requirements = collect(preg_split(
            '/\r\n|\r|\n/',
            $validated['requirements_text'] ?? ''
        ))->map(fn ($item) => trim($item))
          ->filter()
          ->values()
          ->all();

        $benefits = collect(preg_split(
            '/\r\n|\r|\n/',
            $validated['benefits_text'] ?? ''
        ))->map(fn ($item) => trim($item))
          ->filter()
          ->values()
          ->all();

        $job = Job::create([
            'organization_id' => $organization->id,
            'posted_by' => auth()->id(),

            'category_id' => $validated['category_id'],
            'location_id' => $validated['location_id'] ?? null,

            'title' => $validated['title'],
            'slug' => $slugBase . '-' . Str::lower(Str::random(8)),
            'description' => $validated['description'],

            'requirements' => $requirements,
            'benefits' => $benefits,

            'employment_type' => $validated['employment_type'],
            'workplace_type' => $validated['workplace_type'],

            'education_level' => $validated['education_level'] ?? null,

            'experience_min_years' => $validated['experience_min_years'] ?? null,
            'experience_max_years' => $validated['experience_max_years'] ?? null,

            'age_min' => $validated['age_min'] ?? null,
            'age_max' => $validated['age_max'] ?? null,

            'gender_preference' => $validated['gender_preference'],

            'salary_min' => $validated['salary_min'] ?? null,
            'salary_max' => $validated['salary_max'] ?? null,
            'salary_period' => $validated['salary_period'] ?? null,
            'salary_negotiable' => $request->boolean('salary_negotiable'),

            'vacancies' => $validated['vacancies'],
            'application_deadline' => $validated['application_deadline'] ?? null,

            'application_method' => $validated['application_method'],
            'application_email' => $validated['application_email'] ?? null,
            'application_url' => $validated['application_url'] ?? null,
            'application_instructions' => $validated['application_instructions'] ?? null,

            'contact_person' => $validated['contact_person'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,

            'status' => $validated['submit_action'] === 'draft'
                ? 'draft'
                : 'published',
            'published_at' => now(),
            'approved_at' => now(),
            'approved_by' => auth()->id(),


        ]);

        return redirect()
            ->route('dashboard.employer.jobs.index')
            ->with(
                'success',
                $job->status === 'draft'
                    ? 'চাকরির বিজ্ঞপ্তি খসড়া হিসেবে সংরক্ষণ হয়েছে।'
                    : 'চাকরির বিজ্ঞপ্তি অনুমোদনের জন্য জমা হয়েছে।'
            );
    }

    /**
     * Edit job.
     */
    public function edit(Job $job)
    {
        $organization = $this->employerOrganization();

        if ($organization instanceof \Illuminate\Http\RedirectResponse) {
            return $organization;
        }

        abort_unless($job->organization_id === $organization->id, 403);

        $categories = Category::where('type', 'job')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('type', 'job')
                    ->where('is_active', true)
                    ->orderBy('name');
            }])
            ->orderBy('name')
            ->get();

        $locations = Location::where('type', 'district')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.employer.jobs.edit', compact(
            'organization',
            'job',
            'categories',
            'locations'
        ));
    }

    /**
     * Update job.
     */
    public function update(Request $request, Job $job)
    {
        $organization = $this->employerOrganization();

        if ($organization instanceof \Illuminate\Http\RedirectResponse) {
            return $organization;
        }

        abort_unless($job->organization_id === $organization->id, 403);

        // Edit Form-এর জন্য একই validation ও update logic পরের ধাপে
        // create/store Form-এর সঙ্গে reuse করা হবে।

        return back()->with(
            'error',
            'চাকরি সম্পাদনার ফিচারটি পরবর্তী ধাপে যুক্ত করা হবে।'
        );
    }

    /**
     * Delete job.
     */
    public function destroy(Job $job)
    {
        $organization = $this->employerOrganization();

        if ($organization instanceof \Illuminate\Http\RedirectResponse) {
            return $organization;
        }

        abort_unless($job->organization_id === $organization->id, 403);

        $job->delete();

        return redirect()
            ->route('dashboard.employer.jobs.index')
            ->with('success', 'চাকরির বিজ্ঞপ্তি মুছে ফেলা হয়েছে।');
    }
}