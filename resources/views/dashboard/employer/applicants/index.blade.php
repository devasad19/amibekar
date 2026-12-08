
@extends('layouts.dashboard')

@section('title', 'চাকরির আবেদনকারী')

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

        <a href="{{ route('dashboard.employer.jobs.index') }}"
           class="text-sm text-emerald-700 font-semibold">
            ← চাকরি পরিচালনা
        </a>

        <h1 class="text-2xl font-bold text-gray-900 mt-4">
            আবেদনকারী 
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            {{ $job->title }}
        </p>

    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-emerald-50 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($applications->count())

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

            <div class="p-5 border-b">
                <h2 class="font-bold text-gray-800">
                    মোট আবেদনকারী: {{ $applications->total() }} জন
                </h2>
            </div>

            <div class="divide-y">

                @foreach($applications as $application)

                    @php
                        [$statusLabel, $statusClass] = $statuses[$application->status]
                            ?? ['অজানা', 'bg-gray-100 text-gray-700'];
                    @endphp

                    <div class="p-5">

                        <div class="flex flex-col md:flex-row justify-between gap-4">

                            <div>

                                <h3 class="font-bold text-gray-900">
                                    {{ $application->user->name }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $application->user->email }}
                                </p>

                                <p class="text-xs text-gray-500 mt-2">
                                    আবেদন:
                                    {{ $application->applied_at?->format('d M Y, h:i A') }}
                                </p>

                                <span class="inline-block mt-3 px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>

                            </div>


                            <div class="flex flex-col gap-3 min-w-48">

                                @if($application->resume)

                                    <a href="{{ route('dashboard.employer.jobs.applicants.resume', [
                                            'job' => $job->id,
                                            'application' => $application->id
                                        ]) }}"
                                       class="text-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold py-2 rounded-lg">
                                        CV ডাউনলোড করুন
                                    </a>

                                @endif


                                <form action="{{ route('dashboard.employer.jobs.applicants.status', [
                                        'job' => $job->id,
                                        'application' => $application->id
                                    ]) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <label class="block text-xs text-gray-500 mb-1">
                                        আবেদনের অবস্থা পরিবর্তন
                                    </label>

                                    <select name="status"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">

                                        <option value="reviewed"
                                            @selected($application->status === 'reviewed')>
                                            পর্যালোচনা করা হয়েছে
                                        </option>

                                        <option value="shortlisted"
                                            @selected($application->status === 'shortlisted')>
                                            প্রাথমিকভাবে নির্বাচিত
                                        </option>

                                        <option value="rejected"
                                            @selected($application->status === 'rejected')>
                                            নির্বাচিত হননি
                                        </option>

                                        <option value="hired"
                                            @selected($application->status === 'hired')>
                                            নিয়োগ সম্পন্ন
                                        </option>

                                    </select>

                                    <button type="submit"
                                            class="w-full mt-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2 rounded-lg">
                                        আপডেট করুন
                                    </button>

                                </form>

                            </div>

                        </div>


                        @if($application->cover_letter)

                            <div class="mt-5 pt-4 border-t">

                                <h4 class="font-semibold text-sm text-gray-800 mb-2">
                                    আবেদনপত্র
                                </h4>

                                <p class="text-sm text-gray-600 leading-7 whitespace-pre-line">
                                    {{ $application->cover_letter }}
                                </p>

                            </div>

                        @endif

                    </div>

                @endforeach

            </div>

        </div>

        {{ $applications->links() }}

    @else

        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">

            <div class="text-4xl mb-4">👥</div>

            <h2 class="font-bold text-gray-800">
                এখনো কোনো আবেদন জমা হয়নি
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                এই চাকরিতে আবেদন জমা হলে এখানে দেখা যাবে।
            </p>

        </div>

    @endif

</div>

@endsection
