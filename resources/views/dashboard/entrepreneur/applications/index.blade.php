@extends('layouts.dashboard')

@section('title', 'আবেদন ব্যবস্থাপনা')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">আবেদন ব্যবস্থাপনা</h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার ব্যবসার সুযোগ ও সহযোগিতার সব আবেদন পরিচালনা করুন।
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">

        
@php
    $statusCards = [
        ['label' => 'মোট আবেদন', 'value' => $counts['total'], 'class' => 'text-gray-800'],
        ['label' => 'নতুন আবেদন', 'value' => $counts['pending'], 'class' => 'text-amber-600'],
        ['label' => 'পর্যালোচিত', 'value' => $counts['reviewed'], 'class' => 'text-blue-600'],
        ['label' => 'Shortlist', 'value' => $counts['shortlisted'], 'class' => 'text-violet-600'],
        ['label' => 'গৃহীত', 'value' => $counts['accepted'], 'class' => 'text-emerald-600'],
        ['label' => 'বাতিল', 'value' => $counts['rejected'], 'class' => 'text-red-600'],
    ];
@endphp
         

        @foreach($statusCards as $card)
            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-xs text-gray-500">{{ $card['label'] }}</p>
                <p class="text-2xl font-bold mt-2 {{ $card['class'] }}">
    {{ number_format($card['value']) }}
</p>
            </div>
        @endforeach

    </div>


    {{-- Filters --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4">

        <form method="GET" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">

            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="নাম, ইমেইল বা পোস্ট খুঁজুন"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

            <select name="type"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                <option value="">সব ধরনের পোস্ট</option>
                <option value="opportunity" @selected(request('type') === 'opportunity')>
                    ব্যবসার সুযোগ
                </option>
                <option value="partnership" @selected(request('type') === 'partnership')>
                    ব্যবসায়িক সহযোগিতা
                </option>
            </select>

            <select name="status"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                <option value="">সব আবেদন</option>
                <option value="pending" @selected(request('status') === 'pending')>নতুন আবেদন</option>
                <option value="reviewed" @selected(request('status') === 'reviewed')>পর্যালোচিত</option>
                <option value="shortlisted" @selected(request('status') === 'shortlisted')>Shortlist</option>
                <option value="accepted" @selected(request('status') === 'accepted')>গৃহীত</option>
                <option value="rejected" @selected(request('status') === 'rejected')>বাতিল</option>
            </select>

            <div class="flex gap-2">
                <button class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg px-4 py-2.5 text-sm font-semibold">
                    খুঁজুন
                </button>

                <a href="{{ route('dashboard.entrepreneur.applications.index') }}"
                   class="px-4 py-2.5 rounded-lg border border-gray-300 text-gray-600 text-sm">
                    রিসেট
                </a>
            </div>

        </form>

    </div>


    {{-- Application List --}}
    <div class="space-y-4">

        @forelse($applications as $application)

            @php
                $statusInfo = [
                    'pending' => ['label' => 'নতুন আবেদন', 'class' => 'bg-amber-50 text-amber-700'],
                    'reviewed' => ['label' => 'পর্যালোচিত', 'class' => 'bg-blue-50 text-blue-700'],
                    'shortlisted' => ['label' => 'Shortlist', 'class' => 'bg-violet-50 text-violet-700'],
                    'accepted' => ['label' => 'গৃহীত', 'class' => 'bg-emerald-50 text-emerald-700'],
                    'rejected' => ['label' => 'বাতিল', 'class' => 'bg-red-50 text-red-700'],
                ];

                $status = $statusInfo[$application->status] ?? [
                    'label' => $application->status,
                    'class' => 'bg-gray-100 text-gray-700'
                ];
            @endphp

            <div class="bg-white border border-gray-200 rounded-xl p-5">

                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $status['class'] }}">
                                {{ $status['label'] }}
                            </span>

                            <span class="text-xs text-gray-400">
                                {{ $application->applied_at?->format('d M Y, h:i A') }}
                            </span>
                        </div>

                        <h3 class="font-bold text-gray-900 mt-3">
                            {{ $application->user?->name ?? 'নাম পাওয়া যায়নি' }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $application->user?->email ?? 'ইমেইল পাওয়া যায়নি' }}
                        </p>

                        <div class="mt-4 bg-gray-50 rounded-lg p-3">
                            <p class="text-xs font-semibold text-gray-500 mb-1">
                                যে পোস্টে আবেদন করেছেন
                            </p>

                            <p class="font-semibold text-gray-800">
                                {{ $application->businessPost?->title }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                {{ $application->businessPost?->post_type === 'opportunity'
                                    ? 'ব্যবসার সুযোগ'
                                    : 'ব্যবসায়িক সহযোগিতা' }}
                                ·
                                {{ $application->businessPost?->category?->name }}
                            </p>
                        </div>

                        <p class="text-sm text-gray-600 mt-4 leading-6">
                            {{ \Illuminate\Support\Str::limit($application->message, 180) }}
                        </p>

                        @if($application->offered_investment !== null)
                            <p class="text-sm text-emerald-700 font-semibold mt-3">
                                প্রস্তাবিত বিনিয়োগ:
                                {{ number_format((float) $application->offered_investment, 2) }} টাকা
                            </p>
                        @endif

                    </div>

                    <div class="flex md:flex-col gap-2">

                        <a href="{{ route('dashboard.entrepreneur.applications.show', $application) }}"
                           class="text-center bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
                            আবেদন দেখুন
                        </a>

                        <a href="{{ route('dashboard.entrepreneur.posts.applications.index', $application->business_post_id) }}"
                           class="text-center border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm px-4 py-2.5 rounded-lg">
                            পোস্টের সব আবেদন
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white border border-dashed border-gray-300 rounded-xl text-center py-14">
                <div class="text-4xl mb-3">📭</div>
                <h3 class="font-bold text-gray-800">কোনো আবেদন পাওয়া যায়নি</h3>
                <p class="text-sm text-gray-500 mt-2">
                    আপনার প্রকাশিত পোস্টে আবেদন এলে এখানে দেখতে পাবেন।
                </p>
            </div>

        @endforelse

    </div>

    <div>
        {{ $applications->links() }}
    </div>

</div>

@endsection