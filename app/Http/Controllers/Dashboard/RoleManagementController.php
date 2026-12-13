<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\RoleProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use App\Services\EmployerOrganizationService;

  

class RoleManagementController extends Controller
{
    /**
     * সব Role দেখাবে
     */
 public function index()
{
    $user = auth()->user();

    $roleGroups = [
        [
            'title' => 'চাকরি ও নিয়োগ',
            'description' => 'চাকরি খুঁজুন, জীবনবৃত্তান্ত তৈরি করুন অথবা কর্মী নিয়োগ করুন।',
            'icon' => 'briefcase-business',
            'roles' => [
                'job-seeker' => [
                    'label' => 'চাকরিপ্রার্থী',
                    'description' => 'চাকরি খোঁজা, আবেদন ও জীবনবৃত্তান্ত তৈরি করুন।',
                    'icon' => 'user-round-search',
                ],
                'employer' => [
                    'label' => 'নিয়োগদাতা',
                    'description' => 'চাকরির বিজ্ঞপ্তি প্রকাশ ও প্রার্থী নির্বাচন করুন।',
                    'icon' => 'building-2',
                ],
            ],
        ],
        [
            'title' => 'স্থানীয় ও দৈনিক কাজ',
            'description' => 'স্থানীয় কাজ খুঁজুন এবং নিজের দক্ষতা ও সেবা তুলে ধরুন।',
            'icon' => 'hard-hat',
            'roles' => [
                'worker' => [
                    'label' => 'কর্মী',
                    'description' => 'দৈনিক কাজ, স্থানীয় কাজ ও সেবার সুযোগ খুঁজুন।',
                    'icon' => 'wrench',
                ],
            ],
        ],
        [
            'title' => 'কোর্স ও দক্ষতা উন্নয়ন',
            'description' => 'শিখুন, দক্ষতা বাড়ান অথবা অন্যদের প্রশিক্ষণ দিন।',
            'icon' => 'graduation-cap',
            'roles' => [
                'learner' => [
                    'label' => 'শিক্ষার্থী',
                    'description' => 'কোর্সে অংশ নিন এবং নতুন দক্ষতা অর্জন করুন।',
                    'icon' => 'book-open',
                ],
                'trainer' => [
                    'label' => 'প্রশিক্ষক',
                    'description' => 'নিজের দক্ষতা অনুযায়ী প্রশিক্ষণ ও কোর্স পরিচালনা করুন।',
                    'icon' => 'presentation',
                ],
            ],
        ],
        [
            'title' => 'ব্যবসা, পণ্য ও সহযোগিতা',
            'description' => 'নিজের ব্যবসা পরিচিত করুন, পণ্য ও ব্যবসার সুযোগ তুলে ধরুন।',
            'icon' => 'store',
            'roles' => [
                'entrepreneur' => [
                    'label' => 'উদ্যোক্তা',
                    'description' => 'ব্যবসার পরিচিতি, পণ্য ও সহযোগিতার সুযোগ পরিচালনা করুন।',
                    'icon' => 'lightbulb',
                ],
            ],
        ],
        [
            'title' => 'অর্থায়ন, বিনিয়োগ ও পার্টনারশিপ',
            'description' => 'বিনিয়োগ করুন অথবা নিজের উদ্যোগের জন্য বিনিয়োগ খুঁজুন।',
            'icon' => 'hand-coins',
            'roles' => [
                'investor' => [
                    'label' => 'বিনিয়োগকারী',
                    'description' => 'বিনিয়োগের ক্ষেত্র, বাজেট ও শর্ত অনুযায়ী ব্যবসা খুঁজুন।',
                    'icon' => 'chart-no-axes-combined',
                ],
                'seeking-investment' => [
                    'label' => 'বিনিয়োগ খুঁজছি',
                    'description' => 'নিজের ব্যবসা শুরু বা সম্প্রসারণের জন্য বিনিয়োগকারী খুঁজুন।',
                    'icon' => 'hand-coins',
                ],
            ],
        ],
    ];

    $slugs = collect($roleGroups)
        ->flatMap(fn ($group) => array_keys($group['roles']))
        ->unique()
        ->values();

    $roles = Role::whereIn('slug', $slugs)
        ->where('is_active', true)
        ->get()
        ->keyBy('slug');

    $activeRoles = $user->activeRoles()->get()->keyBy('id');

    $roleProfiles = RoleProfile::where('user_id', $user->id)
        ->get()
        ->keyBy('role_id');

    foreach ($roleGroups as &$group) {
        foreach ($group['roles'] as $slug => &$item) {
            $role = $roles->get($slug);

            $item['role'] = $role;
            $item['profile'] = $role
                ? $roleProfiles->get($role->id)
                : null;

            $item['is_active'] = $role
                ? $activeRoles->has($role->id)
                : false;
        }

        unset($item);
    }

    unset($group);

    return view('dashboard.roles.index', compact('roleGroups'));
}
 
public function setup(Role $role)
{
    abort_if(
        !$role->is_active || $role->slug === 'admin',
        404
    );

    $views = [
        'job-seeker' => 'dashboard.roles.profiles.job-seeker',
        'worker' => 'dashboard.roles.profiles.worker',
        'employer' => 'dashboard.roles.profiles.employer',
        'entrepreneur' => 'dashboard.roles.profiles.entrepreneur',
        'investor' => 'dashboard.roles.profiles.investor',
        'learner' => 'dashboard.roles.profiles.learner',
        'trainer' => 'dashboard.roles.profiles.trainer',
        'seeking-investment' => 'dashboard.roles.profiles.seeking-investment',
    ];

    $roleLabels = [
        'job-seeker' => 'চাকরিপ্রার্থী',
        'worker' => 'কর্মী',
        'employer' => 'নিয়োগদাতা',
        'entrepreneur' => 'উদ্যোক্তা',
        'investor' => 'বিনিয়োগকারী',
        'learner' => 'শিক্ষার্থী',
        'trainer' => 'প্রশিক্ষক',
        'seeking-investment' => 'বিনিয়োগ প্রত্যাশী',
    ];

    abort_unless(isset($views[$role->slug]), 404);

    $roleProfile = RoleProfile::where('user_id', auth()->id())
        ->where('role_id', $role->id)
        ->first();

    $roleLabel = $roleLabels[$role->slug];

    return view($views[$role->slug], compact(
        'role',
        'roleProfile',
        'roleLabel'
    ));
}

