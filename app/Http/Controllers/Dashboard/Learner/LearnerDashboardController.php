<?php

namespace App\Http\Controllers\Dashboard\Learner;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseLessonProgress;
use Illuminate\Support\Facades\Auth;

class LearnerDashboardController extends Controller
{
        public function index(Request $request)
        {
            // প্রকাশিত সব কোর্স দিয়ে শুরু হবে
            $query = Course::with([
                    'category',
                    'trainer',
                ])
                ->where('status', 'published');

            // কোর্সের নাম বা বিবরণ দিয়ে সার্চ
            if ($request->filled('search')) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // ক্যাটাগরি ফিল্টার
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            // কোর্সের পর্যায় ফিল্টার
            if ($request->filled('level')) {
                $query->where('course_level', $request->level);
            }

            // সব কোর্স দেখাবে, ফিল্টার থাকলে ফিল্টার অনুযায়ী দেখাবে
            $courses = $query
                ->latest('published_at')
                ->paginate(12)
                ->withQueryString();

            // শুধু Training ক্যাটাগরি
            $categories = Category::where('type', 'training')
                ->where('is_active', true)
                ->whereNotNull('parent_id')
                ->orderBy('name')
                ->get();

            return view('dashboard.learner.courses.index', compact(
                'courses',
                'categories'
            ));
        }
}