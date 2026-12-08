
@extends('layouts.dashboard')

@section('title', 'নতুন কাজ পোস্ট')

@section('content')
<div class="max-w-3xl mx-auto bg-white border rounded-xl p-4 md:p-6">

    <h1 class="text-xl font-bold text-gray-800 mb-1">নতুন কাজ পোস্ট করুন</h1>
    <p class="text-xs text-gray-500 mb-5">কাজের তথ্য দিয়ে কর্মী খুঁজুন।</p>

    @if($errors->any())
        <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('dashboard.worker.works.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">কাজের শিরোনাম *</label>
            <input name="title" value="{{ old('title') }}" required
                   placeholder="যেমন: বাড়ির জন্য রাজমিস্ত্রি প্রয়োজন"
                   class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">কাজের বিস্তারিত *</label>
            <textarea name="description" rows="5" required
                      placeholder="কাজের বিবরণ, প্রয়োজনীয় দক্ষতা ও অন্যান্য তথ্য লিখুন"
                      class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium mb-1">কাজের ক্যাটাগরি</label>
                <select name="category_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">নির্বাচন করুন</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">কাজের এলাকা</label>
                <select name="location_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">নির্বাচন করুন</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">কাজের ধরন</label>
                <select name="work_type" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">নির্বাচন করুন</option>
                    <option value="daily" @selected(old('work_type') === 'daily')>দৈনিক কাজ</option>
                    <option value="part_time" @selected(old('work_type') === 'part_time')>খণ্ডকালীন</option>
                    <option value="full_time" @selected(old('work_type') === 'full_time')>পূর্ণকালীন</option>
                    <option value="contract" @selected(old('work_type') === 'contract')>চুক্তিভিত্তিক</option>
                    <option value="project" @selected(old('work_type') === 'project')>প্রজেক্টভিত্তিক</option>
                    <option value="service" @selected(old('work_type') === 'service')>সেবা</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">পারিশ্রমিকের ধরন *</label>
                <select name="payment_type" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="negotiable" @selected(old('payment_type', 'negotiable') === 'negotiable')>আলোচনা সাপেক্ষে</option>
                    <option value="fixed" @selected(old('payment_type') === 'fixed')>নির্ধারিত</option>
                    <option value="daily" @selected(old('payment_type') === 'daily')>দৈনিক</option>
                    <option value="hourly" @selected(old('payment_type') === 'hourly')>ঘণ্টাভিত্তিক</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">পারিশ্রমিকের পরিমাণ (টাকা)</label>
                <input type="number" min="0" step="0.01" name="payment_amount"
                       value="{{ old('payment_amount') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">কতজন কর্মী প্রয়োজন *</label>
                <input type="number" min="1" max="1000" name="workers_needed"
                       value="{{ old('workers_needed', 1) }}" required
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">কাজ শুরুর তারিখ</label>
                <input type="date" name="work_date" value="{{ old('work_date') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">আবেদনের শেষ তারিখ</label>
                <input type="date" name="application_deadline" value="{{ old('application_deadline') }}"
                       min="{{ today()->format('Y-m-d') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">যোগাযোগের ফোন নম্বর</label>
            <input name="contact_phone" value="{{ old('contact_phone', auth()->user()->phone ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>

        <div class="flex justify-end gap-2 pt-3">
            <a href="{{ route('dashboard.worker.my-works.index') }}"
               class="px-4 py-2 border rounded-lg text-sm">বাতিল</a>
            <button class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold">
                কাজ প্রকাশ করুন
            </button>
        </div>
    </form>
</div>
@endsection
