@extends('layouts.dashboard')

@section('title', 'আমার শেখা')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">আমার শেখা</h1>
        <p class="text-sm text-gray-500 mt-1">
            আপনার ভর্তি হওয়া সব কোর্স ও শেখার অগ্রগতি।
        </p>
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

    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">

        @forelse($enrollments as $enrollment)

            @if($enrollment->course)
                @php
                    $course = $enrollment->course;
                    $itemProgress = $progress[$enrollment->id] ?? [
                        'total' => 0,
                        'completed' => 0,
                        'percentage' => 0,
                    ];
                @endphp

                <div class="bg-white border rounded-2xl overflow-hidden">

                    <div class="h-44 bg-gray-100">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/'.$course->thumbnail) }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-5xl">
                                📚
                            </div>
                        @endif
                    </div>

                    <div class="p-5">

                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs px-2 py-1 rounded-full
                                {{ $enrollment->status === 'active'
                                    ? 'bg-emerald-50 text-emerald-700'
                                    : 'bg-yellow-50 text-yellow-700' }}">
                                {{ $enrollment->status === 'active' ? 'চলমান' : 'স্থগিত' }}
                            </span>

                            @if($enrollment->completed_at)
                                <span class="text-xs text-emerald-700">সম্পন্ন</span>
                            @endif
                        </div>

                        <h2 class="font-bold text-gray-800 mt-3">
                            {{ $course->title }}
                        </h2>

                        <p class="text-xs text-gray-500 mt-2">
                            প্রশিক্ষক: {{ $course->trainer->name ?? 'নির্ধারিত নয়' }}
                        </p>

                        <div class="mt-5">
                            <div class="flex justify-between text-xs text-gray-500 mb-2">
                                <span>শেখার অগ্রগতি</span>
                                <span>{{ $itemProgress['percentage'] }}%</span>
                            </div>

                            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full"
                                     style="width: {{ $itemProgress['percentage'] }}%">
                                </div>
                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                {{ $itemProgress['completed'] }} / {{ $itemProgress['total'] }} টি লেসন সম্পন্ন
                            </p>
                        </div>

                        @if($enrollment->status === 'active')
                            <a href="{{ route('dashboard.learner.learning.show', $course) }}"
                               class="block text-center mt-5 py-3 rounded-xl bg-emerald-600 text-white text-sm font-semibold">
                                {{ $enrollment->completed_at ? 'আবার দেখুন' : 'শেখা চালিয়ে যান' }}
                            </a>
                        @else
                            <div class="mt-5 py-3 rounded-xl bg-gray-100 text-gray-500 text-center text-sm">
                                কোর্সটি বর্তমানে স্থগিত
                            </div>
                        @endif

                    </div>
                </div>
            @endif

        @empty
            <div class="sm:col-span-2 xl:col-span-3 bg-white border rounded-2xl p-10 text-center">
                <div class="text-5xl mb-3">🎓</div>
                <h2 class="font-bold text-gray-800">আপনি এখনো কোনো কোর্সে ভর্তি হননি</h2>

                <a href="{{ route('dashboard.learner.courses.index') }}"
                   class="inline-block mt-4 px-5 py-3 rounded-xl bg-emerald-600 text-white text-sm font-semibold">
                    কোর্স খুঁজুন
                </a>
            </div>
        @endforelse

    </div>

    <div>
        {{ $enrollments->links() }}
    </div>

</div>
@endsection