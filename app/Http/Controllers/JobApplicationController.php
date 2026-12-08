<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class JobApplicationController extends Controller
{
    /**
     * Application Form
     */
    public function create(Job $job)
    {
        
        abort_unless($job->status === 'published', 404);

        if (
            $job->application_deadline &&
            $job->application_deadline->isPast() &&
            !$job->application_deadline->isToday()
        ) {
            abort(403, 'এই চাকরির আবেদনের সময় শেষ হয়েছে।');
        }

abort_unless(
    in_array($job->application_method, ['platform', 'email'], true),
    404
);

        $alreadyApplied = JobApplication::where('job_id', $job->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('dashboard.job-seeker.applications.index')
                ->with('info', 'আপনি ইতোমধ্যে এই চাকরিতে আবেদন করেছেন।');
        }

        return view('portal.jobs.apply', compact('job'));
    }


    /**
     * Store Application
     */
    public function store(Request $request, Job $job)
    {

abort_unless(
    in_array($job->application_method, ['platform', 'email'], true),
    404
);

 
        if (
            $job->application_deadline &&
            $job->application_deadline->isPast() &&
            !$job->application_deadline->isToday()
        ) {
            throw ValidationException::withMessages([
                'application' => 'এই চাকরির আবেদনের সময় শেষ হয়েছে।',
            ]);
        }

      
        $validated = $request->validate([
            'cover_letter' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'resume' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:5120',
            ],
        ], [
            'resume.mimes' => 'শুধুমাত্র PDF ফাইল আপলোড করুন।',
            'resume.max' => 'CV ফাইল সর্বোচ্চ ৫ MB হতে পারবে।',
        ]);

        $alreadyApplied = JobApplication::where('job_id', $job->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('dashboard.job-seeker.applications.index')
                ->with('error', 'আপনি ইতোমধ্যে এই চাকরিতে আবেদন করেছেন।');
        }

        $resumePath = null;

        DB::transaction(function () use (
            $request,
            $job,
            $validated,
            &$resumePath
        ) {
            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')
                    ->store('job-applications/resumes', 'local');
            }

            JobApplication::create([
                'job_id' => $job->id,
                'user_id' => auth()->id(),
                'cover_letter' => $validated['cover_letter'] ?? null,
                'resume' => $resumePath,
                'status' => 'pending',
                'applied_at' => now(),
            ]);
        });

        return redirect()
            ->route('dashboard.job-seeker.applications.index')
            ->with('success', 'আপনার আবেদন সফলভাবে জমা হয়েছে।');
    }


    /**
     * Job Seeker Application List
     */
    public function index()
    {

        $applications = JobApplication::with([
                'job.organization',
                'job.location',
                'job.category',
            ])
            ->where('user_id', auth()->id())
            ->latest('applied_at')
            ->paginate(15);

        return view(
            'dashboard.job-seeker.applications.index',
            compact('applications')
        );
    }


    /**
     * Job Seeker Application Details
     */
    public function show(JobApplication $application)
    {
        
        abort_unless(
            $application->user_id === auth()->id(),
            403
        );

        $application->load([
            'job.organization',
            'job.location',
            'job.category',
        ]);

        return view(
            'dashboard.job-seeker.applications.show',
            compact('application')
        );
    }


    /**
     * Withdraw Application
     */
    public function destroy(JobApplication $application)
    {
        abort_unless(
            $application->user_id === auth()->id(),
            403
        );

        if (!in_array($application->status, ['pending', 'reviewed'], true)) {
            return back()->with(
                'error',
                'এই আবেদনের বর্তমান অবস্থায় প্রত্যাহার করা যাবে না।'
            );
        }

        if ($application->resume) {
            Storage::disk('local')->delete($application->resume);
        }

        $application->delete();

        return redirect()
            ->route('dashboard.job-seeker.applications.index')
            ->with('success', 'আপনার আবেদন প্রত্যাহার করা হয়েছে।');
    }
}
