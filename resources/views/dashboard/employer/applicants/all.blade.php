
@extends('layouts.dashboard')

@section('title', 'সকল আবেদনকারী')

@section('content')

@php
    $statuses = [
        'pending' => 'অপেক্ষমাণ',
        'reviewed' => 'পর্যালোচিত',
        'shortlisted' => 'প্রাথমিকভাবে নির্বাচিত',
        'rejected' => 'বাতিল',
        'hired' => 'নিয়োগ সম্পন্ন',
    ];
@endphp

<div class="space-y-4">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">
                সকল আবেদনকারী
            </h1>
            <p class="text-xs text-gray-500 mt-1">
                আপনার প্রকাশিত চাকরির সকল আবেদনকারী পরিচালনা করুন
            </p>
        </div>

        <div class="text-sm bg-emerald-50 text-emerald-700 px-3 py-2 rounded-lg">
            মোট {{ $applications->total() }} জন আবেদনকারী
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="p-3 rounded-lg bg-green-50 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter Section --}}
    <div class="bg-white border border-gray-200 rounded-xl p-3 md:p-4">

        <form action="{{ route('dashboard.employer.applicants.index') }}"
              method="GET"
              class="space-y-3">

            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700">
                    <span class="mr-1">⚙</span> আবেদনকারী খুঁজুন
                </h2>

                <a href="{{ route('dashboard.employer.applicants.index') }}"
                   class="text-xs text-red-600 hover:text-red-700 font-medium">
                    ফিল্টার মুছুন
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">

                {{-- Search --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        নাম / ইমেইল
                    </label>
                    <input
                        type="text"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="আবেদনকারীর নাম বা ইমেইল"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                    >
                </div>

                {{-- Job --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        চাকরির পদ
                    </label>
                    <select
                        name="job_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-emerald-500 outline-none"
                    >
                        <option value="">সকল চাকরি</option>
                        @foreach($jobs as $job)
                            <option value="{{ $job->id }}"
                                @selected(($filters['job_id'] ?? '') == $job->id)>
                                {{ $job->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        আবেদনের অবস্থা
                    </label>
                    <select
                        name="status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-emerald-500 outline-none"
                    >
                        <option value="">সকল অবস্থা</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}"
                                @selected(($filters['status'] ?? '') === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- CV --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        সিভি (CV)
                    </label>
                    <select
                        name="resume"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-emerald-500 outline-none"
                    >
                        <option value="">সকল আবেদনকারী</option>
                        <option value="with"
                            @selected(($filters['resume'] ?? '') === 'with')>
                            সিভি আছে
                        </option>
                        <option value="without"
                            @selected(($filters['resume'] ?? '') === 'without')>
                            সিভি নেই
                        </option>
                    </select>
                </div>

                {{-- Date From --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        আবেদনের তারিখ (শুরু)
                    </label>
                    <input
                        type="date"
                        name="date_from"
                        value="{{ $filters['date_from'] ?? '' }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                    >
                </div>

                {{-- Date To --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        আবেদনের তারিখ (শেষ)
                    </label>
                    <input
                        type="date"
                        name="date_to"
                        value="{{ $filters['date_to'] ?? '' }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                    >
                </div>

            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition"
                >
                    <span>⌕</span>
                    আবেদনকারী খুঁজুন
                </button>
            </div>

        </form>
    </div>

    {{-- Applicants Table --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-700">
                আবেদনকারীদের তালিকা
            </h2>

            <span class="text-xs text-gray-500">
                {{ $applications->firstItem() ?? 0 }}–{{ $applications->lastItem() ?? 0 }}
                / {{ $applications->total() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">আবেদনকারী</th>
                        <th class="px-4 py-3 whitespace-nowrap">চাকরির পদ</th>
                        <th class="px-4 py-3 whitespace-nowrap">আবেদনের তারিখ</th>
                        <th class="px-4 py-3 whitespace-nowrap">অবস্থা</th>
                        <th class="px-4 py-3 text-center">সিভি</th>
                        <th class="px-4 py-3 text-center">বিস্তারিত</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($applications as $application)

                        @php
                            $statusColors = [
                                'pending' => 'bg-amber-50 text-amber-700',
                                'reviewed' => 'bg-blue-50 text-blue-700',
                                'shortlisted' => 'bg-purple-50 text-purple-700',
                                'rejected' => 'bg-red-50 text-red-700',
                                'hired' => 'bg-emerald-50 text-emerald-700',
                            ];
                        @endphp

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-800 whitespace-nowrap">
                                    {{ $application->user->name ?? 'নাম পাওয়া যায়নি' }}
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ $application->user->email ?? '' }}
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-700 min-w-36">
                                    {{ $application->job->title ?? 'চাকরি পাওয়া যায়নি' }}
                                </div>
                            </td>

                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                                {{ $application->applied_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $statusColors[$application->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statuses[$application->status] ?? $application->status }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($application->resume)
                                    <a
                                        href="{{ route('dashboard.employer.jobs.applicants.resume', [
                                            'job' => $application->job_id,
                                            'application' => $application->id,
                                        ]) }}"
                                        class="inline-flex px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold whitespace-nowrap"
                                    >
                                        CV দেখুন
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">নেই</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center">
                                <a
                                    href="{{ route('dashboard.employer.jobs.applicants.show', [
                                        'job' => $application->job_id,
                                        'application' => $application->id,
                                    ]) }}"
                                    class="inline-flex px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold whitespace-nowrap"
                                >
                                    বিস্তারিত
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="text-gray-400 text-3xl mb-2">⌕</div>
                                <p class="text-gray-600 font-medium">
                                    কোনো আবেদনকারী পাওয়া যায়নি।
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন।
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($applications->hasPages())
            <div class="p-3 border-t border-gray-100">
                {{ $applications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
