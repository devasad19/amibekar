<?php

namespace App\Http\Controllers;

use App\Models\CourseEnrollment;
use App\Models\CourseLessonProgress;
use Illuminate\Http\Request;
 


class TrainerStudentController extends Controller
{
    public function index(Request $request)
    {
        $query = CourseEnrollment::with(['user', 'course'])
            ->whereHas('course', fn ($q) =>
                $q->where('trainer_id', auth()->id())
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $enrollments = $query
            ->latest('enrolled_at')
            ->paginate(15)
            ->withQueryString();

        $courses = auth()->user()
            ->trainerCourses()
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('dashboard.trainer.students.index', compact(
            'enrollments',
            'courses'
        ));
    }

public function show(CourseEnrollment $enrollment)
{
    $enrollment = CourseEnrollment::with([
        'user',
        'course.sections.lessons',
    ])
    ->whereKey($enrollment->id)
    ->whereHas('course', function ($query) {
        $query->where('trainer_id', auth()->id());
    })
    ->firstOrFail();

    $lessonIds = $enrollment->course->sections
        ->flatMap(fn ($section) => $section->lessons->pluck('id'));

    $completedLessonIds = CourseLessonProgress::where(
            'user_id',
            $enrollment->user_id
        )
        ->whereIn('lesson_id', $lessonIds)
        ->where('is_completed', true)
        ->pluck('lesson_id')
        ->map(fn ($id) => (int) $id)
        ->all();

    $totalLessons = $lessonIds->count();
    $completedLessons = count($completedLessonIds);

    $progress = $totalLessons > 0
        ? (int) round(($completedLessons / $totalLessons) * 100)
        : 0;

    return view('dashboard.trainer.students.show', compact(
        'enrollment',
        'progress',
        'totalLessons',
        'completedLessons',
        'completedLessonIds'
    ));
}

    public function updateStatus(Request $request, CourseEnrollment $enrollment)
    {
        $this->authorizeEnrollment($enrollment);

        $validated = $request->validate([
            'status' => ['required', 'in:active,suspended'],
        ]);

        $enrollment->update([
            'status' => $validated['status'],
        ]);

        return back()->with(
            'success',
            'শিক্ষার্থীর ভর্তি অবস্থা আপডেট হয়েছে।'
        );
    }

    private function authorizeEnrollment(CourseEnrollment $enrollment): void
    {
        abort_unless(
            $enrollment->course
                && (int) $enrollment->course->trainer_id === (int) auth()->id(),
            403
        );
    }
}
