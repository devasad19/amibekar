<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\InvestmentProposal;
use App\Models\InvestmentRequest;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Models\InvestmentOffer;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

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

        abort_unless(
            (int) session('active_role_id') === (int) $roleId,
            403,
            'অনুগ্রহ করে Seeking Investment Role নির্বাচন করুন।'
        );
    }


    /**
     * নিজের প্রকাশিত বিনিয়োগের আবেদন।
     */
public function myApplications()
{
    $this->authorizeSeekingInvestment();

    $requests = InvestmentRequest::with('category')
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
        'dashboard.seeking-investment.requests.index',
        compact('requests')
    );
}


    /**
     * নিজের প্রকাশিত আবেদনের বিস্তারিত এবং প্রাপ্ত প্রস্তাব।
     */
    public function showMyApplication(InvestmentRequest $investmentRequest)
    {
        $this->authorizeSeekingInvestment();

        abort_unless(
            (int) $investmentRequest->user_id === (int) Auth::id(),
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
            'dashboard.seeking-investment.requests.show',
            compact('investmentRequest', 'proposals')
        );
    }


    /**
     * Investor-দের পাঠানো প্রস্তাবসমূহ।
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
            $query->where(
                'status',
                $request->validate([
                    'status' => [
                        'nullable',
                        Rule::in([
                            'pending',
                            'reviewed',
                            'shortlisted',
                            'accepted',
                            'rejected',
                            'withdrawn',
                        ]),
                    ],
                ])['status'] ?? null
            );
        }

        $proposals = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = InvestmentProposal::query()
            ->where('receiver_user_id', Auth::id())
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
     * একটি প্রাপ্ত প্রস্তাবের বিস্তারিত।
     */
    public function showProposal(InvestmentProposal $proposal)
    {
        $this->authorizeSeekingInvestment();

        abort_unless(
            (int) $proposal->receiver_user_id === (int) Auth::id()
            && $proposal->proposal_type === 'investment_offer'
            && $proposal->investmentRequest
            && (int) $proposal->investmentRequest->user_id === (int) Auth::id(),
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
     * Investor-এর প্রস্তাব গ্রহণ অথবা প্রত্যাখ্যান।
     */
    public function updateProposalStatus(
        Request $request,
        InvestmentProposal $proposal
    ) {
        $this->authorizeSeekingInvestment();

        abort_unless(
            (int) $proposal->receiver_user_id === (int) Auth::id()
            && $proposal->proposal_type === 'investment_offer'
            && $proposal->investmentRequest
            && (int) $proposal->investmentRequest->user_id === (int) Auth::id(),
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
     * অন্য Investor-এর Offer-এ নিজের পাঠানো আবেদন।
     */
public function applications()
{
    $this->authorizeSeekingInvestment();

    $applications = InvestmentProposal::query()
        ->where('sender_user_id', Auth::id())
        ->where('proposal_type', 'application')
        ->with([
            'investmentOffer',
            'receiver',
        ])
        ->latest()
        ->paginate(15);

    return view(
        'dashboard.seeking-investment.my-applications.index',
        compact('applications')
    );
}


     
    private function normalizeNumber(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
        $ar = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
        $en = ['0','1','2','3','4','5','6','7','8','9'];

        $value = str_replace($bn, $en, $value);
        $value = str_replace($ar, $en, $value);

        return str_replace([',', ' '], '', $value);
    }

/**
 * উদ্যোক্তার বিনিয়োগের আবেদন ফর্ম।
 */
public function createRequest(): View
{
 
    return view('dashboard.seeking-investment.requests.create');
}



/**
 * উদ্যোক্তার বিনিয়োগের আবেদন সংরক্ষণ ও প্রকাশ।
 */
public function storeRequest(Request $request)
{
    // বাংলা ও আরবি সংখ্যা ইংরেজিতে রূপান্তর।
    $request->merge([
        'amount_required' => $this->normalizeNumber(
            $request->input('amount_required')
        ),
    ]);

    $validated = $request->validate([
        'amount_required' => [
            'required',
            'numeric',
            'gt:0',
            'max:999999999999.99',
        ],

        'business_stage' => [
            'required',
            'in:idea,startup,running,expansion',
        ],

        'investment_model' => [
            'required',
            'in:partnership,profit_share,equity,other',
        ],

        'fund_usage' => [
            'required',
            'string',
            'min:10',
            'max:5000',
        ],

        'business_idea_type' => [
            'required',
            'in:new,existing',
        ],

        'business_description' => [
            'required',
            'string',
            'min:30',
            'max:15000',
        ],
    ], [
        'amount_required.required' => 'কত টাকা বিনিয়োগ প্রয়োজন তা লিখুন।',
        'amount_required.numeric' => 'বিনিয়োগের পরিমাণ সঠিক নয়।',
        'amount_required.gt' => 'বিনিয়োগের পরিমাণ শূন্যের বেশি হতে হবে।',
        'amount_required.max' => 'বিনিয়োগের পরিমাণ নির্ধারিত সীমার বেশি।',

        'business_stage.required' => 'ব্যবসার পর্যায় নির্বাচন করুন।',
        'business_stage.in' => 'সঠিক ব্যবসার পর্যায় নির্বাচন করুন।',

        'investment_model.required' => 'ব্যবসার মডেল নির্বাচন করুন।',
        'investment_model.in' => 'সঠিক ব্যবসার মডেল নির্বাচন করুন।',

        'fund_usage.required' => 'বিনিয়োগের অর্থ কোথায় ব্যবহার করবেন তা লিখুন।',
        'fund_usage.min' => 'বিনিয়োগের অর্থ ব্যবহারের বিবরণ কমপক্ষে ১০ অক্ষরের হতে হবে।',
        'fund_usage.max' => 'বিবরণ সর্বোচ্চ ৫০০০ অক্ষরের হতে পারবে।',

        'business_idea_type.required' => 'ব্যবসার ধারণা নতুন নাকি বিদ্যমান তা নির্বাচন করুন।',
        'business_idea_type.in' => 'সঠিক ব্যবসার ধরন নির্বাচন করুন।',

        'business_description.required' => 'ব্যবসার বিস্তারিত বিবরণ লিখুন।',
        'business_description.min' => 'ব্যবসার বিবরণ কমপক্ষে ৩০ অক্ষরের হতে হবে।',
        'business_description.max' => 'ব্যবসার বিবরণ সর্বোচ্চ ১৫০০০ অক্ষরের হতে পারবে।',
    ]);

    // বিবরণ থেকে স্বয়ংক্রিয় শিরোনাম তৈরি।
    $title = trim(strip_tags($validated['business_description']));

    $title = Str::limit($title, 190, '');

    if ($title === '') {
        $title = 'বিনিয়োগের আবেদন';
    }

    // Unique slug তৈরি।
    $baseSlug = Str::slug($title);

    if ($baseSlug === '') {
        $baseSlug = 'investment-request';
    }

    $slug = $baseSlug;
    $counter = 1;

    while (InvestmentRequest::where('slug', $slug)->exists()) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    // আবেদন সংরক্ষণ ও প্রকাশ।
    InvestmentRequest::create([
        'user_id' => Auth::id(),

        'title' => $title,
        'slug' => $slug,

        'amount_required' => $validated['amount_required'],

        'business_stage' => $validated['business_stage'],
        'investment_model' => $validated['investment_model'],
        'business_idea_type' => $validated['business_idea_type'],

        'fund_usage' => $validated['fund_usage'],
        'business_description' => $validated['business_description'],

        'status' => 'published',
        'published_at' => now(),
    ]);

    return redirect()
        ->route('dashboard.seeking-investment.requests.index')
        ->with('success', 'আপনার বিনিয়োগের আবেদন সফলভাবে প্রকাশিত হয়েছে।');
}







}
