
@extends('layouts.portal')

@section('title', $job->title . ' - Amibekar.com')

@section('content')

@php
    $employmentTypes = [
        'full_time' => 'পূর্ণকালীন',
        'part_time' => 'খণ্ডকালীন',
        'contract' => 'চুক্তিভিত্তিক',
        'temporary' => 'অস্থায়ী',
        'internship' => 'ইন্টার্নশিপ',
        'daily' => 'দৈনিক',
        'project' => 'প্রজেক্টভিত্তিক',
    ];

    $workplaceTypes = [
        'onsite' => 'অফিসে / সরাসরি',
        'remote' => 'রিমোট',
        'hybrid' => 'হাইব্রিড',
    ];

    $salaryPeriods = [
        'hourly' => 'প্রতি ঘণ্টা',
        'daily' => 'প্রতিদিন',
        'weekly' => 'প্রতি সপ্তাহ',
        'monthly' => 'প্রতি মাস',
        'yearly' => 'প্রতি বছর',
        'project' => 'প্রজেক্ট',
    ];

    $genderOptions = [
        'any' => 'সকলের জন্য',
        'male' => 'পুরুষ',
        'female' => 'নারী',
    ];

    $applicationMethods = [
        'platform' => 'Amibekar-এর মাধ্যমে',
        'email' => 'ইমেইলের মাধ্যমে',
        'external' => 'বাহ্যিক ওয়েবসাইটের মাধ্যমে',
    ];

    $deadlinePassed = $job->application_deadline
        && $job->application_deadline->isPast()
        && !$job->application_deadline->isToday();

    $canApply = $job->status === 'published'
        && !$deadlinePassed;

    $isLoggedIn = auth()->check();

    $alreadyApplied = $isLoggedIn
        && \App\Models\JobApplication::where('job_id', $job->id)
            ->where('user_id', auth()->id())
            ->exists();

    $requirements = is_array($job->requirements)
        ? $job->requirements
        : [];

    $benefits = is_array($job->benefits)
        ? $job->benefits
        : [];

    $salaryText = 'আলোচনা সাপেক্ষে';

    if ($job->salary_negotiable) {
        $salaryText = 'আলোচনা সাপেক্ষে';
    } elseif ($job->salary_min || $job->salary_max) {
        $salaryText = number_format((float) ($job->salary_min ?? 0));

        if ($job->salary_max) {
            $salaryText .= ' - ' . number_format((float) $job->salary_max);
        }

        $salaryText .= ' টাকা';

        if ($job->salary_period) {
            $salaryText .= ' / ' . ($salaryPeriods[$job->salary_period] ?? $job->salary_period);
        }
    }
@endphp

