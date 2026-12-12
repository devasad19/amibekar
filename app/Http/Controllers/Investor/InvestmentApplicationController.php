<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\InvestmentOffer;
use App\Models\InvestmentProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvestmentApplicationController extends Controller
{
    /**
     * নির্দিষ্ট অফারের আবেদনকারীদের তালিকা।
     */
    public function index(InvestmentOffer $offer)
    {
        // শুধু অফারের মালিক আবেদন দেখতে পারবেন।
        abort_unless(
            (int) $offer->user_id === (int) Auth::id(),
            403
        );

        $applications = InvestmentProposal::query()
            ->where('investment_offer_id', $offer->id)
            ->where('proposal_type', 'application')
            ->where('status', '!=', 'withdrawn')
            ->with('sender')
            ->latest()
            ->paginate(15);

        return view(
            'dashboard.investor.offers.applications.index',
            compact('offer', 'applications')
        );
    }


    /**
     * একজন উদ্যোক্তার সম্পূর্ণ আবেদন।
     */
    public function show(
        InvestmentOffer $offer,
        InvestmentProposal $application
    ) {
        abort_unless(
            (int) $offer->user_id === (int) Auth::id(),
            403
        );

        // আবেদনটি এই অফারের কি না যাচাই।
        abort_unless(
            (int) $application->investment_offer_id === (int) $offer->id
            && $application->proposal_type === 'application'
            && $application->status !== 'withdrawn',
            404
        );

        $application->load('sender');

        return view(
            'dashboard.investor.offers.applications.show',
            compact('offer', 'application')
        );
    }


    /**
     * আবেদন Review / Shortlist / Approve / Reject।
     */
    public function updateStatus(
        Request $request,
        InvestmentOffer $offer,
        InvestmentProposal $application
    ) {
        abort_unless(
            (int) $offer->user_id === (int) Auth::id(),
            403
        );

if (in_array($application->status, ['accepted', 'rejected'], true)) {
    return back()->with(
        'error',
        'এই আবেদনের চূড়ান্ত সিদ্ধান্ত ইতোমধ্যে দেওয়া হয়েছে।'
    );
}

        abort_unless(
            (int) $application->investment_offer_id === (int) $offer->id
            && $application->proposal_type === 'application'
            && $application->status !== 'withdrawn',
            404
        );

        $validated = $request->validate([
            'status' => [
                'required',
                'in:reviewed,shortlisted,accepted,rejected',
            ],
        ], [
            'status.required' => 'আবেদনের অবস্থা নির্বাচন করুন।',
            'status.in' => 'সঠিক অবস্থা নির্বাচন করুন।',
        ]);

        DB::transaction(function () use ($application, $validated) {

            $lockedApplication = InvestmentProposal::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            $newStatus = $validated['status'];

            $lockedApplication->status = $newStatus;

            // প্রথমবার পর্যালোচনা করার সময়।
            if (!$lockedApplication->reviewed_at) {
                $lockedApplication->reviewed_at = now();
            }

            // চূড়ান্ত সিদ্ধান্তের সময়।
            if (in_array($newStatus, ['accepted', 'rejected'], true)) {
                $lockedApplication->responded_at = now();
            } else {
                $lockedApplication->responded_at = null;
            }

            $lockedApplication->save();
        });

        $messages = [
            'reviewed' => 'আবেদনটি পর্যালোচনা করা হয়েছে।',
            'shortlisted' => 'আবেদনকারীকে সংক্ষিপ্ত তালিকায় রাখা হয়েছে।',
            'accepted' => 'আবেদনটি গৃহীত হয়েছে।',
            'rejected' => 'আবেদনটি প্রত্যাখ্যান করা হয়েছে।',
        ];

        return redirect()
            ->route(
                'dashboard.investor.investment-offers.applications.show',
                [$offer, $application]
            )
            ->with('success', $messages[$validated['status']]);
    }

private function hasSeekingInvestmentRole(): bool
{
    return auth()->user()
        ->activeRoles()
        ->where('slug', 'seeking-investment')
        ->exists();
}




}