<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
 use Illuminate\Support\Facades\Log;


class EmployerJobApplicationController extends Controller
{
    /**
     * Verify that the logged-in employer owns the job.
     */
    private function authorizeJob(Job $job): void
    {
        $isOwner = $job->organization
            && $job->organization->users()
                ->where('users.id', auth()->id())
                ->wherePivot('role', 'owner')
                ->exists();

        abort_unless($isOwner, 403);
    }


    /**
     * Applicants of a job.
     */
 





    /**
     * Download applicant resume.
     */
    public function downloadResume(
        Job $job,
        JobApplication $application
    ) {
        $this->authorizeJob($job);

        abort_unless($application->job_id === $job->id, 404);

        abort_unless($application->resume, 404);

        abort_unless(
            Storage::disk('local')->exists($application->resume),
            404
        );

        return Storage::disk('local')->download(
            $application->resume,
            'applicant-' . $application->user_id . '-resume.pdf'
        );
    }



public function allIndex(Request $request)
{
    $filters = $request->validate([
        'search' => ['nullable', 'string', 'max:100'],
        'job_id' => ['nullable', 'integer'],
        'status' => [
            'nullable',
            'in:pending,reviewed,shortlisted,rejected,hired',
        ],
        'resume' => ['nullable', 'in:with,without'],
        'date_from' => ['nullable', 'date'],
        'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
    ]);

    // নিয়োগদাতার নিজের চাকরিগুলো
    $jobs = Job::query()
        ->whereHas('organization.users', function ($query) {
            $query->where('users.id', auth()->id())
                ->where('organization_users.role', 'owner');
        })
        ->orderBy('title')
        ->get(['id', 'title']);

    // নিজের প্রতিষ্ঠানের চাকরির আবেদনগুলো
    $applications = JobApplication::with([
            'user',
            'job.organization',
        ])
        ->whereHas('job.organization.users', function ($query) {
            $query->where('users.id', auth()->id())
                ->where('organization_users.role', 'owner');
        })

        // নাম অথবা ইমেইল দিয়ে খোঁজা
        ->when($filters['search'] ?? null, function ($query, $search) {
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });
        })

        // চাকরি অনুযায়ী ফিল্টার
        ->when($filters['job_id'] ?? null, function ($query, $jobId) {
            $query->where('job_id', $jobId);
        })

        // আবেদনের অবস্থা
        ->when($filters['status'] ?? null, function ($query, $status) {
            $query->where('status', $status);
        })

        // CV আছে / নেই
        ->when($filters['resume'] ?? null, function ($query, $resume) {
            if ($resume === 'with') {
                $query->whereNotNull('resume')
                    ->where('resume', '!=', '');
            } else {
                $query->where(function ($q) {
                    $q->whereNull('resume')
                        ->orWhere('resume', '');
                });
            }
        })

        // আবেদনের তারিখ
        ->when($filters['date_from'] ?? null, function ($query, $date) {
            $query->whereDate('applied_at', '>=', $date);
        })
        ->when($filters['date_to'] ?? null, function ($query, $date) {
            $query->whereDate('applied_at', '<=', $date);
        })

        ->latest('applied_at')
        ->paginate(20)
        ->withQueryString();

    return view(
        'dashboard.employer.applicants.all',
        compact('applications', 'jobs', 'filters')
    );
}

   public function index(Request $request)
    {
        $query = JobApplication::with([
            'job:id,title,slug,posted_by',
            'user:id,name,email',
        ])
        ->whereHas('job', function ($q) {
            $q->where('posted_by', auth()->id());
        });

        // চাকরি অনুযায়ী ফিল্টার
        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        // আবেদন স্ট্যাটাস অনুযায়ী ফিল্টার
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // আবেদনকারীর নাম বা ইমেইল দিয়ে খোঁজা
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $applications = $query
            ->latest('applied_at')
            ->paginate(15)
            ->withQueryString();

        $jobs = \App\Models\Job::where('posted_by', auth()->id())
            ->orderByDesc('created_at')
            ->get(['id', 'title']);

        $counts = JobApplication::whereHas('job', function ($q) {
                $q->where('posted_by', auth()->id());
            })
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard.employer.applicants.index', compact(
            'applications',
            'jobs',
            'counts'
        ));
    }

    /**
     * একজন আবেদনকারীর বিস্তারিত।
     */
