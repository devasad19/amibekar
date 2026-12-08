
@extends('layouts.dashboard')

@section('title', 'আবেদনের বিস্তারিত')

@section('content')

@php
    $statuses = [
        'pending' => 'জমা হয়েছে',
        'reviewed' => 'পর্যালোচনা করা হয়েছে',
        'shortlisted' => 'প্রাথমিকভাবে নির্বাচিত',
        'rejected' => 'নির্বাচিত হননি',
        'hired' => 'নিয়োগ সম্পন্ন',
    ];
@endphp

<div class="max-w-4xl space-y-6">

    <a href="{{ route('dashboard.job-seeker.applications.index') }}"
       class="text-sm text-emerald-700 font-semibold">
        ← আমার আবেদনসমূহ
    </a>

    <div class="bg-white border rounded-xl p-6">

        <h1 class="text-xl font-bold text-gray-900">
            {{ $application->job->title }}
        </h1>

        <p class="text-sm text-gray-500 mt-2">
            {{ $application->job->organization?->name }}
        </p>

        <div class="mt-6 grid sm:grid-cols-2 gap-5">

            <div>
                <p class="text-xs text-gray-500">আবেদনের তারিখ</p>
                <p class="font-semibold mt-1">
                    {{ $application->applied_at?->format('d M Y, h:i A') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">আবেদনের অবস্থা</p>
                <p class="font-semibold text-emerald-700 mt-1">
                    {{ $statuses[$application->status] ?? $application->status }}
                </p>
            </div>

        </div>

        @if($application->cover_letter)
            <div class="border-t mt-6 pt-5">

                <h2 class="font-bold text-gray-800 mb-3">
                    আপনার আবেদনপত্র
                </h2>

                <p class="text-sm text-gray-700 leading-7 whitespace-pre-line">{{ $application->cover_letter }}</p>

            </div>
        @endif

        <div class="border-t mt-6 pt-5">

            <h2 class="font-bold text-gray-800 mb-3">
                সংযুক্ত CV
            </h2>

            <p class="text-sm text-gray-500">
                @if($application->resume)
                    আপনার PDF CV জমা হয়েছে।
                @else
                    কোনো PDF CV সংযুক্ত করা হয়নি।
                @endif
            </p>

        </div>

    </div>

</div>

@endsection
