@extends('layouts.portal')

@section('title', $investmentRequest->title . ' | Amibekar.com')

@section('content')

<section class="max-w-5xl mx-auto px-4 py-10">

    @if(session('success'))
        <div class="mb-5 p-4 bg-emerald-50 text-emerald-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 p-4 bg-red-50 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border rounded-2xl p-5 md:p-8">

        <span class="text-sm bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full">
            {{ $investmentRequest->category?->name ?? 'বিনিয়োগ প্রয়োজন' }}
        </span>

        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-5">
            {{ $investmentRequest->title }}
        </h1>

        @if($investmentRequest->business_name)
            <p class="text-gray-500 mt-2">
                {{ $investmentRequest->business_name }}
            </p>
        @endif

        <div class="grid sm:grid-cols-2 gap-4 mt-7">

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">প্রয়োজনীয় বিনিয়োগ</p>
                <p class="font-bold text-xl mt-1">
                    {{ number_format((float) $investmentRequest->amount_required) }} টাকা
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">ব্যবসার পর্যায়</p>
                <p class="font-semibold mt-1">
                    {{ $investmentRequest->business_stage ?: 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">বিনিয়োগের ধরন</p>
                <p class="font-semibold mt-1">
                    {{ $investmentRequest->investment_model ?: 'আলোচনা সাপেক্ষে' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">অবস্থান</p>
                <p class="font-semibold mt-1">
                    {{ $investmentRequest->location ?: 'উল্লেখ নেই' }}
                </p>
            </div>

            @if($investmentRequest->offered_equity_percentage)
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-sm text-gray-500">প্রস্তাবিত মালিকানা</p>
                    <p class="font-semibold mt-1">
                        {{ $investmentRequest->offered_equity_percentage }}%
                    </p>
                </div>
            @endif

            @if($investmentRequest->offered_profit_share)
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-sm text-gray-500">প্রস্তাবিত লাভের অংশ</p>
                    <p class="font-semibold mt-1">
                        {{ $investmentRequest->offered_profit_share }}%
                    </p>
                </div>
            @endif

        </div>

        <div class="mt-8">
            <h2 class="font-bold text-lg mb-3">ব্যবসার বিবরণ</h2>
            <div class="text-gray-700 leading-8 whitespace-pre-line">
                {{ $investmentRequest->business_description }}
            </div>
        </div>

        @if($investmentRequest->fund_usage)
            <div class="mt-7">
                <h2 class="font-bold text-lg mb-3">বিনিয়োগের অর্থ ব্যবহারের পরিকল্পনা</h2>
                <div class="text-gray-700 leading-8 whitespace-pre-line">
                    {{ $investmentRequest->fund_usage }}
                </div>
            </div>
        @endif

        <div class="mt-7 text-sm text-gray-500">
            প্রকাশ করেছেন: {{ $investmentRequest->user?->name ?? 'উদ্যোক্তা' }}
        </div>

    </div>


    {{-- বিনিয়োগকারীর প্রস্তাব পাঠানোর ফর্ম --}}

    <div class="bg-white border rounded-2xl p-5 md:p-8 mt-7">

        <h2 class="text-xl font-bold text-gray-900">
            আপনি কি এই ব্যবসায় বিনিয়োগ করতে আগ্রহী?
        </h2>

        <p class="text-sm text-gray-500 mt-2">
            আপনার বিনিয়োগের পরিমাণ ও শর্তসহ প্রস্তাব পাঠান।
        </p>

        @auth

            @if(auth()->id() !== $investmentRequest->user_id)

                <form method="POST"
                      action="{{ route('investments.requests.proposals.store', $investmentRequest->slug) }}"
                      class="mt-6 space-y-5">

                    @csrf

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            আপনি কত টাকা বিনিয়োগ করবেন?
                        </label>

                        <input type="text"
                               inputmode="decimal"
                               name="proposed_amount"
                               value="{{ old('proposed_amount') }}"
                               required
                               placeholder="যেমন: ৫০০০০"
                               class="w-full border rounded-lg px-4 py-3">

                        @error('proposed_amount')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                মালিকানার অংশ (%) (ঐচ্ছিক)
                            </label>

                            <input type="text"
                                   inputmode="decimal"
                                   name="equity_percentage"
                                   value="{{ old('equity_percentage') }}"
                                   placeholder="যেমন: ২০"
                                   class="w-full border rounded-lg px-4 py-3">

                            @error('equity_percentage')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                লাভের অংশ (%) (ঐচ্ছিক)
                            </label>

                            <input type="text"
                                   inputmode="decimal"
                                   name="profit_share_percentage"
                                   value="{{ old('profit_share_percentage') }}"
                                   placeholder="যেমন: ৩০"
                                   class="w-full border rounded-lg px-4 py-3">

                            @error('profit_share_percentage')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            আপনার প্রস্তাব ও শর্তাবলি
                        </label>

                        <textarea name="message" rows="5" required
                                  placeholder="বিনিয়োগের পদ্ধতি, শর্ত, অভিজ্ঞতা ও অন্যান্য তথ্য লিখুন..."
                                  class="w-full border rounded-lg px-4 py-3">{{ old('message') }}</textarea>

                        @error('message')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-7 py-3 rounded-lg">
                        বিনিয়োগের প্রস্তাব পাঠান
                    </button>

                </form>

            @else

                <p class="mt-5 text-amber-700 bg-amber-50 p-4 rounded-lg">
                    এটি আপনার নিজের প্রকাশিত বিনিয়োগের আবেদন।
                </p>

            @endif

        @else

            <div class="mt-5 bg-gray-50 rounded-xl p-5">
                <p class="text-gray-600 mb-4">
                    বিনিয়োগের প্রস্তাব পাঠাতে প্রথমে লগইন করুন।
                </p>

                <a href="{{ route('login') }}"
                   class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold">
                    লগইন করুন
                </a>
            </div>

        @endauth

    </div>

</section>

@endsection