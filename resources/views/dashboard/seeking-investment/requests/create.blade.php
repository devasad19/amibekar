
@extends('layouts.dashboard')

@section('title', 'বিনিয়োগের আবেদন প্রকাশ | Amibekar.com')

@section('content')

<section class="max-w-4xl mx-auto px-4 py-10 md:py-14">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
            বিনিয়োগের আবেদন প্রকাশ
        </h1>

        <p class="text-gray-600 mt-3 leading-7">
            আপনার ব্যবসা বা ব্যবসার পরিকল্পনা সম্পর্কে তথ্য দিন।
            বিনিয়োগকারীরা আপনার আবেদন দেখে প্রস্তাব পাঠাতে পারবেন।
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-8">

        <form method="POST"
              action="{{ route('dashboard.seeking-investment.requests.store') }}"
              class="space-y-8">

            @csrf

            {{-- 1. Investment Amount --}}
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">
                    ১. কত টাকা বিনিয়োগ প্রয়োজন?
                    <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       inputmode="decimal"
                       name="amount_required"
                       value="{{ old('amount_required') }}"
                       placeholder="যেমন: ৫,০০,০০০ টাকা"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">

                @error('amount_required')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- 2. Business Stage --}}
            @php
                $stages = [
                    'idea' => [
                        'title' => 'নতুন ব্যবসার পরিকল্পনা',
                        'description' => 'এখনো ব্যবসা শুরু হয়নি, পরিকল্পনা পর্যায়ে রয়েছে।',
                    ],
                    'startup' => [
                        'title' => 'ব্যবসা শুরু হয়েছে',
                        'description' => 'ব্যবসা শুরু করেছি, প্রাথমিক পর্যায়ে রয়েছে।',
                    ],
                    'running' => [
                        'title' => 'চলমান ব্যবসা',
                        'description' => 'বর্তমানে ব্যবসা পরিচালনা করছি।',
                    ],
                    'expansion' => [
                        'title' => 'ব্যবসা সম্প্রসারণ',
                        'description' => 'বিদ্যমান ব্যবসার পরিধি বাড়াতে চাই।',
                    ],
                ];
            @endphp

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-3">
                    ২. ব্যবসার বর্তমান পর্যায়
                    <span class="text-red-500">*</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    @foreach($stages as $value => $stage)
                        <label class="relative cursor-pointer">

                            <input type="radio"
                                   name="business_stage"
                                   value="{{ $value }}"
                                   @checked(old('business_stage') === $value)
                                   class="peer sr-only">

                            <div class="h-full rounded-xl border border-gray-200 p-4 transition
                                        hover:border-emerald-400 hover:bg-emerald-50/40
                                        peer-checked:border-emerald-600
                                        peer-checked:bg-emerald-50
                                        peer-focus-visible:ring-2
                                        peer-focus-visible:ring-emerald-500">

                                <div class="flex items-start gap-3">

                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-gray-300
                                                 peer-checked:border-emerald-600">
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-600 opacity-0 peer-checked:opacity-100"></span>
                                    </span>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $stage['title'] }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1 leading-5">
                                            {{ $stage['description'] }}
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </label>
                    @endforeach

                </div>

                @error('business_stage')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- 3. Investment Model --}}
            @php
                $models = [
                    'partnership' => [
                        'title' => 'অংশীদারিত্ব',
                        'description' => 'বিনিয়োগকারী ও উদ্যোক্তা যৌথভাবে ব্যবসায় অংশীদার হবেন।',
                    ],
                    'profit_share' => [
                        'title' => 'লাভের অংশীদারিত্ব',
                        'description' => 'চুক্তি অনুযায়ী বিনিয়োগকারী লাভের নির্দিষ্ট অংশ পাবেন।',
                    ],
                    'equity' => [
                        'title' => 'মালিকানার অংশ বিনিময়ে বিনিয়োগ',
                        'description' => 'ব্যবসার মালিকানার নির্দিষ্ট অংশ বিনিয়োগকারীকে দেওয়া হবে।',
                    ],
                    'other' => [
                        'title' => 'অন্যান্য',
                        'description' => 'উপরের ধরনগুলোর বাইরে অন্য কোনো বিনিয়োগ ব্যবস্থা।',
                    ],
                ];
            @endphp

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-3">
                    ৩. কী ধরনের বিনিয়োগ প্রত্যাশা করছেন?
                    <span class="text-red-500">*</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    @foreach($models as $value => $model)
                        <label class="relative cursor-pointer">

                            <input type="radio"
                                   name="investment_model"
                                   value="{{ $value }}"
                                   @checked(old('investment_model') === $value)
                                   class="peer sr-only">

                            <div class="h-full rounded-xl border border-gray-200 p-4 transition
                                        hover:border-emerald-400 hover:bg-emerald-50/40
                                        peer-checked:border-emerald-600
                                        peer-checked:bg-emerald-50
                                        peer-focus-visible:ring-2
                                        peer-focus-visible:ring-emerald-500">

                                <div class="flex items-start gap-3">

                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-gray-300">
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-600 opacity-0 peer-checked:opacity-100"></span>
                                    </span>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $model['title'] }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1 leading-5">
                                            {{ $model['description'] }}
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </label>
                    @endforeach

                </div>

                @error('investment_model')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- 4. Fund Usage --}}
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">
                    ৪. বিনিয়োগের অর্থ কোথায় এবং কী পরিমাণ ব্যবহার করবেন?
                    <span class="text-red-500">*</span>
                </label>

                <textarea name="fund_usage"
                          rows="5"
                          placeholder="যেমন:&#10;পণ্য ক্রয় — ২,০০,০০০ টাকা&#10;যন্ত্রপাতি — ১,০০,০০০ টাকা&#10;মার্কেটিং — ৫০,০০০ টাকা"
                          class="w-full border border-gray-300 rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">{{ old('fund_usage') }}</textarea>

                @error('fund_usage')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- 5. Business Idea Type --}}
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-3">
                    ৫. ব্যবসার ধারণা নতুন, নাকি বিদ্যমান?
                    <span class="text-red-500">*</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <label class="relative cursor-pointer">
                        <input type="radio"
                               name="business_idea_type"
                               value="new"
                               @checked(old('business_idea_type') === 'new')
                               class="peer sr-only">

                        <div class="rounded-xl border border-gray-200 p-4 transition
                                    hover:border-emerald-400 hover:bg-emerald-50/40
                                    peer-checked:border-emerald-600
                                    peer-checked:bg-emerald-50
                                    peer-focus-visible:ring-2
                                    peer-focus-visible:ring-emerald-500">

                            <div class="flex items-center gap-3">
                                <span class="h-5 w-5 shrink-0 rounded-full border border-gray-300 flex items-center justify-center">
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-600 opacity-0 peer-checked:opacity-100"></span>
                                </span>

                                <div>
                                    <p class="text-sm font-semibold text-gray-800">
                                        নতুন ব্যবসার ধারণা
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        নতুন একটি ব্যবসা শুরু করতে চাই।
                                    </p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label class="relative cursor-pointer">
                        <input type="radio"
                               name="business_idea_type"
                               value="existing"
                               @checked(old('business_idea_type') === 'existing')
                               class="peer sr-only">

                        <div class="rounded-xl border border-gray-200 p-4 transition
                                    hover:border-emerald-400 hover:bg-emerald-50/40
                                    peer-checked:border-emerald-600
                                    peer-checked:bg-emerald-50
                                    peer-focus-visible:ring-2
                                    peer-focus-visible:ring-emerald-500">

                            <div class="flex items-center gap-3">
                                <span class="h-5 w-5 shrink-0 rounded-full border border-gray-300 flex items-center justify-center">
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-600 opacity-0 peer-checked:opacity-100"></span>
                                </span>

                                <div>
                                    <p class="text-sm font-semibold text-gray-800">
                                        বিদ্যমান ব্যবসা
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        ইতিমধ্যে ব্যবসা পরিচালনা করছি।
                                    </p>
                                </div>
                            </div>
                        </div>
                    </label>

                </div>

                @error('business_idea_type')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- 6. Business Details --}}
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">
                    ৬. ব্যবসার বিস্তারিত বিবরণ
                    <span class="text-red-500">*</span>
                </label>

                <textarea name="business_description"
                          rows="7"
                          placeholder="আপনার ব্যবসার ধারণা, পণ্য বা সেবা, সম্ভাবনা, বর্তমান অবস্থা ও পরিকল্পনা বিস্তারিত লিখুন..."
                          class="w-full border border-gray-300 rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">{{ old('business_description') }}</textarea>

                @error('business_description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Submit --}}
            <div class="pt-5 border-t border-gray-100">

                <button type="submit"
                        class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-8 py-3.5 rounded-xl transition">
                    আবেদন প্রকাশ করুন
                </button>

            </div>

        </form>

    </div>

</section>

@endsection
