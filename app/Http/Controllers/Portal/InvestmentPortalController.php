<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\InvestmentOffer;
use App\Models\InvestmentRequest;
use App\Models\InvestmentProposal;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Carbon;
use App\Models\User;
use Illuminate\Http\RedirectResponse;


class InvestmentPortalController extends Controller
{
    /**
     * Bengali / Arabic digits to English digits.
     */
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
     * Investor role active কিনা যাচাই।
     */
    private function ensureInvestor(): void
    {
        $user = Auth::user();

        $investorRoleId = Role::where('slug', 'investor')->value('id');

        $isActiveInvestor = $user->roles()
            ->where('roles.id', $investorRoleId)
            ->wherePivot('status', 'active')
            ->exists();

        if (!$isActiveInvestor) {
            abort(403, 'এই কাজটি করতে আপনার সক্রিয় বিনিয়োগকারী ভূমিকা প্রয়োজন।');
        }
    }

    /**
     * সব প্রকাশিত বিনিয়োগ অফার।
     */
    public function offers(Request $request)
    {
        $offers = InvestmentOffer::query()
            ->with(['user', 'category'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where(function ($query) {
                $query->whereNull('application_deadline')
                    ->orWhereDate('application_deadline', '>=', now()->toDateString());
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->q . '%')
                        ->orWhere('description', 'like', '%' . $request->q . '%')
                        ->orWhere('location', 'like', '%' . $request->q . '%');
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('portal.investments.offers.index', compact('offers'));
    }

    /**
     * একটি বিনিয়োগ অফারের বিস্তারিত।
     */
    public function showOffer(string $slug)
    {
        $offer = InvestmentOffer::query()
            ->with(['user', 'category'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->firstOrFail();

        InvestmentOffer::whereKey($offer->id)->increment('views');

        $offer->refresh();

        return view('portal.investments.offers.show', compact('offer'));
    }

    /**
     * বিনিয়োগ প্রত্যাশীদের প্রকাশিত আবেদন।
     */
    public function requests(Request $request)
    {
        $investmentRequests = InvestmentRequest::query()
            ->with(['user', 'category'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where(function ($query) {
                $query->whereNull('application_deadline')
                    ->orWhereDate('application_deadline', '>=', now()->toDateString());
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->q . '%')
                        ->orWhere('business_name', 'like', '%' . $request->q . '%')
                        ->orWhere('business_description', 'like', '%' . $request->q . '%')
                        ->orWhere('location', 'like', '%' . $request->q . '%');
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('portal.investments.requests.index', compact('investmentRequests'));
    }

    /**
     * একটি বিনিয়োগ আবেদনের বিস্তারিত।
     */
    public function showRequest(string $slug)
    {
        $investmentRequest = InvestmentRequest::query()
            ->with(['user', 'category'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->firstOrFail();

$hasAlreadyProposed = auth()->check()
    ? InvestmentProposal::query()
        ->where('investment_request_id', $investmentRequest->id)
        ->where('sender_user_id', auth()->id())
        ->where('proposal_type', 'investment_offer')
        ->exists()
    : false;


        InvestmentRequest::whereKey($investmentRequest->id)->increment('views');

        $investmentRequest->refresh();

       return view('portal.investments.requests.show', compact(
            'investmentRequest',
            'hasAlreadyProposed'
        ));
    }

    /**
     * বিনিয়োগকারীর অফারে আগ্রহী হয়ে আবেদন।
   /**
 * বিনিয়োগকারীর অফারে উদ্যোক্তার আবেদন জমা।
 */

private function hasSeekingInvestmentRole(): bool
{
    return auth()->user()
        ->activeRoles()
        ->where('slug', 'seeking-investment')
        ->exists();
}



public function applyToOffer(Request $request, string $slug, InvestmentOffer $offer)
{

if (!$this->hasSeekingInvestmentRole()) {
    return redirect()
        ->route('portal.investments.offers.show', $offer->slug)
        ->with('show_investment_profile_modal', true);
}

    

    $offer = InvestmentOffer::query()
        ->where('slug', $slug)
        ->where('status', 'published')
        ->whereNotNull('published_at')
        ->firstOrFail();

    if ((int) $offer->user_id === (int) Auth::id()) {
        return back()->with('error', 'নিজের প্রকাশিত অফারে আবেদন করা যাবে না।');
    }

    if (
        $offer->application_deadline &&
        Carbon::parse($offer->application_deadline)->toDateString() < now()->toDateString()
    ) {
        return back()->with('error', 'এই অফারের আবেদনের সময়সীমা শেষ হয়েছে।');
    }

    // বাংলা/ইংরেজি সংখ্যার ইনপুট স্বাভাবিক করা।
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
        'amount_required.numeric' => 'বিনিয়োগের পরিমাণ সঠিকভাবে লিখুন।',
        'amount_required.gt' => 'বিনিয়োগের পরিমাণ শূন্যের বেশি হতে হবে।',

        'business_stage.required' => 'ব্যবসার পর্যায় নির্বাচন করুন।',
        'business_stage.in' => 'সঠিক ব্যবসার পর্যায় নির্বাচন করুন।',

        'investment_model.required' => 'বিনিয়োগের মডেল নির্বাচন করুন।',
        'investment_model.in' => 'সঠিক বিনিয়োগের মডেল নির্বাচন করুন।',

        'fund_usage.required' => 'বিনিয়োগের অর্থ কীভাবে ব্যবহার করবেন তা লিখুন।',
        'fund_usage.min' => 'বিনিয়োগের অর্থের ব্যবহার সম্পর্কে বিস্তারিত লিখুন।',
        'fund_usage.max' => 'বিনিয়োগের অর্থের ব্যবহারের বিবরণ সর্বোচ্চ ৫০০০ অক্ষরের হতে পারবে।',

        'business_idea_type.required' => 'ব্যবসার ধারণার ধরন নির্বাচন করুন।',
        'business_idea_type.in' => 'সঠিক ব্যবসার ধারণার ধরন নির্বাচন করুন।',

        'business_description.required' => 'ব্যবসার বিস্তারিত লিখুন।',
        'business_description.min' => 'ব্যবসার বিবরণ কমপক্ষে ৩০ অক্ষরের হতে হবে।',
        'business_description.max' => 'ব্যবসার বিবরণ সর্বোচ্চ ১৫০০০ অক্ষরের হতে পারবে।',
    ]);

    // একই অফারে একাধিক সক্রিয় আবেদন ঠেকানো।
    $alreadyApplied = InvestmentProposal::query()
        ->where('investment_offer_id', $offer->id)
        ->where('sender_user_id', Auth::id())
        ->where('proposal_type', 'application')
        ->whereNotIn('status', ['withdrawn', 'rejected'])
        ->exists();

    if ($alreadyApplied) {
        return redirect()
            ->route('investments.offers.show', $offer->slug)
            ->with('error', 'আপনি ইতিমধ্যে এই অফারে আবেদন করেছেন।');
    }

    // Enum value-গুলোকে পাঠযোগ্য বাংলা নামে রূপান্তর।
    $stageLabels = [
        'idea' => 'নতুন ব্যবসার পরিকল্পনা',
        'startup' => 'নতুন শুরু হয়েছে',
        'running' => 'চলমান ব্যবসা',
        'expansion' => 'ব্যবসা সম্প্রসারণ',
    ];

    $modelLabels = [
        'partnership' => 'অংশীদারিত্ব',
        'profit_share' => 'লাভের অংশ ভাগাভাগি',
        'equity' => 'মালিকানার অংশ প্রদান',
        'other' => 'অন্যান্য',
    ];

    $ideaTypeLabels = [
        'new' => 'নতুন ব্যবসার ধারণা',
        'existing' => 'বিদ্যমান ব্যবসা',
    ];

    // অতিরিক্ত ফিল্ডগুলো message কলামে সংরক্ষণ।
    $message = implode("\n\n", [
        'ব্যবসার পর্যায়: ' . $stageLabels[$validated['business_stage']],

        'বিনিয়োগের মডেল: ' . $modelLabels[$validated['investment_model']],

        "বিনিয়োগের অর্থের ব্যবহার:\n" . $validated['fund_usage'],

        'ব্যবসার ধারণা: ' . $ideaTypeLabels[$validated['business_idea_type']],

        "ব্যবসার বিস্তারিত:\n" . $validated['business_description'],
    ]);

    DB::transaction(function () use ($offer, $validated, $message) {
        InvestmentProposal::create([
            'investment_offer_id' => $offer->id,
            'investment_request_id' => null,

            'sender_user_id' => Auth::id(),
            'receiver_user_id' => $offer->user_id,

            'proposal_type' => 'application',

            'proposed_amount' => $validated['amount_required'],

            'equity_percentage' => null,
            'profit_share_percentage' => null,

            'message' => $message,

            'status' => 'pending',
        ]);
    });

    return redirect()
        ->route('investments.offers.show', $offer->slug)
        ->with('success', 'আপনার বিনিয়োগের আবেদন সফলভাবে পাঠানো হয়েছে।');
}

    /**
     * বিনিয়োগ প্রত্যাশীর কাছে বিনিয়োগকারীর অফার পাঠানো।
     */
  

/**
 * বিনিয়োগকারীর অফারে আবেদন ফর্ম।
 */
public function createOfferApplication(string $slug, InvestmentOffer $offer)
{

  

    abort_if(
        (int) $offer->user_id === (int) auth()->id(),
        403
    );
 


    $offer = InvestmentOffer::query()
        ->where('slug', $slug)
        ->where('status', 'published')
        ->whereNotNull('published_at')
        ->firstOrFail();

    // নিজের অফারে নিজে আবেদন করা যাবে না।
    if ((int) $offer->user_id === (int) Auth::id()) {
        return redirect()
            ->route('investments.offers.show', $offer->slug)
            ->with('error', 'নিজের প্রকাশিত অফারে আবেদন করা যাবে না।');
    }

    // আবেদনের সময়সীমা শেষ হয়েছে কি না।
    if (
        $offer->application_deadline &&
        Carbon::parse($offer->application_deadline)->toDateString() < now()->toDateString()
    ) {
        return redirect()
            ->route('investments.offers.show', $offer->slug)
            ->with('error', 'এই অফারের আবেদনের সময়সীমা শেষ হয়েছে।');
    }

    // আগে আবেদন করা থাকলে পুনরায় ফর্ম দেখাবে না।
    $alreadyApplied = InvestmentProposal::query()
        ->where('investment_offer_id', $offer->id)
        ->where('sender_user_id', Auth::id())
        ->where('proposal_type', 'application')
        ->whereNotIn('status', ['withdrawn', 'rejected'])
        ->exists();


    if (!$this->hasSeekingInvestmentRole()) {
        return redirect()
            ->back()
            ->with('show_investment_profile_modal', true);
    }



    if ($alreadyApplied) {
        return redirect()
            ->route('investments.offers.show', $offer->slug)
            ->with('error', 'আপনি ইতিমধ্যে এই অফারে আবেদন করেছেন।');
    }

    return view('portal.investments.offers.apply', compact('offer'));
}

private function checkSeekingInvestmentRole(User $user): ?RedirectResponse
{
    $role = Role::where('slug', 'seeking-investment')
        ->where('is_active', true)
        ->first();

    if (!$role) {
        abort(404, 'বিনিয়োগ খুঁজছি Role বর্তমানে পাওয়া যাচ্ছে না।');
    }

    $isActive = $user->activeRoles()
        ->get()
        ->contains('id', $role->id);

    if (!$isActive) {
        return redirect()
            ->route('dashboard.roles.setup', [
                'role' => $role->slug,
            ])
            ->with(
                'warning',
                'বিনিয়োগের জন্য আবেদন করতে হলে আগে আপনার "বিনিয়োগ খুঁজছি" প্রোফাইল তৈরি ও Active করতে হবে।'
            );
    }

    return null;
}


/**
 * Investor-এর জন্য আলাদা Proposal Form।
 */
public function createRequestProposal(string $slug): View
{


$alreadyApplied = InvestmentProposal::query()
    ->where('investment_request_id', $investmentRequest->id)
    ->where('sender_user_id', Auth::id())
    ->where('proposal_type', 'investment_offer')
    ->exists();

if ($alreadyApplied) {
    return redirect()
        ->route('investments.requests.show', $investmentRequest->slug)
        ->with('error', 'আপনি এই আবেদনে ইতোমধ্যে প্রস্তাব পাঠিয়েছেন।');
}



    $investmentRequest = InvestmentRequest::query()
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    abort_if(
        (int) $investmentRequest->user_id === (int) Auth::id(),
        403,
        'নিজের প্রকাশিত আবেদনে বিনিয়োগ প্রস্তাব পাঠানো যাবে না।'
    );

    return view(
        'portal.investments.requests.proposal',
        compact('investmentRequest')
    );
}


/**
 * Investor-এর প্রস্তাব সংরক্ষণ।
 */
public function sendOfferToRequest(Request $request, string $slug)
{
    $investmentRequest = InvestmentRequest::query()
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    abort_if(
        (int) $investmentRequest->user_id === (int) Auth::id(),
        403,
        'নিজের প্রকাশিত আবেদনে প্রস্তাব পাঠানো যাবে না।'
    );

    // বাংলা ও আরবি সংখ্যা ইংরেজিতে রূপান্তর।
    foreach ([
        'proposed_amount',
        'equity_percentage',
        'profit_share_percentage',
    ] as $field) {
        if ($request->filled($field)) {
            $request->merge([
                $field => $this->normalizeNumber($request->input($field)),
            ]);
        }
    }

    $validated = $request->validate([
        'proposed_amount' => [
            'required',
            'numeric',
            'gt:0',
            'max:999999999999.99',
        ],

        'equity_percentage' => [
            'nullable',
            'numeric',
            'between:0,100',
        ],

        'profit_share_percentage' => [
            'nullable',
            'numeric',
            'between:0,100',
        ],

        'message' => [
            'required',
            'string',
            'min:20',
            'max:5000',
        ],
    ], [
        'proposed_amount.required' => 'আপনি কত টাকা বিনিয়োগ করবেন তা লিখুন।',
        'proposed_amount.numeric' => 'বিনিয়োগের পরিমাণ সঠিক নয়।',
        'proposed_amount.gt' => 'বিনিয়োগের পরিমাণ শূন্যের বেশি হতে হবে।',

        'equity_percentage.numeric' => 'মালিকানার অংশ সঠিক সংখ্যা হতে হবে।',
        'equity_percentage.between' => 'মালিকানার অংশ ০ থেকে ১০০-এর মধ্যে হতে হবে।',

        'profit_share_percentage.numeric' => 'লাভের অংশ সঠিক সংখ্যা হতে হবে।',
        'profit_share_percentage.between' => 'লাভের অংশ ০ থেকে ১০০-এর মধ্যে হতে হবে।',

        'message.required' => 'আপনার প্রস্তাব ও শর্তাবলি লিখুন।',
        'message.min' => 'প্রস্তাবের বিবরণ কমপক্ষে ২০ অক্ষরের হতে হবে।',
        'message.max' => 'প্রস্তাবের বিবরণ সর্বোচ্চ ৫০০০ অক্ষরের হতে পারবে।',
    ]);

    // একই Request-এ একই Investor-এর একাধিক Pending Proposal আটকানো।
$alreadyApplied = InvestmentProposal::query()
    ->where('investment_request_id', $investmentRequest->id)
    ->where('sender_user_id', Auth::id())
    ->where('proposal_type', 'investment_offer')
    ->exists();

if ($alreadyApplied) {
    return redirect()
        ->route('investments.requests.show', $investmentRequest->slug)
        ->with('error', 'আপনি এই বিনিয়োগের আবেদনে ইতোমধ্যে একটি প্রস্তাব পাঠিয়েছেন। একই আবেদনে দ্বিতীয়বার প্রস্তাব পাঠানো যাবে না।');
}

    InvestmentProposal::create([
        'investment_offer_id' => null,
        'investment_request_id' => $investmentRequest->id,

        'sender_user_id' => Auth::id(),
        'receiver_user_id' => $investmentRequest->user_id,

        'proposal_type' => 'investment_offer',

        'proposed_amount' => $validated['proposed_amount'],
        'equity_percentage' => $validated['equity_percentage'] ?? null,
        'profit_share_percentage' => $validated['profit_share_percentage'] ?? null,

        'message' => $validated['message'],
        'status' => 'pending',
    ]);

    return redirect()
        ->route('investments.requests.show', $investmentRequest->slug)
        ->with('success', 'আপনার বিনিয়োগ প্রস্তাব সফলভাবে পাঠানো হয়েছে।');
}




}