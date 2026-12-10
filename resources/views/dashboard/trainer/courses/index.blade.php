
@extends('layouts.dashboard')

@section('title', 'আমার কোর্স')

@section('content')
<div class="space-y-4">

    <div class="flex justify-between items-center gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">আমার কোর্স</h1>
            <p class="text-xs text-gray-500 mt-1">আপনার তৈরি করা কোর্স পরিচালনা করুন।</p>
        </div>

        <a href="{{ route('dashboard.trainer.courses.create') }}"
           class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold">
            + নতুন কোর্স
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-red-50 text-red-700 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">

        @forelse($courses as $course)

            <div class="bg-white border rounded-xl overflow-hidden">

                @if($course->thumbnail)
                    <img src="{{ asset('storage/app/public/'.$course->thumbnail) }}"
                         alt="{{ $course->title }}"
                         class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-emerald-50 flex items-center justify-center text-5xl">
                        📚
                    </div>
                @endif

                <div class="p-4 space-y-3">

                    <div class="flex justify-between items-start gap-2">
                        <h2 class="font-bold text-gray-800">{{ $course->title }}</h2>

                        <span class="text-xs px-2 py-1 rounded-full shrink-0
                            {{ $course->status === 'published' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $course->status === 'published' ? 'প্রকাশিত' : 'Draft' }}
                        </span>
                    </div>

                    <p class="text-xs text-gray-500 line-clamp-2">
                        {{ $course->short_description }}
                    </p>

                    <div class="grid grid-cols-3 gap-2 text-xs text-gray-600">
                        <div>👥 {{ $course->students_count }} জন শিক্ষার্থী</div>
                        <div>📖 {{ $course->lessons_count }} টি পাঠ</div>
                        <div>Enrollment Fee: ৳{{ $course->initial_payment_amount }} </div>
                    </div>

@php
    $coursePrice = (float) $course->price;
    $discount = (float) ($course->discount_price ?? 0);
    $payableAmount = max(0, $coursePrice - $discount);
@endphp

<div class="flex justify-between items-center border-t pt-3">

    <div>
        @if($coursePrice > 0)

            <div class="flex items-center gap-2 flex-wrap">

                @if($discount > 0)
                    <span class="text-sm text-gray-400 line-through">
                        ৳{{ number_format($coursePrice, 2) }}
                    </span>
                @endif

                <span class="font-bold text-emerald-700">
                    ৳{{ number_format($payableAmount, 2) }}
                </span>

            </div>

            @if($discount > 0)
                <p class="text-xs text-emerald-600 mt-1">
                    ৳{{ number_format($discount, 2) }} ছাড়
                </p>
            @endif

        @else
            <span class="font-bold text-emerald-700">
                বিনামূল্যে
            </span>
        @endif
    </div>

    <a href="{{ route('dashboard.trainer.courses.edit', $course) }}"
       class="px-3 py-2 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-semibold">
        সম্পাদনা
    </a>

</div>


                    <form method="POST"
                          action="{{ route('dashboard.trainer.courses.destroy', $course) }}"
                          onsubmit="return confirm('এই কোর্সটি মুছে ফেলতে চান?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-xs text-red-600">কোর্স মুছুন</button>
                    </form>

                </div>
            </div>

        @empty
            <div class="md:col-span-2 xl:col-span-3 bg-white border rounded-xl p-10 text-center">
                <div class="text-4xl mb-3">📚</div>
                <p class="text-sm text-gray-500">এখনো কোনো কোর্স তৈরি করেননি।</p>
                <a href="{{ route('dashboard.trainer.courses.create') }}"
                   class="inline-block mt-3 px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm">
                    প্রথম কোর্স তৈরি করুন
                </a>
            </div>
        @endforelse

    </div>

    {{ $courses->links() }}

</div>
@endsection
