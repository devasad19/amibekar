
@extends('layouts.dashboard')

@section('title', 'কাজের পোস্ট সম্পাদনা')

@section('content')
<div class="max-w-3xl mx-auto bg-white border rounded-xl p-4 md:p-6">

    <h1 class="text-xl font-bold text-gray-800 mb-5">কাজের পোস্ট সম্পাদনা</h1>

    @if($errors->any())
        <div class="bg-red-50 text-red-700 rounded-lg p-3 mb-4 text-sm">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST"
          action="{{ route('dashboard.worker.my-works.update', $work) }}"
          class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm mb-1">কাজের শিরোনাম *</label>
            <input name="title" value="{{ old('title', $work->title) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm mb-1">বিস্তারিত বিবরণ *</label>
            <textarea name="description" rows="5" required
                      class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('description', $work->description) }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm mb-1">ক্যাটাগরি</label>
                <select name="category_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">নির্বাচন করুন</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $work->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">এলাকা</label>
                <select name="location_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">নির্বাচন করুন</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}" @selected(old('location_id', $work->location_id) == $location->id)>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">কাজের ধরন</label>
                <select name="work_type" class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach(['daily'=>'দৈনিক কাজ','part_time'=>'খণ্ডকালীন','full_time'=>'পূর্ণকালীন','contract'=>'চুক্তিভিত্তিক','project'=>'প্রজেক্টভিত্তিক','service'=>'সেবা'] as $key => $label)
                        <option value="{{ $key }}" @selected(old('work_type', $work->work_type) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">পারিশ্রমিকের ধরন *</label>
                <select name="payment_type" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach(['negotiable'=>'আলোচনা সাপেক্ষে','fixed'=>'নির্ধারিত','daily'=>'দৈনিক','hourly'=>'ঘণ্টাভিত্তিক'] as $key => $label)
                        <option value="{{ $key }}" @selected(old('payment_type', $work->payment_type) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">পারিশ্রমিকের পরিমাণ</label>
                <input type="number" min="0" step="0.01" name="payment_amount"
                       value="{{ old('payment_amount', $work->payment_amount) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm mb-1">কতজন কর্মী প্রয়োজন *</label>
                <input type="number" min="1" max="1000" name="workers_needed"
                       value="{{ old('workers_needed', $work->workers_needed) }}" required
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm mb-1">কাজ শুরুর তারিখ</label>
                <input type="date" name="work_date"
                       value="{{ old('work_date', $work->work_date?->format('Y-m-d')) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm mb-1">আবেদনের শেষ তারিখ</label>
                <input type="date" name="application_deadline"
                       value="{{ old('application_deadline', $work->application_deadline?->format('Y-m-d')) }}"
                       min="{{ today()->format('Y-m-d') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm mb-1">যোগাযোগের ফোন নম্বর</label>
            <input name="contact_phone"
                   value="{{ old('contact_phone', $work->contact_phone) }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>

        <div class="flex justify-end gap-2 pt-3">
            <a href="{{ route('dashboard.worker.my-works.index') }}"
               class="px-4 py-2 border rounded-lg text-sm">ফিরে যান</a>
            <button class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold">
                পরিবর্তন সংরক্ষণ
            </button>
        </div>
    </form>
</div>
@endsection
