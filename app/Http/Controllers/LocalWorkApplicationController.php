<?php

namespace App\Http\Controllers;

use App\Models\WorkPost;
use App\Models\WorkApplication;
use Illuminate\Http\Request;

class LocalWorkApplicationController extends Controller
{
    // অন্যের কাজে আবেদন
    public function store(Request $request, WorkPost $work)
    {
        abort_unless($work->status === 'published', 404);

        abort_if(
            (int) $work->posted_by === (int) auth()->id(),
            403,
            'নিজের পোস্ট করা কাজে আবেদন করতে পারবেন না।'
        );

        if (
            $work->application_deadline &&
            $work->application_deadline->isPast()
        ) {
            return back()->with('error', 'এই কাজের আবেদনের সময় শেষ হয়েছে।');
        }

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'message.max' => 'বার্তা সর্বোচ্চ ২০০০ অক্ষরের হতে পারবে।',
        ]);

        $alreadyApplied = WorkApplication::where('work_post_id', $work->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'আপনি ইতোমধ্যে এই কাজে আবেদন করেছেন।');
        }

        WorkApplication::create([
            'work_post_id' => $work->id,
            'user_id' => auth()->id(),
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        return back()->with('success', 'আপনার আবেদন সফলভাবে জমা হয়েছে।');
    }

    // আমি যেসব কাজে আবেদন করেছি
    public function index()
    {
        $applications = WorkApplication::with([
                'workPost.poster',
                'workPost.location',
            ])
            ->where('user_id', auth()->id())
            ->latest('applied_at')
            ->paginate(15);

        return view(
            'dashboard.worker.applications.index',
            compact('applications')
        );
    }

    // নিজের আবেদন বাতিল
    public function destroy(WorkApplication $application)
    {
        abort_unless(
            (int) $application->user_id === (int) auth()->id(),
            403
        );

        if ($application->status !== 'pending') {
            return back()->with(
                'error',
                'এই আবেদনের অবস্থা পরিবর্তিত হয়েছে। এখন আর বাতিল করা যাবে না।'
            );
        }

        $application->delete();

        return back()->with('success', 'আপনার আবেদন বাতিল করা হয়েছে।');
    }

    // নিজের পোস্টে আসা আবেদনকারীদের তালিকা
    public function applicants(WorkPost $work)
    {
        $this->authorizeOwner($work);

        $applications = $work->applications()
            ->with('user')
            ->latest('applied_at')
            ->paginate(20);

        return view(
            'dashboard.worker.my-works.applicants',
            compact('work', 'applications')
        );
    }

    // আবেদন গ্রহণ / বাতিল
    public function updateStatus(
        Request $request,
        WorkPost $work,
        WorkApplication $application
    ) {
        $this->authorizeOwner($work);

        abort_unless(
            (int) $application->work_post_id === (int) $work->id,
            404
        );

        $validated = $request->validate([
            'status' => ['required', 'in:accepted,rejected'],
        ]);

        $application->update([
            'status' => $validated['status'],
        ]);

        return back()->with(
            'success',
            'আবেদনকারীর আবেদনের অবস্থা আপডেট হয়েছে।'
        );
    }

    private function authorizeOwner(WorkPost $work): void
    {
        abort_unless(
            (int) $work->posted_by === (int) auth()->id(),
            403
        );
    }
}
