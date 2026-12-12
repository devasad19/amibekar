
@extends('layouts.portal')

@section('title', 'বিনিয়োগকারীর প্রস্তাব')

@section('content')

<section class="bg-emerald-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-sm font-semibold">
                বিনিয়োগের সুযোগ
            </span>

            <h1 class="mt-4 text-3xl md:text-4xl font-bold text-gray-900">
                বিনিয়োগকারীর প্রস্তাব
            </h1>

            <p class="mt-4 text-gray-600 leading-7">
                বিনিয়োগকারীদের প্রকাশিত প্রস্তাবগুলো দেখুন।
                বিনিয়োগের পরিমাণ, খাত, ধরন ও শর্ত সম্পর্কে বিস্তারিত জানুন।
            </p>
        </div>

    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($offers->count())

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($offers as $offer)

                    <article class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition">

                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                {{ $offer->category?->name ?? 'সাধারণ বিনিয়োগ' }}
                            </span>

                            <span class="text-xs text-gray-500">
                                {{ $offer->created_at->format('d M, Y') }}
                            </span>
                        </div>

                        <h2 class="mt-5 text-xl font-bold text-gray-900">
                            {{ $offer->title }}
                        </h2>

                        <div class="mt-4">
                            <p class="text-sm text-gray-500">বিনিয়োগের পরিমাণ</p>

                            <p class="mt-1 text-lg font-bold text-emerald-700">
                                @if($offer->investment_min)
                                    ৳{{ number_format($offer->investment_min) }}
                                    –
                                @endif
                                ৳{{ number_format($offer->investment_max) }}
                            </p>
                        </div>

                        @if($offer->investment_type)
                            <div class="mt-3">
                                <p class="text-sm text-gray-500">বিনিয়োগের ধরন</p>
                                <p class="mt-1 text-gray-800">
                                    {{ $offer->investment_type }}
                                </p>
                            </div>
                        @endif

                        @if($offer->location)
                            <p class="mt-3 text-sm text-gray-600">
                                <span class="font-medium">অবস্থান:</span>
                                {{ $offer->location }}
                            </p>
                        @endif

                        <p class="mt-4 text-sm text-gray-600 leading-6">
                            {{ \Illuminate\Support\Str::limit(strip_tags($offer->description), 120) }}
                        </p>

                        <a href="{{ route('investments.offers.show', $offer->slug) }}"
                           class="mt-6 inline-flex w-full justify-center items-center px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                            বিস্তারিত দেখুন
                        </a>

                    </article>

                @endforeach

            </div>

            <div class="mt-10">
                {{ $offers->links() }}
            </div>

        @else

            <div class="text-center py-16 border border-dashed border-gray-300 rounded-2xl">
                <h3 class="text-xl font-semibold text-gray-800">
                    বর্তমানে কোনো বিনিয়োগ প্রস্তাব প্রকাশিত হয়নি।
                </h3>
                <p class="mt-2 text-gray-500">
                    নতুন প্রস্তাব প্রকাশিত হলে এখানে দেখা যাবে।
                </p>
            </div>

        @endif

    </div>
</section>

{{-- উদ্যোক্তার জন্য আলাদা আবেদন ফর্মের লিংক --}}
<section class="pb-16">
    <div class="max-w-5xl mx-auto px-4">
        <div class="rounded-2xl bg-gray-900 p-7 md:p-10 text-center">

            <h2 class="text-2xl md:text-3xl font-bold text-white">
                আপনার ব্যবসার জন্য বিনিয়োগ প্রয়োজন?
            </h2>

            <p class="mt-3 text-gray-300">
                আপনার ব্যবসা বা ব্যবসার পরিকল্পনা সম্পর্কে তথ্য দিয়ে
                বিনিয়োগের আবেদন প্রকাশ করুন।
            </p>

            <a href="{{ route('investments.requests.create') }}"
               class="mt-6 inline-flex items-center justify-center px-7 py-3.5 rounded-xl bg-emerald-500 text-white font-semibold hover:bg-emerald-600 transition">
                বিনিয়োগের আবেদন প্রকাশ করুন
            </a>

        </div>
    </div>
</section>

@endsection
