
@extends('layouts.dashboard')

@section('title', 'আমার বিনিয়োগের প্রস্তাব')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                বিনিয়োগের প্রস্তাব
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার প্রকাশিত এবং সংরক্ষিত বিনিয়োগ অফারগুলো পরিচালনা করুন।
            </p>
        </div>

        <a href="{{ route('dashboard.investor.investment-offers.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition">
            <i class="fa-solid fa-plus"></i>
            নতুন বিনিয়োগ প্রস্তাব
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 text-sm">
            <i class="fa-solid fa-circle-check mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Offers --}}
    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">
                আমার প্রকাশিত প্রস্তাবসমূহ
            </h2>
        </div>

        @if($offers->count())

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">প্রস্তাবের নাম</th>
                            <th class="px-5 py-4 font-semibold">বিনিয়োগের পরিমাণ</th>
                            <th class="px-5 py-4 font-semibold">খাত</th>
                            <th class="px-5 py-4 font-semibold">অবস্থা</th>
                            <th class="px-5 py-4 font-semibold">আবেদন</th>
                            <th class="px-5 py-4 font-semibold">প্রকাশের তারিখ</th>
                            <th class="px-5 py-4 font-semibold text-right">কার্যক্রম</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($offers as $offer)

                            <tr class="hover:bg-gray-50/70">

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-800">
                                        {{ $offer->title }}
                                    </div>

                                    <div class="text-xs text-gray-400 mt-1">
                                        {{ $offer->location ?: 'অবস্থান উল্লেখ নেই' }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    @if($offer->investment_min)
                                        ৳{{ number_format((float) $offer->investment_min) }}
                                        –
                                    @endif

                                    ৳{{ number_format((float) $offer->investment_max) }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $offer->category?->name ?? 'অন্যান্য' }}
                                </td>

                                <td class="px-5 py-4">
                                    @php
                                        $statusLabels = [
                                            'draft' => ['খসড়া', 'bg-gray-100 text-gray-600'],
                                            'published' => ['প্রকাশিত', 'bg-emerald-100 text-emerald-700'],
                                            'paused' => ['স্থগিত', 'bg-amber-100 text-amber-700'],
                                            'closed' => ['বন্ধ', 'bg-red-100 text-red-700'],
                                        ];

                                        $status = $statusLabels[$offer->status] ?? ['অজানা', 'bg-gray-100 text-gray-600'];
                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $status[1] }}">
                                        {{ $status[0] }}
                                    </span>
                                </td>
<td class="px-5 py-4">

    <a href="{{ route('dashboard.investor.investment-offers.applications.index', $offer) }}"
       class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition
       {{ $offer->applications_count > 0
            ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
            : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">

        <i class="fa-solid fa-users"></i>

        {{ $offer->applications_count }} জন আবেদনকারী

        <i class="fa-solid fa-arrow-right text-[10px]"></i>

    </a>

</td>
                                <td class="px-5 py-4 text-gray-500">
                                    {{ $offer->published_at?->format('d M Y') ?? 'প্রকাশিত নয়' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end items-center gap-2">

                                        <a href="{{ route('dashboard.investor.investment-offers.edit', $offer) }}"
                                           class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center"
                                           title="সম্পাদনা">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="{{ route('dashboard.investor.investment-offers.destroy', $offer) }}"
                                              method="POST"
                                              onsubmit="return confirm('আপনি কি এই প্রস্তাবটি মুছে ফেলতে চান?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="w-9 h-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center"
                                                    title="মুছে ফেলুন">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden divide-y divide-gray-100">

                @foreach($offers as $offer)

                    <div class="p-4 space-y-3">

                        <div class="flex justify-between items-start gap-3">

                            <div>
                                <h3 class="font-bold text-gray-800">
                                    {{ $offer->title }}
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $offer->category?->name ?? 'অন্যান্য' }}
                                </p>
                            </div>

                            @php
                                $mobileStatus = $statusLabels[$offer->status] ?? ['অজানা', 'bg-gray-100 text-gray-600'];
                            @endphp

                            <span class="shrink-0 px-2 py-1 rounded-full text-xs font-semibold {{ $mobileStatus[1] }}">
                                {{ $mobileStatus[0] }}
                            </span>

                        </div>

                        <div class="text-sm text-gray-700">
                            <span class="text-gray-400">বিনিয়োগ:</span>

                            @if($offer->investment_min)
                                ৳{{ number_format((float) $offer->investment_min) }} –
                            @endif

                            ৳{{ number_format((float) $offer->investment_max) }}
                        </div>

                        <div class="text-xs text-gray-400">
                            {{ $offer->location ?: 'অবস্থান উল্লেখ নেই' }}
                        </div>
<a href="{{ route('dashboard.investor.investment-offers.applications.index', $offer) }}"
   class="flex items-center justify-between gap-3 p-3 rounded-xl border border-emerald-100 bg-emerald-50 hover:bg-emerald-100 transition">

    <div class="flex items-center gap-2 text-emerald-800 text-sm font-semibold">
        <i class="fa-solid fa-users"></i>
        {{ $offer->applications_count }} জন উদ্যোক্তার আবেদন
    </div>

    <i class="fa-solid fa-chevron-right text-xs text-emerald-700"></i>

</a>
                        <div class="flex gap-2 pt-2">

                            <a href="{{ route('dashboard.investor.investment-offers.edit', $offer) }}"
                               class="flex-1 text-center py-2 rounded-lg bg-blue-50 text-blue-700 text-sm font-semibold">
                                <i class="fa-solid fa-pen mr-1"></i>
                                সম্পাদনা
                            </a>

                            <form action="{{ route('dashboard.investor.investment-offers.destroy', $offer) }}"
                                  method="POST"
                                  class="flex-1"
                                  onsubmit="return confirm('আপনি কি এই প্রস্তাবটি মুছে ফেলতে চান?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full py-2 rounded-lg bg-red-50 text-red-700 text-sm font-semibold">
                                    <i class="fa-solid fa-trash mr-1"></i>
                                    মুছুন
                                </button>
                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="p-4 border-t border-gray-100">
                {{ $offers->links() }}
            </div>

        @else

            <div class="py-16 px-5 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>

                <h3 class="font-bold text-gray-800 mt-5">
                    এখনো কোনো বিনিয়োগ প্রস্তাব প্রকাশ করেননি
                </h3>

                <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                    আপনার বিনিয়োগের পরিমাণ, পছন্দের খাত ও শর্ত উল্লেখ করে প্রথম বিনিয়োগ প্রস্তাবটি প্রকাশ করুন।
                </p>

                <a href="{{ route('dashboard.investor.investment-offers.create') }}"
                   class="inline-flex items-center gap-2 mt-5 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                    <i class="fa-solid fa-plus"></i>
                    বিনিয়োগ প্রস্তাব প্রকাশ করুন
                </a>

            </div>

        @endif

    </div>

</div>

@endsection
