
@extends('layouts.dashboard')

@section('title', 'আমার আবেদনসমূহ')

@section('content')

@php
    $statuses = [
        'pending' => ['জমা হয়েছে', 'bg-amber-50 text-amber-700'],
        'reviewed' => ['পর্যালোচনা করা হয়েছে', 'bg-blue-50 text-blue-700'],
        'shortlisted' => ['প্রাথমিকভাবে নির্বাচিত', 'bg-emerald-50 text-emerald-700'],
        'rejected' => ['নির্বাচিত হননি', 'bg-red-50 text-red-700'],
        'hired' => ['নিয়োগ সম্পন্ন', 'bg-green-50 text-green-700'],
    ];
@endphp

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            আমার আবেদনসমূহ
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            আপনার জমা দেওয়া চাকরির আবেদন ও বর্তমান অবস্থা দেখুন।
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-emerald-50 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-lg bg-red-50 text-red-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($applications->count())

        <div class="space-y-4">

            @foreach($applications as $application)

                @php
                    [$statusLabel, $statusClass] = $statuses[$application->status]
                        ?? ['অজানা', 'bg-gray-100 text-gray-700'];
                @endphp

                <div class="bg-white border border-gray-200 rounded-xl p-5">

                    <div class="flex flex-col md:flex-row justify-between gap-4">

                        <div>

                            <h2 class="font-bold text-gray-900 text-lg">
                                {{ $application->job->title }}
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $application->job->organization?->name }}
                            </p>

                            <p class="text-xs text-gray-500 mt-2">
                                আবেদন:
                                {{ $application->applied_at?->format('d M Y, h:i A') }}
                            </p>

                            @if($application->job->location)
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $application->job->location->name }}
                                </p>
                            @endif

                        </div>

                        <div class="flex flex-col items-start md:items-end gap-3">

                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>

                            <a href="{{ route('dashboard.job-seeker.applications.show', $application) }}"
                               class="text-sm text-emerald-700 font-semibold">
                                বিস্তারিত দেখুন →
                            </a>

                        </div>

                    </div>

                    @if($application->status === 'pending' || $application->status === 'reviewed')

                        <div class="border-t mt-4 pt-4">

                            <form action="{{ route('dashboard.job-seeker.applications.destroy', $application) }}"
                                  method="POST"
                                  onsubmit="return confirm('আপনি কি আবেদনটি প্রত্যাহার করতে চান?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-sm text-red-600 font-semibold">
                                    আবেদন প্রত্যাহার করুন
                                </button>

                            </form>

                        </div>

                    @endif

                </div>

            @endforeach

        </div>

        <div>
            {{ $applications->links() }}
        </div>

    @else

        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">

            <div class="text-4xl mb-4">📨</div>

            <h2 class="font-bold text-gray-800">
                এখনো কোনো আবেদন করেননি
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                আপনার পছন্দের চাকরি খুঁজে আবেদন শুরু করুন।
            </p>

            <a href="{{ route('jobs.index') }}"
               class="inline-block mt-5 bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold">
                চাকরি খুঁজুন
            </a>

        </div>

    @endif

</div>

@endsection
