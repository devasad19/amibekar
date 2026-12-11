<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\BusinessPost;
use App\Models\Category;
use Illuminate\Http\Request;

class BusinessPostPortalController extends Controller
{
    public function opportunities(Request $request)
    {
        $posts = $this->postQuery('opportunity', $request)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('type', 'business_opportunity')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('portal.business.opportunities', compact(
            'posts',
            'categories'
        ));
    }

    public function partnerships(Request $request)
    {
        $posts = $this->postQuery('partnership', $request)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('type', 'business_partnership')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('portal.business.partnerships', compact(
            'posts',
            'categories'
        ));
    }

    public function showOpportunity(BusinessPost $businessPost)
    {
        abort_unless(
            $businessPost->post_type === 'opportunity'
            && $businessPost->status === 'published',
            404
        );

        return $this->showPost($businessPost, 'portal.business.show');
    }

    public function showPartnership(BusinessPost $businessPost)
    {
        abort_unless(
            $businessPost->post_type === 'partnership'
            && $businessPost->status === 'published',
            404
        );

        return $this->showPost($businessPost, 'portal.business.show');
    }

    private function postQuery(string $type, Request $request)
    {
        $query = BusinessPost::with(['category', 'user'])
            ->withCount('applications')
            ->where('post_type', $type)
            ->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('application_deadline')
                  ->orWhereDate('application_deadline', '>=', today());
            });

        if ($request->filled('q')) {
            $search = trim($request->q);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . trim($request->location) . '%');
        }

        return $query->latest('published_at');
    }

    private function showPost(BusinessPost $businessPost, string $view)
    {
        $businessPost->increment('views');

        $businessPost->load(['category', 'user']);

        $hasApplied = auth()->check()
            ? $businessPost->applications()
                ->where('user_id', auth()->id())
                ->exists()
            : false;

        return view($view, compact('businessPost', 'hasApplied'));
    }
}