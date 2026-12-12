<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\InvestmentProposal;
use App\Models\InvestmentRequest;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SeekingInvestmentController extends Controller
{
    /**
     * Verify active Seeking Investment role.
     */
    private function authorizeSeekingInvestment(): void
    {
        $roleId = Role::where('slug', 'seeking-investment')->value('id');

        abort_unless($roleId, 403, 'Role পাওয়া যায়নি।');

        $hasRole = Auth::user()
            ->roles()
            ->where('roles.id', $roleId)
            ->wherePivot('status', 'active')
            ->exists();

        abort_unless($hasRole, 403, 'আপনার এই Role সক্রিয় নেই।');

        // অন্য Role বর্তমানে active থাকলে এই Dashboard-এ প্রবেশ নয়
        abort_unless(
            (int) session('active_role_id') === (int) $roleId,
            403,
            'অনুগ্রহ করে Seeking Investment Role নির্বাচন করুন।'
        );
    }

    /**
     * Received investment proposals.
     */
    public function receivedProposals(Request $request)
    {
        $this->authorizeSeekingInvestment();

        $query = InvestmentProposal::with([
            'investmentRequest',
            'sender',
        ])
            ->where('receiver_user_id', Auth::id())
            ->where('proposal_type', 'investment_offer')
            ->whereHas('investmentRequest', function ($q) {
                $q->where('user_id', Auth::id());
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $proposals = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = InvestmentProposal::where('receiver_user_id', Auth::id())
            ->where('proposal_type', 'investment_offer')
            ->whereHas('investmentRequest', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as accepted,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
            ")
            ->first();

        return view(
            'dashboard.seeking-investment.proposals.index',
            compact('proposals', 'counts')
        );
    }

    /**
     * Show a received proposal.
     */
    public function showProposal(InvestmentProposal $proposal)
    {
        $this->authorizeSeekingInvestment();

        abort_unless(
            $proposal->receiver_user_id === Auth::id()
            && $proposal->proposal_type === 'investment_offer'
            && $proposal->investmentRequest
            && $proposal->investmentRequest->user_id === Auth::id(),
            403
        );

        $proposal->load([
            'sender',
            'investmentRequest.category',
        ]);

        return view(
            'dashboard.seeking-investment.proposals.show',
            compact('proposal')
        );
    }

    /**
     * Accept or reject an investor's proposal.
     */
    public function updateProposalStatus(
        Request $request,
        InvestmentProposal $proposal
    ) {
        $this->authorizeSeekingInvestment();

        abort_unless(
            $proposal->receiver_user_id === Auth::id()
            && $proposal->proposal_type === 'investment_offer'
            && $proposal->investmentRequest
            && $proposal->investmentRequest->user_id === Auth::id(),
            403
        );

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['accepted', 'rejected']),
            ],
        ]);

        if ($proposal->status !== 'pending') {
            return back()->with(
                'error',
                'এই প্রস্তাবের সিদ্ধান্ত ইতোমধ্যে দেওয়া হয়েছে।'
            );
        }

        $proposal->update([
            'status' => $validated['status'],
            'responded_at' => now(),
        ]);

        return redirect()
            ->route('dashboard.seeking-investment.proposals.show', $proposal)
            ->with(
                'success',
                $validated['status'] === 'accepted'
                    ? 'বিনিয়োগ প্রস্তাবটি গ্রহণ করেছেন।'
                    : 'বিনিয়োগ প্রস্তাবটি প্রত্যাখ্যান করেছেন।'
            );
    }

    /**
     * My published investment requests.
     */
    public function myApplications()
    {
        $this->authorizeSeekingInvestment();

        $applications = InvestmentRequest::with('category')
            ->withCount([
                'investmentProposals as received_proposals_count' => function ($query) {
                    $query->where('proposal_type', 'investment_offer')
                        ->where('receiver_user_id', Auth::id());
                }
            ])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view(
            'dashboard.seeking-investment.my-applications.index',
            compact('applications')
        );
    }

    /**
     * Show my application details and its received proposals.
     */
    public function showMyApplication(InvestmentRequest $investmentRequest)
    {
        $this->authorizeSeekingInvestment();

        abort_unless(
            $investmentRequest->user_id === Auth::id(),
            403
        );

        $investmentRequest->load('category');

        $proposals = InvestmentProposal::with('sender')
            ->where('investment_request_id', $investmentRequest->id)
            ->where('receiver_user_id', Auth::id())
            ->where('proposal_type', 'investment_offer')
            ->latest()
            ->paginate(10);

        return view(
            'dashboard.seeking-investment.my-applications.show',
            compact('investmentRequest', 'proposals')
        );
    }
}
