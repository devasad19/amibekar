
@extends('layouts.dashboard')

@section('title', 'শিক্ষার্থীর বিস্তারিত')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    <a href="{{ route('dashboard.trainer.students.index') }}"
       class="text-sm text-emerald-700">← শিক্ষার্থী তালিকায় ফিরে যান</a>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white border rounded-xl p-5 space-y-4">

        <div>
            <h1 class="text-xl font-bold text-gray-800">
                {{ $enrollment->user->name ?? 'শিক্ষার্থী' }}
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                {{ $enrollment->user->email ?? '' }}
            </p>
        </div>

        <div class="bg-gray-50 rounded-lg p-4">
            <div class="text-xs text-gray-500">কোর্স</div>
            <div class="font-semibold text-gray-800 mt-1">
                {{ $enrollment->course->title }}
            </div>
            <div class="text-xs text-gray-500 mt-2">
                ভর্তি: {{ $enrollment->enrolled_at?->format('d-m-Y') ?? '-' }}
            </div>
        </div>

        <div>
            <div class="flex justify-between text-sm mb-2">
                <span class="font-semibold text-gray-700">শিক্ষার অগ্রগতি</span>
                <span class="font-bold text-emerald-700">{{ $progress }}%</span>
            </div>

            <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
                <div class="bg-emerald-500 h-3 rounded-full"
                     style="width: {{ $progress }}%"></div>
            </div>

            <p class="text-xs text-gray-500 mt-2">
                {{ $completedLessons }} / {{ $totalLessons }} টি পাঠ সম্পন্ন
            </p>
        </div>

        <div class="border-t pt-4">
            <h2 class="font-semibold text-gray-800 mb-3">কোর্সের পাঠসমূহ</h2>

            @foreach($enrollment->course->sections as $section)
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">
                        {{ $section->title }}
                    </h3>

                    @foreach($section->lessons as $lesson)
                        <div class="flex justify-between gap-3 py-2 border-b last:border-0 text-sm">
                            <span>{{ $lesson->title }}</span>
                            <span class="text-xs text-gray-500">
                                {{ $lesson->duration_minutes }} মিনিট
                            </span>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="border-t pt-4">
            <h2 class="font-semibold text-gray-800 mb-3">ভর্তির অবস্থা</h2>

            <form method="POST"
                  action="{{ route('dashboard.trainer.students.status', $enrollment) }}"
                  class="flex flex-wrap gap-2">
                @csrf
                @method('PATCH')

                <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="active" @selected($enrollment->status === 'active')>সক্রিয়</option>
                    <option value="suspended" @selected($enrollment->status === 'suspended')>স্থগিত</option>
                </select>

                <button class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm">
                    অবস্থা আপডেট
                </button>
            </form>
        </div>

<div class="border-t pt-4">

    <div class="flex items-center justify-between gap-3 mb-3">
        <h2 class="font-semibold text-gray-800">কোর্সের পাঠসমূহ</h2>

        <span class="text-xs font-semibold text-emerald-700">
            {{ $completedLessons }}/{{ $totalLessons }} সম্পন্ন
        </span>
    </div>

    <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden mb-4">
        <div class="h-full bg-emerald-500 rounded-full"
             style="width: {{ $progress }}%">
        </div>
    </div>

    @forelse($enrollment->course->sections as $section)

        <div class="mb-5">

            <h3 class="text-sm font-semibold text-gray-700 mb-2">
                {{ $loop->iteration }}. {{ $section->title }}
            </h3>

            <div class="border rounded-lg divide-y">

                @forelse($section->lessons as $lesson)

                    @php
                        $isCompleted = in_array(
                            (int) $lesson->id,
                            $completedLessonIds,
                            true
                        );
                    @endphp

                    <div class="flex items-center justify-between gap-3 p-3">

                        <div class="flex items-center gap-2 min-w-0">

                            @if($isCompleted)
                                <span class="flex-shrink-0 w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold">
                                    ✓
                                </span>
                            @else
                                <span class="flex-shrink-0 w-6 h-6 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center text-xs">
                                    ○
                                </span>
                            @endif

                            <div class="min-w-0">
                                <p class="text-sm text-gray-800">
                                    {{ $lesson->title }}
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $lesson->duration_minutes }} মিনিট
                                </p>
                            </div>

                        </div>

                        @if($isCompleted)
                            <span class="text-xs text-emerald-700 font-semibold whitespace-nowrap">
                                সম্পন্ন
                            </span>
                        @else
                            <span class="text-xs text-gray-500 whitespace-nowrap">
                                বাকি
                            </span>
                        @endif

                    </div>

                @empty
                    <p class="p-3 text-sm text-gray-500">
                        এই সেকশনে কোনো লেসন নেই।
                    </p>
                @endforelse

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
@endsection