<div class="bg-slate-50 min-h-screen py-8 md:py-12">

    <div class="max-w-6xl mx-auto px-4">

        {{-- Breadcrumb --}}
        <div class="mb-5 text-sm text-gray-500">
            <a href="{{ route('jobs.index') }}" class="hover:text-emerald-600">
                চাকরি
            </a>
            <span class="mx-2">/</span>
            <span class="text-gray-700">{{ $job->title }}</span>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">

            {{-- Main Content --}}
            <main class="lg:col-span-2 space-y-6">

                {{-- Job Header --}}
                <section class="bg-white border border-gray-200 rounded-2xl p-5 md:p-8">

                    <div class="flex flex-wrap justify-between gap-3">

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                            {{ $employmentTypes[$job->employment_type] ?? $job->employment_type }}
                        </span>

                        @if($job->application_deadline)
                            <span class="text-xs text-gray-500">
                                শেষ তারিখ:
                                {{ $job->application_deadline->format('d M Y') }}
                            </span>
                        @endif

                    </div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-5 leading-snug">
                        {{ $job->title }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-4 text-sm text-gray-600">

                        <span>
                            <span class="font-semibold text-gray-800">
                                {{ $job->organization?->name ?? 'প্রতিষ্ঠানের নাম উল্লেখ নেই' }}
                            </span>
                        </span>

                        @if($job->category)
                            <span>{{ $job->category->name }}</span>
                        @endif

                        @if($job->location)
                            <span>{{ $job->location->name }}</span>
                        @endif

                    </div>

                    <div class="flex flex-wrap gap-2 mt-6">

                        @if($job->workplace_type)
                            <span class="px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs">
                                {{ $workplaceTypes[$job->workplace_type] ?? $job->workplace_type }}
                            </span>
                        @endif

                        @if($job->vacancies)
                            <span class="px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs">
                                {{ $job->vacancies }}টি পদ
                            </span>
                        @endif

                        @if($job->views)
                            <span class="px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs">
                                {{ number_format($job->views) }} বার দেখা হয়েছে
                            </span>
                        @endif

                    </div>

                </section>


                {{-- Job Overview --}}
                <section class="bg-white border border-gray-200 rounded-2xl p-5 md:p-8">

                    <h2 class="text-lg font-bold text-gray-900 mb-5">
                        চাকরির সংক্ষিপ্ত বিবরণ
                    </h2>

                    <div class="grid sm:grid-cols-2 gap-5">

                        <div>
                            <p class="text-xs text-gray-500">বেতন</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $salaryText }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">চাকরির ধরন</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $employmentTypes[$job->employment_type] ?? $job->employment_type ?? 'উল্লেখ নেই' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">কর্মস্থলের ধরন</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $workplaceTypes[$job->workplace_type] ?? 'উল্লেখ নেই' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">কর্মস্থল</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $job->location?->name ?? 'উল্লেখ নেই' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">শূন্যপদ</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $job->vacancies ?? 'উল্লেখ নেই' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">আবেদনের শেষ তারিখ</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $job->application_deadline?->format('d M Y') ?? 'উল্লেখ নেই' }}
                            </p>
                        </div>

                    </div>

                </section>


                {{-- Description --}}
                @if($job->description)
                    <section class="bg-white border border-gray-200 rounded-2xl p-5 md:p-8">

                        <h2 class="text-lg font-bold text-gray-900 mb-5">
                            চাকরির দায়িত্ব ও বিবরণ
                        </h2>

                        <div class="text-sm text-gray-700 leading-8 whitespace-pre-line">
                            {{ $job->description }}
                        </div>

                    </section>
                @endif


                {{-- Requirements --}}
                <section class="bg-white border border-gray-200 rounded-2xl p-5 md:p-8">

                    <h2 class="text-lg font-bold text-gray-900 mb-5">
                        যোগ্যতা ও প্রয়োজনীয়তা
                    </h2>

                    <div class="grid sm:grid-cols-2 gap-5 mb-6">

                        <div>
                            <p class="text-xs text-gray-500">শিক্ষাগত যোগ্যতা</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $job->education_level ?: 'উল্লেখ নেই' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">অভিজ্ঞতা</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                @if(!is_null($job->experience_min_years) || !is_null($job->experience_max_years))
                                    {{ $job->experience_min_years ?? 0 }}
                                    থেকে
                                    {{ $job->experience_max_years ?? 'যেকোনো' }}
                                    বছর
                                @else
                                    উল্লেখ নেই
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">বয়সসীমা</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                @if($job->age_min || $job->age_max)
                                    {{ $job->age_min ?? '—' }}
                                    থেকে
                                    {{ $job->age_max ?? '—' }}
                                    বছর
                                @else
                                    উল্লেখ নেই
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">লিঙ্গ</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $genderOptions[$job->gender_preference] ?? 'উল্লেখ নেই' }}
                            </p>
                        </div>

                    </div>

                    @if(count($requirements))
                        <div class="border-t pt-5">

                            <h3 class="font-semibold text-gray-800 mb-3">
                                অন্যান্য প্রয়োজনীয়তা
                            </h3>

                            <ul class="space-y-2 text-sm text-gray-700">

                                @foreach($requirements as $requirement)
                                    <li class="flex gap-2">
                                        <span class="text-emerald-600">✓</span>
                                        <span>{{ $requirement }}</span>
                                    </li>
                                @endforeach

                            </ul>

                        </div>
                    @endif

                </section>


                {{-- Benefits --}}
                @if(count($benefits))
                    <section class="bg-white border border-gray-200 rounded-2xl p-5 md:p-8">

                        <h2 class="text-lg font-bold text-gray-900 mb-5">
                            সুযোগ-সুবিধা
                        </h2>

                        <ul class="space-y-3 text-sm text-gray-700">

                            @foreach($benefits as $benefit)
                                <li class="flex gap-2">
                                    <span class="text-emerald-600">✓</span>
                                    <span>{{ $benefit }}</span>
                                </li>
                            @endforeach

                        </ul>

                    </section>
                @endif


                {{-- Application Instructions --}}
                @if($job->application_instructions)
                    <section class="bg-white border border-gray-200 rounded-2xl p-5 md:p-8">

                        <h2 class="text-lg font-bold text-gray-900 mb-4">
                            আবেদনের নির্দেশনা
                        </h2>

                        <div class="text-sm text-gray-700 leading-7 whitespace-pre-line">
                            {{ $job->application_instructions }}
                        </div>

                    </section>
                @endif

            </main>


            {{-- Right Sidebar --}}
            <aside class="space-y-5">

                {{-- Apply Card --}}
                <section class="bg-white border border-gray-200 rounded-2xl p-5 sticky top-5">

