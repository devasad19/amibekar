
@extends('layouts.dashboard')

@section('title', 'আবেদনকারীর বিস্তারিত')

@section('content')

@php
    $statuses = [
        'pending' => ['label' => 'অপেক্ষমাণ', 'color' => 'amber'],
        'reviewed' => ['label' => 'পর্যালোচিত', 'color' => 'blue'],
        'shortlisted' => ['label' => 'নির্বাচিত', 'color' => 'emerald'],
        'rejected' => ['label' => 'বাতিল', 'color' => 'red'],
        'hired' => ['label' => 'নিয়োগ সম্পন্ন', 'color' => 'purple'],
    ];

    $currentStatus = $statuses[$application->status] ?? [
        'label' => $application->status,
        'color' => 'gray',
    ];

    $statusClasses = [
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'red' => 'bg-red-50 text-red-700 ring-red-200',
        'purple' => 'bg-purple-50 text-purple-700 ring-purple-200',
        'gray' => 'bg-gray-50 text-gray-700 ring-gray-200',
    ];
@endphp

<div class="max-w-6xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="{{ route('dashboard.employer.jobs.index') }}"
                   class="hover:text-emerald-600">
                    চাকরি পরিচালনা
                </a>
                <span>/</span>
                <span>আবেদনকারীর বিস্তারিত</span>
            </div>

            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                আবেদনকারীর প্রোফাইল
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                {{ $application->job->title ?? 'চাকরির তথ্য নেই' }}
            </p>
        </div>

        <a href="{{ route('dashboard.employer.jobs.applicants.index', ['job' => $job->id]) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 text-sm font-semibold shadow-sm">
            ← আবেদনকারীদের তালিকা
        </a>

    </div>


    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-800">
            {{ session('warning') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <p class="font-semibold mb-2">অনুগ্রহ করে নিচের তথ্যগুলো ঠিক করুন:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Applicant Profile Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="bg-gradient-to-r from-emerald-700 to-teal-600 px-6 py-7 md:px-8">

            <div class="flex flex-wrap items-center justify-between gap-5">

                <div class="flex items-center gap-4">

                    <div class="w-16 h-16 rounded-2xl bg-white/20 border border-white/30 flex items-center justify-center text-3xl text-white font-bold">
                        {{ mb_substr($application->user->name ?? 'আ', 0, 1) }}
                    </div>

                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-white">
                            {{ $application->user->name ?? 'নাম পাওয়া যায়নি' }}
                        </h2>

                        <p class="text-emerald-50 text-sm mt-1">
                            চাকরির আবেদনকারী
                        </p>
                    </div>

                </div>

                <div>
                    <span class="inline-flex px-3 py-1.5 rounded-full text-sm font-semibold ring-1 {{ $statusClasses[$currentStatus['color']] }}">
                        {{ $currentStatus['label'] }}
                    </span>
                </div>

            </div>

        </div>


        <div class="p-6 md:p-8">

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <div>
                    <p class="text-xs font-semibold text-gray-400 mb-2">
                        ইমেইল ঠিকানা
                    </p>
                    <p class="text-sm font-semibold text-gray-800 break-all">
                        {{ $application->user->email ?? 'তথ্য নেই' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-gray-400 mb-2">
                        আবেদন জমা
                    </p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $application->applied_at?->format('d M Y, h:i A') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-gray-400 mb-2">
                        আবেদন নম্বর
                    </p>
                    <p class="text-sm font-semibold text-gray-800">
                        #{{ $application->id }}
                    </p>
                </div>

            </div>

        </div>

    </div>


    {{-- Job Information --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-xl">
                💼
            </div>

            <div>
                <h2 class="font-bold text-gray-800">
                    যে চাকরিতে আবেদন করেছেন
                </h2>
                <p class="text-xs text-gray-500">
                    চাকরির তথ্য
                </p>
            </div>
        </div>

        <h3 class="text-lg font-bold text-gray-900">
            {{ $application->job->title ?? 'চাকরির তথ্য নেই' }}
        </h3>

        <p class="text-sm text-gray-500 mt-2">
            {{ $application->job->organization->name ?? 'প্রতিষ্ঠানের তথ্য নেই' }}
        </p>

    </div>


    {{-- Cover Letter --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-7 shadow-sm">

        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-xl">
                📝
            </div>

            <div>
                <h2 class="font-bold text-gray-800">
                    আবেদনকারীর কভার লেটার
                </h2>
                <p class="text-xs text-gray-500">
                    আবেদন করার সময় পাঠানো বার্তা
                </p>
            </div>
        </div>

        <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 text-sm text-gray-700 leading-7 whitespace-pre-line">
            {{ $application->cover_letter ?: 'আবেদনকারী কোনো কভার লেটার দেননি।' }}
        </div>

    </div>


    {{-- Resume --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-7 shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-4">

            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                    📄
                </div>

                <div>
                    <h2 class="font-bold text-gray-800">
                        জীবনবৃত্তান্ত (CV)
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        আবেদনকারীর সংযুক্ত CV
                    </p>
                </div>
            </div>

            @if($application->resume)

                <a href="{{ route('dashboard.employer.jobs.applicants.resume', [
                    'job' => $job->id,
                    'application' => $application->id,
                ]) }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-sm font-semibold">
                    <span>⬇</span>
                    CV ডাউনলোড করুন
                </a>

            @else

                <span class="px-4 py-2 rounded-lg bg-gray-100 text-gray-500 text-sm">
                    CV সংযুক্ত নেই
                </span>

            @endif

        </div>

    </div>


    {{-- Update Status + Email Message --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">

            <div class="flex items-center gap-3">

                <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center text-xl">
                    ✉️
                </div>

                <div>
                    <h2 class="text-lg font-bold text-gray-900">
                        আবেদনের সিদ্ধান্ত ও বার্তা
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Status পরিবর্তন করুন এবং আবেদনকারীকে ইমেইল পাঠান।
                    </p>
                </div>

            </div>

        </div>


        <form method="POST"
              action="{{ route('dashboard.employer.jobs.applicants.status', [
                  'job' => $job->id,
                  'application' => $application->id,
              ]) }}"
              class="p-6 md:p-7 space-y-6">

            @csrf
            @method('PATCH')


            {{-- Status --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    আবেদনের নতুন অবস্থা
                </label>

                <select name="status"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">

                    <option value="pending" @selected(old('status', $application->status) === 'pending')>
                        অপেক্ষমাণ
                    </option>

                    <option value="reviewed" @selected(old('status', $application->status) === 'reviewed')>
                        পর্যালোচিত
                    </option>

                    <option value="shortlisted" @selected(old('status', $application->status) === 'shortlisted')>
                        প্রাথমিকভাবে নির্বাচিত
                    </option>

                    <option value="rejected" @selected(old('status', $application->status) === 'rejected')>
                        বাতিল
                    </option>

                    <option value="hired" @selected(old('status', $application->status) === 'hired')>
                        নিয়োগ সম্পন্ন
                    </option>

                </select>
            </div>


            {{-- Email Recipient --}}
            <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">

                <p class="text-xs font-semibold text-blue-600 mb-1">
                    ইমেইল পাঠানো হবে
                </p>

                <p class="text-sm font-semibold text-blue-900 break-all">
                    {{ $application->user->email ?? 'ইমেইল পাওয়া যায়নি' }}
                </p>

            </div>


            {{-- Message --}}
            <div>

                <label for="message"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    আবেদনকারীর জন্য বার্তা
                    <span class="text-red-500">*</span>
                </label>

                <textarea name="message"
                          id="message"
                          rows="6"
                          required
                          maxlength="3000"
                          placeholder="আবেদনকারীকে আপনার সিদ্ধান্ত সম্পর্কে বিস্তারিত লিখুন..."
                          class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm leading-7">{{ old('message') }}</textarea>

                <p class="text-xs text-gray-400 mt-2">
                    এই বার্তাটি আবেদনকারীর ইমেইলে পাঠানো হবে।
                </p>

            </div>


            {{-- Submit --}}
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">

                <p class="text-xs text-gray-500">
                    <span class="text-emerald-600">●</span>
                    Status আপডেটের পর ইমেইল পাঠানোর চেষ্টা করা হবে।
                </p>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 font-semibold shadow-sm">
                    ✉️ সিদ্ধান্ত আপডেট ও ইমেইল পাঠান
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