/**
 * একজন আবেদনকারীর বিস্তারিত।
 */
public function show(Job $job, JobApplication $application)
{
    // নিয়োগদাতার নিজের প্রতিষ্ঠানের চাকরি কি না যাচাই
    $this->authorizeJob($job);

    // আবেদনটি এই চাকরির অধীনে কি না যাচাই
    abort_unless(
        $application->job_id === $job->id,
        404
    );

    $application->load([
        'job.organization',
        'user',
    ]);

    return view(
        'dashboard.employer.applicants.show',
        compact('job', 'application')
    );
}

    /**
     * আবেদনকারীর স্ট্যাটাস পরিবর্তন।
     */

public function updateStatus(
    Request $request,
    Job $job,
    JobApplication $application
) {
    // নিয়োগদাতার মালিকানা যাচাই
    $this->authorizeJob($job);

    // আবেদনটি এই চাকরির কি না যাচাই
    abort_unless($application->job_id === $job->id, 404);

    $validated = $request->validate([
        'status' => [
            'required',
            'in:pending,reviewed,shortlisted,rejected,hired',
        ],

        'message' => [
            'required',
            'string',
            'max:3000',
        ],
    ], [
        'status.required' => 'আবেদনের অবস্থা নির্বাচন করুন।',
        'message.required' => 'আবেদনকারীর জন্য একটি বার্তা লিখুন।',
        'message.max' => 'বার্তা সর্বোচ্চ ৩০০০ অক্ষরের হতে পারবে।',
    ]);

    // Status আপডেট
    $application->update([
        'status' => $validated['status'],
    ]);

    $applicant = $application->user;

    // ইমেইল না থাকলে Status আপডেট থাকবে, কিন্তু ইমেইল পাঠানো যাবে না
    if (!$applicant || !$applicant->email) {
        return back()->with(
            'warning',
            'আবেদনের অবস্থা আপডেট হয়েছে, কিন্তু আবেদনকারীর ইমেইল পাওয়া যায়নি।'
        );
    }

    $statusLabels = [
        'pending' => 'অপেক্ষমাণ',
        'reviewed' => 'পর্যালোচিত',
        'shortlisted' => 'প্রাথমিকভাবে নির্বাচিত',
        'rejected' => 'বাতিল',
        'hired' => 'নিয়োগ সম্পন্ন',
    ];

    $statusLabel = $statusLabels[$validated['status']];

    $subject = 'আপনার চাকরির আবেদনের আপডেট - Amibekar';

    $emailBody = "
    আসসালামু আলাইকুম {$applicant->name},

    আপনি আমাদের প্রতিষ্ঠানের নিচের চাকরিতে আবেদন করেছিলেন।

    চাকরির পদ: {$job->title}

    আবেদনের নতুন অবস্থা: {$statusLabel}

    নিয়োগদাতার বার্তা:

    {$validated['message']}

    ধন্যবাদান্তে,
    নিয়োগদাতা
    Amibekar
    ";

        try {

            Mail::raw($emailBody, function ($mail) use ($applicant, $subject) {
                $mail->to("sothikpath.com@gmail.com", $applicant->name)
                    ->subject($subject);
            });

            return back()->with(
                'success',
                'আবেদনের অবস্থা আপডেট হয়েছে এবং আবেদনকারীর ইমেইলে বার্তা পাঠানো হয়েছে।'
            );

        } catch (\Throwable $e) {

            Log::error('Applicant status email failed', [
                'application_id' => $application->id,
                'email' => $applicant->email,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'warning',
                'আবেদনের অবস্থা আপডেট হয়েছে, কিন্তু ইমেইল পাঠানো যায়নি। Mail Configuration পরীক্ষা করুন।'
            );
        }
    }







}
