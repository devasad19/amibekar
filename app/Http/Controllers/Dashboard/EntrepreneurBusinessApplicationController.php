<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BusinessApplication;
use App\Models\BusinessPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntrepreneurBusinessApplicationController extends Controller
{
    /**
     * উদ্যোক্তার সব পোস্টের আবেদন
     */
    public function index(Request $request)
    {
        $query = BusinessApplication::with([
                'user.roleProfiles.role',
                'businessPost.category',
            ])
            ->whereHas('businessPost', function ($q) {
                $q->where('user_id', auth()->id());
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->whereHas('businessPost', function ($q) use ($request) {
                $q->where('post_type', $request->type);
            });
        }

        if ($request->filled('q')) {
            $search = trim($request->q);

            $query->where(function ($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('businessPost', function ($postQuery) use ($search) {
                        $postQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $applications = $query
            ->latest('applied_at')
            ->paginate(15)
            ->withQueryString();

        $counts = $this->applicationCounts();

        return view(
            'dashboard.entrepreneur.applications.index',
            compact('applications', 'counts')
        );
    }


    /**
     * নির্দিষ্ট পোস্টের আবেদনকারীদের তালিকা
     */
    public function postIndex(Request $request, BusinessPost $businessPost)
    {
        $this->authorizePost($businessPost);

        $query = $businessPost->applications()
            ->with(['user.roleProfiles.role'])
            ->latest('applied_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $search = trim($request->q);

            $query->where(function ($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $applications = $query
            ->paginate(15)
            ->withQueryString();

        $counts = $businessPost->applications()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view(
            'dashboard.entrepreneur.applications.post-index',
            compact('businessPost', 'applications', 'counts')
        );
    }


    /**
     * আবেদনকারীর বিস্তারিত প্রোফাইল ও আবেদন
     */
    public function show(BusinessApplication $application)
    {
        $this->authorizeApplication($application);

        $application->load([
            'user.roleProfiles.role',
            'businessPost.category',
        ]);

        $applicant = $application->user;

        $profileDetails = $this->getProfileDetails($applicant);

        return view(
            'dashboard.entrepreneur.applications.show',
            compact('application', 'applicant', 'profileDetails')
        );
    }


    /**
     * আবেদন গ্রহণ / বাতিল / Shortlist / Reviewed
     */
    public function updateStatus(Request $request, BusinessApplication $application)
    {
        $this->authorizeApplication($application);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:reviewed,shortlisted,accepted,rejected',
            ],
        ], [
            'status.required' => 'আবেদনের অবস্থা নির্বাচন করুন।',
            'status.in' => 'নির্বাচিত অবস্থা সঠিক নয়।',
        ]);

        DB::transaction(function () use ($application, $validated) {

            $lockedApplication = BusinessApplication::whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            // নিরাপত্তা: Transaction-এর মধ্যেও মালিকানা যাচাই
            abort_unless(
                $lockedApplication->businessPost()
                    ->where('user_id', auth()->id())
                    ->exists(),
                403
            );

            $newStatus = $validated['status'];

            $lockedApplication->update([
                'status' => $newStatus,
                'reviewed_at' => now(),
            ]);
        });

        $messages = [
            'reviewed' => 'আবেদনটি পর্যালোচনার জন্য চিহ্নিত হয়েছে।',
            'shortlisted' => 'আবেদনকারীকে Shortlist করা হয়েছে।',
            'accepted' => 'আবেদনটি গ্রহণ করা হয়েছে।',
            'rejected' => 'আবেদনটি বাতিল করা হয়েছে।',
        ];

        return back()->with('success', $messages[$validated['status']]);
    }


    /**
     * পোস্টের মালিকানা যাচাই
     */
    private function authorizePost(BusinessPost $businessPost): void
    {
        abort_unless(
            $businessPost->user_id === auth()->id(),
            403,
            'এই পোস্ট পরিচালনার অনুমতি আপনার নেই।'
        );
    }


    /**
     * আবেদনের মালিকানা যাচাই
     */
    private function authorizeApplication(BusinessApplication $application): void
    {
        abort_unless(
            $application->businessPost()
                ->where('user_id', auth()->id())
                ->exists(),
            403,
            'এই আবেদন দেখার অনুমতি আপনার নেই।'
        );
    }


    /**
     * সব আবেদনের Status Count
     */
    private function applicationCounts(): array
    {
        $baseQuery = BusinessApplication::whereHas(
            'businessPost',
            function ($q) {
                $q->where('user_id', auth()->id());
            }
        );

        return [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'reviewed' => (clone $baseQuery)->where('status', 'reviewed')->count(),
            'shortlisted' => (clone $baseQuery)->where('status', 'shortlisted')->count(),
            'accepted' => (clone $baseQuery)->where('status', 'accepted')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
        ];
    }


    /**
     * আবেদনকারীর RoleProfile থেকে পরিচিত তথ্য সংগ্রহ
     */
    private function getProfileDetails($applicant): array
    {
        $allowedFields = [
            'full_name' => 'পূর্ণ নাম',
            'phone' => 'মোবাইল নম্বর',
            'mobile' => 'মোবাইল নম্বর',
            'address' => 'ঠিকানা',
            'professional_title' => 'পেশাগত পরিচয়',
            'career_summary' => 'ক্যারিয়ার পরিচিতি',
            'skills' => 'দক্ষতা',
            'education' => 'শিক্ষাগত যোগ্যতা',
            'experience' => 'অভিজ্ঞতা',
            'business_name' => 'প্রতিষ্ঠানের নাম',
            'business_type' => 'ব্যবসার ধরন',
            'location' => 'অবস্থান',
            'website' => 'ওয়েবসাইট',
            'portfolio_url' => 'পোর্টফোলিও',
            'linkedin_url' => 'LinkedIn',
        ];

        $details = [];

        foreach ($applicant->roleProfiles as $profile) {
            $data = $profile->data ?? [];

            if (!is_array($data)) {
                continue;
            }

            $items = [];

            foreach ($allowedFields as $key => $label) {
                if (!array_key_exists($key, $data)) {
                    continue;
                }

                $value = $data[$key];

                if (is_array($value)) {
                    $value = implode(', ', array_filter(
                        array_map(
                            fn ($item) => is_scalar($item) ? (string) $item : '',
                            $value
                        )
                    ));
                }

                if (!is_scalar($value) || trim((string) $value) === '') {
                    continue;
                }

                $items[$label] = $value;
            }

            if ($items) {
                $details[] = [
                    'role' => $profile->role?->name ?? 'প্রোফাইল',
                    'items' => $items,
                ];
            }
        }

        return $details;
    }
}