@extends('layouts.portal')

@section('title', $job->title . ' - Amibekar.com')

@section('content')

<section class="max-w-5xl mx-auto px-4 py-10">

    <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-9">

        <a href="{{ route('jobs.index') }}"
            class="text-sm text-emerald-700">
            ← সকল চাকরি
        </a>

        <h1 class="text-2xl md:text-3xl font-bold mt-6">
            {{ $job->title }}
        </h1>

        <p class="text-gray-500 mt-3">
            {{ $job->organization->name }}
        </p>

        <div class="grid sm:grid-cols-2 gap-4 mt-8">

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">কর্মস্থল</p>
                <p class="font-semibold mt-1">
                    {{ $job->location?->name ?? 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">চাকরির ধরন</p>
                <p class="font-semibold mt-1">
                    {{ $job->employment_type ?? 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">বেতন</p>
                <p class="font-semibold mt-1">
                    @if($job->salary_min || $job->salary_max)
                        {{ $job->salary_min ?? '—' }} -
                        {{ $job->salary_max ?? '—' }} টাকা
                    @else
                        আলোচনা সাপেক্ষে
                    @endif
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">আবেদনের শেষ তারিখ</p>
                <p class="font-semibold mt-1">
                    {{ $job->application_deadline?->format('d M Y') ?? 'উল্লেখ নেই' }}
                </p>
            </div>

        </div>

        <div class="mt-9">

            <h2 class="text-xl font-bold mb-4">
                চাকরির বিবরণ
            </h2>

            <div class="text-gray-700 leading-8 whitespace-pre-line">
                {{ $job->description }}
            </div>

        </div>

        @if($job->requirements)

            <div class="mt-8">

                <h2 class="text-xl font-bold mb-4">
                    যোগ্যতা ও প্রয়োজনীয়তা
                </h2>

                <ul class="list-disc pl-6 space-y-2 text-gray-700">

                    @foreach($job->requirements as $requirement)
                        <li>{{ $requirement }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        @if($job->benefits)

            <div class="mt-8">

                <h2 class="text-xl font-bold mb-4">
                    সুযোগ-সুবিধা
                </h2>

                <ul class="list-disc pl-6 space-y-2 text-gray-700">

                    @foreach($job->benefits as $benefit)
                        <li>{{ $benefit }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        <div class="mt-10 pt-6 border-t">

            <p class="text-sm text-gray-500 mb-4">
                চাকরিতে আবেদন করতে আপনার অ্যাকাউন্টে লগইন করুন।
            </p>

            <a href="{{ url('/login') }}"
                class="inline-block bg-emerald-600 hover:bg-emerald-700
                text-white font-semibold px-7 py-3 rounded-lg">
                আবেদন করুন
            </a>

        </div>

    </div>

</section>

@endsection