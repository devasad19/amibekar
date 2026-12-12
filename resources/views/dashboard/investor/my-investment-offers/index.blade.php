
@extends('layouts.dashboard')

@section('title', 'আমার বিনিয়োগ অফার')

@section('page-heading', 'আমার বিনিয়োগ অফার')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-3">

        <div>
            <h2 class="text-xl font-bold text-gray-800">
                আমার বিনিয়োগ অফার
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                বিনিয়োগ প্রত্যাশীদের কাছে পাঠানো আপনার প্রস্তাবসমূহ।
            </p>
        </div>

        <a href="{{ route('dashboard.investor.investment-offers.index') }}"
           class="inline-flex items-center justify-center gap-2
                  px-4 py-2.5 rounded-xl bg-emerald-600
                  text-white text-sm font-semibold
                  hover:bg-emerald-700">

            <span>📢</span>
            <span>বিনিয়োগের প্রস্তাব প্রকাশ</span>

        </a>

    </div>


    {{-- Flash Message --}}
    @if(session('success'))

        <div class="p-4 rounded-xl bg-emerald-50
                    border border-emerald-200
                    text-emerald-700 text-sm">

            {{ session('success') }}

        </div>

    @endif


    {{-- Proposals --}}
    <div class="bg-white border border-gray-200
                rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-gray-100">

            <h3 class="font-bold text-gray-800">
                পাঠানো বিনিয়োগ প্রস্তাব

                <span class="text-sm font-normal text-gray-400">
                    ({{ $proposals->total() }})
                </span>
            </h3>

        </div>


        @forelse($proposals as $proposal)

            @php

                $request = $proposal->investmentRequest;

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
                        last:border-0 hover:bg-gray-50/50">

                <div class="flex flex-col lg:flex-row
                            lg:items-start lg:justify-between gap-4">

                    {{-- Information --}}
                    <div class="flex-1 min-w-0">

                        <h4 class="font-bold text-gray-800">

                            {{ $request?->title ?? 'বিনিয়োগের আবেদন আর পাওয়া যাচ্ছে না' }}

                        </h4>

                        <p class="text-sm text-gray-500 mt-1">

                            ব্যবসা:
                            {{ $request?->business_name ?? 'উল্লেখ নেই' }}

                        </p>

                        <div class="flex flex-wrap gap-x-5 gap-y-2
                                    mt-3 text-sm text-gray-500">

                            <span>
                                👤
                                {{ $proposal->receiver?->name ?? 'ব্যবহারকারী নেই' }}
                            </span>

                            <span>
                                📍
                                {{ $request?->location ?? 'অবস্থান উল্লেখ নেই' }}
                            </span>

                            <span>
                                📅
                                {{ $proposal->created_at?->format('d M Y') }}
                            </span>

                        </div>

                        @if($proposal->message)

                            <p class="text-sm text-gray-600 mt-3
                                      bg-gray-50 rounded-lg p-3">

                                {{ \Illuminate\Support\Str::limit($proposal->message, 180) }}

                            </p>

                        @endif

                    </div>


                    {{-- Amount and Status --}}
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

                        <span class="inline-flex mt-3 px-3 py-1
                                     rounded-full text-xs font-semibold
                                     {{ $statusColors[$proposal->status] ?? 'bg-gray-100 text-gray-600' }}">

                            {{ $statusLabels[$proposal->status] ?? $proposal->status }}

                        </span>

                    </div>

                </div>


                {{-- Actions --}}
                <div class="flex flex-wrap gap-3 mt-4">

                    <a href="{{ route('dashboard.investor.my-investment-offers.show', $proposal) }}"
                       class="text-sm font-semibold text-emerald-700
                              hover:text-emerald-800">

                        বিস্তারিত দেখুন →

                    </a>


                    @if(in_array($proposal->status, ['pending', 'reviewed', 'shortlisted']))

                        <form action="{{ route('dashboard.investor.my-investment-offers.withdraw', $proposal) }}"
                              method="POST"
                              onsubmit="return confirm('আপনি কি এই বিনিয়োগ অফারটি প্রত্যাহার করতে চান?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-sm font-semibold
                                           text-red-600 hover:text-red-700">

                                অফার প্রত্যাহার

                            </button>

                        </form>

                    @endif

                </div>

            </div>

        @empty

            <div class="text-center py-16 px-5">

                <div class="text-5xl mb-4">
                    📤
                </div>

                <h3 class="font-bold text-gray-700">
                    এখনো কোনো বিনিয়োগ অফার পাঠাননি
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    বিনিয়োগ প্রত্যাশীদের আবেদন দেখে তাদের কাছে
                    বিনিয়োগের প্রস্তাব পাঠাতে পারবেন।
                </p>

                <a href="{{ route('dashboard.investor.investment-offers.index') }}"
                   class="inline-block mt-5 px-5 py-2.5
                          rounded-xl bg-emerald-600
                          text-white text-sm font-semibold">

                    বিনিয়োগের প্রস্তাব প্রকাশ করুন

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
