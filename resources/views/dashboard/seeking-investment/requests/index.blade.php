
@extends('layouts.dashboard')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>
            <h2 class="text-xl font-bold text-gray-800">
                বিনিয়োগের আবেদন প্রকাশ
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                আপনার প্রকাশিত বিনিয়োগ আবেদনগুলো পরিচালনা করুন।
            </p>
        </div>

        <a href="{{ route('dashboard.seeking-investment.requests.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">

            <i class="fa-solid fa-plus"></i>
            নতুন আবেদন প্রকাশ

        </a>

    </div>


    {{-- Summary --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">

        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <p class="text-xs text-gray-500">মোট আবেদন</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-1">
                {{ $requests->total() }}
            </h3>
        </div>

        <div class="bg-white border border-gray-100 rounded-xl p-4">
            <p class="text-xs text-gray-500">প্রকাশিত</p>
            <h3 class="text-2xl font-bold text-emerald-600 mt-1">
                {{ $requests->getCollection()->where('status', 'published')->count() }}
            </h3>
        </div>

        <div class="bg-white border border-gray-100 rounded-xl p-4 col-span-2 sm:col-span-1">
            <p class="text-xs text-gray-500">এই পৃষ্ঠায় প্রদর্শিত</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-1">
                {{ $requests->count() }}
            </h3>
        </div>

    </div>


    {{-- Table --}}
    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">
                প্রকাশিত আবেদনসমূহ
            </h3>
        </div>

        @if($requests->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">আবেদনের বিবরণ</th>
                            <th class="px-5 py-3 font-semibold whitespace-nowrap">প্রয়োজনীয় অর্থ</th>
                            <th class="px-5 py-3 font-semibold whitespace-nowrap">প্রস্তাব</th>
                            <th class="px-5 py-3 font-semibold whitespace-nowrap">তারিখ</th>
                            <th class="px-5 py-3 font-semibold">অবস্থা</th>
                            <th class="px-5 py-3 text-right font-semibold">Manage</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($requests as $investmentRequest)

                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-5 py-4 min-w-[220px]">

                                    <p class="font-semibold text-gray-800">
                                        {{ $investmentRequest->title }}
                                    </p>

                                    @if($investmentRequest->business_name)
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $investmentRequest->business_name }}
                                        </p>
                                    @endif

                                </td>

                                <td class="px-5 py-4 whitespace-nowrap font-semibold text-gray-700">
                                    ৳{{ number_format((float) $investmentRequest->amount_required, 2) }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-8 px-2 py-1 rounded-lg bg-blue-50 text-blue-700 font-semibold">
                                        {{ $investmentRequest->received_proposals_count ?? 0 }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-gray-500">
                                    {{ $investmentRequest->published_at?->format('d-m-Y') ?? '—' }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">

                                    @if($investmentRequest->status === 'published')
                                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                            প্রকাশিত
                                        </span>
                                    @elseif($investmentRequest->status === 'paused')
                                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                            স্থগিত
                                        </span>
                                    @elseif($investmentRequest->status === 'closed')
                                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                            বন্ধ
                                        </span>
                                    @else
                                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                            {{ $investmentRequest->status }}
                                        </span>
                                    @endif

                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">

                                    <a href="{{ route('dashboard.seeking-investment.my-applications.show', $investmentRequest) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-emerald-200 text-emerald-700 hover:bg-emerald-50 font-semibold text-xs">

                                        <i class="fa-regular fa-eye"></i>
                                        বিস্তারিত

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="p-10 text-center">

                <i class="fa-regular fa-folder-open text-4xl text-gray-300"></i>

                <h3 class="font-semibold text-gray-700 mt-3">
                    এখনো কোনো বিনিয়োগ আবেদন প্রকাশ করেননি।
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    নতুন আবেদন প্রকাশ করে বিনিয়োগকারীদের কাছে পৌঁছান।
                </p>

                <a href="{{ route('dashboard.seeking-investment.requests.create') }}"
                   class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700">

                    <i class="fa-solid fa-plus"></i>
                    আবেদন প্রকাশ করুন

                </a>

            </div>

        @endif

        <div class="px-5 py-4 border-t border-gray-100">
            {{ $requests->links() }}
        </div>

    </div>

</div>

@endsection
