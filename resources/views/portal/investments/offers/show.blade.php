
@extends('layouts.portal')

@section('title', $offer->title . ' | Amibekar.com')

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

        <span class="text-sm bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full">
            {{ $offer->category?->name ?? 'বিনিয়োগ' }}
        </span>

        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-5">
            {{ $offer->title }}
        </h1>

        <div class="grid sm:grid-cols-2 gap-4 mt-7">

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">সর্বনিম্ন বিনিয়োগ</p>
                <p class="font-bold text-lg mt-1">
                    {{ $offer->investment_min ? number_format((float) $offer->investment_min) . ' টাকা' : 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">সর্বোচ্চ বিনিয়োগ</p>
                <p class="font-bold text-lg mt-1">
                    {{ $offer->investment_max ? number_format((float) $offer->investment_max) . ' টাকা' : 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">বিনিয়োগের ধরন</p>
                <p class="font-semibold mt-1">
                    {{ $offer->investment_type ?: 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm text-gray-500">অবস্থান</p>
                <p class="font-semibold mt-1">
                    {{ $offer->location ?: 'উল্লেখ নেই' }}
                </p>
            </div>

        </div>

        <div class="mt-8">
            <h2 class="font-bold text-lg mb-3">বিনিয়োগের বিস্তারিত</h2>

            <div class="text-gray-700 leading-8 whitespace-pre-line">
                {{ $offer->description }}
            </div>
        </div>

        @if($offer->investment_terms)
            <div class="mt-7">
                <h2 class="font-bold text-lg mb-3">বিনিয়োগের শর্তাবলি</h2>

                <div class="text-gray-700 leading-8 whitespace-pre-line">
                    {{ $offer->investment_terms }}
                </div>
            </div>
        @endif

        <div class="mt-7 text-sm text-gray-500">
            প্রকাশ করেছেন: {{ $offer->user?->name ?? 'বিনিয়োগকারী' }}
        </div>

    </div>

    {{-- উদ্যোক্তার জন্য বিনিয়োগের আবেদন প্রকাশ --}}

{{-- বিনিয়োগের জন্য আবেদন --}}
<div class="mt-8 bg-emerald-50 border border-emerald-100 rounded-2xl p-5 md:p-7">

    <h2 class="text-lg font-bold text-gray-900">
        এই বিনিয়োগ প্রস্তাবে আগ্রহী?
    </h2>

    <p class="text-sm text-gray-600 mt-2 leading-6">
        আপনার ব্যবসার প্রয়োজন ও বিনিয়োগের পরিকল্পনা জানিয়ে বিনিয়োগকারীর কাছে আবেদন পাঠান।
    </p>

    @auth

        @if(auth()->id() !== $offer->user_id)

            <a href="{{ route('investments.offers.apply', $offer->slug) }}"
               class="inline-flex items-center justify-center mt-5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl transition">
                বিনিয়োগের জন্য আবেদন করুন
            </a>

        @else

            <p class="text-sm text-gray-500 mt-4">
                এটি আপনার নিজের প্রকাশিত বিনিয়োগ প্রস্তাব।
            </p>

        @endif

    @else

        <a href="{{ route('login') }}"
           class="inline-flex items-center justify-center mt-5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl transition">
            লগইন করে আবেদন করুন
        </a>

    @endauth

</div>

</section>


{{-- Investment Profile Required Modal --}}
<div
    x-data="{ open: @js(session('show_investment_profile_modal', false)) }"
    x-show="open"
    x-cloak
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
>
    {{-- Backdrop --}}
    <div
        class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"
        @click="open = false"
    ></div>

    {{-- Modal Content --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden"
    >

        {{-- Close Button --}}
        <button
            type="button"
            @click="open = false"
            class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 transition"
            aria-label="Close"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="p-6 sm:p-7">

            {{-- Icon --}}
            <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i class="fa-solid fa-user-check text-2xl"></i>
            </div>

            {{-- Heading --}}
            <h2 class="text-xl font-bold text-gray-900 text-center mb-3">
                বিনিয়োগের আবেদন করতে একটি প্রোফাইল প্রয়োজন
            </h2>

            {{-- Description --}}
            <p class="text-sm leading-7 text-gray-600 text-center">
                আপনি যেহেতু বিনিয়োগ খুঁজছেন, তাই বিনিয়োগের জন্য আবেদন করতে হলে
                আপনার <strong class="text-gray-800">“বিনিয়োগ খুঁজছি”</strong>
                প্রোফাইল তৈরি ও Active করা বাধ্যতামূলক।
            </p>

            <p class="text-sm leading-7 text-gray-600 text-center mt-3">
                এই প্রোফাইলের মাধ্যমে আপনি আপনার ব্যবসা বা উদ্যোগের তথ্য
                পরিচালনা করতে পারবেন, বিনিয়োগকারীদের সঙ্গে যোগাযোগ করতে পারবেন
                এবং আপনার পাঠানো আবেদনগুলোর সর্বশেষ অবস্থা জানতে পারবেন।
            </p>

            {{-- Information --}}
            <div class="mt-5 p-4 rounded-xl bg-emerald-50 border border-emerald-100">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-emerald-600 mt-1"></i>

                    <p class="text-sm text-emerald-800 leading-6">
                        প্রোফাইল তৈরি ও Active করার পর আপনি যেকোনো বিনিয়োগ
                        প্রস্তাবে আবেদন করতে পারবেন।
                    </p>
                </div>
            </div>

            {{-- Action --}}
            <a
                href="{{ route('dashboard.roles.setup', ['role' => 'seeking-investment']) }}"
                class="mt-6 w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition"
            >
                <i class="fa-solid fa-user-plus"></i>
                বিনিয়োগ খুঁজছি প্রোফাইল তৈরি করুন
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>

            {{-- Cancel --}}
            <button
                type="button"
                @click="open = false"
                class="mt-3 w-full px-5 py-3 rounded-xl text-gray-600 hover:bg-gray-100 font-medium text-sm transition"
            >
                পরে করব
            </button>

        </div>
    </div>
</div>




@endsection