    public function store(Request $request, Role $role)
    {
        abort_if(
            !$role->is_active || $role->slug === 'admin',
            404
        );

        /*
        |--------------------------------------------------------------------------
        | Role-specific validation
        |--------------------------------------------------------------------------
        */

        $rules = match ($role->slug) {

            'job-seeker' => [
                'professional_title' => 'required|string|max:150',
                'career_objective' => 'nullable|string|max:3000',
                'education_level' => 'required|string|max:150',
                'field_of_study' => 'nullable|string|max:150',
                'institution' => 'nullable|string|max:200',
                'passing_year' => 'nullable|integer|min:1950|max:2100',
                'experience_level' => 'required|string|max:100',
                'experience_details' => 'nullable|string|max:3000',
                'skills' => 'required|string|max:2000',
                'preferred_job_type' => 'required|string|max:100',
                'preferred_location' => 'nullable|string|max:200',
                'expected_salary' => 'nullable|numeric|min:0',
                'portfolio_url' => 'nullable|url|max:255',
                'linkedin_url' => 'nullable|url|max:255',
                'cv_file' => 'nullable|file|mimes:pdf|max:5120',
            ],

            'worker' => [
                'profession' => 'required|string|max:150',
                'skills' => 'required|string|max:2000',
                'experience_years' => 'nullable|numeric|min:0|max:60',
                'work_description' => 'required|string|max:3000',
                'work_type' => 'required|string|max:100',
                'service_area' => 'required|string|max:255',
                'availability' => 'required|string|max:100',
                'expected_payment' => 'nullable|numeric|min:0',
                'work_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            ],

            'employer' => [
                'company_name' => 'required|string|max:200',
                'company_type' => 'required|string|max:150',
                'industry' => 'required|string|max:150',
                'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
                'website' => 'nullable|url|max:255',
                'company_email' => 'nullable|email|max:255',
                'company_phone' => 'required|string|max:30',
                'company_address' => 'required|string|max:500',
                'district' => 'required|string|max:100',
                'employee_count' => 'nullable|string|max:100',
                'contact_person' => 'required|string|max:150',
                'designation' => 'nullable|string|max:150',
                'company_description' => 'nullable|string|max:3000',
                'trade_license' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ],

            'entrepreneur' => [
                'business_name' => 'required|string|max:200',
                'business_category' => 'required|string|max:150',
                'business_type' => 'required|string|max:100',
                'business_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
                'established_year' => 'nullable|integer|min:1900|max:2100',
                'business_location' => 'required|string|max:255',
                'products_services' => 'required|string|max:2000',
                'business_description' => 'required|string|max:3000',
                'business_website' => 'nullable|url|max:255',
                'facebook_page' => 'nullable|url|max:255',
                'business_stage' => 'required|string|max:100',
                'team_size' => 'nullable|integer|min:1|max:100000',
                'funding_need' => 'nullable|numeric|min:0',
            ],

            'investor' => [
                'investor_type' => 'required|string|max:100',
                'investment_sectors' => 'required|string|max:2000',
                'minimum_budget' => 'required|numeric|min:0',
                'maximum_budget' => 'required|numeric|gte:minimum_budget',
                'investment_model' => 'required|string|max:150',
                'preferred_location' => 'nullable|string|max:255',
                'investment_horizon' => 'nullable|string|max:100',
                'investment_experience' => 'nullable|string|max:2000',
                'investment_description' => 'required|string|max:3000',
                'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            ],

            'learner' => [
                'current_education' => 'nullable|string|max:150',
                'learning_interests' => 'required|string|max:2000',
                'learning_goal' => 'required|string|max:2000',
                'current_skill_level' => 'required|string|max:100',
                'preferred_learning_mode' => 'required|string|max:100',
                'available_time' => 'nullable|string|max:150',
                'preferred_language' => 'required|string|max:100',
                'portfolio_url' => 'nullable|url|max:255',
            ],

            'trainer' => [
                'expertise' => 'required|string|max:2000',
                'qualification' => 'required|string|max:2000',
                'experience_years' => 'required|numeric|min:0|max:60',
                'training_topics' => 'required|string|max:2000',
                'training_mode' => 'required|string|max:100',
                'training_location' => 'nullable|string|max:255',
                'hourly_fee' => 'nullable|numeric|min:0',
                'trainer_bio' => 'required|string|max:3000',
                'portfolio_url' => 'nullable|url|max:255',
                'trainer_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
                'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ],

            'seeking-investment' => [
                'business_stage' => 'required|string|max:100',
                'investment_sectors' => 'required|string|max:2000',
                'investment_model' => 'required|string|max:150',
                'preferred_location' => 'nullable|string|max:255',
                'business_experience' => 'nullable|string|max:2000',
                'funding_purpose' => 'required|string|max:2000',
                'profile_description' => 'required|string|max:3000',
                'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            ],



            default => abort(404),
        };

        $validated = $request->validate($rules);

        $user = $request->user();

        $fileFields = [
            'job-seeker' => ['cv_file'],
            'worker' => ['work_photo'],
            'employer' => ['company_logo', 'trade_license'],
            'entrepreneur' => ['business_logo'],
            'investor' => ['profile_photo'],
            'learner' => [],
            'trainer' => ['trainer_photo', 'certificate_file'],
            'seeking-investment' => ['profile_photo'],
        ];

        DB::transaction(function () use (
            $user,
            $role,
            $validated,
            $fileFields
        ) {
            $roleProfile = RoleProfile::firstOrNew([
                'user_id' => $user->id,
                'role_id' => $role->id,
            ]);

            $data = $roleProfile->exists
                ? ($roleProfile->data ?? [])
                : [];

            // Text fields update; previous files remain if no new file is uploaded.
            $data = array_merge(
                $data,
                Arr::except($validated, $fileFields[$role->slug])
            );

            foreach ($fileFields[$role->slug] as $field) {
                if (request()->hasFile($field)) {
                    $data[$field] = request()
                        ->file($field)
                        ->store('role-profiles/' . $role->slug, 'public');
                }
            }

            $roleProfile->data = $data;
            $roleProfile->save();


        // Employer হলে Organization তৈরি/আপডেট হবে
        if ($role->slug === 'employer') {
            app(EmployerOrganizationService::class)->sync(
                $user,
                $roleProfile->data
            );
        }


            $existingRole = $user->roles()
                ->where('roles.id', $role->id)
                ->first();

            if (!$existingRole) {
                $user->roles()->attach($role->id, [
                    'status' => 'active',
                    'activated_at' => now(),
                ]);
            } else {
                $user->roles()->updateExistingPivot($role->id, [
                    'status' => 'active',
                    'activated_at' => now(),
                ]);
            }
        });

        $user->roles()->syncWithoutDetaching([
            $role->id => [
                'status' => 'active',
                'activated_at' => now(),
            ],
        ]);

        return redirect()
            ->route('dashboard.roles.show', ['role' => $role->slug])
            ->with('success', 'আপনার প্রোফাইল সফলভাবে সংরক্ষণ হয়েছে।');

    }


  
public function switch(\Illuminate\Http\Request $request)
{
    $request->validate([
        'role_id' => ['required', 'integer', 'exists:roles,id'],
    ]);

    $user = auth()->user();

    // ব্যবহারকারীর সক্রিয় Role যাচাই
    $role = $user->roles()
        ->where('roles.id', $request->role_id)
        ->wherePivot('status', 'active')
        ->first();

    if (!$role) {
        return back()->with('error', 'এই ভূমিকা আপনার জন্য সক্রিয় নয়।');
    }

    // Active Role পরিবর্তন
    session([
        'active_role_id' => $role->id,
    ]);

    // সংশ্লিষ্ট Role Dashboard-এ পাঠানো
    return redirect()
        ->route('dashboard.roles.show', $role)
        ->with('success', 'আপনার ভূমিকা সফলভাবে পরিবর্তন হয়েছে।');
}



 
public function show(Role $role)
{
    $user = auth()->user();

    $hasAccess = $user->activeRoles()
        ->where('roles.id', $role->id)
        ->exists();

    abort_unless($hasAccess, 403);


    $dashboardViews = [

        'job-seeker' => 'dashboard.roles.dashboards.job-seeker',

        'worker' => 'dashboard.roles.dashboards.worker',

        'employer' => 'dashboard.roles.dashboards.employer',

        'entrepreneur' => 'dashboard.roles.dashboards.entrepreneur',

        'investor' => 'dashboard.roles.dashboards.investor',

        'seeking-investment' => 'dashboard.roles.dashboards.seeking-investment',

        'learner' => 'dashboard.roles.dashboards.learner',

        'trainer' => 'dashboard.roles.dashboards.trainer',

    ];


    abort_unless(isset($dashboardViews[$role->slug]), 404);


    $roleProfile = $user->roleProfiles()
        ->where('role_id', $role->id)
        ->first();

    if (!$roleProfile) {
        return redirect()->route('dashboard.roles.setup', [
            'role' => $role->slug,
        ]);
    }


    session(['active_role_id' => $role->id]);


    $roleLabels = [

        'job-seeker' => 'চাকরিপ্রার্থী',

        'worker' => 'কর্মী',

        'employer' => 'নিয়োগদাতা',

        'entrepreneur' => 'উদ্যোক্তা',

        'investor' => 'বিনিয়োগকারী',

        'seeking-investment' => 'বিনিয়োগ প্রত্যাশী',

        'learner' => 'শিক্ষার্থী',

        'trainer' => 'প্রশিক্ষক',

    ];


    $roleLabel = $roleLabels[$role->slug];
    $dashboardView = $dashboardViews[$role->slug];


    // Default Dashboard Data
    $dashboardData = [];


    // Job Seeker Dashboard Data
    if ($role->slug === 'job-seeker') {

        $applications = \App\Models\JobApplication::where(
            'user_id',
            $user->id
        );

        $dashboardData = [

            'totalApplications' => (clone $applications)->count(),

            'pendingApplications' => (clone $applications)
                ->where('status', 'pending')
                ->count(),

            'selectedApplications' => (clone $applications)
                ->where('status', 'selected')
                ->count(),

            'recentApplications' => \App\Models\JobApplication::where(
                'user_id',
                $user->id
            )
                ->with(['job.organization'])
                ->latest('applied_at')
                ->latest()
                ->take(5)
                ->get(),

            'hasCv' => !empty(
                $roleProfile->data['cv_file'] ?? null
            ),

        ];
    }


    // Seeking Investment Dashboard Data
    if ($role->slug === 'seeking-investment') {

        // নিজের প্রকাশিত বিনিয়োগের আবেদন
        $publishedRequests = \App\Models\InvestmentRequest::query()
            ->where('user_id', $user->id)
            ->where('status', 'published');

        // বিনিয়োগকারীদের পাঠানো প্রস্তাব
        $receivedProposals = \App\Models\InvestmentProposal::query()
            ->where('proposal_type', 'investment_offer')
            ->whereHas('investmentRequest', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 'published');
            });

        // অন্য বিনিয়োগকারীদের Offer-এ নিজের পাঠানো আবেদন
        $myApplications = \App\Models\InvestmentProposal::query()
            ->where('sender_user_id', $user->id)
            ->where('proposal_type', 'application');

        $dashboardData = [

            // প্রকাশিত বিনিয়োগের আবেদন
            'publishedRequestsCount' => (clone $publishedRequests)
                ->count(),

            // প্রাপ্ত বিনিয়োগ প্রস্তাব
            'receivedProposalsCount' => (clone $receivedProposals)
                ->count(),

            // আমার আবেদন সংখ্যা
            'myApplicationsCount' => (clone $myApplications)
                ->count(),

            // আমার সাম্প্রতিক আবেদন
            'recentApplications' => (clone $myApplications)
                ->with('investmentOffer')
                ->latest()
                ->take(5)
                ->get(),

        ];
    }


    return view('dashboard.roles.show', array_merge([

        'user' => $user,
        'role' => $role,
        'roleLabel' => $roleLabel,
        'roleProfile' => $roleProfile,
        'dashboardView' => $dashboardView,

    ], $dashboardData));
}










}