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
        <h2 class="text-xl font-bold text-gray-800">Employer / Organization Profile</h2>
        <p class="text-sm text-gray-500 mt-1">প্রতিষ্ঠানের তথ্য দিয়ে নিয়োগদাতা Profile তৈরি করুন।</p>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ route('dashboard.roles.store', $role) }}"
          class="space-y-5">
        @csrf

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">প্রতিষ্ঠানের পরিচিতি</h3>

            <div>
                <label class="role-label">প্রতিষ্ঠানের নাম *</label>
                <input name="company_name" class="role-input" required
                       value="{{ old('company_name', $data['company_name'] ?? '') }}">
                @error('company_name') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">প্রতিষ্ঠানের ধরন *</label>
                    <select name="company_type" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Private Company','Public Company','Sole Proprietorship','Partnership','NGO','Government','Educational Institution','Other'] as $v)
                            <option value="{{ $v }}" @selected(old('company_type', $data['company_type'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('company_type') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Industry / Sector *</label>
                    <input name="industry" class="role-input" required
                           value="{{ old('industry', $data['industry'] ?? '') }}"
                           placeholder="যেমন: IT, Retail, Manufacturing">
                    @error('industry') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">Company Logo</label>
                <input type="file" name="company_logo" accept="image/*" class="role-input">
                @if(!empty($data['company_logo']))
                    <img src="{{ asset('storage/'.$data['company_logo']) }}"
                         class="mt-3 w-24 h-24 rounded-xl object-contain border p-1"
                         alt="Company logo">
                @endif
                @error('company_logo') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">প্রতিষ্ঠানের বিবরণ</label>
                <textarea name="company_description" rows="4" class="role-input"
                          placeholder="প্রতিষ্ঠানের কার্যক্রম ও পরিচিতি">{{ old('company_description', $data['company_description'] ?? '') }}</textarea>
                @error('company_description') <p class="role-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">যোগাযোগ ও ঠিকানা</h3>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">Company Email</label>
                    <input type="email" name="company_email" class="role-input"
                           value="{{ old('company_email', $data['company_email'] ?? '') }}">
                    @error('company_email') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Company Phone *</label>
                    <input name="company_phone" class="role-input" required
                           value="{{ old('company_phone', $data['company_phone'] ?? '') }}">
                    @error('company_phone') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Website</label>
                    <input type="url" name="website" class="role-input"
                           value="{{ old('website', $data['website'] ?? '') }}"
                           placeholder="https://example.com">
                    @error('website') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">জেলা *</label>
                    <input name="district" class="role-input" required
                           value="{{ old('district', $data['district'] ?? '') }}">
                    @error('district') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">প্রতিষ্ঠানের পূর্ণ ঠিকানা *</label>
                <textarea name="company_address" rows="3" class="role-input" required>{{ old('company_address', $data['company_address'] ?? '') }}</textarea>
                @error('company_address') <p class="role-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">নিয়োগদাতার তথ্য</h3>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">যোগাযোগকারীর নাম *</label>
                    <input name="contact_person" class="role-input" required
                           value="{{ old('contact_person', $data['contact_person'] ?? '') }}">
                    @error('contact_person') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Designation</label>
                    <input name="designation" class="role-input"
                           value="{{ old('designation', $data['designation'] ?? '') }}">
                    @error('designation') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">কর্মীর সংখ্যা</label>
                    <select name="employee_count" class="role-input">
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['1-5','6-20','21-50','51-100','101-500','500+'] as $v)
                            <option value="{{ $v }}" @selected(old('employee_count', $data['employee_count'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('employee_count') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Trade License (ঐচ্ছিক)</label>
                    <input type="file" name="trade_license" accept=".pdf,.jpg,.jpeg,.png" class="role-input">
                    @if(!empty($data['trade_license']))
                        <a target="_blank" class="text-sm text-emerald-700 underline"
                           href="{{ asset('storage/'.$data['trade_license']) }}">বর্তমান Document দেখুন</a>
                    @endif
                    @error('trade_license') <p class="role-error">{{ $message }}</p> @enderror
                </div>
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