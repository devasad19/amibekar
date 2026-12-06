@extends('layouts.dashboard')

@section('title', 'আমার চাকরির বিজ্ঞপ্তি')

@section('content')

<div class="min-h-screen bg-slate-50 py-6 md:py-10">
    <div class="max-w-6xl mx-auto px-4">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-800">
                    আমার চাকরির বিজ্ঞপ্তি
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    {{ $organization->name }}
                </p>
            </div>

            <a href="{{ route('dashboard.employer.jobs.create') }}"
               class="inline-flex justify-center items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-white font-semibold hover:bg-emerald-700">
                <span>+</span>
                নতুন চাকরি পোস্ট
            </a>

        </div>

        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 p-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-700 p-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">

            @forelse($jobs as $job)

                <div class="p-5 md:p-6 border-b border-slate-100 last:border-0">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div class="min-w-0">
                            <h2 class="font-bold text-slate-800 text-lg">
                                {{ $job->title }}
                            </h2>

                            <div class="flex flex-wrap gap-2 mt-2 text-xs text-slate-500">
                                <span>
                                    {{ $job->workplace_type === 'remote'
                                        ? 'বাসা থেকে কাজ'
                                        : ($job->workplace_type === 'hybrid'
                                            ? 'হাইব্রিড'
                                            : 'অফিসে কাজ') }}
                                </span>

                                <span>•</span>

                                <span>
                                    {{ $job->vacancies }}টি পদ
                                </span>

                                <span>•</span>

                                <span>
                                    {{ $job->created_at->format('d-m-Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">

                            @php
                                $statusLabels = [
                                    'draft' => 'খসড়া',
                                    'pending' => 'অনুমোদনের অপেক্ষায়',
                                    'published' => 'প্রকাশিত',
                                    'closed' => 'বন্ধ',
                                    'rejected' => 'বাতিল',
                                ];

                                $statusColors = [
                                    'draft' => 'bg-slate-100 text-slate-700',
                                    'pending' => 'bg-amber-100 text-amber-700',
                                    'published' => 'bg-emerald-100 text-emerald-700',
                                    'closed' => 'bg-slate-100 text-slate-700',
                                    'rejected' => 'bg-red-100 text-red-700',
                                ];
                            @endphp

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$job->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $statusLabels[$job->status] ?? $job->status }}
                            </span>

                            @if(in_array($job->status, ['draft', 'rejected']))
                                <a href="{{ route('dashboard.employer.jobs.edit', $job) }}"
                                   class="text-sm font-semibold text-emerald-700 hover:underline">
                                    সম্পাদনা
                                </a>
                            @endif

                            <form method="POST"
                                  action="{{ route('dashboard.employer.jobs.destroy', $job) }}"
                                  onsubmit="return confirm('আপনি কি এই চাকরির বিজ্ঞপ্তি মুছে ফেলতে চান?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-sm font-semibold text-red-600 hover:underline">
                                    মুছুন
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-16 px-5">
                    <div class="text-4xl mb-4">💼</div>

                    <h3 class="font-bold text-slate-800 text-lg">
                        এখনো কোনো চাকরির বিজ্ঞপ্তি নেই
                    </h3>

                    <p class="text-sm text-slate-500 mt-2 mb-5">
                        আপনার প্রতিষ্ঠানের প্রথম চাকরির বিজ্ঞপ্তি পোস্ট করুন।
                    </p>

                    <a href="{{ route('dashboard.employer.jobs.create') }}"
                       class="inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-white font-semibold">
                        চাকরি পোস্ট করুন
                    </a>
                </div>

            @endforelse

        </div>

        <div class="mt-5">
            {{ $jobs->links() }}
        </div>

    </div>
</div>

@endsection