<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\InvestmentOffer;
use App\Models\InvestmentProposal;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class InvestorController extends Controller
{
    /**
     * Ensure the current user is using the Investor role.
     */
    private function authorizeInvestor(): void
    {
        $investorRoleId = Role::where('slug', 'investor')->value('id');

        abort_unless(
            auth()->check()
            && $investorRoleId
            && (int) session('active_role_id') === (int) $investorRoleId,
            403,
            'এই পেজটি ব্যবহারের জন্য Investor Role সক্রিয় করুন।'
        );
    }

    /**
     * Normalize Bengali and Arabic digits.
     */
    private function normalizeNumbers(array $data): array
    {
        $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
        $ar = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
        $en = ['0','1','2','3','4','5','6','7','8','9'];

        $numericFields = [
            'investment_min',
            'investment_max',
            'proposed_amount',
            'equity_percentage',
            'profit_share_percentage',
        ];

        foreach ($numericFields as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $value = str_replace($bn, $en, $data[$field]);
                $value = str_replace($ar, $en, $value);
                $data[$field] = str_replace([',', ' '], '', $value);
            }
        }

        return $data;
    }

    /**
     * Investor Dashboard.
     */
    public function index()
    {
        $this->authorizeInvestor();

        $userId = auth()->id();

        $stats = [
            'total_offers' => InvestmentOffer::where('user_id', $userId)->count(),

            'published_offers' => InvestmentOffer::where('user_id', $userId)
                ->where('status', 'published')
                ->count(),

            'received_proposals' => InvestmentProposal::where('receiver_user_id', $userId)
                ->count(),

            'pending_proposals' => InvestmentProposal::where('receiver_user_id', $userId)
                ->where('status', 'pending')
                ->count(),

            'sent_offers' => InvestmentProposal::where('sender_user_id', $userId)
                ->where('proposal_type', 'investment_offer')
                ->count(),
        ];

        $recentOffers = InvestmentOffer::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $recentProposals = InvestmentProposal::with([
                'sender',
                'investmentRequest',
            ])
            ->where('receiver_user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.roles.dashboards.investor', compact(
            'stats',
            'recentOffers',
            'recentProposals'
        ));
    }

    /**
     * List investor's investment offers.
     */
    public function offers()
    {
        $this->authorizeInvestor();

        $offers = InvestmentOffer::query()
            ->where('user_id', Auth::id())
            ->with([
                'category',
                'applications.sender',
            ])
            ->withCount([
                'applications',
            ])
            ->latest()
            ->paginate(15);

        return view('dashboard.investor.offers.index', compact('offers'));
        
    }

    /**
     * Show create offer form.
     */
    public function createOffer()
    {
        $this->authorizeInvestor();

        $categories = \App\Models\Category::where('type', 'investment_sector')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.investor.offers.create', compact('categories'));
    }

    /**
     * Store new investment offer.
     */
    public function storeOffer(Request $request)
    {
        $this->authorizeInvestor();

        $data = $this->normalizeNumbers($request->all());

        $validated = validator($data, [
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->where('type', 'investment_sector')
                    ->where('is_active', true),
            ],
            'title' => 'required|string|max:200',
            'investment_min' => 'nullable|numeric|min:0',
            'investment_max' => 'required|numeric|min:0|gte:investment_min',
            'investment_type' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'investment_terms' => 'nullable|string',
            'description' => 'required|string',
            'application_deadline' => 'nullable|date|after_or_equal:today',
            'status' => 'required|in:draft,published',
        ])->validate();

        $validated['user_id'] = auth()->id();
        $validated['slug'] = $this->generateUniqueSlug($validated['title']);
        $validated['published_at'] = $validated['status'] === 'published'
            ? now()
            : null;

        InvestmentOffer::create($validated);

        return redirect()
            ->route('dashboard.investor.investment-offers.index')
            ->with('success', 'বিনিয়োগের প্রস্তাব সফলভাবে সংরক্ষণ হয়েছে।');
    }

    /**
     * Show edit offer form.
     */
    public function editOffer(InvestmentOffer $investmentOffer)
    {
        $this->authorizeInvestor();

        abort_unless($investmentOffer->user_id === auth()->id(), 403);

        $categories = \App\Models\Category::where('type', 'investment_sector')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.investor.offers.edit', compact(
            'investmentOffer',
            'categories'
        ));
    }

    /**
     * Update investment offer.
     */
    public function updateOffer(Request $request, InvestmentOffer $investmentOffer)
    {
        $this->authorizeInvestor();

        abort_unless($investmentOffer->user_id === auth()->id(), 403);

        $data = $this->normalizeNumbers($request->all());

        $validated = validator($data, [
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->where('type', 'investment_sector')
                    ->where('is_active', true),
            ],
            'title' => 'required|string|max:200',
            'investment_min' => 'nullable|numeric|min:0',
            'investment_max' => 'required|numeric|min:0|gte:investment_min',
            'investment_type' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'investment_terms' => 'nullable|string',
            'description' => 'required|string',
            'application_deadline' => 'nullable|date|after_or_equal:today',
            'status' => 'required|in:draft,published,paused,closed',
        ])->validate();

        if ($validated['status'] === 'published' && !$investmentOffer->published_at) {
            $validated['published_at'] = now();
        }

        $investmentOffer->update($validated);

        return redirect()
            ->route('dashboard.investor.investment-offers.index')
            ->with('success', 'বিনিয়োগের প্রস্তাব আপডেট হয়েছে।');
    }

    /**
     * Delete investment offer.
     */
    public function destroyOffer(InvestmentOffer $investmentOffer)
    {
        $this->authorizeInvestor();

        abort_unless($investmentOffer->user_id === auth()->id(), 403);

        $investmentOffer->delete();

        return redirect()
            ->route('dashboard.investor.investment-offers.index')
            ->with('success', 'বিনিয়োগের প্রস্তাব মুছে ফেলা হয়েছে।');
    }

 

    /**
     * Show received proposal details.
     */
    public function showProposal(InvestmentProposal $investmentProposal)
    {
        $this->authorizeInvestor();

        abort_unless(
            $investmentProposal->receiver_user_id === auth()->id(),
            403
        );

        $investmentProposal->load([
            'sender',
            'investmentOffer',
            'investmentRequest',
        ]);

        return view('dashboard.investor.proposals.show', compact(
            'investmentProposal'
        ));
    }

    /**
     * Update received proposal status.
     */
    public function updateProposalStatus(
        Request $request,
        InvestmentProposal $investmentProposal
    ) {
        $this->authorizeInvestor();

        abort_unless(
            $investmentProposal->receiver_user_id === auth()->id(),
            403
        );

        $validated = $request->validate([
            'status' => 'required|in:reviewed,shortlisted,accepted,rejected',
        ]);

        $investmentProposal->update([
            'status' => $validated['status'],
            'reviewed_at' => $investmentProposal->reviewed_at ?? now(),
            'responded_at' => in_array(
                $validated['status'],
                ['accepted', 'rejected']
            ) ? now() : $investmentProposal->responded_at,
        ]);

        return back()->with('success', 'প্রস্তাবের অবস্থা আপডেট হয়েছে।');
    }

    /**
     * List investment offers sent by investor to business seekers.
     */

