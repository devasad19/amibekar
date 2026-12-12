<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Job;
use App\Models\WorkPost;
use App\Models\BusinessPost;
use App\Models\InvestmentOffer;
use App\Models\InvestmentRequest;

class HomeController extends Controller
{
    public function index()
    {
        $latestJobs = Job::with(['organization', 'location', 'category'])
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('application_deadline')
                    ->orWhereDate('application_deadline', '>=', today());
            })
            ->latest()
            ->take(6)
            ->get();

        $latestWorks = WorkPost::with(['poster', 'location', 'category'])
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('application_deadline')
                    ->orWhereDate('application_deadline', '>=', today());
            })
            ->latest()
            ->take(6)
            ->get();

        $jobCount = Job::where('status', 'published')->count();

        $workCount = WorkPost::where('status', 'published')->count();

        $jobCategories = Category::where('type', 'job')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->withCount('jobs')
            ->orderBy('name')
            ->take(8)
            ->get();


// সর্বশেষ ব্যবসার সুযোগ
$latestOpportunities = BusinessPost::with(['category', 'user'])
    ->withCount('applications')
    ->where('post_type', 'opportunity')
    ->where('status', 'published')
    ->where(function ($q) {
        $q->whereNull('application_deadline')
          ->orWhereDate('application_deadline', '>=', today());
    })
    ->latest('published_at')
    ->take(3)
    ->get();

// সর্বশেষ ব্যবসায়িক সহযোগিতা
$latestPartnerships = BusinessPost::with(['category', 'user'])
    ->withCount('applications')
    ->where('post_type', 'partnership')
    ->where('status', 'published')
    ->where(function ($q) {
        $q->whereNull('application_deadline')
          ->orWhereDate('application_deadline', '>=', today());
    })
    ->latest('published_at')
    ->take(3)
    ->get();



$latestInvestmentOffers = InvestmentOffer::query()
    ->with(['user', 'category'])
    ->where('status', 'published')
    ->whereNotNull('published_at')
    ->where(function ($query) {
        $query->whereNull('application_deadline')
            ->orWhereDate('application_deadline', '>=', now()->toDateString());
    })
    ->latest('published_at')
    ->take(3)
    ->get();


$latestInvestmentRequests = InvestmentRequest::query()
    ->with(['user', 'category'])
    ->where('status', 'published')
    ->whereNotNull('published_at')
    ->where(function ($query) {
        $query->whereNull('application_deadline')
            ->orWhereDate('application_deadline', '>=', now()->toDateString());
    })
    ->latest('published_at')
    ->take(3)
    ->get();





        return view('portal.home', compact(
            'latestJobs',
            'latestWorks',
            'jobCount',
            'workCount',
            'latestOpportunities',
            'latestPartnerships',
            'jobCategories',

    'latestInvestmentOffers',
    'latestInvestmentRequests'
        ));
    }
}