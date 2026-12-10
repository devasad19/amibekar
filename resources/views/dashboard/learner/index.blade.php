@extends('layouts.dashboard')

@section('title', 'শিক্ষার্থী ড্যাশবোর্ড')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">শিক্ষার্থী ড্যাশবোর্ড</h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার শেখার অগ্রগতি ও কোর্সগুলো এক জায়গায় দেখুন।
            </p>
        </div>

        <a href="{{ route('dashboard.learner.courses.index') }}"
           class="inline-flex justify-center px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700">
            + কোর্স খুঁজুন
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-white border rounded-2xl p-5">
            <p class="text-sm text-gray-500">মোট কোর্স</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $totalCourses }}
            </h2>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <p class="text-sm text-gray-500">চলমান কোর্স</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $inProgressCourses }}
            </h2>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <p class="text-sm text-gray-500">সম্পন্ন কোর্স</p>
            <h2 class="text-3xl font-bold text-emerald-600 mt-2">
                {{ $completedCourses }}
            </h2>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <p class="text-sm text-gray-500">সম্পন্ন লেসন</p>
            <h2 class="text-3xl font-bold text-purple-600 mt-2">
                {{ $completedLessons }}
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                মোট {{ $totalLessons }} টি লেসনের মধ্যে
            </p>
        </div>

    </div>

    {{-- My Recent Courses --}}
    <section class="bg-white border rounded-2xl p-5">

        <div class="flex items-center justify-between gap-3 mb-5">
            <h2 class="text-lg font-bold text-gray-800">আমার শেখা</h2>

            <a href="{{ route('dashboard.learner.learning.index') }}"
               class="text-sm text-emerald-700 font-semibold">
                সব দেখুন →
            </a>
        </div>

        @forelse($recentEnrollments as $enrollment)
            @if($enrollment->course)
                @php
                    $course = $enrollment->course;

                    $lessonIds = $course->sections
                        ->flatMap(fn($section) => $section->lessons)
                        ->pluck('id');

                    $total = $lessonIds->count();

                    $completed = $total > 0
                        ? \App\Models\CourseLessonProgress::where('user_id', auth()->id())
                            ->whereIn('lesson_id', $lessonIds)
                            ->where('is_completed', true)
                            ->count()
                        : 0;

                    $percent = $total > 0
                        ? (int) round(($completed / $total) * 100)
                        : 0;
                @endphp

                <div class="flex flex-col sm:flex-row gap-4 py-4 border-t first:border-t-0">

                    <div class="w-full sm:w-32 h-24 bg-gray-100 rounded-xl overflow-hidden shrink-0">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/'.$course->thumbnail) }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-3xl">
                                📚
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-gray-800">
                            {{ $course->title }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            প্রশিক্ষক:
                            {{ $course->trainer->name ?? 'নির্ধারিত নয়' }}
                        </p>

                        <div class="mt-3">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>শেখার অগ্রগতি</span>
                                <span>{{ $percent }}%</span>
                            </div>

                            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full rounded-full"
                                     style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <a href="{{ route('dashboard.learner.learning.show', $course) }}"
                           class="px-4 py-2 rounded-lg bg-emerald-50 text-emerald-700 text-sm font-semibold whitespace-nowrap">
                            শেখা চালিয়ে যান
                        </a>
                    </div>

                </div>
            @endif
        @empty
            <div class="text-center py-10">
                <div class="text-4xl mb-3">📚</div>
                <p class="text-gray-600 font-semibold">এখনো কোনো কোর্সে ভর্তি হননি।</p>
                <a href="{{ route('dashboard.learner.courses.index') }}"
                   class="inline-block mt-4 text-emerald-700 font-semibold">
                    কোর্স খুঁজুন →
                </a>
            </div>
        @endforelse

    </section>

    {{-- Featured Courses --}}
    <section>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800">নতুন প্রকাশিত কোর্স</h2>

            <a href="{{ route('dashboard.learner.courses.index') }}"
               class="text-sm text-emerald-700 font-semibold">
                সব কোর্স →
            </a>
        </div>

        <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">

            @foreach($featuredCourses as $course)
                <div class="bg-white border rounded-2xl overflow-hidden">

                    <div class="h-36 bg-gray-100">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/'.$course->thumbnail) }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="h-full flex items-center justify-center text-4xl">
                                📚
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 line-clamp-2">
                            {{ $course->title }}
                        </h3>

                        <p class="text-xs text-gray-500 mt-2">
                            {{ $course->trainer->name ?? 'প্রশিক্ষক' }}
                        </p>

                        <a href="{{ route('dashboard.learner.courses.show', $course) }}"
                           class="block text-center mt-4 py-2 rounded-lg bg-emerald-50 text-emerald-700 text-sm font-semibold">
                            বিস্তারিত দেখুন
                        </a>
                    </div>

                </div>
            @endforeach

        </div>
    </section>

</div>
@endsection