<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\BusinessPost;
use Illuminate\Http\Request;

class BusinessApplicationController extends Controller
{
    public function store(Request $request, BusinessPost $businessPost)
    {
        abort_unless(
            $businessPost->status === 'published',
            404
        );

        abort_if(
            $businessPost->user_id === auth()->id(),
            403,
            'নিজের প্রকাশিত পোস্টে আবেদন করা যাবে না।'
        );

        if (
            $businessPost->application_deadline
            && $businessPost->application_deadline->lt(today())
        ) {
            return back()->with('error', 'আবেদনের সময়সীমা শেষ হয়েছে।');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:20', 'max:3000'],
            'offered_investment' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999'
            ],
        ], [
            'message.required' => 'আপনার প্রস্তাব বা আগ্রহের কথা লিখুন।',
            'message.min' => 'কমপক্ষে ২০ অক্ষরে বিস্তারিত লিখুন।',
            'message.max' => 'সর্বোচ্চ ৩০০০ অক্ষর লিখতে পারবেন।',
            'offered_investment.numeric' => 'বিনিয়োগের পরিমাণ সঠিক নয়।',
            'offered_investment.min' => 'বিনিয়োগের পরিমাণ ঋণাত্মক হতে পারবে না।',
        ]);

        $alreadyApplied = $businessPost->applications()
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'আপনি ইতোমধ্যে এই পোস্টে আবেদন করেছেন।');
        }

        $businessPost->applications()->create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
            'offered_investment' => $validated['offered_investment'] ?? null,
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        return back()->with(
            'success',
            'আপনার আবেদন সফলভাবে জমা হয়েছে। পোস্টদাতা আপনার আবেদন পর্যালোচনা করবেন।'
        );
    }
}