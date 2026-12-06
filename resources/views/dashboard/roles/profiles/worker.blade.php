@extends('layouts.dashboard')

@section('title', $roleLabel . ' প্রোফাইল')
@section('page-heading', $roleLabel . ' প্রোফাইল')

@include('dashboard.roles.profiles._styles')
 
 

@section('content')

@php
    $data = $roleProfile?->data ?? [];
@endphp

<div class="max-w-4xl mx-auto space-y-5">

    <div>
        <h2 class="text-xl font-bold text-gray-800">Worker Profile</h2>
        <p class="text-sm text-gray-500 mt-1">আপনার কাজের দক্ষতা ও সেবার তথ্য দিন।</p>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ route('dashboard.roles.store', $role) }}"
          class="space-y-5">
        @csrf

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">কাজের পরিচিতি</h3>

            <div>
                <label class="role-label">পেশা / কাজের ধরন *</label>
                <input name="profession" class="role-input" required
                       value="{{ old('profession', $data['profession'] ?? '') }}"
                       placeholder="যেমন: ইলেকট্রিশিয়ান, রাজমিস্ত্রি, ড্রাইভার">
                @error('profession') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">দক্ষতা *</label>
                <textarea name="skills" rows="3" class="role-input" required
                          placeholder="আপনি কী কী কাজ পারেন?">{{ old('skills', $data['skills'] ?? '') }}</textarea>
                @error('skills') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">কাজের বিবরণ *</label>
                <textarea name="work_description" rows="4" class="role-input" required
                          placeholder="আপনার কাজের অভিজ্ঞতা ও সেবার বিবরণ">{{ old('work_description', $data['work_description'] ?? '') }}</textarea>
                @error('work_description') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">অভিজ্ঞতা (বছর)</label>
                    <input type="number" step="0.5" min="0" name="experience_years"
                           class="role-input"
                           value="{{ old('experience_years', $data['experience_years'] ?? '') }}">
                    @error('experience_years') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">কাজের ধরন *</label>
                    <select name="work_type" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Daily','Part Time','Full Time','Contract','Project Based','Any'] as $v)
                            <option value="{{ $v }}" @selected(old('work_type', $data['work_type'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('work_type') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">কাজের এলাকা ও পারিশ্রমিক</h3>

            <div>
                <label class="role-label">কাজের এলাকা *</label>
                <input name="service_area" class="role-input" required
                       value="{{ old('service_area', $data['service_area'] ?? '') }}"
                       placeholder="গ্রাম / ইউনিয়ন / উপজেলা / জেলা">
                @error('service_area') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">কাজের Availability *</label>
                    <select name="availability" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Available Now','Available on Call','Weekdays','Weekends','Flexible'] as $v)
                            <option value="{{ $v }}" @selected(old('availability', $data['availability'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('availability') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">প্রত্যাশিত পারিশ্রমিক (৳)</label>
                    <input type="number" min="0" name="expected_payment" class="role-input"
                           value="{{ old('expected_payment', $data['expected_payment'] ?? '') }}"
                           placeholder="প্রতি দিন / কাজের আনুমানিক মূল্য">
                    @error('expected_payment') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">কাজের নমুনা ছবি</label>
                <input type="file" name="work_photo" accept="image/*" class="role-input">
                @if(!empty($data['work_photo']))
                    <img src="{{ asset('storage/'.$data['work_photo']) }}"
                         class="mt-3 w-28 h-28 rounded-xl object-cover border"
                         alt="Work sample">
                @endif
                <p class="role-help">JPG, PNG অথবা WebP; সর্বোচ্চ 3MB</p>
                @error('work_photo') <p class="role-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <button class="flex-1 rounded-xl bg-emerald-600 text-white py-3 font-semibold hover:bg-emerald-700">
                Profile Save ও Role Active করুন
            </button>
            <a href="{{ route('dashboard.roles.index') }}"
               class="rounded-xl border border-gray-300 px-6 py-3 text-center text-gray-700">
                বাতিল
            </a>
        </div>
    </form>
</div>

@endsection