@php
    $isLoggedIn = auth()->check();

    $deadlinePassed = $job->application_deadline
        && now()->startOfDay()->gt($job->application_deadline->copy()->endOfDay());

    $canApply = $job->status === 'published' && !$deadlinePassed;

    $applicationMethod = $job->application_method;

    $alreadyApplied = $isLoggedIn
        ? \App\Models\JobApplication::where('job_id', $job->id)
            ->where('user_id', auth()->id())
            ->exists()
        : false;
@endphp

<h2 class="font-bold text-gray-900 text-lg">
    এই চাকরিতে আবেদন করুন
</h2>

<p class="text-sm text-gray-500 mt-2">
    আবেদন করার আগে চাকরির যোগ্যতা ও নির্দেশনা ভালোভাবে পড়ে নিন।
</p>

<div class="mt-5">

    @if(!$canApply)

        <div class="bg-red-50 border border-red-100 text-red-700 rounded-xl p-4 text-sm">
            এই চাকরিতে বর্তমানে আবেদন গ্রহণ করা হচ্ছে না।
        </div>

    @elseif($applicationMethod === 'platform' || $applicationMethod === 'email')

        @if(!$isLoggedIn)

            <a href="{{ route('login', ['redirect' => url()->current()]) }}"
               class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl">
                লগইন করে আবেদন করুন
            </a>

        @elseif(!$alreadyApplied)

            <a href="{{ route('jobs.apply.create', ['job' => $job->slug]) }}"
               class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl">
                আবেদন করুন
            </a>

        @else

            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl p-4 text-sm">

                <p class="font-bold">
                    আপনি ইতোমধ্যে এই চাকরিতে আবেদন করেছেন।
                </p>

                <a href="{{ route('dashboard.job-seeker.applications.index') }}"
                   class="underline inline-block mt-2">
                    আমার আবেদন দেখুন
                </a>

            </div>

        @endif

        @if($applicationMethod === 'email')
            <p class="text-xs text-gray-500 mt-3">
                আবেদনটি নিয়োগদাতার ইমেইলে পাঠানো হবে।
            </p>
        @endif

    @elseif($applicationMethod === 'external')

        @if($job->application_url)

            <a href="{{ $job->application_url }}"
               target="_blank"
               rel="noopener noreferrer"
               class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl">
                বাহ্যিক ওয়েবসাইটে আবেদন করুন ↗
            </a>

        @else

            <p class="text-sm text-red-600">
                নিয়োগদাতা আবেদন করার ওয়েবসাইট প্রদান করেননি।
            </p>

        @endif

    @else

        <p class="text-sm text-red-600">
            এই চাকরির আবেদনের পদ্ধতি সঠিকভাবে নির্ধারণ করা হয়নি।
        </p>

    @endif

</div>


                    @if($job->application_deadline)
                        <div class="border-t mt-5 pt-4 text-sm">
                            <p class="text-gray-500">আবেদনের শেষ তারিখ</p>
                            <p class="font-bold text-gray-800 mt-1">
                                {{ $job->application_deadline->format('d M Y') }}
                            </p>
                        </div>
                    @endif

                </section>


                {{-- Organization --}}
                <section class="bg-white border border-gray-200 rounded-2xl p-5">

                    <h2 class="font-bold text-gray-900 mb-4">
                        নিয়োগদাতা প্রতিষ্ঠান
                    </h2>

                    <p class="font-semibold text-gray-800">
                        {{ $job->organization?->name ?? 'প্রতিষ্ঠানের নাম উল্লেখ নেই' }}
                    </p>

                    @if($job->organization?->description)
                        <p class="text-sm text-gray-600 mt-3 leading-6">
                            {{ $job->organization->description }}
                        </p>
                    @endif

                    @if($job->contact_person)
                        <div class="mt-4 text-sm">
                            <p class="text-gray-500">যোগাযোগের ব্যক্তি</p>
                            <p class="font-semibold mt-1">
                                {{ $job->contact_person }}
                            </p>
                        </div>
                    @endif

                    @if($job->contact_phone)
                        <div class="mt-3 text-sm">
                            <p class="text-gray-500">যোগাযোগ নম্বর</p>
                            <a href="tel:{{ $job->contact_phone }}"
                               class="font-semibold text-emerald-700 mt-1 inline-block">
                                {{ $job->contact_phone }}
                            </a>
                        </div>
                    @endif

                    @if($job->organization?->website)
                        <a href="{{ $job->organization->website }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-block text-sm text-emerald-700 font-semibold mt-4">
                            প্রতিষ্ঠানের ওয়েবসাইট ↗
                        </a>
                    @endif

                </section>

                <a href="{{ route('jobs.index') }}"
                   class="block text-center text-sm text-emerald-700 font-semibold py-3">
                    ← সকল চাকরি দেখুন
                </a>

            </aside>

        </div>

    </div>

</div>

@endsection
