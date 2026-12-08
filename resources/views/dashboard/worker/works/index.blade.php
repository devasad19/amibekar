
@extends('layouts.dashboard')

@section('title', 'কাজ খুঁজুন')

@section('content')
<div class="space-y-4">

    <div class="flex justify-between items-center gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">কাজ খুঁজুন</h1>
            <p class="text-xs text-gray-500 mt-1">আপনার পছন্দের স্থানীয় কাজ খুঁজে নিন।</p>
        </div>

        <a href="{{ route('dashboard.worker.works.create') }}"
           class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold">
            + কাজ পোস্ট
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-red-50 text-red-700 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    <form method="GET" class="bg-white border rounded-xl p-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">

        <input name="search" value="{{ $filters['search'] ?? '' }}"
               placeholder="কাজের নাম লিখুন"
               class="border rounded-lg px-3 py-2 text-sm">

        <select name="work_type" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">সকল কাজের ধরন</option>
            @foreach([
                'daily' => 'দৈনিক কাজ',
                'part_time' => 'খণ্ডকালীন',
                'full_time' => 'পূর্ণকালীন',
                'contract' => 'চুক্তিভিত্তিক',
                'project' => 'প্রজেক্টভিত্তিক',
                'service' => 'সেবা',
            ] as $key => $label)
                <option value="{{ $key }}" @selected(($filters['work_type'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="location_id" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">সকল এলাকা</option>
            @foreach($locations as $location)
                <option value="{{ $location->id }}" @selected(($filters['location_id'] ?? '') == $location->id)>
                    {{ $location->name }}
                </option>
            @endforeach
        </select>

        <select name="payment_type" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">সকল পারিশ্রমিক</option>
            <option value="fixed" @selected(($filters['payment_type'] ?? '') === 'fixed')>নির্ধারিত</option>
            <option value="daily" @selected(($filters['payment_type'] ?? '') === 'daily')>দৈনিক</option>
            <option value="hourly" @selected(($filters['payment_type'] ?? '') === 'hourly')>ঘণ্টাভিত্তিক</option>
            <option value="negotiable" @selected(($filters['payment_type'] ?? '') === 'negotiable')>আলোচনা সাপেক্ষে</option>
        </select>

        <div class="sm:col-span-2 lg:col-span-4 flex justify-end gap-2">
            <a href="{{ route('dashboard.worker.works.index') }}"
               class="px-4 py-2 border rounded-lg text-sm">রিসেট</a>
            <button class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm">খুঁজুন</button>
        </div>
    </form>

    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-3">
        @forelse($works as $work)
            <div class="bg-white border rounded-xl p-4 space-y-3">
                <div class="flex justify-between gap-2">
                    <h2 class="font-bold text-gray-800">{{ $work->title }}</h2>
                    <span class="text-xs bg-emerald-50 text-emerald-700 px-2 py-1 rounded-full h-fit">
                        {{ $work->work_type ?? 'স্থানীয় কাজ' }}
                    </span>
                </div>

                <p class="text-xs text-gray-500 line-clamp-3">
                    {{ $work->description }}
                </p>

                <div class="text-xs text-gray-600 space-y-1">
                    <div>📍 {{ $work->location->name ?? 'এলাকা উল্লেখ নেই' }}</div>
                    <div>👥 প্রয়োজন: {{ $work->workers_needed }} জন</div>
                    <div>💰
                        @if($work->payment_amount)
                            ৳{{ number_format($work->payment_amount, 2) }}
                        @else
                            আলোচনা সাপেক্ষে
                        @endif
                        ({{ $work->payment_type }})
                    </div>
                    <div>📅 {{ $work->work_date?->format('d-m-Y') ?? 'তারিখ নির্ধারিত নয়' }}</div>
                </div>

                <div class="pt-2 border-t flex justify-between items-center">
                    <span class="text-xs text-gray-500">{{ $work->applications_count }} জন আবেদন</span>
                    <a href="{{ route('dashboard.worker.works.show', $work) }}"
                       class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs">
                        বিস্তারিত দেখুন
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 bg-white border rounded-xl p-10 text-center text-sm text-gray-500">
                কোনো কাজ পাওয়া যায়নি।
            </div>
        @endforelse
    </div>

    {{ $works->links() }}

</div>
@endsection
