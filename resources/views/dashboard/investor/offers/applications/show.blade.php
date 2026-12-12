@extends('layouts.dashboard')

@section('title', 'আবেদনের বিস্তারিত')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div>

        <a href="{{ route('dashboard.investor.investment-offers.applications.index', $offer) }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-600 mb-3">

            <i class="fa-solid fa-arrow-left"></i>
            আবেদনকারীদের তালিকায় ফিরে যান

        </a>

        <h1 class="text-xl md:text-2xl font-bold text-gray-800">
            উদ্যোক্তার আবেদন বিস্তারিত
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            বিনিয়োগ অফার: {{ $offer->title }}
        </p>

    </div>


    {{-- Flash Message --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 text-sm">
            <i class="fa-solid fa-circle-check mr-2"></i>
            {{ session('success') }}
        </div>
    @endif
@if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
        <i class="fa-solid fa-circle-exclamation mr-2"></i>
        {{ session('error') }}
    </div>
@endif

    {{-- Applicant Profile --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7">

        <div class="flex flex-col sm:flex-row sm:items-center gap-4">

            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="flex-1 min-w-0">

                <h2 class="text-lg font-bold text-gray-800">
                    {{ $application->sender?->name ?? 'নাম পাওয়া যায়নি' }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $application->sender?->email }}
                </p>

                <p class="text-xs text-gray-400 mt-2">
                    আবেদন করেছেন:
                    {{ $application->created_at?->format('d M Y, h:i A') }}
                </p>

            </div>

            @php
                $statusLabels = [
                    'pending' => ['অপেক্ষমাণ', 'bg-amber-100 text-amber-700'],
                    'reviewed' => ['পর্যালোচিত', 'bg-blue-100 text-blue-700'],
                    'shortlisted' => ['সংক্ষিপ্ত তালিকায়', 'bg-purple-100 text-purple-700'],
                    'accepted' => ['গৃহীত', 'bg-emerald-100 text-emerald-700'],
                    'rejected' => ['প্রত্যাখ্যাত', 'bg-red-100 text-red-700'],
                ];

                $status = $statusLabels[$application->status]
                    ?? ['অজানা', 'bg-gray-100 text-gray-600'];
            @endphp

            <span class="self-start sm:self-center px-4 py-2 rounded-full text-xs font-bold {{ $status[1] }}">
                {{ $status[0] }}
            </span>

        </div>

    </div>


    {{-- Investment Amount --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7">

        <h2 class="font-bold text-gray-800 mb-4">
            প্রয়োজনীয় বিনিয়োগ
        </h2>

        <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-5">

            <p class="text-sm text-emerald-700">
                উদ্যোক্তার চাহিদাকৃত অর্থ
            </p>

            <p class="text-3xl font-bold text-emerald-800 mt-2">
                ৳{{ number_format((float) $application->proposed_amount) }}
            </p>

        </div>

    </div>


    {{-- Full Application --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7">

        <h2 class="font-bold text-gray-800 mb-5">
            ব্যবসা ও বিনিয়োগ পরিকল্পনা
        </h2>

        <div class="rounded-xl bg-gray-50 border border-gray-100 p-4 md:p-6">

            <div class="text-sm text-gray-700 leading-8 whitespace-pre-line break-words">{{ $application->message }}</div>

        </div>

    </div>


    {{-- Application Timeline --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7">

        <h2 class="font-bold text-gray-800 mb-4">
            আবেদনের সময়রেখা
        </h2>

        <div class="space-y-4">

            <div class="flex gap-3 items-start">

                <span class="w-8 h-8 shrink-0 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                </span>

                <div>
                    <p class="text-sm font-semibold text-gray-800">
                        আবেদন জমা
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ $application->created_at?->format('d M Y, h:i A') }}
                    </p>
                </div>

            </div>

            @if($application->reviewed_at)

                <div class="flex gap-3 items-start">

                    <span class="w-8 h-8 shrink-0 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-eye text-xs"></i>
                    </span>

                    <div>
                        <p class="text-sm font-semibold text-gray-800">
                            পর্যালোচনা করা হয়েছে
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ $application->reviewed_at->format('d M Y, h:i A') }}
                        </p>
                    </div>

                </div>

            @endif

            @if($application->responded_at)

                <div class="flex gap-3 items-start">

                    <span class="w-8 h-8 shrink-0 rounded-full
                        {{ $application->status === 'accepted'
                            ? 'bg-emerald-50 text-emerald-600'
                            : 'bg-red-50 text-red-600' }}
                        flex items-center justify-center">

                        <i class="fa-solid fa-check text-xs"></i>

                    </span>

                    <div>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $application->status === 'accepted' ? 'আবেদন গৃহীত' : 'আবেদন প্রত্যাখ্যাত' }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ $application->responded_at->format('d M Y, h:i A') }}
                        </p>
                    </div>

                </div>

            @endif

        </div>

    </div>


    {{-- Application Actions --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7">

        <h2 class="font-bold text-gray-800">
            আবেদনের সিদ্ধান্ত
        </h2>

        <p class="text-sm text-gray-500 mt-1 mb-5">
            আবেদনটি পর্যালোচনা করে উপযুক্ত সিদ্ধান্ত নির্বাচন করুন।
        </p>


        @if(in_array($application->status, ['accepted', 'rejected'], true))

            <div class="rounded-xl p-4
                {{ $application->status === 'accepted'
                    ? 'bg-emerald-50 border border-emerald-200 text-emerald-800'
                    : 'bg-red-50 border border-red-200 text-red-800' }}">

                <p class="font-semibold text-sm">
                    {{ $application->status === 'accepted'
                        ? 'এই আবেদনটি ইতোমধ্যে গৃহীত হয়েছে।'
                        : 'এই আবেদনটি ইতোমধ্যে প্রত্যাখ্যান করা হয়েছে।' }}
                </p>

                <p class="text-xs mt-1">
                    সিদ্ধান্তের তারিখ:
                    {{ $application->responded_at?->format('d M Y, h:i A') }}
                </p>

            </div>

        @else

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                {{-- Review --}}
                <form method="POST"
                      action="{{ route('dashboard.investor.investment-offers.applications.status', [$offer, $application]) }}">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="reviewed">

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold text-sm transition">

                        <i class="fa-solid fa-eye mr-2"></i>
                        পর্যালোচনা করা হয়েছে

                    </button>
                </form>


                {{-- Shortlist --}}
                <form method="POST"
                      action="{{ route('dashboard.investor.investment-offers.applications.status', [$offer, $application]) }}">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="shortlisted">

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-purple-50 text-purple-700 hover:bg-purple-100 font-semibold text-sm transition">

                        <i class="fa-solid fa-list-check mr-2"></i>
                        Shortlist করুন

                    </button>
                </form>


                {{-- Approve --}}
                <form method="POST"
                      action="{{ route('dashboard.investor.investment-offers.applications.status', [$offer, $application]) }}"
                      onsubmit="return confirm('আপনি কি এই আবেদনটি গ্রহণ করতে চান?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="accepted">

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 font-semibold text-sm transition">

                        <i class="fa-solid fa-check mr-2"></i>
                        আবেদন গ্রহণ করুন

                    </button>

                </form>


                {{-- Reject --}}
                <form method="POST"
                      action="{{ route('dashboard.investor.investment-offers.applications.status', [$offer, $application]) }}"
                      onsubmit="return confirm('আপনি কি এই আবেদনটি প্রত্যাখ্যান করতে চান?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="rejected">

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-red-50 text-red-700 hover:bg-red-100 font-semibold text-sm transition">

                        <i class="fa-solid fa-xmark mr-2"></i>
                        আবেদন প্রত্যাখ্যান করুন

                    </button>

                </form>

            </div>

        @endif

    </div>

</div>

@endsection