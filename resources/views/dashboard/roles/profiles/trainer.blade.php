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
        <h2 class="text-xl font-bold text-gray-800">Trainer Profile</h2>
        <p class="text-sm text-gray-500 mt-1">আপনার প্রশিক্ষণ ও শিক্ষাদানের যোগ্যতা দিন।</p>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ route('dashboard.roles.store', $role) }}"
          class="space-y-5">
        @csrf

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">Trainer Information</h3>

            <div>
                <label class="role-label">আপনার Expertise / দক্ষতার ক্ষেত্র *</label>
                <textarea name="expertise" rows="3" class="role-input" required
                          placeholder="যেমন: Web Development, Digital Marketing">{{ old('expertise', $data['expertise'] ?? '') }}</textarea>
                @error('expertise') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">শিক্ষাগত যোগ্যতা ও সার্টিফিকেট *</label>
                <textarea name="qualification" rows="3" class="role-input" required
                          placeholder="আপনার ডিগ্রি, প্রশিক্ষণ ও অর্জিত সার্টিফিকেটের বিবরণ">{{ old('qualification', $data['qualification'] ?? '') }}</textarea>
                @error('qualification') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">প্রশিক্ষণের অভিজ্ঞতা (বছর) *</label>
                    <input type="number" name="experience_years" min="0" max="60"
                           step="0.5" class="role-input" required
                           value="{{ old('experience_years', $data['experience_years'] ?? '') }}">
                    @error('experience_years') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Training Mode *</label>
                    <select name="training_mode" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Online','Offline','Both'] as $v)
                            <option value="{{ $v }}" @selected(old('training_mode', $data['training_mode'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('training_mode') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">যেসব বিষয়ে প্রশিক্ষণ দিতে পারবেন *</label>
                <textarea name="training_topics" rows="3" class="role-input" required
                          placeholder="বিষয়গুলোর নাম লিখুন">{{ old('training_topics', $data['training_topics'] ?? '') }}</textarea>
                @error('training_topics') <p class="role-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">Training Details</h3>

            <div>
                <label class="role-label">প্রশিক্ষণ সম্পর্কে বিস্তারিত *</label>
                <textarea name="trainer_bio" rows="5" class="role-input" required
                          placeholder="আপনি কীভাবে প্রশিক্ষণ দেন, কাদের প্রশিক্ষণ দিতে চান এবং আপনার বিশেষত্ব কী?">{{ old('trainer_bio', $data['trainer_bio'] ?? '') }}</textarea>
                @error('trainer_bio') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">প্রশিক্ষণের স্থান</label>
                    <input name="training_location" class="role-input"
                           value="{{ old('training_location', $data['training_location'] ?? '') }}"
                           placeholder="শহর / জেলা / Online">
                    @error('training_location') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">প্রতি ঘণ্টার প্রশিক্ষণ ফি (৳)</label>
                    <input type="number" name="hourly_fee" min="0" class="role-input"
                           value="{{ old('hourly_fee', $data['hourly_fee'] ?? '') }}">
                    @error('hourly_fee') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Portfolio URL</label>
                    <input type="url" name="portfolio_url" class="role-input"
                           value="{{ old('portfolio_url', $data['portfolio_url'] ?? '') }}"
                           placeholder="https://example.com">
                    @error('portfolio_url') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Trainer Photo</label>
                    <input type="file" name="trainer_photo" accept="image/*" class="role-input">
                    @if(!empty($data['trainer_photo']))
                        <img src="{{ asset('storage/'.$data['trainer_photo']) }}"
                             class="mt-3 w-24 h-24 rounded-full object-cover border"
                             alt="Trainer photo">
                    @endif
                    @error('trainer_photo') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">Certificate / Qualification Document</label>
                <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png"
                       class="role-input">
                @if(!empty($data['certificate_file']))
                    <p class="role-help">
                        <a href="{{ asset('storage/'.$data['certificate_file']) }}"
                           target="_blank" class="text-emerald-700 underline">
                            বর্তমান Certificate দেখুন
                        </a>
                    </p>
                @endif
                <p class="role-help">PDF, JPG অথবা PNG; সর্বোচ্চ 5MB</p>
                @error('certificate_file') <p class="role-error">{{ $message }}</p> @enderror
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