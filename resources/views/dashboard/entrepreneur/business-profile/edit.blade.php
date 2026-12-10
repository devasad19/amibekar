
@extends('layouts.dashboard')

@section('title', 'ব্যবসার প্রোফাইল')

@section('content')

@php
    $businessTypes = [
        'sole_proprietorship' => 'একক মালিকানাধীন ব্যবসা',
        'partnership' => 'অংশীদারি ব্যবসা',
        'company' => 'কোম্পানি',
        'online_business' => 'অনলাইন ব্যবসা',
        'manufacturer' => 'উৎপাদনকারী প্রতিষ্ঠান',
        'service_provider' => 'সেবাদানকারী প্রতিষ্ঠান',
        'other' => 'অন্যান্য',
    ];

    $businessStatuses = [
        'operating' => 'ব্যবসা চালু রয়েছে',
        'starting' => 'ব্যবসা শুরু করার প্রস্তুতি চলছে',
        'temporarily_closed' => 'সাময়িকভাবে বন্ধ',
    ];
@endphp


<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            ব্যবসার প্রোফাইল
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            আপনার ব্যবসার পরিচিতি ও প্রয়োজনীয় তথ্য সংরক্ষণ করুন।
        </p>
    </div>


    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif


    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">

            <p class="font-semibold mb-2">
                কিছু তথ্য সঠিকভাবে পূরণ করা হয়নি।
            </p>

            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    <form
        action="{{ route('dashboard.entrepreneur.business-profile.update') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >

        @csrf
        @method('PUT')


        {{-- Basic Information --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6">

            <h2 class="font-bold text-lg text-gray-800 mb-5">
                ব্যবসার সাধারণ তথ্য
            </h2>


            <div class="grid md:grid-cols-2 gap-5">

                {{-- Business Name --}}
                <div class="md:col-span-2">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ব্যবসার নাম <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="business_name"
                        value="{{ old('business_name', $data['business_name'] ?? '') }}"
                        required
                        maxlength="150"
                        placeholder="যেমন: রহমান ট্রেডার্স"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                </div>


                {{-- Business Type --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ব্যবসার ধরন <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="business_type"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                        <option value="">নির্বাচন করুন</option>

                        @foreach($businessTypes as $key => $label)

                            <option
                                value="{{ $key }}"
                                @selected(old('business_type', $data['business_type'] ?? '') === $key)
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Business Category --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ব্যবসার ক্যাটাগরি
                    </label>

                    <input
                        type="text"
                        name="business_category"
                        value="{{ old('business_category', $data['business_category'] ?? '') }}"
                        placeholder="যেমন: পোশাক, কৃষি, প্রযুক্তি"
                        maxlength="120"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                </div>


                {{-- Established Year --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ব্যবসা শুরুর বছর
                    </label>

                    <input
                        type="number"
                        name="established_year"
                        value="{{ old('established_year', $data['established_year'] ?? '') }}"
                        min="1800"
                        max="{{ date('Y') }}"
                        placeholder="যেমন: 2022"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                </div>


                {{-- Business Status --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ব্যবসার বর্তমান অবস্থা <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="business_status"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                        @foreach($businessStatuses as $key => $label)

                            <option
                                value="{{ $key }}"
                                @selected(old('business_status', $data['business_status'] ?? 'operating') === $key)
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Description --}}
                <div class="md:col-span-2">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ব্যবসার বিবরণ
                    </label>

                    <textarea
                        name="description"
                        rows="5"
                        maxlength="5000"
                        placeholder="আপনার ব্যবসা, পণ্য, সেবা ও কার্যক্রম সম্পর্কে লিখুন..."
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >{{ old('description', $data['description'] ?? '') }}</textarea>

                </div>

            </div>

        </div>


        {{-- Owner & Contact Information --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6">

            <h2 class="font-bold text-lg text-gray-800 mb-5">
                মালিক ও যোগাযোগের তথ্য
            </h2>


            <div class="grid md:grid-cols-2 gap-5">

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        মালিকের নাম
                    </label>

                    <input
                        type="text"
                        name="owner_name"
                        value="{{ old('owner_name', $data['owner_name'] ?? auth()->user()->name) }}"
                        maxlength="120"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                </div>


                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        মোবাইল নম্বর
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', $data['phone'] ?? '') }}"
                        maxlength="20"
                        placeholder="01XXXXXXXXX"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                </div>


                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ইমেইল
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $data['email'] ?? '') }}"
                        maxlength="150"
                        placeholder="business@example.com"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                </div>


                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ওয়েবসাইট
                    </label>

                    <input
                        type="url"
                        name="website"
                        value="{{ old('website', $data['website'] ?? '') }}"
                        placeholder="https://example.com"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                </div>


                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Facebook পেজ
                    </label>

                    <input
                        type="url"
                        name="facebook_url"
                        value="{{ old('facebook_url', $data['facebook_url'] ?? '') }}"
                        placeholder="https://facebook.com/yourpage"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                </div>


                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        জেলা / অবস্থান
                    </label>

                    <select
                        name="location_id"
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >

                        <option value="">অবস্থান নির্বাচন করুন</option>

                        @foreach($locations as $location)

                            <option
                                value="{{ $location->id }}"
                                @selected((string) old('location_id', $data['location_id'] ?? '') === (string) $location->id)
                            >
                                {{ $location->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                <div class="md:col-span-2">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        ব্যবসার পূর্ণ ঠিকানা
                    </label>

                    <textarea
                        name="address"
                        rows="3"
                        maxlength="255"
                        placeholder="বাড়ি/প্রতিষ্ঠান, রাস্তা, বাজার, উপজেলা..."
                        class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                    >{{ old('address', $data['address'] ?? '') }}</textarea>

                </div>

            </div>

        </div>


        {{-- Business Images --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6">

            <h2 class="font-bold text-lg text-gray-800 mb-5">
                ব্যবসার ছবি
            </h2>


            <div class="grid md:grid-cols-2 gap-6">


                {{-- Logo --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        ব্যবসার লোগো
                    </label>

                    @if(!empty($data['logo']))

                        <div class="mb-3">

                            <img
                                src="{{ asset('storage/' . $data['logo']) }}"
                                alt="Business Logo"
                                class="w-24 h-24 rounded-xl border object-contain bg-gray-50 p-2"
                            >

                            <label class="flex items-center gap-2 mt-3 text-sm text-red-600">

                                <input
                                    type="checkbox"
                                    name="remove_logo"
                                    value="1"
                                    class="rounded border-gray-300 text-red-600"
                                >

                                পুরোনো লোগো সরিয়ে দিন

                            </label>

                        </div>

                    @endif


                    <input
                        type="file"
                        name="logo"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full text-sm border border-gray-300 rounded-xl p-2"
                    >

                    <p class="text-xs text-gray-500 mt-2">
                        JPG, PNG অথবা WebP। সর্বোচ্চ ২ MB।
                    </p>

                </div>


                {{-- Cover Image --}}
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        কভার ছবি
                    </label>

                    @if(!empty($data['cover_image']))

                        <div class="mb-3">

                            <img
                                src="{{ asset('storage/' . $data['cover_image']) }}"
                                alt="Business Cover"
                                class="w-full h-28 rounded-xl border object-cover"
                            >

                            <label class="flex items-center gap-2 mt-3 text-sm text-red-600">

                                <input
                                    type="checkbox"
                                    name="remove_cover_image"
                                    value="1"
                                    class="rounded border-gray-300 text-red-600"
                                >

                                পুরোনো কভার ছবি সরিয়ে দিন

                            </label>

                        </div>

                    @endif


                    <input
                        type="file"
                        name="cover_image"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full text-sm border border-gray-300 rounded-xl p-2"
                    >

                    <p class="text-xs text-gray-500 mt-2">
                        JPG, PNG অথবা WebP। সর্বোচ্চ ৪ MB।
                    </p>

                </div>

            </div>

        </div>


        {{-- Submit --}}
        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <button
                type="submit"
                class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold"
            >
                ব্যবসার প্রোফাইল সংরক্ষণ করুন
            </button>

        </div>


    </form>

</div>

@endsection
