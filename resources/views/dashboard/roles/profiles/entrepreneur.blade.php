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
        <h2 class="text-xl font-bold text-gray-800">Entrepreneur Profile</h2>
        <p class="text-sm text-gray-500 mt-1">আপনার ব্যবসা বা উদ্যোগের পরিচিতি তৈরি করুন।</p>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ route('dashboard.roles.store', $role) }}"
          class="space-y-5">
        @csrf

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">ব্যবসার পরিচিতি</h3>

            <div>
                <label class="role-label">ব্যবসা / উদ্যোগের নাম *</label>
                <input name="business_name" class="role-input" required
                       value="{{ old('business_name', $data['business_name'] ?? '') }}">
                @error('business_name') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">ব্যবসার Category *</label>
                    <select name="business_category" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Agriculture','Food & Beverage','Retail','E-commerce','Technology','Manufacturing','Education','Healthcare','Service','Other'] as $v)
                            <option value="{{ $v }}" @selected(old('business_category', $data['business_category'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('business_category') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Business Type *</label>
                    <select name="business_type" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Product Based','Service Based','Online Business','Physical Shop','Manufacturing','Startup','Other'] as $v)
                            <option value="{{ $v }}" @selected(old('business_type', $data['business_type'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('business_type') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">প্রতিষ্ঠার বছর</label>
                    <input type="number" name="established_year" min="1900" max="2100"
                           class="role-input"
                           value="{{ old('established_year', $data['established_year'] ?? '') }}">
                    @error('established_year') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Business Stage *</label>
                    <select name="business_stage" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Idea Stage','Planning','Starting','Operating','Expanding'] as $v)
                            <option value="{{ $v }}" @selected(old('business_stage', $data['business_stage'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('business_stage') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">Business Logo / ছবি</label>
                <input type="file" name="business_logo" accept="image/*" class="role-input">
                @if(!empty($data['business_logo']))
                    <img src="{{ asset('storage/'.$data['business_logo']) }}"
                         class="mt-3 w-28 h-28 rounded-xl object-contain border p-1"
                         alt="Business logo">
                @endif
                @error('business_logo') <p class="role-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">পণ্য ও ব্যবসার বিবরণ</h3>

            <div>
                <label class="role-label">পণ্য / সেবা *</label>
                <textarea name="products_services" rows="3" class="role-input" required
                          placeholder="আপনার পণ্য বা সেবাগুলোর নাম">{{ old('products_services', $data['products_services'] ?? '') }}</textarea>
                @error('products_services') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">ব্যবসার বিস্তারিত বিবরণ *</label>
                <textarea name="business_description" rows="5" class="role-input" required
                          placeholder="আপনার উদ্যোগ, লক্ষ্য ও কার্যক্রম সম্পর্কে লিখুন">{{ old('business_description', $data['business_description'] ?? '') }}</textarea>
                @error('business_description') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">ব্যবসার অবস্থান *</label>
                    <input name="business_location" class="role-input" required
                           value="{{ old('business_location', $data['business_location'] ?? '') }}">
                    @error('business_location') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Team Size</label>
                    <input type="number" name="team_size" min="1" class="role-input"
                           value="{{ old('team_size', $data['team_size'] ?? '') }}">
                    @error('team_size') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Website</label>
                    <input type="url" name="business_website" class="role-input"
                           value="{{ old('business_website', $data['business_website'] ?? '') }}"
                           placeholder="https://example.com">
                    @error('business_website') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Facebook Page</label>
                    <input type="url" name="facebook_page" class="role-input"
                           value="{{ old('facebook_page', $data['facebook_page'] ?? '') }}"
                           placeholder="https://facebook.com/...">
                    @error('facebook_page') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Funding Need (৳)</label>
                    <input type="number" min="0" name="funding_need" class="role-input"
                           value="{{ old('funding_need', $data['funding_need'] ?? '') }}">
                    @error('funding_need') <p class="role-error">{{ $message }}</p> @enderror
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