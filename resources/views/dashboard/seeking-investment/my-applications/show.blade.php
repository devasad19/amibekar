
@extends('layouts.dashboard')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-6">

    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">

        <h1 class="text-2xl font-bold text-gray-900">
            আমার আবেদনের বিস্তারিত
        </h1>

        <a href="{{ route('dashboard.seeking-investment.my-applications.index') }}"
           class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">
            আবেদনের তালিকা
        </a>

    </div>

    <div class="bg-white border rounded-2xl p-5 md:p-7 mb-6">

        <div class="flex flex-wrap justify-between items-start gap-3">

            <div>
                <h2 class="text-xl font-bold text-gray-900">
                    {{ $investmentRequest->title }}
                </h2>

                @if($investmentRequest->business_name)
                    <p class="text-gray-500 mt-1">
                        {{ $investmentRequest->business_name }}
                    </p>
                @endif
            </div>

            @if($investmentRequest->status === 'published')
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-sm">
                    প্রকাশিত
                </span>
            @elseif($investmentRequest->status === 'paused')
                <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-sm">
                    স্থগিত
                </span>
            @elseif($investmentRequest->status === 'closed')
                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-sm">
                    বন্ধ
                </span>
            @else
                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-sm">
                    খসড়া
                </span>
            @endif

        </div>

        <div class="grid sm:grid-cols-2 gap-4 mt-6">

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">প্রয়োজনীয় বিনিয়োগ</p>
                <p class="text-xl font-bold text-emerald-700 mt-1">
                    {{ number_format((float) $investmentRequest->amount_required, 2) }} টাকা
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">প্রাপ্ত প্রস্তাব</p>
                <p class="text-xl font-bold mt-1">
                    {{ $proposals->total() }}
                </p>
            </div>

        </div>

        <div class="mt-6">
            <h3 class="font-bold text-gray-900 mb-2">
                ব্যবসার বিস্তারিত
            </h3>

            <p class="text-gray-700 whitespace-pre-line leading-7">
                {{ $investmentRequest->business_description }}
            </p>
        </div>

        <div class="mt-6">
            <h3 class="font-bold text-gray-900 mb-2">
                বিনিয়োগের অর্থ ব্যবহারের পরিকল্পনা
            </h3>

            <p class="text-gray-700 whitespace-pre-line leading-7">
                {{ $investmentRequest->fund_usage }}
            </p>
        </div>

    </div>


    {{-- Received proposals --}}

    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-900">
            এই আবেদনের বিপরীতে প্রাপ্ত প্রস্তাব
        </h2>
    </div>

    <div class="bg-white border rounded-xl overflow-hidden">

        @forelse($proposals as $proposal)

            <div class="p-4 md:p-5 border-b last:border-0">

                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                    <div>

                        <p class="font-semibold text-gray-900">
                            {{ $proposal->sender->name ?? 'অজানা বিনিয়োগকারী' }}
                        </p>

                        <p class="text-sm text-gray-600 mt-1">
                            প্রস্তাবিত অর্থ:
                            <strong class="text-emerald-700">
                                {{ number_format((float) $proposal->proposed_amount, 2) }} টাকা
                            </strong>
                        </p>

                        <p class="text-xs text-gray-400 mt-2">
                            {{ $proposal->created_at?->format('d-m-Y h:i A') }}
                        </p>

                    </div>

                    <div class="flex items-center gap-3">

                        @if($proposal->status === 'pending')
                            <span class="text-xs px-3 py-1 rounded-full bg-amber-50 text-amber-700">
                                অপেক্ষমাণ
                            </span>
                        @elseif($proposal->status === 'accepted')
                            <span class="text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                গৃহীত
                            </span>
                        @elseif($proposal->status === 'rejected')
                            <span class="text-xs px-3 py-1 rounded-full bg-red-50 text-red-700">
                                প্রত্যাখ্যাত
                            </span>
                        @endif

                        <a href="{{ route('dashboard.seeking-investment.proposals.show', $proposal) }}"
                           class="px-4 py-2 rounded-lg border border-emerald-600 text-emerald-700 text-sm font-semibold">
                            বিস্তারিত
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="p-8 text-center text-gray-500">
                এই আবেদনের বিপরীতে এখনো কোনো বিনিয়োগ প্রস্তাব আসেনি।
            </div>

        @endforelse

    </div>

    <div class="mt-5">
        {{ $proposals->links() }}
    </div>

</div>

@endsection
