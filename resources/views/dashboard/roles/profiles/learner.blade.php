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
        <h2 class="text-xl font-bold text-gray-800">Learner Profile</h2>
        <p class="text-sm text-gray-500 mt-1">আপনার শেখার আগ্রহ ও লক্ষ্য সম্পর্কে জানান।</p>
    </div>

    <form method="POST"
          action="{{ route('dashboard.roles.store', $role) }}"
          class="space-y-5">
        @csrf

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">শিক্ষাগত পরিচিতি</h3>

            <div>
                <label class="role-label">বর্তমান শিক্ষাগত যোগ্যতা</label>
                <select name="current_education" class="role-input">
                    <option value="">নির্বাচন করুন</option>
                    @foreach(['Below SSC','SSC','HSC','Diploma','Bachelor','Masters','PhD','Other'] as $v)
                        <option value="{{ $v }}" @selected(old('current_education', $data['current_education'] ?? '') === $v)>{{ $v }}</option>
                    @endforeach
                </select>
                @error('current_education') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">কোন বিষয়ে শিখতে আগ্রহী? *</label>
                <textarea name="learning_interests" rows="4" class="role-input" required
                          placeholder="যেমন: Web Development, Graphic Design, English, Accounting">{{ old('learning_interests', $data['learning_interests'] ?? '') }}</textarea>
                @error('learning_interests') <p class="role-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">Learning Preferences</h3>

            <div>
                <label class="role-label">শেখার লক্ষ্য *</label>
                <textarea name="learning_goal" rows="4" class="role-input" required
                          placeholder="এই দক্ষতা শিখে কী করতে চান?">{{ old('learning_goal', $data['learning_goal'] ?? '') }}</textarea>
                @error('learning_goal') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">বর্তমান দক্ষতার স্তর *</label>
                    <select name="current_skill_level" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Beginner','Intermediate','Advanced'] as $v)
                            <option value="{{ $v }}" @selected(old('current_skill_level', $data['current_skill_level'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('current_skill_level') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">শেখার পদ্ধতি *</label>
                    <select name="preferred_learning_mode" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Online','Offline','Both'] as $v)
                            <option value="{{ $v }}" @selected(old('preferred_learning_mode', $data['preferred_learning_mode'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('preferred_learning_mode') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">প্রতিদিন কত সময় দিতে পারবেন?</label>
                    <select name="available_time" class="role-input">
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Less than 1 hour','1-2 hours','2-4 hours','4+ hours','Flexible'] as $v)
                            <option value="{{ $v }}" @selected(old('available_time', $data['available_time'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('available_time') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">পছন্দের ভাষা *</label>
                    <select name="preferred_language" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Bangla','English','Arabic','Hindi','Other'] as $v)
                            <option value="{{ $v }}" @selected(old('preferred_language', $data['preferred_language'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('preferred_language') <p class="role-error">{{ $message }}</p> @enderror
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