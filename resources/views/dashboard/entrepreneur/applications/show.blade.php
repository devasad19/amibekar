@extends('layouts.dashboard')

@section('title', 'আবেদনকারীর প্রোফাইল')

@section('content')

@php
    $statusLabels = [
        'pending' => ['নতুন আবেদন', 'bg-amber-50 text-amber-700'],
        'reviewed' => ['পর্যালোচিত', 'bg-blue-50 text-blue-700'],
        'shortlisted' => ['Shortlist', 'bg-violet-50 text-violet-700'],
        'accepted' => ['গৃহীত', 'bg-emerald-50 text-emerald-700'],
        'rejected' => ['বাতিল', 'bg-red-50 text-red-700'],
    ];

    [$statusLabel, $statusClass] = $statusLabels[$application->status]
        ?? [$application->status, 'bg-gray-100 text-gray-700'];
@endphp

<div class="max-w-5xl space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('dashboard.entrepreneur.posts.applications.index', $application->business_post_id) }}"
           class="text-sm text-emerald-600 hover:text-emerald-700">
            ← আবেদনকারীদের তালিকায় ফিরে যান
        </a>

        <h1 class="text-2xl font-bold text-gray-900 mt-3">
            আবেদনকারীর বিস্তারিত
        </h1>
    </div>


    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 text-sm">
            {{ session('success') }}
        </div>
    @endif


    {{-- Applicant Profile --}}