/*
|--------------------------------------------------------------------------
| আমার বিনিয়োগ অফার
|--------------------------------------------------------------------------
| বিনিয়োগকারী যেসব বিনিয়োগ প্রস্তাব সরাসরি
| বিনিয়োগ প্রত্যাশীদের পাঠিয়েছেন।
*/

public function myInvestmentOffers()
{
    $this->authorizeInvestor();

    $proposals = \App\Models\InvestmentProposal::query()
        ->where('sender_user_id', auth()->id())
        ->where('proposal_type', 'investment_offer')
        ->with([
            'investmentRequest.category',
            'receiver',
        ])
        ->latest()
        ->paginate(10);

    return view(
        'dashboard.investor.my-investment-offers.index',
        compact('proposals')
    );
}


/*
|--------------------------------------------------------------------------
| বিনিয়োগ প্রত্যাশীদের প্রস্তাবসমূহ
|--------------------------------------------------------------------------
| বিনিয়োগকারীর প্রকাশিত অফারে যারা আবেদন করেছেন।
*/

public function receivedProposals()
{
    $this->authorizeInvestor();

    $proposals = \App\Models\InvestmentProposal::query()
        ->where('receiver_user_id', auth()->id())
        ->where('proposal_type', 'application')
        ->whereNotNull('investment_offer_id')
        ->with([
            'investmentOffer.category',
            'sender',
        ])
        ->latest()
        ->paginate(10);

    return view(
        'dashboard.investor.proposals.index',
        compact('proposals')
    );
}

    /**
     * Show outgoing investment offer details.
     */
    public function showMyInvestmentOffer(InvestmentProposal $investmentProposal)
    {
        $this->authorizeInvestor();

        abort_unless(
            $investmentProposal->sender_user_id === auth()->id()
            && $investmentProposal->proposal_type === 'investment_offer',
            403
        );

        $investmentProposal->load([
            'receiver',
            'investmentRequest',
        ]);

        return view('dashboard.investor.my-investment-offers.show', compact(
            'investmentProposal'
        ));
    }

    /**
     * Withdraw an outgoing investment offer.
     */
    public function withdrawInvestmentOffer(InvestmentProposal $investmentProposal)
    {
        $this->authorizeInvestor();

        abort_unless(
            $investmentProposal->sender_user_id === auth()->id()
            && $investmentProposal->proposal_type === 'investment_offer',
            403
        );

        abort_unless(
            $investmentProposal->status === 'pending',
            403,
            'এই প্রস্তাবটি আর প্রত্যাহার করা যাবে না।'
        );

        $investmentProposal->update([
            'status' => 'withdrawn',
        ]);

        return redirect()
            ->route('dashboard.investor.my-investment-offers.index')
            ->with('success', 'আপনার বিনিয়োগ অফার প্রত্যাহার করা হয়েছে।');
    }

    /**
     * Generate a unique slug.
     */
    private function generateUniqueSlug(string $title): string
    {
        $slug = Str::slug($title);

        if ($slug === '') {
            $slug = 'investment-offer';
        }

        $slug .= '-' . Str::lower(Str::random(8));

        return $slug;
    }
}
