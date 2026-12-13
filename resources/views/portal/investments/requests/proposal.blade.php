
@extends('layouts.portal')

@section('title', 'বিনিয়োগ প্রস্তাব পাঠান | Amibekar.com')

@section('content')

<section class="max-w-3xl mx-auto px-4 py-10">

    <div class="mb-6">
        <a href="{{ route('investments.requests.show', $investmentRequest->slug) }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-600">
            <i class="fa-solid fa-arrow-left"></i>
            আবেদনের বিস্তারিত
        </a>
    </div>

    <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-8">

        <div class="mb-7">
            <span class="inline-flex text-xs font-semibold bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full">
                বিনিয়োগ প্রস্তাব
            </span>

            <h1 class="text-2xl font-bold text-gray-900 mt-4">
                বিনিয়োগ করতে আগ্রহী?
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                আপনার বিনিয়োগের পরিমাণ, অংশীদারিত্ব ও শর্তাবলি উল্লেখ করে প্রস্তাব পাঠান।
            </p>
        </div>

        <div class="bg-gray-50 rounded-xl p-4 mb-7">
            <p class="text-xs text-gray-500">যে ব্যবসায় বিনিয়োগের প্রস্তাব পাঠাচ্ছেন</p>

            <h2 class="font-bold text-gray-800 mt-1">
                {{ $investmentRequest->title }}
            </h2>

            <p class="text-sm text-gray-600 mt-2">
                উদ্যোক্তার প্রয়োজন:
                <strong>
                    ৳{{ number_format((float) $investmentRequest->amount_required) }}
                </strong>
            </p>
        </div>

        <form method="POST"
              action="{{ route('investments.requests.proposals.store', $investmentRequest->slug) }}"
              class="space-y-6">

            @csrf

            {{-- Investment Amount --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    আপনি কত টাকা বিনিয়োগ করবেন?
                    <span class="text-red-500">*</span>
                </label>

                <div class="relative">
                    <input type="text"
                           inputmode="decimal"
                           name="proposed_amount"
                           value="{{ old('proposed_amount') }}"
                           required
                           placeholder="যেমন: ৫০০০০"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">

                    <span class="absolute right-4 top-3 text-gray-400 text-sm">টাকা</span>
                </div>

                @error('proposed_amount')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Equity and Profit Share --}}
            <div class="grid sm:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        মালিকানার অংশ (%)
                    </label>

                    <input type="text"
                           inputmode="decimal"
                           name="equity_percentage"
                           value="{{ old('equity_percentage') }}"
                           placeholder="যেমন: ২০"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">

                    <p class="text-xs text-gray-400 mt-1">
                        মালিকানার ভিত্তিতে বিনিয়োগ করতে চাইলে উল্লেখ করুন।
                    </p>

                    @error('equity_percentage')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        লাভের অংশ (%)
                    </label>

                    <input type="text"
                           inputmode="decimal"
                           name="profit_share_percentage"
                           value="{{ old('profit_share_percentage') }}"
                           placeholder="যেমন: ৩০"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">

                    <p class="text-xs text-gray-400 mt-1">
                        লাভের অংশীদারিত্বের প্রস্তাব থাকলে উল্লেখ করুন।
                    </p>

                    @error('profit_share_percentage')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>


            {{-- Proposal Message --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    আপনার বিনিয়োগের প্রস্তাব ও শর্তাবলি
                    <span class="text-red-500">*</span>
                </label>

                <textarea name="message"
                          rows="6"
                          required
                          placeholder="আপনার বিনিয়োগের পদ্ধতি, ব্যবসায় আপনার ভূমিকা, অভিজ্ঞতা, শর্তাবলি ও অন্যান্য প্রাসঙ্গিক তথ্য লিখুন..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">{{ old('message') }}</textarea>

                @error('message')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                <p class="text-sm text-blue-800">
                    আপনার প্রস্তাবটি উদ্যোক্তার কাছে পাঠানো হবে। উদ্যোক্তা প্রস্তাবটি পর্যালোচনা করে গ্রহণ বা প্রত্যাখ্যান করতে পারবেন।
                </p>
            </div>


            <div class="flex flex-col sm:flex-row gap-3">

                <button type="submit"
                        class="flex-1 inline-flex justify-center items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl transition">
                    <i class="fa-regular fa-paper-plane"></i>
                    বিনিয়োগের প্রস্তাব পাঠান
                </button>

                <a href="{{ route('investments.requests.show', $investmentRequest->slug) }}"
                   class="inline-flex justify-center items-center px-6 py-3 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold">
                    বাতিল
                </a>

            </div>

        </form>

    </div>

</section>

@endsection
