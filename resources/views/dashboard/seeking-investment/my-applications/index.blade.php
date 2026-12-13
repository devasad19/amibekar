
@extends('layouts.dashboard')

@section('content')

<div class="space-y-6">

    <div>
        <h2 class="text-xl font-bold text-gray-800">
            আমার আবেদন
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            বিভিন্ন বিনিয়োগকারীর প্রকাশিত Offer-এ আপনার পাঠানো আবেদনসমূহ।
        </p>
    </div>


    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">

        @forelse($applications as $application)

            <div class="p-5 border-b border-gray-100 last:border-0">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div class="min-w-0">

                        <h3 class="font-bold text-gray-800">
                            {{ $application->investmentOffer->title ?? 'বিনিয়োগকারীর Offer' }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            বিনিয়োগকারী:
                            {{ $application->receiver->name ?? 'নির্ধারিত নয়' }}
                        </p>

                        <div class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-gray-600 mt-3">

                            <span>
                                প্রস্তাবিত অর্থ:
                                <strong>
                                    ৳{{ number_format((float) $application->proposed_amount, 2) }}
                                </strong>
                            </span>

                            <span>
                                আবেদনের তারিখ:
                                {{ $application->created_at?->format('d-m-Y') }}
                            </span>

                        </div>

                        @if($application->message)
                            <p class="text-sm text-gray-500 mt-3 line-clamp-2">
                                {{ $application->message }}
                            </p>
                        @endif

                    </div>


                    <div class="shrink-0">

                        @php
                            $statusStyles = [
                                'pending' => 'bg-amber-50 text-amber-700',
                                'reviewed' => 'bg-blue-50 text-blue-700',
                                'shortlisted' => 'bg-indigo-50 text-indigo-700',
                                'accepted' => 'bg-emerald-50 text-emerald-700',
                                'rejected' => 'bg-red-50 text-red-700',
                                'withdrawn' => 'bg-gray-100 text-gray-600',
                            ];

                            $statusLabels = [
                                'pending' => 'অপেক্ষমাণ',
                                'reviewed' => 'পর্যালোচিত',
                                'shortlisted' => 'সংক্ষিপ্ত তালিকায়',
                                'accepted' => 'গৃহীত',
                                'rejected' => 'প্রত্যাখ্যাত',
                                'withdrawn' => 'প্রত্যাহার করা হয়েছে',
                            ];
                        @endphp

                        <span class="inline-flex px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusStyles[$application->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $statusLabels[$application->status] ?? $application->status }}
                        </span>

                    </div>

                </div>

            </div>

        @empty

            <div class="p-10 text-center">

                <i class="fa-regular fa-paper-plane text-4xl text-gray-300"></i>

                <h3 class="font-semibold text-gray-700 mt-3">
                    আপনি এখনো কোনো বিনিয়োগকারীর কাছে আবেদন করেননি।
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    বিনিয়োগকারীদের Offer দেখে উপযুক্ত Offer-এ আবেদন করুন।
                </p>

                <a href="{{ route('investments.offers.index') }}"
                   class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700">

                    <i class="fa-solid fa-magnifying-glass"></i>
                    বিনিয়োগকারীদের Offer দেখুন

                </a>

            </div>

        @endforelse

        <div class="px-5 py-4 border-t border-gray-100">
            {{ $applications->links() }}
        </div>

    </div>

</div>

@endsection
