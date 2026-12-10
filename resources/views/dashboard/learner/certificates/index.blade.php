@extends('layouts.dashboard')

@section('title', 'আমার সার্টিফিকেট')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">আমার সার্টিফিকেট</h1>
        <p class="text-sm text-gray-500 mt-1">
            সম্পন্ন করা কোর্সগুলোর সার্টিফিকেট এখানে পাওয়া যাবে।
        </p>
    </div>

    <div class="bg-white border rounded-2xl overflow-hidden">

        @forelse($completedCourses as $enrollment)

            @if($enrollment->course)
                <div class="p-5 border-b last:border-b-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <h2 class="font-bold text-gray-800">
                            {{ $enrollment->course->title }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            প্রশিক্ষক:
                            {{ $enrollment->course->trainer->name ?? 'নির্ধারিত নয়' }}
                        </p>

                        <p class="text-xs text-gray-400 mt-2">
                            সম্পন্ন:
                            {{ $enrollment->completed_at?->format('d M Y') }}
                        </p>
                    </div>

                    <span class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-yellow-50 text-yellow-700 text-sm font-semibold">
                        সার্টিফিকেট শিগগিরই
                    </span>

                </div>
            @endif

        @empty

            <div class="p-10 text-center">
                <div class="text-5xl mb-3">📜</div>
                <h2 class="font-bold text-gray-800">
                    এখনো কোনো কোর্স সম্পন্ন করেননি।
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    কোর্সের সব লেসন সম্পন্ন হলে এখানে দেখা যাবে।
                </p>

                <a href="{{ route('dashboard.learner.courses.index') }}"
                   class="inline-block mt-4 px-5 py-3 rounded-xl bg-emerald-600 text-white text-sm font-semibold">
                    কোর্স খুঁজুন
                </a>
            </div>

        @endforelse

    </div>

</div>
@endsection