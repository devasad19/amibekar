
@extends('layouts.dashboard')

@section('title', 'আমার আবেদন')

@section('content')
<style>
    dialog[open][id^="proposalModal"] {
        position: fixed;
        inset: 0;
        margin: auto;
    }
</style>
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">আমার আবেদন</h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার করা চাকরি, ব্যবসার সুযোগ ও পার্টনারশিপের সব আবেদন পরিচালনা করুন।
            </p>
        </div>

        <div class="text-sm bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl font-semibold">
            মোট {{ $jobCounts->total + $businessCounts->total }}টি আবেদন
        </div>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">

        @php
            $summaryCards = [
                ['label' => 'মোট আবেদন', 'value' => $jobCounts->total + $businessCounts->total, 'icon' => '📄', 'class' => 'text-gray-800', 'bg' => 'bg-gray-50'],
                ['label' => 'অপেক্ষমাণ', 'value' => $jobCounts->pending + $businessCounts->pending, 'icon' => '⏳', 'class' => 'text-amber-600', 'bg' => 'bg-amber-50'],
                ['label' => 'শর্টলিস্ট', 'value' => $jobCounts->shortlisted + $businessCounts->shortlisted, 'icon' => '⭐', 'class' => 'text-violet-600', 'bg' => 'bg-violet-50'],
                ['label' => 'গৃহীত', 'value' => $jobCounts->selected + $businessCounts->accepted, 'icon' => '✓', 'class' => 'text-emerald-600', 'bg' => 'bg-emerald-50'],
            ];
        @endphp

        @foreach($summaryCards as $card)
            <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs sm:text-sm text-gray-500">{{ $card['label'] }}</p>
                    <span class="w-9 h-9 rounded-xl {{ $card['bg'] }} flex items-center justify-center">
                        {{ $card['icon'] }}
                    </span>
                </div>
                <p class="text-2xl font-bold mt-2 {{ $card['class'] }}">
                    {{ number_format($card['value']) }}
                </p>
            </div>
        @endforeach

    </div>

    {{-- Job Applications --}}
    <section class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm">

        <div class="p-4 md:p-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-800">চাকরির আবেদন</h2>
                <p class="text-xs text-gray-500 mt-1">
                    মোট {{ $jobCounts->total }}টি আবেদন
                </p>
            </div>

            <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-3 py-2 rounded-lg">
                💼 চাকরি
            </span>
        </div>

        <div class="divide-y divide-gray-100">

            @forelse($jobApplications as $application)

                @php
                    $jobStatus = [
                        'pending' => ['অপেক্ষমাণ', 'bg-amber-50 text-amber-700 ring-amber-200', '⏳'],
                        'reviewing' => ['পর্যালোচনা চলছে', 'bg-blue-50 text-blue-700 ring-blue-200', '👁'],
                        'shortlisted' => ['শর্টলিস্ট', 'bg-violet-50 text-violet-700 ring-violet-200', '⭐'],
                        'selected' => ['নির্বাচিত', 'bg-emerald-50 text-emerald-700 ring-emerald-200', '✓'],
                        'rejected' => ['বাতিল', 'bg-red-50 text-red-700 ring-red-200', '✕'],
                    ];

                    $status = $jobStatus[$application->status] ?? [
                        $application->status,
                        'bg-gray-100 text-gray-700 ring-gray-200',
                        '•'
                    ];
                @endphp

                <div class="p-4 md:p-5 hover:bg-gray-50/70 transition">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div class="min-w-0 flex-1">

                            <h3 class="font-bold text-gray-800 text-base">
                                {{ $application->job?->title ?? 'চাকরির তথ্য পাওয়া যায়নি' }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                🏢 {{ $application->job?->organization?->name ?? 'প্রতিষ্ঠানের তথ্য নেই' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 mt-3 text-xs text-gray-400">
                                <span>
                                    📅 আবেদন:
                                    {{ $application->applied_at?->format('d M Y') ?? $application->created_at?->format('d M Y') }}
                                </span>
                                @if($application->job?->location)
                                    <span>📍 {{ $application->job->location }}</span>
                                @endif
                            </div>

                        </div>

                        <div class="flex flex-wrap items-center gap-2">

                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-2 rounded-full ring-1 {{ $status[1] }}">
                                <span>{{ $status[2] }}</span>
                                {{ $status[0] }}
                            </span>

                            <a href="{{ route('dashboard.job-seeker.applications.show', $application) }}"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                বিস্তারিত দেখুন
                                <span>→</span>
                            </a>

                        </div>

                    </div>
                </div>

            @empty
                <div class="p-8 text-center">
                    <div class="text-4xl mb-3">💼</div>
                    <p class="font-semibold text-gray-700">এখনো কোনো চাকরিতে আবেদন করেননি।</p>
                    <p class="text-sm text-gray-400 mt-1">আপনার পছন্দের চাকরিতে আবেদন শুরু করুন।</p>

                    <a href="{{ url('/jobs') }}"
                       class="inline-flex items-center gap-2 mt-4 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                        চাকরি খুঁজুন →
                    </a>
                </div>
            @endforelse

        </div>

        @if($jobApplications->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $jobApplications->links() }}
            </div>
        @endif

    </section>


    {{-- Business Applications --}}
    <section class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm">

        <div class="p-4 md:p-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-800">ব্যবসার সুযোগ ও পার্টনারশিপ</h2>
                <p class="text-xs text-gray-500 mt-1">
                    মোট {{ $businessCounts->total }}টি আবেদন
                </p>
            </div>

            <span class="text-xs font-semibold bg-emerald-50 text-emerald-700 px-3 py-2 rounded-lg">
                🤝 ব্যবসা
            </span>
        </div>

        <div class="divide-y divide-gray-100">

            @forelse($businessApplications as $application)

                @php
                    $businessStatus = [
                        'pending' => ['অপেক্ষমাণ', 'bg-amber-50 text-amber-700 ring-amber-200', '⏳'],
                        'reviewed' => ['পর্যালোচিত', 'bg-blue-50 text-blue-700 ring-blue-200', '👁'],
                        'shortlisted' => ['শর্টলিস্ট', 'bg-violet-50 text-violet-700 ring-violet-200', '⭐'],
                        'accepted' => ['গৃহীত', 'bg-emerald-50 text-emerald-700 ring-emerald-200', '✓'],
                        'rejected' => ['বাতিল', 'bg-red-50 text-red-700 ring-red-200', '✕'],
                    ];

                    $status = $businessStatus[$application->status] ?? [
                        $application->status,
                        'bg-gray-100 text-gray-700 ring-gray-200',
                        '•'
                    ];

                    $post = $application->businessPost;
                @endphp

                <div class="p-4 md:p-5 hover:bg-gray-50/70 transition">

                    
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

    {{-- Post Information --}}
    <div class="min-w-0 flex-1">

        <h3 class="font-bold text-gray-900 text-base md:text-lg break-words">
            {{ $post?->title ?? 'পোস্টটি আর পাওয়া যাচ্ছে না' }}
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            {{ $post?->category?->name ?? 'বিভাগ উল্লেখ নেই' }}

            @if($post)
                <span class="mx-1">·</span>
                {{ $post->post_type === 'partnership' ? 'পার্টনারশিপ' : 'ব্যবসার সুযোগ' }}
            @endif
        </p>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-xs text-gray-500">

            <span>
                📅 আবেদন:
                {{ $application->applied_at?->format('d M Y') ?? $application->created_at?->format('d M Y') }}
            </span>

            @if($post?->location)
                <span>📍 {{ $post->location }}</span>
            @endif

        </div>

        @if($application->offered_investment !== null)
            <p class="text-sm text-gray-700 mt-3">
                💰 প্রস্তাবিত বিনিয়োগ:
                <strong class="text-emerald-700">
                    ৳{{ number_format((float) $application->offered_investment, 2) }}
                </strong>
            </p>
        @endif

    </div>


    {{-- Status and Post Link --}}
    <div class="flex flex-wrap items-center gap-2 lg:justify-end">

        <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-2 rounded-full ring-1 {{ $status[1] }}">
            <span>{{ $status[2] }}</span>
            {{ $status[0] }}
        </span>

        @if($post)
            <a href="{{ $post->post_type === 'partnership'
                    ? route('partnerships.show', $post->slug)
                    : route('opportunities.show', $post->slug) }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition">
                পোস্ট দেখুন ↗
            </a>
        @endif

    </div>

</div>


{{-- Contact Information Access --}}
<div class="mt-5 pt-5 border-t border-gray-100">

    @if($application->status === 'accepted')

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-emerald-50 border border-emerald-200 rounded-xl p-4">

            <div class="flex items-start gap-3">
                <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">
                    🔓
                </div>

                <div>
                    <h4 class="font-bold text-emerald-900 text-sm">
                        আপনার আবেদন গৃহীত হয়েছে!
                    </h4>

                    <p class="text-xs text-emerald-800 mt-1 leading-5">
                        এখন আপনি পোস্টদাতার যোগাযোগের তথ্য দেখতে পারবেন।
                    </p>
                </div>
            </div>

            <a href="{{ route('dashboard.business-applications.contact', $application) }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition shrink-0">
                যোগাযোগের তথ্য দেখুন →
            </a>

        </div>

    @else

        <div class="flex items-start gap-3 bg-amber-50 border border-amber-200 rounded-xl p-4">

            <div class="w-10 h-10 shrink-0 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg">
                🔒
            </div>

            <div>
                <h4 class="font-semibold text-amber-900 text-sm">
                    কর্তৃপক্ষের যোগাযোগের তথ্য এখনো লক করা আছে
                </h4>

                <p class="text-xs text-amber-800 mt-1 leading-5">
                    আপনার আবেদন গৃহীত হলে আপনি আপনার ড্যাশবোর্ড থেকে কর্তৃপক্ষের যোগাযোগের তথ্য দেখতে পারবেন।
                </p>
            </div>

        </div>

    @endif

</div>


                    {{-- Proposal modal trigger --}}
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <button
                            type="button"
                            onclick="document.getElementById('proposalModal{{ $application->id }}').showModal()"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-900"
                        >
                            <span>📄</span>
                            আমার দেওয়া প্রস্তাব দেখুন
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>

                {{-- Applicant's submitted proposal --}}
                <dialog
                    id="proposalModal{{ $application->id }}"
                    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-xl max-h-[85vh] rounded-2xl p-0 shadow-2xl backdrop:bg-gray-900/60"
                >
                    <div class="bg-white rounded-2xl overflow-hidden">
                        <div class="p-5 border-b border-gray-100 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="font-bold text-lg text-gray-800">আমার দেওয়া প্রস্তাব</h3>
                                <p class="text-sm text-gray-500 mt-1 break-words">
                                    {{ $post?->title ?? 'ব্যবসায়িক পোস্ট' }}
                                </p>
                            </div>

                            <button
                                type="button"
                                onclick="document.getElementById('proposalModal{{ $application->id }}').close()"
                                class="shrink-0 w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600"
                                aria-label="বন্ধ করুন"
                            >
                                ✕
                            </button>
                        </div>

                        <div class="p-5 space-y-4 overflow-y-auto max-h-[60vh]">
                            <div>
                                <p class="text-xs font-semibold text-gray-500 mb-2">
                                    আপনার প্রস্তাব / আবেদন বার্তা
                                </p>
                                <div class="bg-gray-50 border border-gray-100 rounded-xl p-4">
                                    <p class="text-sm text-gray-700 leading-7 whitespace-pre-line break-words">{{ $application->message ?: 'কোনো লিখিত প্রস্তাব দেওয়া হয়নি।' }}</p>
                                </div>
                            </div>

                            @if($application->offered_investment !== null)
                                <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4">
                                    <p class="text-xs text-emerald-700 font-semibold">আপনার প্রস্তাবিত বিনিয়োগ</p>
                                    <p class="text-2xl font-bold text-emerald-800 mt-1">
                                        ৳{{ number_format((float) $application->offered_investment, 2) }}
                                    </p>
                                </div>
                            @endif

                            <div class="flex items-center justify-between gap-3 text-xs text-gray-500">
                                <span>আবেদনের তারিখ</span>
                                <span class="text-right">
                                    {{ $application->applied_at?->format('d M Y, h:i A') ?? $application->created_at?->format('d M Y, h:i A') }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-3 text-xs text-gray-500">
                                <span>বর্তমান অবস্থা</span>
                                <span class="font-semibold {{ $application->status === 'accepted' ? 'text-emerald-600' : ($application->status === 'rejected' ? 'text-red-600' : 'text-amber-600') }}">
                                    {{ $status[0] }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 border-t border-gray-100 flex justify-end">
                            <button
                                type="button"
                                onclick="document.getElementById('proposalModal{{ $application->id }}').close()"
                                class="px-5 py-2.5 rounded-xl bg-gray-800 hover:bg-gray-900 text-white text-sm font-semibold"
                            >
                                বন্ধ করুন
                            </button>
                        </div>
                    </div>
                </dialog>

            @empty
                <div class="p-8 text-center">
                    <div class="text-4xl mb-3">🤝</div>
                    <p class="font-semibold text-gray-700">
                        এখনো কোনো ব্যবসার সুযোগ বা পার্টনারশিপে আবেদন করেননি।
                    </p>
                    <p class="text-sm text-gray-400 mt-1">
                        আপনার পছন্দের ব্যবসায়িক সুযোগ খুঁজে আবেদন করুন।
                    </p>

                    <div class="flex justify-center flex-wrap gap-3 mt-4">
                        <a href="{{ url('/business-opportunities') }}"
                           class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                            ব্যবসার সুযোগ দেখুন
                        </a>

                        <a href="{{ url('/business-partnerships') }}"
                           class="px-4 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                            পার্টনারশিপ দেখুন
                        </a>
                    </div>
                </div>
            @endforelse

        </div>

        @if($businessApplications->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $businessApplications->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
