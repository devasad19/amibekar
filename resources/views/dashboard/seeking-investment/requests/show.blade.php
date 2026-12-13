
@extends('layouts.dashboard')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">
                বিনিয়োগ আবেদনের বিস্তারিত
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার প্রকাশিত বিনিয়োগ আবেদনের তথ্য ও প্রাপ্ত প্রস্তাব।
            </p>
        </div>

        <a href="{{ route('dashboard.seeking-investment.requests.index') }}"
           class="text-sm text-emerald-600 hover:underline">
            ফিরে যান
        </a>
    </div>

    <div class="bg-white border rounded-xl p-5 space-y-4">

        <div class="flex flex-wrap justify-between gap-3">
            <h2 class="text-lg font-bold">
                {{ $investmentRequest->title ?? 'বিনিয়োগ আবেদন' }}
            </h2>

            <span class="px-3 py-1 rounded-full text-xs bg-emerald-50 text-emerald-700">
                {{ $investmentRequest->status }}
            </span>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 text-sm">

            <div>
                <p class="text-gray-500">প্রয়োজনীয় বিনিয়োগ</p>
                <p class="font-semibold">
                    ৳{{ number_format($investmentRequest->amount_required ?? 0) }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">ক্যাটাগরি</p>
                <p class="font-semibold">
                    {{ $investmentRequest->category->name ?? 'নির্ধারিত নয়' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">প্রকাশের তারিখ</p>
                <p class="font-semibold">
                    {{ $investmentRequest->created_at?->format('d M Y') }}
                </p>
            </div>

        </div>

        <div class="border-t pt-4">
            <h3 class="font-semibold mb-2">বিনিয়োগের বিবরণ</h3>
            <p class="text-sm text-gray-600 whitespace-pre-line">
                {{ $investmentRequest->description ?? 'কোনো বিবরণ দেওয়া হয়নি।' }}
            </p>
        </div>

    </div>


    <div class="bg-white border rounded-xl p-5">

        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-gray-800">
                প্রাপ্ত বিনিয়োগ প্রস্তাব
            </h2>

            <span class="text-sm text-gray-500">
                {{ $proposals->total() }} টি
            </span>
        </div>

        @forelse($proposals as $proposal)

            <div class="border rounded-lg p-4 mb-3">

                <div class="flex justify-between flex-wrap gap-2">
                    <div>
                        <p class="font-semibold">
                            {{ $proposal->sender->name ?? 'Investor' }}
                        </p>

                        <p class="text-sm text-gray-500">
                            প্রস্তাবিত অর্থ:
                            ৳{{ number_format($proposal->proposed_amount ?? 0) }}
                        </p>
                    </div>

                    <span class="text-xs px-3 py-1 rounded-full bg-gray-100">
                        {{ $proposal->status }}
                    </span>
                </div>

                <p class="text-sm text-gray-600 mt-3 whitespace-pre-line">
                    {{ $proposal->message }}
                </p>

                <a href="{{ route('dashboard.seeking-investment.proposals.show', $proposal) }}"
                   class="inline-block mt-3 text-sm text-emerald-600 hover:underline">
                    বিস্তারিত দেখুন
                </a>

            </div>

        @empty

            <p class="text-sm text-gray-500 text-center py-6">
                এখনো কোনো বিনিয়োগ প্রস্তাব পাওয়া যায়নি।
            </p>

        @endforelse

        <div class="mt-4">
            {{ $proposals->links() }}
        </div>

    </div>

</div>
@endsection