{{-- Applicant Profile --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

    {{-- Profile Header --}}
    <div class="p-5 md:p-7">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">

            <div class="w-16 h-16 shrink-0 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl font-bold">
                {{ mb_substr($applicant->name ?? 'U', 0, 1) }}
            </div>

            <div class="min-w-0 flex-1">
                <h2 class="text-xl font-bold text-gray-900 break-words">
                    {{ $applicant->name ?? 'নাম পাওয়া যায়নি' }}
                </h2>

                <p class="text-sm text-gray-500 mt-1 break-all">
                    {{ $applicant->email ?? 'ইমেইল পাওয়া যায়নি' }}
                </p>

                <div class="mt-3">
                    <span class="inline-flex items-center text-xs font-bold px-3 py-1.5 rounded-full {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>

        </div>
    </div>

    {{-- Applicant Contact --}}
    <div class="px-5 md:px-7 py-5 border-t border-gray-100">

        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="font-bold text-gray-900">আবেদনকারীর যোগাযোগ</h3>
                <p class="text-xs text-gray-500 mt-1">
                    আবেদনকারীর সঙ্গে সরাসরি যোগাযোগ করুন।
                </p>
            </div>
            <span class="text-2xl">✉️</span>
        </div>

        @if($applicant->email)
            <div class="flex flex-wrap gap-2">

                <a href="mailto:{{ $applicant->email }}?subject={{ rawurlencode('Amibekar - ' . $application->businessPost->title) }}"
                   class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">
                    ✉ ইমেইল পাঠান
                </a>

                <button type="button"
                        onclick="navigator.clipboard.writeText(@js($applicant->email)).then(() => alert('ইমেইল কপি হয়েছে।')).catch(() => alert('ইমেইল কপি করা যায়নি।'))"
                        class="inline-flex items-center justify-center gap-2 border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">
                    📋 ইমেইল কপি
                </button>

            </div>
        @else
            <p class="text-sm text-gray-500 bg-gray-50 rounded-xl p-4">
                আবেদনকারীর ইমেইল ঠিকানা পাওয়া যায়নি।
            </p>
        @endif

    </div>

    {{-- Role Profiles --}}
    <div class="px-5 md:px-7 py-5 border-t border-gray-100">

        <h3 class="font-bold text-gray-900 mb-4">
            আবেদনকারীর প্রোফাইল তথ্য
        </h3>

        @if(count($profileDetails))
            <div class="grid md:grid-cols-2 gap-4">

                @foreach($profileDetails as $profile)
                    <div class="border border-gray-200 rounded-xl p-4">

                        <h4 class="font-bold text-emerald-700 mb-4 flex items-center gap-2">
                            <span>👤</span>
                            {{ $profile['role'] }}
                        </h4>

                        <div class="space-y-3">
                            @foreach($profile['items'] as $label => $value)
                                <div class="border-b border-gray-100 last:border-0 pb-3 last:pb-0">

                                    <p class="text-xs text-gray-500">
                                        {{ $label }}
                                    </p>

                                    <p class="text-sm font-medium text-gray-800 mt-1 break-words">
                                        {{ is_scalar($value) ? $value : '' }}
                                    </p>

                                </div>
                            @endforeach
                        </div>

                    </div>
                @endforeach

            </div>
        @else
            <div class="bg-gray-50 rounded-xl p-5 text-center">
                <div class="text-2xl mb-2">📂</div>
                <p class="text-sm text-gray-500">
                    আবেদনকারীর অতিরিক্ত Role Profile তথ্য পাওয়া যায়নি।
                </p>
            </div>
        @endif

    </div>

</div>


{{-- Application Information --}}
<div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-7">

    <div class="flex items-center justify-between gap-3">
        <div>
            <h3 class="text-lg font-bold text-gray-900">
                আবেদন সংক্রান্ত তথ্য
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                আবেদনকারীর প্রস্তাব ও আবেদনের বিবরণ।
            </p>
        </div>

        <span class="text-2xl">📄</span>
    </div>

    {{-- Applied Post --}}
    <div class="mt-5 bg-emerald-50/70 border border-emerald-100 rounded-xl p-4">

        <p class="text-xs font-medium text-emerald-700">
            যে পোস্টে আবেদন করেছেন
        </p>

        <h4 class="font-bold text-gray-900 mt-2">
            {{ $application->businessPost->title }}
        </h4>

        <p class="text-sm text-gray-600 mt-1">
            {{ $application->businessPost->category?->name }}
        </p>

        <a href="{{ $application->businessPost->post_type === 'opportunity'
                ? route('opportunities.show', $application->businessPost->slug)
                : route('partnerships.show', $application->businessPost->slug) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center gap-1 text-sm text-emerald-700 hover:text-emerald-800 font-semibold mt-3">
            Public পোস্ট দেখুন ↗
        </a>

    </div>

    {{-- Applicant Message --}}
    <div class="mt-5">

        <h4 class="text-sm font-bold text-gray-800 mb-2">
            আবেদনকারীর বার্তা
        </h4>

        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm text-gray-700 leading-7 whitespace-pre-line">
            {{ $application->message }}
        </div>

    </div>

    {{-- Offered Investment --}}
    @if($application->offered_investment !== null)
        <div class="mt-5 bg-emerald-50 border border-emerald-100 rounded-xl p-4">

            <p class="text-xs font-semibold text-emerald-700">
                প্রস্তাবিত বিনিয়োগ
            </p>

            <p class="text-2xl font-bold text-emerald-800 mt-1">
                ৳{{ number_format((float) $application->offered_investment, 2) }}
            </p>

        </div>
    @endif

    {{-- Application Dates --}}
    <div class="grid sm:grid-cols-2 gap-4 mt-5">

        <div class="bg-gray-50 rounded-xl p-4">
            <p class="text-xs text-gray-500">আবেদনের সময়</p>
            <p class="text-sm font-semibold text-gray-800 mt-2">
                {{ $application->applied_at?->format('d-m-Y h:i A') ?? 'উল্লেখ নেই' }}
            </p>
        </div>

        <div class="bg-gray-50 rounded-xl p-4">
            <p class="text-xs text-gray-500">সর্বশেষ পর্যালোচনা</p>
            <p class="text-sm font-semibold text-gray-800 mt-2">
                {{ $application->reviewed_at?->format('d-m-Y h:i A') ?? 'এখনো পর্যালোচনা হয়নি' }}
            </p>
        </div>

    </div>

</div>


{{-- Status Management --}}
<div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-7">

    <div class="flex items-center gap-3">
        <span class="text-2xl">⚖️</span>

        <div>
            <h3 class="text-lg font-bold text-gray-900">
                আবেদনের সিদ্ধান্ত
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                আবেদনকারীর সঙ্গে আলোচনা করে উপযুক্ত সিদ্ধান্ত নির্বাচন করুন।
            </p>
        </div>
    </div>

    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">

        @foreach([
            'reviewed' => ['পর্যালোচিত হিসেবে চিহ্নিত করুন', 'bg-blue-600 hover:bg-blue-700', '🔍'],
            'shortlisted' => ['Shortlist করুন', 'bg-violet-600 hover:bg-violet-700', '⭐'],
            'accepted' => ['আবেদন গ্রহণ করুন', 'bg-emerald-600 hover:bg-emerald-700', '✓'],
            'rejected' => ['আবেদন বাতিল করুন', 'bg-red-600 hover:bg-red-700', '✕'],
        ] as $status => $action)

            <form action="{{ route('dashboard.entrepreneur.applications.status', $application) }}"
                  method="POST"
                  onsubmit="return confirm('আপনি কি এই সিদ্ধান্ত কার্যকর করতে চান?')">

                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="{{ $status }}">

                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-semibold text-white {{ $action[1] }} transition">
                    <span>{{ $action[2] }}</span>
                    {{ $action[0] }}
                </button>

            </form>

        @endforeach

    </div>

</div>

 

</div>

@endsection