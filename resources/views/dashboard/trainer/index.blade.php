
@extends('layouts.dashboard')

@section('title', 'প্রশিক্ষক ড্যাশবোর্ড')

@section('content')
<div class="space-y-5">

    <div>
        <h1 class="text-xl font-bold text-gray-800">প্রশিক্ষক ড্যাশবোর্ড</h1>
        <p class="text-sm text-gray-500 mt-1">আপনার কোর্স ও শিক্ষার্থীদের কার্যক্রম দেখুন।</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">

        @foreach([
            ['মোট কোর্স', $stats['total_courses'], '📚'],
            ['প্রকাশিত কোর্স', $stats['published_courses'], '📢'],
            ['Draft কোর্স', $stats['draft_courses'], '📝'],
            ['শিক্ষার্থী', $stats['total_students'], '👥'],
        ] as $item)

            <div class="bg-white border rounded-xl p-4">
                <div class="text-2xl">{{ $item[2] }}</div>
                <div class="text-2xl font-bold text-gray-800 mt-2">{{ number_format($item[1]) }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ $item[0] }}</div>
            </div>

        @endforeach

    </div>

    <div class="grid sm:grid-cols-2 gap-3">

        <a href="{{ route('dashboard.trainer.courses.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl p-4">
            <div class="text-lg font-semibold">➕ নতুন কোর্স তৈরি</div>
            <p class="text-xs text-emerald-50 mt-1">আপনার জ্ঞান ও দক্ষতা দিয়ে কোর্স তৈরি করুন।</p>
        </a>

        <a href="{{ route('dashboard.trainer.students.index') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl p-4">
            <div class="text-lg font-semibold">👥 শিক্ষার্থী দেখুন</div>
            <p class="text-xs text-blue-50 mt-1">ভর্তি হওয়া শিক্ষার্থীদের পরিচালনা করুন।</p>
        </a>

    </div>

    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b flex justify-between items-center">
            <h2 class="font-bold text-gray-800">সাম্প্রতিক কোর্স</h2>
            <a href="{{ route('dashboard.trainer.courses.index') }}"
               class="text-xs text-emerald-700 font-semibold">সব কোর্স দেখুন</a>
        </div>

        @forelse($recentCourses as $course)
            <div class="p-4 border-b last:border-0 flex justify-between items-center gap-3">
                <div class="min-w-0">
                    <div class="font-semibold text-sm text-gray-800 truncate">{{ $course->title }}</div>
                    <div class="text-xs text-gray-500 mt-1">
                        {{ $course->students_count }} জন শিক্ষার্থী
                    </div>
                </div>

                <a href="{{ route('dashboard.trainer.courses.edit', $course) }}"
                   class="text-xs text-emerald-700 font-semibold shrink-0">সম্পাদনা</a>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-gray-500">
                এখনো কোনো কোর্স তৈরি করেননি।
            </div>
        @endforelse

    </div>

    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b">
            <h2 class="font-bold text-gray-800">সাম্প্রতিক শিক্ষার্থী</h2>
        </div>

        @forelse($recentStudents as $enrollment)
            <div class="p-4 border-b last:border-0 flex justify-between items-center gap-3">
                <div>
                    <div class="font-semibold text-sm text-gray-800">
                        {{ $enrollment->user->name ?? 'নাম পাওয়া যায়নি' }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        {{ $enrollment->course->title ?? '' }}
                    </div>
                </div>

                <a href="{{ route('dashboard.trainer.students.show', $enrollment) }}"
                   class="text-xs text-blue-700 font-semibold">বিস্তারিত</a>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-gray-500">
                এখনো কোনো শিক্ষার্থী ভর্তি হয়নি।
            </div>
        @endforelse

    </div>

</div>
@endsection
