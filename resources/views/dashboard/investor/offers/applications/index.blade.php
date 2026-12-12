@extends('layouts.dashboard')

@section('title', 'আবেদনকারীদের তালিকা')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <a href="{{ route('dashboard.investor.offers.index') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-600 mb-3">
                <i class="fa-solid fa-arrow-left"></i>
                বিনিয়োগ প্রস্তাবে ফিরে যান
            </a>

            <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                আবেদনকারীদের তালিকা
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                অফার: {{ $offer->title }}
            </p>
        </div>

        <div class="bg-emerald-50 border border-emerald-100 rounded-xl px-5 py-3">
            <p class="text-xs text-emerald-700">মোট আবেদনকারী</p>
            <p class="text-2xl font-bold text-emerald-800">
                {{ $applications->total() }}
            </p>
        </div>

    </div>


    {{-- Flash Message --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 text-sm">
            <i class="fa-solid fa-circle-check mr-2"></i>
            {{ session('success') }}
        </div>
    @endif


    {{-- Applicants --}}
    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">

        @if($applications->count())

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">উদ্যোক্তা</th>
                            <th class="px-5 py-4 font-semibold">প্রয়োজনীয় বিনিয়োগ</th>
                            <th class="px-5 py-4 font-semibold">আবেদনের তারিখ</th>
                            <th class="px-5 py-4 font-semibold">অবস্থা</th>
                            <th class="px-5 py-4 font-semibold text-right">কার্যক্রম</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($applications as $application)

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

                            <tr class="hover:bg-gray-50/70">

                                <td class="px-5 py-4">

                                    <p class="font-semibold text-gray-800">
                                        {{ $application->sender?->name ?? 'নাম পাওয়া যায়নি' }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $application->sender?->email }}
                                    </p>

                                </td>

                                <td class="px-5 py-4 font-semibold text-gray-800">
                                    ৳{{ number_format((float) $application->proposed_amount) }}
                                </td>

                                <td class="px-5 py-4 text-gray-500">
                                    {{ $application->created_at?->format('d M Y, h:i A') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $status[1] }}">
                                        {{ $status[0] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-right">

                                    <a href="{{ route('dashboard.investor.investment-offers.applications.show', [$offer, $application]) }}"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold transition">

                                        <i class="fa-solid fa-eye"></i>
                                        বিস্তারিত দেখুন

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- Mobile Cards --}}
            <div class="md:hidden divide-y divide-gray-100">

                @foreach($applications as $application)

                    @php
                        $status = $statusLabels[$application->status]
                            ?? ['অজানা', 'bg-gray-100 text-gray-600'];
                    @endphp

                    <div class="p-4 space-y-3">

                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <h3 class="font-bold text-gray-800">
                                    {{ $application->sender?->name ?? 'নাম পাওয়া যায়নি' }}
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $application->sender?->email }}
                                </p>
                            </div>

                            <span class="shrink-0 px-2 py-1 rounded-full text-xs font-semibold {{ $status[1] }}">
                                {{ $status[0] }}
                            </span>

                        </div>

                        <div class="bg-emerald-50 rounded-xl p-3">
                            <p class="text-xs text-emerald-700">
                                প্রয়োজনীয় বিনিয়োগ
                            </p>

                            <p class="font-bold text-emerald-800 mt-1">
                                ৳{{ number_format((float) $application->proposed_amount) }}
                            </p>
                        </div>

                        <p class="text-xs text-gray-400">
                            আবেদনের তারিখ:
                            {{ $application->created_at?->format('d M Y, h:i A') }}
                        </p>

                        <a href="{{ route('dashboard.investor.investment-offers.applications.show', [$offer, $application]) }}"
                           class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">

                            <i class="fa-solid fa-eye"></i>
                            বিস্তারিত দেখুন

                        </a>

                    </div>

                @endforeach

            </div>


            {{-- Pagination --}}
            <div class="p-4 border-t border-gray-100">
                {{ $applications->links() }}
            </div>

        @else

            <div class="py-16 px-5 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-50 text-gray-400 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-users"></i>
                </div>

                <h3 class="font-bold text-gray-800 mt-5">
                    এখনো কোনো উদ্যোক্তা আবেদন করেননি
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    এই বিনিয়োগ অফারে আবেদন জমা হলে এখানে দেখা যাবে।
                </p>

            </div>

        @endif

    </div>

</div>

@endsection