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
        <h2 class="text-xl font-bold text-gray-800">Investor Profile</h2>
        <p class="text-sm text-gray-500 mt-1">আপনার বিনিয়োগের আগ্রহ ও সক্ষমতার তথ্য দিন।</p>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ route('dashboard.roles.store', $role) }}"
          class="space-y-5">
        @csrf

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">Investor Information</h3>

            <div>
                <label class="role-label">Investor Type *</label>
                <select name="investor_type" class="role-input" required>
                    <option value="">নির্বাচন করুন</option>
                    @foreach(['Individual Investor','Business Investor','Institutional Investor','Angel Investor','Investment Partner'] as $v)
                        <option value="{{ $v }}" @selected(old('investor_type', $data['investor_type'] ?? '') === $v)>{{ $v }}</option>
                    @endforeach
                </select>
                @error('investor_type') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">বিনিয়োগের আগ্রহের ক্ষেত্র *</label>
                <textarea name="investment_sectors" rows="3" class="role-input" required
                          placeholder="যেমন: Agriculture, Technology, Manufacturing">{{ old('investment_sectors', $data['investment_sectors'] ?? '') }}</textarea>
                @error('investment_sectors') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">সর্বনিম্ন বিনিয়োগ বাজেট (৳) *</label>
                    <input type="number" min="0" name="minimum_budget" class="role-input" required
                           value="{{ old('minimum_budget', $data['minimum_budget'] ?? '') }}">
                    @error('minimum_budget') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">সর্বোচ্চ বিনিয়োগ বাজেট (৳) *</label>
                    <input type="number" min="0" name="maximum_budget" class="role-input" required
                           value="{{ old('maximum_budget', $data['maximum_budget'] ?? '') }}">
                    @error('maximum_budget') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">Investment Model *</label>
                <select name="investment_model" class="role-input" required>
                    <option value="">নির্বাচন করুন</option>
                    @foreach(['Business Partnership','Equity Sharing','Profit Sharing','Mudarabah','Musharakah','Other'] as $v)
                        <option value="{{ $v }}" @selected(old('investment_model', $data['investment_model'] ?? '') === $v)>{{ $v }}</option>
                    @endforeach
                </select>
                @error('investment_model') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">Preferred Location</label>
                <input name="preferred_location" class="role-input"
                       value="{{ old('preferred_location', $data['preferred_location'] ?? '') }}"
                       placeholder="কোন এলাকায় বিনিয়োগ করতে আগ্রহী">
                @error('preferred_location') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">Investment Horizon</label>
                    <select name="investment_horizon" class="role-input">
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Short Term','Medium Term','Long Term','Flexible'] as $v)
                            <option value="{{ $v }}" @selected(old('investment_horizon', $data['investment_horizon'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('investment_horizon') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Profile Photo</label>
                    <input type="file" name="profile_photo" accept="image/*" class="role-input">
                    @if(!empty($data['profile_photo']))
                        <img src="{{ asset('storage/app/public/'.$data['profile_photo']) }}"
                             class="mt-3 w-24 h-24 rounded-full object-cover border"
                             alt="Investor photo">
                    @endif
                    @error('profile_photo') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">বিনিয়োগের অভিজ্ঞতা ও বিবরণ</h3>

            <div>
                <label class="role-label">বিনিয়োগের অভিজ্ঞতা</label>
                <textarea name="investment_experience" rows="3" class="role-input"
                          placeholder="আগে কোনো বিনিয়োগ বা ব্যবসায় অংশীদারিত্বের অভিজ্ঞতা থাকলে লিখুন">{{ old('investment_experience', $data['investment_experience'] ?? '') }}</textarea>
                @error('investment_experience') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">বিস্তারিত বিবরণ *</label>
                <textarea name="investment_description" rows="5" class="role-input" required
                          placeholder="কেমন উদ্যোগে, কী শর্তে বিনিয়োগ করতে চান?">{{ old('investment_description', $data['investment_description'] ?? '') }}</textarea>
                @error('investment_description') <p class="role-error">{{ $message }}</p> @enderror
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