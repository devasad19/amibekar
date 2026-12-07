
@extends('layouts.dashboard')

@section('title', 'চাকরি পরিচালনা')

@section('content')

<div class="min-h-screen bg-slate-50 py-6 md:py-8">

    <div class="max-w-7xl mx-auto px-4 space-y-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-800">
                    চাকরি পরিচালনা
                </h1>

                <p class="text-sm text-slate-500 mt-2">
                    {{ $organization->name }}
                </p>
            </div>

            <a href="{{ route('dashboard.employer.jobs.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-white font-semibold text-sm hover:bg-emerald-700 transition">

                <span class="text-lg">+</span>
                নতুন চাকরি প্রকাশ

            </a>

        </div>


        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif


        {{-- Statistics --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">মোট চাকরি</span>
                    <span class="text-xl">💼</span>
                </div>

                <h3 class="text-2xl font-bold text-slate-800 mt-3">
                    {{ $jobs->total() }}
                </h3>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">সক্রিয় চাকরি</span>
                    <span class="text-xl">🟢</span>
                </div>

                <h3 class="text-2xl font-bold text-emerald-600 mt-3">
                    {{ $jobs->getCollection()->whereIn('status', ['published', 'active'])->count() }}
                </h3>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">অনুমোদনের অপেক্ষায়</span>
                    <span class="text-xl">⏳</span>
                </div>

                <h3 class="text-2xl font-bold text-amber-600 mt-3">
                    {{ $jobs->getCollection()->where('status', 'pending')->count() }}
                </h3>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">খসড়া</span>
                    <span class="text-xl">📝</span>
                </div>

                <h3 class="text-2xl font-bold text-slate-600 mt-3">
                    {{ $jobs->getCollection()->where('status', 'draft')->count() }}
                </h3>
            </div>

        </div>


        {{-- Jobs Table --}}
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

            <div class="p-5 md:p-6 border-b border-slate-100">

                <h2 class="font-bold text-lg text-slate-800">
                    সকল চাকরির বিজ্ঞপ্তি
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    আপনার প্রতিষ্ঠানের প্রকাশিত ও সংরক্ষিত চাকরির তালিকা
                </p>

            </div>


            @if($jobs->count())

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1050px] text-sm">

                        <thead class="bg-slate-50 text-slate-500">

                            <tr>
                                <th class="px-5 py-4 text-left font-semibold">
                                    চাকরির তথ্য
                                </th>

                                <th class="px-5 py-4 text-left font-semibold">
                                    কর্মস্থল
                                </th>

                                <th class="px-5 py-4 text-left font-semibold">
                                    বেতন
                                </th>

                                <th class="px-5 py-4 text-center font-semibold">
                                    পদ
                                </th>

                                <th class="px-5 py-4 text-center font-semibold">
                                    ভিউ
                                </th>

                                <th class="px-5 py-4 text-center font-semibold">
                                    স্ট্যাটাস
                                </th>

                                <th class="px-5 py-4 text-left font-semibold">
                                    আবেদনের শেষ তারিখ
                                </th>

                                <th class="px-5 py-4 text-center font-semibold">
                                    কার্যক্রম
                                </th>
                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100">

                            @foreach($jobs as $job)

                                @php

                                    $statusLabels = [
                                        'draft' => 'খসড়া',
                                        'pending' => 'অনুমোদনের অপেক্ষায়',
                                        'published' => 'সক্রিয়',
                                        'active' => 'সক্রিয়',
                                        'closed' => 'বন্ধ',
                                        'rejected' => 'প্রত্যাখ্যাত',
                                    ];

                                    $statusColors = [
                                        'draft' => 'bg-slate-100 text-slate-700',
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'published' => 'bg-emerald-100 text-emerald-700',
                                        'active' => 'bg-emerald-100 text-emerald-700',
                                        'closed' => 'bg-slate-100 text-slate-600',
                                        'rejected' => 'bg-red-100 text-red-700',
                                    ];

                                    $salary = 'আলোচনা সাপেক্ষ';

                                    if (!$job->salary_negotiable && ($job->salary_min || $job->salary_max)) {

                                        if ($job->salary_min && $job->salary_max) {
                                            $salary = number_format($job->salary_min) . ' - ' . number_format($job->salary_max);
                                        } elseif ($job->salary_min) {
                                            $salary = '৳' . number_format($job->salary_min) . '+';
                                        } else {
                                            $salary = '৳' . number_format($job->salary_max) . ' পর্যন্ত';
                                        }

                                        if ($job->salary_period) {
                                            $periods = [
                                                'monthly' => '/মাস',
                                                'yearly' => '/বছর',
                                                'daily' => '/দিন',
                                                'hourly' => '/ঘণ্টা',
                                                'project' => '/প্রজেক্ট',
                                            ];

                                            $salary .= ' ' . ($periods[$job->salary_period] ?? '');
                                        }
                                    }

                                @endphp


                                <tr class="hover:bg-slate-50 transition">

                                    {{-- Job Information --}}
                                    <td class="px-5 py-5">

                                        <div class="font-semibold text-slate-800 max-w-xs">
                                            {{ $job->title }}
                                        </div>

                                        <div class="text-xs text-slate-500 mt-2">
                                            {{ $job->category?->name ?? 'ক্যাটাগরি নির্ধারিত নয়' }}
                                        </div>

                                        <div class="text-xs text-slate-400 mt-1">
                                            পোস্ট: {{ $job->created_at?->format('d-m-Y') }}
                                        </div>

                                    </td>


                                    {{-- Workplace --}}
                                    <td class="px-5 py-5">

                                        <div class="text-slate-700">
                                            {{ $job->location?->name ?? 'নির্ধারিত নয়' }}
                                        </div>

                                        <div class="text-xs text-slate-500 mt-1">
                                            @switch($job->workplace_type)
                                                @case('remote')
                                                    রিমোট
                                                    @break

                                                @case('hybrid')
                                                    হাইব্রিড
                                                    @break

                                                @default
                                                    অফিসে
                                            @endswitch
                                        </div>

                                    </td>


                                    {{-- Salary --}}
                                    <td class="px-5 py-5 text-slate-700 whitespace-nowrap">
                                        {{ $salary }}
                                    </td>


                                    {{-- Vacancies --}}
                                    <td class="px-5 py-5 text-center text-slate-700">
                                        {{ $job->vacancies }}
                                    </td>


                                    {{-- Views --}}
                                    <td class="px-5 py-5 text-center text-slate-700">
                                        {{ number_format($job->views ?? 0) }}
                                    </td>


                                    {{-- Status --}}
                                    <td class="px-5 py-5 text-center">

                                        <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold
                                            {{ $statusColors[$job->status] ?? 'bg-slate-100 text-slate-700' }}">

                                            {{ $statusLabels[$job->status] ?? $job->status }}

                                        </span>

                                    </td>


                                    {{-- Deadline --}}
                                    <td class="px-5 py-5 text-slate-600 whitespace-nowrap">

                                        {{ $job->application_deadline
                                            ? $job->application_deadline->format('d-m-Y')
                                            : 'নির্ধারিত নয়' }}

                                    </td>


                                    {{-- Actions --}}
   
                            <td class="px-5 py-5">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- Update / Edit --}}
                                    <a href="{{ route('dashboard.employer.jobs.edit', $job) }}"
                                    title="চাকরি আপডেট করুন"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold text-xs">

                                        ✏️
                                        <span>আপডেট</span>
                                    </a>

                                    {{-- Delete --}}
                                    <form method="POST"
                                        action="{{ route('dashboard.employer.jobs.destroy', $job) }}"
                                        onsubmit="return confirm('আপনি কি এই চাকরির বিজ্ঞপ্তিটি মুছে ফেলতে চান?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="মুছে ফেলুন"
                                                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">

                                            🗑️

                                        </button>

                                    </form>

                                </div>
                            </td>


                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                <div class="px-5 py-4 border-t border-slate-100">
                    {{ $jobs->links() }}
                </div>


            @else

                {{-- Empty State --}}
                <div class="text-center py-16 px-5">

                    <div class="text-5xl mb-4">💼</div>

                    <h3 class="font-bold text-slate-800 text-lg">
                        এখনো কোনো চাকরির বিজ্ঞপ্তি নেই
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        আপনার প্রতিষ্ঠানের প্রথম চাকরির বিজ্ঞপ্তি প্রকাশ করুন।
                    </p>

                    <a href="{{ route('dashboard.employer.jobs.create') }}"
                       class="inline-flex mt-5 rounded-xl bg-emerald-600 px-5 py-3 text-white font-semibold hover:bg-emerald-700">

                        + চাকরি প্রকাশ করুন

                    </a>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
