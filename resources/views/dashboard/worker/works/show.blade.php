
@extends('layouts.dashboard')

@section('title', $work->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-red-50 text-red-700 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    <div class="bg-white border rounded-xl p-5 space-y-4">
        <div>
            <h1 class="text-xl font-bold text-gray-800">{{ $work->title }}</h1>
            <p class="text-xs text-gray-500 mt-2">
                পোস্ট করেছেন: {{ $work->poster->name ?? 'ব্যবহারকারী' }}
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 text-sm">
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-xs text-gray-500">কাজের এলাকা</div>
                <div class="font-semibold mt-1">{{ $work->location->name ?? 'উল্লেখ নেই' }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-xs text-gray-500">কর্মী প্রয়োজন</div>
                <div class="font-semibold mt-1">{{ $work->workers_needed }} জন</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-xs text-gray-500">পারিশ্রমিক</div>
                <div class="font-semibold mt-1">
                    {{ $work->payment_amount ? '৳'.number_format($work->payment_amount, 2) : 'আলোচনা সাপেক্ষে' }}
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-xs text-gray-500">কাজের তারিখ</div>
                <div class="font-semibold mt-1">{{ $work->work_date?->format('d-m-Y') ?? 'নির্ধারিত নয়' }}</div>
            </div>
        </div>

        <div>
            <h2 class="font-semibold text-gray-800 mb-2">কাজের বিবরণ</h2>
            <div class="text-sm text-gray-600 whitespace-pre-line">{{ $work->description }}</div>
        </div>

        @if($work->contact_phone)
            <div class="text-sm">যোগাযোগ: {{ $work->contact_phone }}</div>
        @endif
    </div>

    @if($isOwner)
        <a href="{{ route('dashboard.worker.applicants.index', $work) }}"
           class="block text-center p-3 bg-blue-50 text-blue-700 rounded-lg font-semibold text-sm">
            এই পোস্টের আবেদনকারীদের দেখুন
        </a>
    @elseif(!$hasApplied)
        <form method="POST"
              action="{{ route('dashboard.worker.applications.store', $work) }}"
              class="bg-white border rounded-xl p-4 space-y-3">
            @csrf

            <h2 class="font-semibold text-gray-800">এই কাজে আবেদন করুন</h2>

            <textarea name="message" rows="4"
                      placeholder="আপনার অভিজ্ঞতা বা আবেদন সম্পর্কে কিছু লিখুন (ঐচ্ছিক)"
                      class="w-full border rounded-lg p-3 text-sm">{{ old('message') }}</textarea>

            @error('message')
                <p class="text-xs text-red-600">{{ $message }}</p>
            @enderror

            <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg py-3 text-sm font-semibold">
                আবেদন জমা দিন
            </button>
        </form>
    @else
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-lg text-sm">
            আপনি ইতোমধ্যে এই কাজে আবেদন করেছেন।
        </div>
    @endif

</div>
@endsection
