@extends('layouts.dashboard')

@section('title', 'কোর্স খুঁজুন')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">কোর্স খুঁজুন</h1>
        <p class="text-sm text-gray-500 mt-1">
            নিজের প্রয়োজন অনুযায়ী কোর্স নির্বাচন করুন।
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

    {{-- Filters --}}
    <form method="GET" action="{{ route('dashboard.learner.courses.index') }}"
          class="bg-white border rounded-2xl p-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="কোর্সের নাম লিখুন"
               class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm focus:ring-2 focus:ring-emerald-500">

        <select name="category"
                class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm">
            <option value="">সব ক্যাটাগরি</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected((string) request('category') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="level"
                class="w-full border border-gray-300 rounded-lg px-3 py-3 text-sm">
            <option value="">সব পর্যায়</option>
            <option value="beginner" @selected(request('level') === 'beginner')>প্রাথমিক</option>
            <option value="intermediate" @selected(request('level') === 'intermediate')>মধ্যম</option>
            <option value="advanced" @selected(request('level') === 'advanced')>উন্নত</option>
            <option value="all" @selected(request('level') === 'all')>সবার জন্য</option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                    class="flex-1 rounded-lg bg-emerald-600 text-white font-semibold text-sm">
                খুঁজুন
            </button>

            <a href="{{ route('dashboard.learner.courses.index') }}"
               class="px-4 flex items-center justify-center rounded-lg bg-gray-100 text-gray-600 text-sm">
                মুছুন
            </a>
        </div>

    </form>

    {{-- Course List --}}
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">

        @forelse($courses as $course)

            <div class="bg-white border rounded-2xl overflow-hidden flex flex-col">

                <div class="h-48 bg-gray-100">
                    @if($course->thumbnail)
                        <img src="{{ asset('storage/app/public/'.$course->thumbnail) }}"
                             alt="{{ $course->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-5xl">
                            📚
                        </div>
                    @endif
                </div>

                <div class="p-5 flex-1 flex flex-col">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs text-emerald-700 bg-emerald-50 px-2 py-1 rounded-full">
                            {{ $course->category->name ?? 'অন্যান্য' }}
                        </span>

                        <span class="text-xs text-gray-500">
                            @switch($course->course_level)
                                @case('beginner') প্রাথমিক @break
                                @case('intermediate') মধ্যম @break
                                @case('advanced') উন্নত @break
                                @default সবার জন্য
                            @endswitch
                        </span>
                    </div>

                    <h3 class="font-bold text-gray-800 mt-3 text-lg">
                        {{ $course->title }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                        {{ $course->short_description }}
                    </p>

                    <p class="text-xs text-gray-500 mt-3 mb-3">
                        প্রশিক্ষক: {{ $course->trainer->name ?? 'নির্ধারিত নয়' }}
                    </p>
 
<div class="mt-auto pt-3 border-t border-gray-100 flex items-end justify-between gap-3">

    @php
        $coursePrice = (float) $course->price;
        $discount = (float) ($course->discount_price ?? 0);

        // Discount হলো ছাড়ের পরিমাণ
        $payableAmount = max(0, $coursePrice - $discount);

        $initialPayment = (float) ($course->initial_payment_amount ?? 0);
        $remainingAmount = max(0, $payableAmount - $initialPayment);
    @endphp

    <div class="min-w-0">

        @if($coursePrice <= 0 || $payableAmount <= 0)

            <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-sm">
                🎉 বিনামূল্যে
            </span>

        @else

            {{-- Course Price --}}
            <div class="flex items-center flex-wrap gap-2">

                @if($discount > 0)
                    <span class="text-xs text-gray-400 line-through">
                        ৳{{ number_format($coursePrice, 0) }}
                    </span>
                @endif

                <span class="text-xl font-extrabold text-gray-800">
                    ৳{{ number_format($payableAmount, 0) }}
                </span>

                @if($discount > 0)
                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-1 rounded-full">
                        {{ number_format(($discount / $coursePrice) * 100, 0) }}% ছাড়
                    </span>
                @endif

            </div>

            {{-- Initial Enrollment Fee --}}
            <div class="mt-2 space-y-1">

                <div class="flex items-center gap-1.5 text-xs">
                    <span class="text-emerald-700 font-semibold">
                        ভর্তি ফি:
                    </span>

                    <span class="font-bold text-emerald-700">
                        ৳{{ number_format($initialPayment, 0) }}
                    </span>
                </div>

              

            </div>

        @endif

    </div>

    <a href="{{ route('dashboard.learner.courses.show', $course) }}"
       class="shrink-0 inline-flex items-center gap-1 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
        বিস্তারিত
        <span>→</span>
    </a>

</div>


                </div>
            </div>

        @empty
            <div class="sm:col-span-2 xl:col-span-3 bg-white border rounded-2xl p-10 text-center">
                <div class="text-4xl mb-3">🔎</div>
                <p class="font-semibold text-gray-700">কোনো কোর্স পাওয়া যায়নি।</p>
                <p class="text-sm text-gray-500 mt-1">অন্য নামে অথবা অন্য ক্যাটাগরিতে খুঁজে দেখুন।</p>
            </div>
        @endforelse

    </div>

    <div>
        {{ $courses->links() }}
    </div>

</div>
@endsection