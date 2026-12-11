
@extends('layouts.dashboard')

@section('title', 'বিনিয়োগ প্রত্যাশীর প্রোফাইল')

@section('content')

@php
    $data = $roleProfile?->data ?? [];

    $businessStages = [
        'idea' => 'ব্যবসার পরিকল্পনা পর্যায়ে',
        'startup' => 'নতুন ব্যবসা শুরু করেছি',
        'running' => 'ব্যবসা পরিচালনা করছি',
        'expansion' => 'ব্যবসা সম্প্রসারণ করতে চাই',
    ];

    $investmentModels = [
        'equity' => 'অংশীদারিত্ব / মালিকানার অংশ',
        'profit_share' => 'লাভের অংশীদারিত্ব',
        'partnership' => 'ব্যবসায়িক পার্টনারশিপ',
        'qard_hasan' => 'করজে হাসানা (সুদমুক্ত ঋণ)',
        'other' => 'অন্যান্য',
    ];
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 md:p-7">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>

            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                    বিনিয়োগ প্রত্যাশীর প্রোফাইল
                </h1>

                <p class="text-sm text-gray-500 mt-2 leading-6">
                    আপনার ব্যবসা, বিনিয়োগের প্রয়োজন এবং পরিকল্পনা সম্পর্কে তথ্য দিন।
                    এই প্রোফাইলের মাধ্যমে বিনিয়োগকারীরা আপনার উদ্যোগ সম্পর্কে জানতে পারবেন।
                </p>
            </div>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
            <h3 class="font-semibold text-red-700 mb-2">
                অনুগ্রহ করে নিচের সমস্যাগুলো সমাধান করুন
            </h3>

            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('dashboard.roles.store', ['role' => $role->slug]) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf

        {{-- Business Information --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7 space-y-5">

            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-lg font-bold text-gray-800">
                    ব্যবসা ও উদ্যোগের তথ্য
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    আপনার উদ্যোগ বর্তমানে কোন পর্যায়ে রয়েছে?
                </p>
            </div>

            {{-- Business Stage --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    ব্যবসার বর্তমান অবস্থা <span class="text-red-500">*</span>
                </label>

                <select
                    name="business_stage"
                    required
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
                >
                    <option value="">নির্বাচন করুন</option>

                    @foreach ($businessStages as $value => $label)
                        <option
                            value="{{ $value }}"
                            @selected(old('business_stage', $data['business_stage'] ?? '') == $value)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                @error('business_stage')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Investment Sectors --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    কোন খাতে বিনিয়োগ প্রয়োজন? <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="investment_sectors"
                    rows="3"
                    required
                    placeholder="যেমন: কৃষি, মৎস্য, খাদ্য উৎপাদন, প্রযুক্তি..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
                >{{ old('investment_sectors', $data['investment_sectors'] ?? '') }}</textarea>

                <p class="text-xs text-gray-400 mt-1">
                    একাধিক খাত উল্লেখ করতে পারেন।
                </p>

                @error('investment_sectors')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Investment Model --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    কী ধরনের বিনিয়োগ বা সহযোগিতা চান?
                    <span class="text-red-500">*</span>
                </label>

                <select
                    name="investment_model"
                    required
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
                >
                    <option value="">নির্বাচন করুন</option>

                    @foreach ($investmentModels as $value => $label)
                        <option
                            value="{{ $value }}"
                            @selected(old('investment_model', $data['investment_model'] ?? '') == $value)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                @error('investment_model')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Location --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    ব্যবসার অবস্থান
                </label>

                <input
                    type="text"
                    name="preferred_location"
                    value="{{ old('preferred_location', $data['preferred_location'] ?? '') }}"
                    placeholder="যেমন: চেচুয়া বাজার, ময়মনসিংহ"
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
                >

                @error('preferred_location')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Experience --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7 space-y-5">

            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-lg font-bold text-gray-800">
                    ব্যবসায়িক অভিজ্ঞতা
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    আপনার অভিজ্ঞতা ও উদ্যোগ সম্পর্কে জানান।
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    ব্যবসায়িক অভিজ্ঞতা
                </label>

                <textarea
                    name="business_experience"
                    rows="4"
                    placeholder="আপনার পূর্বের ব্যবসায়িক অভিজ্ঞতা, দক্ষতা ও অর্জন লিখুন..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
                >{{ old('business_experience', $data['business_experience'] ?? '') }}</textarea>

                @error('business_experience')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    বিনিয়োগ কেন প্রয়োজন? <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="funding_purpose"
                    rows="4"
                    required
                    placeholder="যেমন: ব্যবসা শুরু, পণ্য ক্রয়, উৎপাদন বৃদ্ধি, নতুন শাখা চালু..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
                >{{ old('funding_purpose', $data['funding_purpose'] ?? '') }}</textarea>

                @error('funding_purpose')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    আপনার উদ্যোগ সম্পর্কে বিস্তারিত
                    <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="profile_description"
                    rows="5"
                    required
                    placeholder="আপনার ব্যবসার পরিকল্পনা, সম্ভাবনা, লক্ষ্য এবং বিনিয়োগকারীর সঙ্গে কীভাবে কাজ করতে চান তা লিখুন..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
                >{{ old('profile_description', $data['profile_description'] ?? '') }}</textarea>

                @error('profile_description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Profile Photo --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7 space-y-4">

            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    প্রোফাইল ছবি
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    আপনার অথবা ব্যবসার প্রতিনিধির ছবি যুক্ত করতে পারেন।
                </p>
            </div>

            @if (!empty($data['profile_photo']))
                <div class="flex items-center gap-4">
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($data['profile_photo']) }}"
                        alt="প্রোফাইল ছবি"
                        class="w-20 h-20 rounded-xl object-cover border border-gray-200"
                    >

                    <div>
                        <p class="text-sm font-medium text-gray-700">
                            বর্তমান ছবি
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            নতুন ছবি দিলে আগের ছবির পরিবর্তে নতুনটি ব্যবহার হবে।
                        </p>
                    </div>
                </div>
            @endif

            <input
                type="file"
                name="profile_photo"
                accept=".jpg,.jpeg,.png,.webp"
                class="w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100"
            >

            <p class="text-xs text-gray-400">
                JPG, JPEG, PNG অথবা WEBP। সর্বোচ্চ ৩ MB।
            </p>

            @error('profile_photo')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror

        </div>

        {{-- Submit --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-6 flex flex-col sm:flex-row items-center justify-between gap-4">

            <p class="text-xs text-gray-500 leading-5">
                <i class="fa-solid fa-circle-info text-emerald-600 mr-1"></i>
                তথ্যগুলো সঠিকভাবে পূরণ করে প্রোফাইল সংরক্ষণ করুন।
            </p>

            <button
                type="submit"
                class="w-full sm:w-auto px-7 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition"
            >
                <i class="fa-solid fa-check mr-2"></i>
                প্রোফাইল সংরক্ষণ ও সক্রিয় করুন
            </button>

        </div>

    </form>

</div>

@endsection
