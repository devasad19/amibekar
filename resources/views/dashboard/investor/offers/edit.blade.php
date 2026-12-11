
@extends('layouts.dashboard')

@section('title', 'বিনিয়োগের প্রস্তাব সম্পাদনা')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                বিনিয়োগের প্রস্তাব সম্পাদনা
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার বিনিয়োগ প্রস্তাবের তথ্য প্রয়োজন অনুযায়ী পরিবর্তন করুন।
            </p>
        </div>

        <a href="{{ route('dashboard.investor.investment-offers.index') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 text-sm font-semibold">
            ← ফিরে যান
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-700 mb-2">
                অনুগ্রহ করে নিচের ভুলগুলো সংশোধন করুন:
            </p>

            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dashboard.investor.investment-offers.update', $investmentOffer->id) }}"
          method="POST"
          class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        @csrf
        @method('PUT')

        <div class="p-5 md:p-7 space-y-6">

            {{-- Basic Information --}}
            <div>
                <h2 class="text-base font-bold text-gray-800 mb-4">
                    প্রস্তাবের সাধারণ তথ্য
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Title --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            প্রস্তাবের শিরোনাম
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ old('title', $investmentOffer->title) }}"
                               required
                               maxlength="200"
                               placeholder="বিনিয়োগ প্রস্তাবের শিরোনাম"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            বিনিয়োগের খাত
                        </label>

                        <select name="category_id"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm bg-white focus:ring-2 focus:ring-emerald-500">

                            <option value="">খাত নির্বাচন করুন</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $investmentOffer->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Investment Type --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            বিনিয়োগের ধরন
                            <span class="text-red-500">*</span>
                        </label>

                        <select name="investment_type"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm bg-white focus:ring-2 focus:ring-emerald-500">

                            <option value="">ধরন নির্বাচন করুন</option>

                            <option value="equity"
                                {{ old('investment_type', $investmentOffer->investment_type) == 'equity' ? 'selected' : '' }}>
                                অংশীদারিত্ব / মালিকানার অংশ
                            </option>

                            <option value="profit_share"
                                {{ old('investment_type', $investmentOffer->investment_type) == 'profit_share' ? 'selected' : '' }}>
                                মুনাফা ভাগাভাগি
                            </option>

                            <option value="partnership"
                                {{ old('investment_type', $investmentOffer->investment_type) == 'partnership' ? 'selected' : '' }}>
                                ব্যবসায়িক অংশীদারিত্ব
                            </option>

                            <option value="qard_hasan"
                                {{ old('investment_type', $investmentOffer->investment_type) == 'qard_hasan' ? 'selected' : '' }}>
                                করজে হাসানা (সুদমুক্ত ঋণ)
                            </option>

                        </select>

                        @error('investment_type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Minimum Amount --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            সর্বনিম্ন বিনিয়োগের পরিমাণ (টাকা)
                        </label>

                        <input type="text"
                               inputmode="decimal"
                               name="investment_min"
                               value="{{ old('investment_min', $investmentOffer->investment_min) }}"
                               placeholder="যেমন: 100000"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500">

                        @error('investment_min')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Maximum Amount --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            সর্বোচ্চ বিনিয়োগের পরিমাণ (টাকা)
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               inputmode="decimal"
                               name="investment_max"
                               value="{{ old('investment_max', $investmentOffer->investment_max) }}"
                               required
                               placeholder="যেমন: 500000"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500">

                        @error('investment_max')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Location --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            বিনিয়োগের সম্ভাব্য অবস্থান
                        </label>

                        <input type="text"
                               name="location"
                               value="{{ old('location', $investmentOffer->location) }}"
                               maxlength="255"
                               placeholder="যেমন: ময়মনসিংহ, ঢাকা অথবা সারা বাংলাদেশ"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500">

                        @error('location')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Investment Terms --}}
            <div>
                <h2 class="text-base font-bold text-gray-800 mb-4">
                    বিনিয়োগের শর্তাবলি
                </h2>

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            বিনিয়োগের শর্ত
                        </label>

                        <textarea name="investment_terms"
                                  rows="4"
                                  placeholder="বিনিয়োগের শর্ত, অংশীদারিত্ব, মুনাফা বণ্টন বা অন্যান্য বিষয় উল্লেখ করুন..."
                                  class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500">{{ old('investment_terms', $investmentOffer->investment_terms) }}</textarea>

                        @error('investment_terms')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            বিস্তারিত বিবরণ
                            <span class="text-red-500">*</span>
                        </label>

                        <textarea name="description"
                                  rows="7"
                                  required
                                  placeholder="আপনার বিনিয়োগ প্রস্তাব সম্পর্কে বিস্তারিত লিখুন..."
                                  class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500">{{ old('description', $investmentOffer->description) }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Publication Information --}}
            <div>
                <h2 class="text-base font-bold text-gray-800 mb-4">
                    প্রকাশের তথ্য
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            আবেদনের শেষ তারিখ
                        </label>

                        <input type="date"
                               name="application_deadline"
                               value="{{ old('application_deadline', $investmentOffer->application_deadline?->format('Y-m-d')) }}"
                               min="{{ now()->toDateString() }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500">

                        @error('application_deadline')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            প্রকাশের অবস্থা
                        </label>

                        <select name="status"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm bg-white focus:ring-2 focus:ring-emerald-500">

                            <option value="draft"
                                {{ old('status', $investmentOffer->status) == 'draft' ? 'selected' : '' }}>
                                খসড়া
                            </option>

                            <option value="published"
                                {{ old('status', $investmentOffer->status) == 'published' ? 'selected' : '' }}>
                                প্রকাশিত
                            </option>

                            <option value="paused"
                                {{ old('status', $investmentOffer->status) == 'paused' ? 'selected' : '' }}>
                                সাময়িক বন্ধ
                            </option>

                            <option value="closed"
                                {{ old('status', $investmentOffer->status) == 'closed' ? 'selected' : '' }}>
                                বন্ধ
                            </option>

                        </select>

                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

        </div>

        {{-- Footer --}}
        <div class="px-5 md:px-7 py-4 bg-gray-50 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a href="{{ route('dashboard.investor.investment-offers.index') }}"
               class="px-5 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 text-sm font-semibold text-center hover:bg-gray-100">
                বাতিল করুন
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                পরিবর্তন সংরক্ষণ করুন
            </button>

        </div>

    </form>
</div>
@endsection
