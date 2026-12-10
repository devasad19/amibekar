<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;

class TrainerDashboardController extends Controller
{
    public function index()
    {
        $trainerId = auth()->id();

        $courses = Course::where('trainer_id', $trainerId);

        $stats = [
            'total_courses' => (clone $courses)->count(),

            'published_courses' => (clone $courses)
                ->where('status', 'published')->count(),

            'draft_courses' => (clone $courses)
                ->where('status', 'draft')->count(),

            'total_students' => CourseEnrollment::whereHas(
                'course',
                fn ($q) => $q->where('trainer_id', $trainerId)
            )->where('status', 'active')->distinct('user_id')->count('user_id'),
        ];

        $recentCourses = Course::where('trainer_id', $trainerId)
            ->withCount([
                'enrollments as students_count' => fn ($q) =>
                    $q->where('status', 'active'),
            ])
            ->latest()
            ->take(5)
            ->get();

        $recentStudents = CourseEnrollment::with([
                'user',
                'course',
            ])
            ->whereHas('course', fn ($q) =>
                $q->where('trainer_id', $trainerId)
            )
            ->latest('enrolled_at')
            ->take(5)
            ->get();

        return view('dashboard.trainer.index', compact(
            'stats',
            'recentCourses',
            'recentStudents'
        ));
    }
}
