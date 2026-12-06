@extends('layouts.portal')

@section('title', $work->title . ' - Amibekar.com')

@section('content')

<section class="max-w-5xl mx-auto px-4 py-10">

    <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-9">

        <a href="{{ route('works.index') }}"
            class="text-sm text-emerald-700">
            ← সকল স্থানীয় কাজ
        </a>

        <h1 class="text-2xl md:text-3xl font-bold mt-6">
            {{ $work->title }}
        </h1>

        <p class="text-gray-500 mt-3">
            প্রকাশ করেছেন: {{ $work->poster->name }}
        </p>

        <div class="grid sm:grid-cols-2 gap-4 mt-8">

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">কাজের স্থান</p>
                <p class="font-semibold mt-1">
                    {{ $work->location?->name ?? 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">কাজের ধরন</p>
                <p class="font-semibold mt-1">
                    {{ $work->work_type ?? 'উল্লেখ নেই' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">পারিশ্রমিক</p>
                <p class="font-semibold mt-1">
                    @if($work->payment_amount)
                        {{ number_format((float) $work->payment_amount, 2) }} টাকা
                    @else
                        আলোচনা সাপেক্ষে
                    @endif
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">কতজন প্রয়োজন</p>
                <p class="font-semibold mt-1">
                    {{ $work->workers_needed }} জন
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">কাজের তারিখ</p>
                <p class="font-semibold mt-1">
                    {{ $work->work_date?->format('d M Y') ?? 'আলোচনা সাপেক্ষে' }}
                </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">আবেদনের শেষ তারিখ</p>
                <p class="font-semibold mt-1">
                    {{ $work->application_deadline?->format('d M Y') ?? 'উল্লেখ নেই' }}
                </p>
            </div>

        </div>

        <div class="mt-9">

            <h2 class="text-xl font-bold mb-4">
                কাজের বিবরণ
            </h2>

            <div class="text-gray-700 leading-8 whitespace-pre-line">
                {{ $work->description }}
            </div>

        </div>

        <div class="mt-10 pt-6 border-t">

            <p class="text-sm text-gray-500 mb-4">
                এই কাজে যুক্ত হতে আপনার অ্যাকাউন্টে লগইন করুন।
            </p>

            <a href="{{ url('/login') }}"
                class="inline-block bg-emerald-600 hover:bg-emerald-700
                text-white font-semibold px-7 py-3 rounded-lg">
                কাজের জন্য আবেদন করুন
            </a>

            @if($work->contact_phone)
                <p class="mt-5 text-sm text-gray-600">
                    যোগাযোগ:
                    <a href="tel:{{ $work->contact_phone }}"
                        class="text-emerald-700 font-semibold">
                        {{ $work->contact_phone }}
                    </a>
                </p>
            @endif

        </div>

    </div>

</section>

@endsection