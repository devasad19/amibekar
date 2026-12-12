@extends('layouts.portal')

@section('content')

<div class="min-h-screen bg-slate-50 py-8 md:py-12">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="text-center mb-8">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-100 text-emerald-700 text-sm font-semibold">
                <i class="fas fa-handshake"></i>
                বিনিয়োগের আবেদন
            </span>

            <h1 class="mt-4 text-2xl md:text-3xl font-bold text-slate-900">
                বিনিয়োগের জন্য আবেদন করুন
            </h1>

            <p class="mt-3 text-slate-600 max-w-2xl mx-auto leading-relaxed">
                আপনার ব্যবসা ও বিনিয়োগ পরিকল্পনার বিস্তারিত তথ্য দিন।
                বিনিয়োগকারী আপনার আবেদন পর্যালোচনা করে পরবর্তী সিদ্ধান্ত জানাতে পারবেন।
            </p>
        </div>


        {{-- Selected Investment Offer --}}
        <div class="bg-white border border-emerald-200 rounded-2xl p-5 md:p-6 mb-6 shadow-sm">

            <div class="flex items-start gap-3">

                <div class="w-11 h-11 shrink-0 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-chart-line text-lg"></i>
                </div>

                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">
                        যে বিনিয়োগ প্রস্তাবে আবেদন করছেন
                    </p>

                    <h2 class="text-lg md:text-xl font-bold text-slate-900 mt-1">
                        {{ $offer->title }}
                    </h2>

                    @if($offer->application_deadline)
                        <p class="text-sm text-slate-500 mt-2">
                            <i class="far fa-calendar-alt mr-1"></i>
                            আবেদনের শেষ তারিখ:
                            {{ \Illuminate\Support\Carbon::parse($offer->application_deadline)->format('d M Y') }}
                        </p>
                    @endif
                </div>

            </div>

        </div>


        {{-- Application Form --}}
        <form
            action="{{ route('investments.offers.proposals.store', $offer->slug) }}"
            method="POST"
            class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden"
        >
            @csrf

            <div class="p-5 md:p-8 space-y-8">

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-200 p-4">
                        <p class="font-semibold text-red-700 mb-2">
                            অনুগ্রহ করে নিচের তথ্যগুলো সংশোধন করুন:
                        </p>

                        <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- 01. Investment Amount --}}
                <section>
                    <label for="amount_required" class="block text-sm font-semibold text-slate-800 mb-2">
                        ১. কত টাকা বিনিয়োগ প্রয়োজন?
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <input
                            type="text"
                            id="amount_required"
                            name="amount_required"
                            inputmode="decimal"
                            value="{{ old('amount_required') }}"
                            placeholder="যেমন: ৫০০০০০"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 pr-16 text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
                        >

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 font-medium">
                            টাকা
                        </span>
                    </div>

                    @error('amount_required')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </section>


                {{-- 02. Business Stage --}}
                <section>
                    <label class="block text-sm font-semibold text-slate-800 mb-3">
                        ২. আপনার ব্যবসার বর্তমান পর্যায় কোনটি?
                        <span class="text-red-500">*</span>
                    </label>

                    @php
                        $businessStages = [
                            'idea' => 'নতুন ব্যবসার পরিকল্পনা',
                            'startup' => 'নতুন শুরু হয়েছে',
                            'running' => 'চলমান ব্যবসা',
                            'expansion' => 'ব্যবসা সম্প্রসারণ',
                        ];
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($businessStages as $value => $label)
                            <label class="cursor-pointer">
                                <input
                                    type="radio"
                                    name="business_stage"
                                    value="{{ $value }}"
                                    class="peer sr-only"
                                    {{ old('business_stage') === $value ? 'checked' : '' }}
                                    required
                                >

                                <div class="h-full rounded-xl border border-slate-200 p-4 transition
                                    peer-checked:border-emerald-500
                                    peer-checked:bg-emerald-50
                                    peer-checked:ring-1
                                    peer-checked:ring-emerald-500
                                    hover:border-emerald-300">

                                    <div class="flex items-center gap-3">
                                        <span class="peer-checked:[&_.radio-dot]:opacity-100 radio-circle w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center peer-checked:border-emerald-600">
                                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 opacity-0 radio-dot"></span>
                                        </span>

                                        <span class="text-sm font-medium text-slate-700">
                                            {{ $label }}
                                        </span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @error('business_stage')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </section>


                {{-- 03. Investment Model --}}
                <section>
                    <label class="block text-sm font-semibold text-slate-800 mb-3">
                        ৩. আপনি কোন ধরনের বিনিয়োগ চান?
                        <span class="text-red-500">*</span>
                    </label>

                    @php
                        $investmentModels = [
                            'partnership' => 'অংশীদারিত্ব',
                            'profit_share' => 'লাভের অংশ ভাগাভাগি',
                            'equity' => 'মালিকানার অংশ প্রদান',
                            'other' => 'অন্যান্য',
                        ];
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($investmentModels as $value => $label)
                            <label class="cursor-pointer">
                                <input
                                    type="radio"
                                    name="investment_model"
                                    value="{{ $value }}"
                                    class="peer sr-only"
                                    {{ old('investment_model') === $value ? 'checked' : '' }}
                                    required
                                >

                                <div class="h-full rounded-xl border border-slate-200 p-4 transition
                                    peer-checked:border-emerald-500
                                    peer-checked:bg-emerald-50
                                    peer-checked:ring-1
                                    peer-checked:ring-emerald-500
                                    hover:border-emerald-300">

                                    <div class="flex items-center gap-3">
                                        <span class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 opacity-0"></span>
                                        </span>

                                        <span class="text-sm font-medium text-slate-700">
                                            {{ $label }}
                                        </span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @error('investment_model')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </section>


                {{-- 04. Fund Usage --}}
                <section>
                    <label for="fund_usage" class="block text-sm font-semibold text-slate-800 mb-2">
                        ৪. বিনিয়োগের অর্থ কোথায় এবং কীভাবে ব্যবহার করবেন?
                        <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="fund_usage"
                        name="fund_usage"
                        rows="5"
                        maxlength="5000"
                        required
                        placeholder="যেমন: পণ্য ক্রয় বাবদ ২ লাখ টাকা, দোকান/অফিস ব্যবস্থাপনায় ১ লাখ টাকা, মার্কেটিং বাবদ ৫০ হাজার টাকা..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none resize-y"
                    >{{ old('fund_usage') }}</textarea>

                    <p class="text-xs text-slate-500 mt-2">
                        সম্ভব হলে খরচের খাত অনুযায়ী টাকার পরিমাণ উল্লেখ করুন।
                    </p>

                    @error('fund_usage')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </section>


                {{-- 05. Business Idea Type --}}
                <section>
                    <label class="block text-sm font-semibold text-slate-800 mb-3">
                        ৫. আপনার ব্যবসাটি কোন ধরনের?
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="business_idea_type"
                                value="new"
                                class="peer sr-only"
                                {{ old('business_idea_type') === 'new' ? 'checked' : '' }}
                                required
                            >

                            <div class="rounded-xl border border-slate-200 p-4 transition
                                peer-checked:border-emerald-500
                                peer-checked:bg-emerald-50
                                peer-checked:ring-1
                                peer-checked:ring-emerald-500
                                hover:border-emerald-300">

                                <div class="flex items-center gap-3">
                                    <span class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 opacity-0"></span>
                                    </span>

                                    <span class="text-sm font-medium text-slate-700">
                                        নতুন ব্যবসার ধারণা
                                    </span>
                                </div>
                            </div>
                        </label>


                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="business_idea_type"
                                value="existing"
                                class="peer sr-only"
                                {{ old('business_idea_type') === 'existing' ? 'checked' : '' }}
                                required
                            >

                            <div class="rounded-xl border border-slate-200 p-4 transition
                                peer-checked:border-emerald-500
                                peer-checked:bg-emerald-50
                                peer-checked:ring-1
                                peer-checked:ring-emerald-500
                                hover:border-emerald-300">

                                <div class="flex items-center gap-3">
                                    <span class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 opacity-0"></span>
                                    </span>

                                    <span class="text-sm font-medium text-slate-700">
                                        বিদ্যমান ব্যবসা
                                    </span>
                                </div>
                            </div>
                        </label>

                    </div>

                    @error('business_idea_type')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </section>


                {{-- 06. Business Description --}}
                <section>
                    <label for="business_description" class="block text-sm font-semibold text-slate-800 mb-2">
                        ৬. আপনার ব্যবসা সম্পর্কে বিস্তারিত লিখুন
                        <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="business_description"
                        name="business_description"
                        rows="7"
                        maxlength="15000"
                        required
                        placeholder="আপনার ব্যবসার ধারণা, পণ্য বা সেবা, সম্ভাব্য ক্রেতা, বাজার, বর্তমান অবস্থা, আয়-ব্যয়ের পরিকল্পনা এবং ভবিষ্যৎ সম্ভাবনা সম্পর্কে বিস্তারিত লিখুন..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none resize-y"
                    >{{ old('business_description') }}</textarea>

                    @error('business_description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </section>


                {{-- Notice --}}
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-amber-600 mt-1"></i>

                        <p class="text-sm text-amber-800 leading-relaxed">
                            আবেদন পাঠানোর আগে সব তথ্য যাচাই করে নিন।
                            আপনার দেওয়া তথ্য সংশ্লিষ্ট বিনিয়োগকারী দেখতে পারবেন।
                            আবেদন পাঠানো মানেই বিনিয়োগ নিশ্চিত হওয়া নয়।
                        </p>
                    </div>
                </div>

            </div>


            {{-- Form Footer --}}
            <div class="bg-slate-50 border-t border-slate-200 px-5 py-5 md:px-8 flex flex-col-reverse sm:flex-row gap-3 sm:justify-between">

                <a
                    href="{{ route('investments.offers.show', $offer->slug) }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-white transition"
                >
                    <i class="fas fa-arrow-left mr-2"></i>
                    ফিরে যান
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-7 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-100 transition"
                >
                    <i class="fas fa-paper-plane mr-2"></i>
                    বিনিয়োগের আবেদন পাঠান
                </button>

            </div>

        </form>

    </div>
</div>

@endsection