
@extends('layouts.dashboard')

@section('content')

<div class="max-w-5xl mx-auto px-4 py-6">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                বিনিয়োগ প্রস্তাবের বিস্তারিত
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                বিনিয়োগকারীর প্রস্তাব যাচাই করুন।
            </p>
        </div>

        <a href="{{ route('dashboard.seeking-investment.proposals.index') }}"
           class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">
            তালিকায় ফিরে যান
        </a>

    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 p-4 rounded-xl bg-red-50 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Investor information --}}
    <div class="bg-white border rounded-2xl p-5 md:p-7 mb-5">

        <h2 class="font-bold text-lg text-gray-900 mb-4">
            বিনিয়োগকারীর তথ্য
        </h2>

        <p class="text-gray-800 font-semibold">
            {{ $proposal->sender->name ?? 'অজানা ব্যবহারকারী' }}
        </p>

        <p class="text-sm text-gray-500 mt-2">
            প্রস্তাব পাঠানোর তারিখ:
            {{ $proposal->created_at?->format('d-m-Y h:i A') }}
        </p>

    </div>

    {{-- Proposal details --}}
    <div class="bg-white border rounded-2xl p-5 md:p-7 mb-5">

        <h2 class="font-bold text-lg text-gray-900 mb-5">
            বিনিয়োগের প্রস্তাব
        </h2>

        <div class="grid sm:grid-cols-2 gap-4">

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">
                    প্রস্তাবিত বিনিয়োগ
                </p>
                <p class="text-xl font-bold text-emerald-700 mt-1">
                    {{ number_format((float) $proposal->proposed_amount, 2) }} টাকা
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">
                    মালিকানার অংশ
                </p>
                <p class="text-xl font-bold text-gray-900 mt-1">
                    {{ $proposal->equity_percentage !== null
                        ? $proposal->equity_percentage . '%'
                        : 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">
                    লাভের অংশ
                </p>
                <p class="text-xl font-bold text-gray-900 mt-1">
                    {{ $proposal->profit_share_percentage !== null
                        ? $proposal->profit_share_percentage . '%'
                        : 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">
                    প্রস্তাবের অবস্থা
                </p>

                <p class="font-semibold mt-1">
                    @switch($proposal->status)
                        @case('pending')
                            <span class="text-amber-600">অপেক্ষমাণ</span>
                            @break
                        @case('accepted')
                            <span class="text-emerald-600">গৃহীত</span>
                            @break
                        @case('rejected')
                            <span class="text-red-600">প্রত্যাখ্যাত</span>
                            @break
                        @default
                            {{ $proposal->status }}
                    @endswitch
                </p>
            </div>

        </div>

        <div class="mt-6">
            <h3 class="font-semibold text-gray-900 mb-2">
                বিনিয়োগকারীর বক্তব্য
            </h3>

            <div class="text-gray-700 whitespace-pre-line leading-7">
                {{ $proposal->message ?: 'কোনো অতিরিক্ত বক্তব্য দেওয়া হয়নি।' }}
            </div>
        </div>

    </div>

    {{-- Related application --}}
    @if($proposal->investmentRequest)

        <div class="bg-white border rounded-2xl p-5 md:p-7 mb-5">

            <h2 class="font-bold text-lg text-gray-900 mb-3">
                আপনার যে আবেদনের বিপরীতে প্রস্তাব এসেছে
            </h2>

            <p class="font-semibold text-gray-800">
                {{ $proposal->investmentRequest->title }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                আপনার চাওয়া বিনিয়োগ:
                {{ number_format((float) $proposal->investmentRequest->amount_required, 2) }}
                টাকা
            </p>

            <a href="{{ route('dashboard.seeking-investment.my-applications.show', $proposal->investmentRequest) }}"
               class="inline-block mt-4 text-emerald-700 font-semibold hover:underline">
                নিজের আবেদন দেখুন
            </a>

        </div>

    @endif

    {{-- Decision --}}
    @if($proposal->status === 'pending')

        <div class="bg-white border rounded-2xl p-5 md:p-7">

            <h2 class="font-bold text-lg text-gray-900">
                প্রস্তাবের বিষয়ে সিদ্ধান্ত
            </h2>

            <p class="text-sm text-gray-500 mt-2 mb-5">
                প্রস্তাবটি গ্রহণ করলে বিনিয়োগের চুক্তি ও অন্যান্য শর্ত আলাদাভাবে যাচাই করে নেবেন।
            </p>

            <div class="flex flex-col sm:flex-row gap-3">

                <form method="POST"
                      action="{{ route('dashboard.seeking-investment.proposals.status', $proposal) }}"
                      onsubmit="return confirm('আপনি কি এই বিনিয়োগ প্রস্তাবটি গ্রহণ করতে চান?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="accepted">

                    <button type="submit"
                            class="w-full px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
                        প্রস্তাব গ্রহণ করুন
                    </button>

                </form>

                <form method="POST"
                      action="{{ route('dashboard.seeking-investment.proposals.status', $proposal) }}"
                      onsubmit="return confirm('আপনি কি এই বিনিয়োগ প্রস্তাবটি প্রত্যাখ্যান করতে চান?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="rejected">

                    <button type="submit"
                            class="w-full px-6 py-3 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 font-semibold">
                        প্রস্তাব প্রত্যাখ্যান করুন
                    </button>

                </form>

            </div>

        </div>

    @else

        <div class="rounded-xl border p-5 bg-gray-50">
            <p class="font-semibold text-gray-800">
                এই প্রস্তাবের বিষয়ে আপনি সিদ্ধান্ত দিয়েছেন।
            </p>

            <p class="text-sm text-gray-500 mt-1">
                সিদ্ধান্ত:
                {{ $proposal->status === 'accepted' ? 'গৃহীত' : 'প্রত্যাখ্যাত' }}

                @if($proposal->responded_at)
                    — {{ $proposal->responded_at->format('d-m-Y h:i A') }}
                @endif
            </p>
        </div>

    @endif

</div>

@endsection
