
@extends('layouts.dashboard')

@section('title', 'পেমেন্ট সেটিংস')

@section('content')

@php
    $paymentOptions = [
        'bkash' => [
            'name' => 'bKash',
            'color' => 'bg-pink-50 text-pink-700 border-pink-200',
        ],
        'nagad' => [
            'name' => 'Nagad',
            'color' => 'bg-orange-50 text-orange-700 border-orange-200',
        ],
        'rocket' => [
            'name' => 'Rocket',
            'color' => 'bg-purple-50 text-purple-700 border-purple-200',
        ],
    ];
@endphp

<div class="space-y-5">

    <div>
        <h1 class="text-xl font-bold text-gray-800">
            পেমেন্ট সেটিংস
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            শিক্ষার্থীদের কাছ থেকে কোর্স ফি গ্রহণের জন্য নিজের পেমেন্ট নম্বর যুক্ত করুন।
        </p>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-lg bg-green-50 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 rounded-lg bg-red-50 text-red-700 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('dashboard.trainer.payment-settings.update') }}"
          class="space-y-4">

        @csrf
        @method('PUT')

        @foreach($paymentOptions as $key => $option)

            @php
                $saved = $methods->get($key);
                $accountNumber = old(
                    "methods.$key.account_number",
                    $saved?->account_number
                );
                $accountType = old(
                    "methods.$key.account_type",
                    $saved?->account_type ?? 'personal'
                );
            @endphp

            <div class="bg-white border border-gray-200 rounded-xl p-4 space-y-4">

                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="px-3 py-2 rounded-lg border font-bold {{ $option['color'] }}">
                            {{ $option['name'] }}
                        </div>

                        <div>
                            <h2 class="font-semibold text-gray-800">
                                {{ $option['name'] }} অ্যাকাউন্ট
                            </h2>
                            <p class="text-xs text-gray-500">
                                শিক্ষার্থীরা এই নম্বরে টাকা পাঠাবে।
                            </p>
                        </div>
                    </div>

                    @if($saved && $saved->is_active)
                        <span class="text-xs text-green-700 bg-green-50 px-2 py-1 rounded-full">
                            যুক্ত আছে
                        </span>
                    @else
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                            যুক্ত নেই
                        </span>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ $option['name'] }} নম্বর
                    </label>

                    <input
                        type="text"
                        name="methods[{{ $key }}][account_number]"
                        value="{{ $accountNumber }}"
                        placeholder="01XXXXXXXXX"
                        maxlength="30"
                        inputmode="tel"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        অ্যাকাউন্টের ধরন
                    </label>

                    <div class="flex flex-wrap gap-4">

                        <label class="flex items-center gap-2 text-sm">
                            <input
                                type="radio"
                                name="methods[{{ $key }}][account_type]"
                                value="personal"
                                @checked($accountType === 'personal')
                                class="text-emerald-600"
                            >
                            Personal
                        </label>

                        <label class="flex items-center gap-2 text-sm">
                            <input
                                type="radio"
                                name="methods[{{ $key }}][account_type]"
                                value="merchant"
                                @checked($accountType === 'merchant')
                                class="text-emerald-600"
                            >
                            Merchant
                        </label>

                    </div>
                </div>

                @if($saved)
                    <p class="text-xs text-gray-500">
                        সংরক্ষিত নম্বর:
                        <span class="font-semibold">{{ $saved->account_number }}</span>
                    </p>
                @endif

            </div>

        @endforeach

        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
            <p class="text-xs text-blue-800 leading-5">
                <strong>নোট:</strong>
                যে পেমেন্ট মাধ্যম ব্যবহার করতে চান না, সেটির নম্বর ফাঁকা রাখুন।
                সংরক্ষণ করলে আগের নম্বরটি মুছে যাবে।
            </p>
        </div>

        <div class="flex justify-end">
            <button
                type="submit"
                class="w-full sm:w-auto px-6 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                পেমেন্ট সেটিংস সংরক্ষণ করুন
            </button>
        </div>

    </form>

</div>

@endsection
