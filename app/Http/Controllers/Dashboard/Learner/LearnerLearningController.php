<?php

namespace App\Http\Controllers\Dashboard\Learner;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseLesson;
use App\Models\CourseLessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class LearnerLearningController extends Controller
{
    /**
     * আমার শেখা
     */
    public function index()
    {
        $enrollments = CourseEnrollment::with([
                'course.trainer',
                'course.category',
                'course.sections.lessons',
            ])
            ->where('user_id', Auth::id())
            ->latest('enrolled_at')
            ->paginate(12);

        $progress = [];

        foreach ($enrollments as $enrollment) {
            if (!$enrollment->course) {
                continue;
            }

            $lessonIds = $enrollment->course->sections
                ->flatMap(fn ($section) => $section->lessons)
                ->pluck('id');

            $total = $lessonIds->count();

            $completed = $total > 0
                ? CourseLessonProgress::where('user_id', Auth::id())
                    ->whereIn('lesson_id', $lessonIds)
                    ->where('is_completed', true)
                    ->count()
                : 0;

            $progress[$enrollment->id] = [
                'total' => $total,
                'completed' => $completed,
                'percentage' => $total > 0
                    ? (int) round(($completed / $total) * 100)
                    : 0,
            ];
        }

        return view('dashboard.learner.learning.index', compact(
            'enrollments',
            'progress'
        ));
    }

    /**
     * কোর্স শেখার পেজ
     */
public function show(Course $course, Request $request)
{
    $user = auth()->user();

    $enrollment = CourseEnrollment::where('course_id', $course->id)
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->firstOrFail();

    $course->load([
        'sections.lessons' => function ($query) {
            $query->orderBy('sort_order');
        },
    ]);

    $lessonIds = $course->sections
        ->flatMap(fn ($section) => $section->lessons->pluck('id'))
        ->values();

    $completedLessonIds = CourseLessonProgress::where('user_id', $user->id)
        ->whereIn('lesson_id', $lessonIds)
        ->where('is_completed', true)
        ->pluck('lesson_id')
        ->map(fn ($id) => (int) $id)
        ->all();

    $totalLessons = $lessonIds->count();
    $completedCount = count($completedLessonIds);

    $percentage = $totalLessons > 0
        ? (int) round(($completedCount / $totalLessons) * 100)
        : 0;

    $currentLesson = null;

    if ($request->filled('lesson')) {
        $currentLesson = $course->sections
            ->flatMap(fn ($section) => $section->lessons)
            ->firstWhere('id', (int) $request->lesson);
    }

    if (!$currentLesson) {
        $currentLesson = $course->sections
            ->flatMap(fn ($section) => $section->lessons)
            ->first(fn ($lesson) => !in_array(
                (int) $lesson->id,
                $completedLessonIds,
                true
            ));
    }

    if (!$currentLesson) {
        $currentLesson = $course->sections
            ->flatMap(fn ($section) => $section->lessons)
            ->first();
    }

    return view('dashboard.learner.learning.show', compact(
        'course',
        'enrollment',
        'currentLesson',
        'completedLessonIds',
        'totalLessons',
        'completedCount',
        'percentage'
    ));
}



    /**
     * লেসন সম্পন্ন করা
     */
public function completeLesson(Course $course, CourseLesson $lesson)
{
    $user = auth()->user();

    // শিক্ষার্থীর Active Enrollment থাকতে হবে
    $enrollment = CourseEnrollment::where('course_id', $course->id)
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->firstOrFail();

    // Lesson অবশ্যই এই Course-এর অন্তর্ভুক্ত হতে হবে
    abort_unless(
        $course->sections()
            ->whereHas('lessons', function ($query) use ($lesson) {
                $query->where('course_lessons.id', $lesson->id);
            })
            ->exists(),
        404
    );

    DB::transaction(function () use ($user, $lesson, $course, $enrollment) {

        CourseLessonProgress::updateOrCreate(
            [
                'lesson_id' => $lesson->id,
                'user_id' => $user->id,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        // কোর্সের সব Lesson সম্পন্ন হয়েছে কি না
        $totalLessons = $course->lessons()->count();

        $completedLessons = CourseLessonProgress::where('user_id', $user->id)
            ->whereHas('lesson.section', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->where('is_completed', true)
            ->count();

        if ($totalLessons > 0 && $completedLessons >= $totalLessons) {
            $enrollment->update([
                'completed_at' => $enrollment->completed_at ?? now(),
            ]);
        }
    });

    return redirect()
        ->route('dashboard.learner.learning.show', [
            'course' => $course->id,
            'lesson' => $lesson->id,
        ])
        ->with('success', 'লেসনটি সফলভাবে সম্পন্ন হয়েছে।');
}


    /**
     * সার্টিফিকেট
     *
     * সার্টিফিকেট জেনারেশন এখনো যুক্ত হয়নি।
     */
    public function certificates()
    {
        $completedCourses = CourseEnrollment::with([
                'course.trainer',
            ])
            ->where('user_id', Auth::id())
            ->whereNotNull('completed_at')
            ->latest('completed_at')
            ->get();

        return view(
            'dashboard.learner.certificates.index',
            compact('completedCourses')
        );
    }

    /**
     * Active enrollment যাচাই
     */
    private function activeEnrollment(Course $course): CourseEnrollment
    {
        $enrollment = CourseEnrollment::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->first();

        abort_unless($enrollment, 403);

        return $enrollment;
    }
}