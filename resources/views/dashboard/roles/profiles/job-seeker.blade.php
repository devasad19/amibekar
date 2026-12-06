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
        <h2 class="text-xl font-bold text-gray-800">Job Seeker Profile</h2>
        <p class="text-sm text-gray-500 mt-1">চাকরির জন্য আপনার পেশাগত তথ্য পূরণ করুন।</p>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ route('dashboard.roles.store', $role) }}"
          class="space-y-5">
        @csrf

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">Professional Information</h3>

            <div>
                <label class="role-label">Professional Title *</label>
                <input name="professional_title" class="role-input" required
                       value="{{ old('professional_title', $data['professional_title'] ?? '') }}"
                       placeholder="যেমন: Web Developer">
                @error('professional_title') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">Career Objective</label>
                <textarea name="career_objective" rows="4" class="role-input"
                          placeholder="আপনার ক্যারিয়ার লক্ষ্য লিখুন">{{ old('career_objective', $data['career_objective'] ?? '') }}</textarea>
                @error('career_objective') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">Experience Level *</label>
                    <select name="experience_level" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Fresh Graduate','Entry Level','1-3 Years','3-5 Years','5+ Years'] as $v)
                            <option value="{{ $v }}" @selected(old('experience_level', $data['experience_level'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('experience_level') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Expected Salary (৳)</label>
                    <input type="number" min="0" name="expected_salary" class="role-input"
                           value="{{ old('expected_salary', $data['expected_salary'] ?? '') }}"
                           placeholder="যেমন: 20000">
                    @error('expected_salary') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">Experience Details</label>
                <textarea name="experience_details" rows="4" class="role-input"
                          placeholder="পূর্বের চাকরি, দায়িত্ব ও অভিজ্ঞতা">{{ old('experience_details', $data['experience_details'] ?? '') }}</textarea>
                @error('experience_details') <p class="role-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">Education & Skills</h3>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">Education Level *</label>
                    <select name="education_level" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Below SSC','SSC','HSC','Diploma','Bachelor','Masters','PhD','Other'] as $v)
                            <option value="{{ $v }}" @selected(old('education_level', $data['education_level'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('education_level') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Field of Study</label>
                    <input name="field_of_study" class="role-input"
                           value="{{ old('field_of_study', $data['field_of_study'] ?? '') }}"
                           placeholder="বিষয় / বিভাগ">
                    @error('field_of_study') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Institution</label>
                    <input name="institution" class="role-input"
                           value="{{ old('institution', $data['institution'] ?? '') }}"
                           placeholder="প্রতিষ্ঠানের নাম">
                    @error('institution') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Passing Year</label>
                    <input type="number" name="passing_year" min="1950" max="2100"
                           class="role-input"
                           value="{{ old('passing_year', $data['passing_year'] ?? '') }}"
                           placeholder="যেমন: 2024">
                    @error('passing_year') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">Skills *</label>
                <textarea name="skills" rows="3" class="role-input" required
                          placeholder="কমা দিয়ে দক্ষতাগুলো লিখুন">{{ old('skills', $data['skills'] ?? '') }}</textarea>
                @error('skills') <p class="role-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="role-section space-y-4">
            <h3 class="font-bold text-gray-800">Job Preferences & Documents</h3>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="role-label">Preferred Job Type *</label>
                    <select name="preferred_job_type" class="role-input" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['Full Time','Part Time','Contractual','Internship','Remote','Freelance','Any'] as $v)
                            <option value="{{ $v }}" @selected(old('preferred_job_type', $data['preferred_job_type'] ?? '') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('preferred_job_type') <p class="role-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="role-label">Preferred Location</label>
                    <input name="preferred_location" class="role-input"
                           value="{{ old('preferred_location', $data['preferred_location'] ?? '') }}"
                           placeholder="জেলা / শহর / Remote">
                    @error('preferred_location') <p class="role-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="role-label">Portfolio URL</label>
                <input type="url" name="portfolio_url" class="role-input"
                       value="{{ old('portfolio_url', $data['portfolio_url'] ?? '') }}"
                       placeholder="https://example.com">
                @error('portfolio_url') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">LinkedIn URL</label>
                <input type="url" name="linkedin_url" class="role-input"
                       value="{{ old('linkedin_url', $data['linkedin_url'] ?? '') }}"
                       placeholder="https://linkedin.com/in/username">
                @error('linkedin_url') <p class="role-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="role-label">CV (PDF, সর্বোচ্চ 5MB)</label>
                <input type="file" name="cv_file" accept=".pdf"
                       class="role-input">
                @if(!empty($data['cv_file']))
                    <p class="role-help">বর্তমান CV: <a class="text-emerald-700 underline" target="_blank" href="{{ asset('storage/'.$data['cv_file']) }}">দেখুন</a></p>
                @endif
                @error('cv_file') <p class="role-error">{{ $message }}</p> @enderror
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