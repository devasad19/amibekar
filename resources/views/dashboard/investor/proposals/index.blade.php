
@extends('layouts.dashboard')

@section('title', 'বিনিয়োগ প্রত্যাশীদের প্রস্তাবসমূহ')

@section('page-heading', 'বিনিয়োগ প্রত্যাশীদের প্রস্তাবসমূহ')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>

        <h2 class="text-xl font-bold text-gray-800">
            বিনিয়োগ প্রত্যাশীদের প্রস্তাবসমূহ
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            আপনার প্রকাশিত বিনিয়োগ অফারে আসা আবেদনগুলো দেখুন
            এবং প্রয়োজন অনুযায়ী সিদ্ধান্ত নিন।
        </p>

    </div>


    {{-- Flash Message --}}
    @if(session('success'))

        <div class="p-4 rounded-xl bg-emerald-50
                    border border-emerald-200
                    text-emerald-700 text-sm">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="p-4 rounded-xl bg-red-50
                    border border-red-200
                    text-red-700 text-sm">

            {{ session('error') }}

        </div>

    @endif


    {{-- Proposals --}}
    <div class="bg-white border border-gray-200
                rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-gray-100">

            <h3 class="font-bold text-gray-800">

                প্রাপ্ত আবেদন

                <span class="text-sm font-normal text-gray-400">
                    ({{ $proposals->total() }})
                </span>

            </h3>

        </div>


        @forelse($proposals as $proposal)

            @php

                $offer = $proposal->investmentOffer;

                $statusLabels = [
                    'pending' => 'অপেক্ষমাণ',
                    'reviewed' => 'পর্যালোচিত',
                    'shortlisted' => 'প্রাথমিকভাবে নির্বাচিত',
                    'accepted' => 'গৃহীত',
                    'rejected' => 'প্রত্যাখ্যাত',
                    'withdrawn' => 'প্রত্যাহার করা হয়েছে',
                ];

                $statusColors = [
                    'pending' => 'bg-amber-50 text-amber-700',
                    'reviewed' => 'bg-blue-50 text-blue-700',
                    'shortlisted' => 'bg-indigo-50 text-indigo-700',
                    'accepted' => 'bg-emerald-50 text-emerald-700',
                    'rejected' => 'bg-red-50 text-red-700',
                    'withdrawn' => 'bg-gray-100 text-gray-600',
                ];

            @endphp


            <div class="p-5 border-b border-gray-100
                        last:border-0">

                <div class="flex flex-col lg:flex-row
                            lg:items-start lg:justify-between gap-4">


                    {{-- Applicant Information --}}
                    <div class="flex-1 min-w-0">

                        <h4 class="font-bold text-gray-800">

                            {{ $proposal->sender?->name ?? 'ব্যবহারকারী নেই' }}

                        </h4>

                        <p class="text-sm text-gray-500 mt-1">

                            আপনার বিনিয়োগ অফার:

                            <span class="font-semibold text-gray-700">
                                {{ $offer?->title ?? 'অফারটি আর পাওয়া যাচ্ছে না' }}
                            </span>

                        </p>

                        <div class="flex flex-wrap gap-x-5 gap-y-2
                                    mt-3 text-sm text-gray-500">

                            <span>
                                📂
                                {{ $offer?->category?->name ?? 'শ্রেণি উল্লেখ নেই' }}
                            </span>

                            <span>
                                📍
                                {{ $offer?->location ?? 'অবস্থান উল্লেখ নেই' }}
                            </span>

                            <span>
                                📅
                                {{ $proposal->created_at?->format('d M Y') }}
                            </span>

                        </div>

                        @if($proposal->message)

                            <div class="mt-4 bg-gray-50
                                        rounded-xl p-4">

                                <p class="text-xs font-semibold
                                          text-gray-500 mb-2">

                                    আবেদনকারীর বার্তা

                                </p>

                                <p class="text-sm text-gray-700
                                          leading-relaxed">

                                    {{ $proposal->message }}

                                </p>

                            </div>

                        @endif

                    </div>


                    {{-- Proposal Details --}}
                    <div class="lg:text-right shrink-0">

                        <p class="text-xs text-gray-400">
                            প্রস্তাবিত বিনিয়োগ
                        </p>

                        <p class="text-lg font-bold text-emerald-700 mt-1">

                            @if($proposal->proposed_amount !== null)

                                ৳{{ number_format((float) $proposal->proposed_amount, 2) }}

                            @else

                                উল্লেখ নেই

                            @endif

                        </p>

                        @if($proposal->equity_percentage !== null)

                            <p class="text-xs text-gray-500 mt-1">
                                মালিকানা:
                                {{ $proposal->equity_percentage }}%
                            </p>

                        @endif

                        @if($proposal->profit_share_percentage !== null)

                            <p class="text-xs text-gray-500 mt-1">
                                মুনাফার অংশ:
                                {{ $proposal->profit_share_percentage }}%
                            </p>

                        @endif

                        <span class="inline-flex mt-3 px-3 py-1
                                     rounded-full text-xs font-semibold
                                     {{ $statusColors[$proposal->status] ?? 'bg-gray-100 text-gray-600' }}">

                            {{ $statusLabels[$proposal->status] ?? $proposal->status }}

                        </span>

                    </div>

                </div>


                {{-- Actions --}}
                <div class="flex flex-wrap gap-2 mt-5">

                    <a href="{{ route('dashboard.investor.received-investment-proposals.show', $proposal) }}"
                       class="px-4 py-2 rounded-lg
                              border border-gray-200
                              text-sm font-semibold
                              text-gray-700 hover:bg-gray-50">

                        বিস্তারিত দেখুন

                    </a>


                    @if(in_array($proposal->status, ['pending', 'reviewed', 'shortlisted']))

                        <form action="{{ route('dashboard.investor.received-investment-proposals.status', $proposal) }}"
                              method="POST"
                              class="flex flex-wrap gap-2">

                            @csrf
                            @method('PATCH')

                            <input type="hidden"
                                   name="status"
                                   value="accepted">

                            <button type="submit"
                                    onclick="return confirm('আপনি কি এই প্রস্তাবটি গ্রহণ করতে চান?')"
                                    class="px-4 py-2 rounded-lg
                                           bg-emerald-600 text-white
                                           text-sm font-semibold
                                           hover:bg-emerald-700">

                                গ্রহণ করুন

                            </button>

                        </form>


                        <form action="{{ route('dashboard.investor.received-investment-proposals.status', $proposal) }}"
                              method="POST"
                              class="flex flex-wrap gap-2">

                            @csrf
                            @method('PATCH')

                            <input type="hidden"
                                   name="status"
                                   value="rejected">

                            <button type="submit"
                                    onclick="return confirm('আপনি কি এই প্রস্তাবটি প্রত্যাখ্যান করতে চান?')"
                                    class="px-4 py-2 rounded-lg
                                           border border-red-200
                                           text-red-600 text-sm
                                           font-semibold hover:bg-red-50">

                                প্রত্যাখ্যান করুন

                            </button>

                        </form>

                    @endif

                </div>

            </div>

        @empty

            <div class="text-center py-16 px-5">

                <div class="text-5xl mb-4">
                    📥
                </div>

                <h3 class="font-bold text-gray-700">
                    এখনো কোনো আবেদন পাওয়া যায়নি
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    আপনার বিনিয়োগ অফারে কেউ আবেদন করলে
                    এখানে দেখতে পাবেন।
                </p>

                <a href="{{ route('dashboard.investor.investment-offers.index') }}"
                   class="inline-block mt-5 px-5 py-2.5
                          rounded-xl bg-emerald-600
                          text-white text-sm font-semibold">

                    আমার বিনিয়োগ অফার দেখুন

                </a>

            </div>

        @endforelse

    </div>


    {{-- Pagination --}}
    @if($proposals->hasPages())

        <div>
            {{ $proposals->links() }}
        </div>

    @endif

</div>

@endsection
