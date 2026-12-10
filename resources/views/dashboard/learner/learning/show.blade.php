@extends('layouts.dashboard')

@section('title', 'কোর্স শিখুন - '.$course->title)

@section('content')
<div class="space-y-5">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif
@if($errors->any())
    <div class="p-4 rounded-xl bg-red-50 text-red-700 text-sm">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif


    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('dashboard.learner.learning.index') }}"
               class="text-sm text-emerald-700 font-semibold">
                ← আমার শেখা
            </a>

            <h1 class="text-xl md:text-2xl font-bold text-gray-800 mt-2">
                {{ $course->title }}
            </h1>
        </div>

        <div class="text-sm text-gray-600">
            {{ $completedCount }} / {{ $totalLessons }} টি লেসন সম্পন্ন
        </div>
    </div>

    {{-- Overall Progress --}}
    <div class="bg-white border rounded-2xl p-5">
        <div class="flex justify-between text-sm mb-2">
            <span class="font-semibold text-gray-700">আপনার অগ্রগতি</span>
            <span class="font-bold text-emerald-700">{{ $percentage }}%</span>
        </div>

        <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full bg-emerald-500 rounded-full"
                 style="width: {{ $percentage }}%">
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-5">

        {{-- Lesson Content --}}
        <div class="lg:col-span-2 space-y-5">

            <div class="bg-white border rounded-2xl overflow-hidden">

                @if($currentLesson)

                    <div class="p-5 border-b">
                        <h2 class="text-lg font-bold text-gray-800">
                            {{ $currentLesson->title }}
                        </h2>

                        <p class="text-xs text-gray-500 mt-1">
                            @if($currentLesson->content_type === 'video')
                                ভিডিও লেসন
                            @elseif($currentLesson->content_type === 'article')
                                পাঠ্য লেসন
                            @else
                                ফাইল লেসন
                            @endif
                        </p>
                    </div>

                    <div class="p-5">

                        @if($currentLesson->content_type === 'video')

                            @if($currentLesson->video_url)
                                <div class="rounded-xl bg-gray-100 p-5">
                                    <p class="text-sm text-gray-600 mb-3">
                                        ভিডিওটি দেখতে নিচের লিংকে প্রবেশ করুন।
                                    </p>

                                    <a href="{{ $currentLesson->video_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex px-5 py-3 rounded-lg bg-emerald-600 text-white font-semibold text-sm">
                                        ▶ ভিডিও দেখুন
                                    </a>
                                </div>
                            @else
                                <p class="text-sm text-gray-500">
                                    এই লেসনের ভিডিও এখনো যুক্ত করা হয়নি।
                                </p>
                            @endif

                        @elseif($currentLesson->content_type === 'article')

                            <div class="prose max-w-none text-gray-700 leading-8 whitespace-pre-line">
                                {{ $currentLesson->content }}
                            </div>

                        @elseif($currentLesson->content_type === 'file')

                            <p class="text-sm text-gray-500">
                                এই লেসনের ফাইল এখনো যুক্ত করা হয়নি।
                            </p>

                        @endif

                        <div class="mt-8 pt-5 border-t">

                            @if(in_array($currentLesson->id, $completedLessonIds))
                                <div class="p-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm font-semibold">
                                    <span>✓</span> এই লেসনটি আপনি সম্পন্ন করেছেন।
                                </div>
                            @else
                                <form method="POST"
                                      action="{{ route('dashboard.learner.learning.lessons.complete', [
                                          'course' => $course->id,
                                          'lesson' => $currentLesson->id,
                                      ]) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-600 text-white font-semibold">
                                        ✓ লেসন সম্পন্ন করেছি
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>

                @else

                    <div class="p-10 text-center">
                        <div class="text-5xl mb-3">📖</div>
                        <h2 class="font-bold text-gray-800">কোনো লেসন পাওয়া যায়নি</h2>
                        <p class="text-sm text-gray-500 mt-2">
                            প্রশিক্ষক এখনো এই কোর্সে লেসন যুক্ত করেননি।
                        </p>
                    </div>

                @endif

            </div>

        </div>

        {{-- Course Curriculum --}}
        <div class="bg-white border rounded-2xl p-4 h-fit">

            <h2 class="font-bold text-gray-800 mb-4">কোর্সের পাঠ্যসূচি</h2>

            <div class="space-y-4">

                @forelse($course->sections as $section)

                    <div>
                        <h3 class="text-sm font-bold text-gray-700 mb-2">
                            {{ $loop->iteration }}. {{ $section->title }}
                        </h3>

                        <div class="space-y-1">

                            @foreach($section->lessons as $lesson)

                                @php
                                    $isCompleted = in_array($lesson->id, $completedLessonIds);
                                    $isCurrent = $currentLesson?->id === $lesson->id;
                                @endphp

                                <a href="{{ route('dashboard.learner.learning.show', $course) }}?lesson={{ $lesson->id }}"
                                   class="flex items-start gap-2 p-3 rounded-lg text-sm
                                   {{ $isCurrent ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'hover:bg-gray-50 text-gray-600' }}">

                                    <span class="shrink-0">
                                        {{ $isCompleted ? '✓' : '○' }}
                                    </span>

                                    <span class="flex-1">
                                        {{ $lesson->title }}
                                    </span>

                                </a>

                            @endforeach

                        </div>
                    </div>

                @empty
                    <p class="text-sm text-gray-500">
                        কোনো সেকশন যুক্ত করা হয়নি।
                    </p>
                @endforelse

            </div>

        </div>

    </div>

    @if($totalLessons > 0 && $percentage === 100)
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5">
            <h2 class="font-bold text-emerald-800">অভিনন্দন! কোর্সটি সম্পন্ন করেছেন।</h2>
            <p class="text-sm text-emerald-700 mt-1">
                আপনার কোর্স সম্পন্ন হয়েছে। সার্টিফিকেট সুবিধা চালু হলে এখান থেকে সংগ্রহ করতে পারবেন।
            </p>
        </div>
    @endif

</div>
@endsection