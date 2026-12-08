
@extends('layouts.dashboard')

@section('title', 'CV তৈরি ও পরিচালনা')

@section('content')

@php
    $educationRows = old('education', $educationItems);
    $experienceRows = old('experiences', $experienceItems);

    $certificationRows = old('certifications', $data['certifications'] ?? []);
    $qualificationRows = old('special_qualifications', $data['special_qualifications'] ?? []);
    $trainingRows = old('trainings', $data['trainings'] ?? []);

    if (empty($educationRows)) {
        $educationRows = [[]];
    }

    if (empty($experienceRows)) {
        $experienceRows = [[]];
    }

    if (empty($certificationRows)) {
        $certificationRows = [];
    }

    if (empty($qualificationRows)) {
        $qualificationRows = [];
    }

    if (empty($trainingRows)) {
        $trainingRows = [];
    }
@endphp

<style>
    .cv-field {
        width: 100%;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px;
        padding: 11px 13px;
        background: #fff;
        color: #1f2937;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .cv-field:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37,99,235,.12);
    }

    .cv-field:disabled {
        background: #f8fafc;
        color: #64748b;
    }

    .cv-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 7px;
    }

    .cv-tab {
        padding: 12px 16px;
        border-bottom: 3px solid transparent;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .cv-tab.active {
        color: #2563eb;
        border-color: #2563eb;
        background: #eff6ff;
    }

    .cv-tab-panel {
        display: none;
    }

    .cv-tab-panel.active {
        display: block;
    }

    .cv-repeater {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        background: #fff;
    }
</style>

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                CV তৈরি ও পরিচালনা
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                ধাপে ধাপে আপনার পেশাদার CV তৈরি করুন।
            </p>
        </div>

        <a href="{{ route('dashboard.job-seeker.cv-builder.print') }}"
           target="_blank"
           class="inline-flex justify-center items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold">

            <i data-lucide="file-down" class="w-4 h-4"></i>
            CV Preview ও PDF

        </a>

    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 text-green-700 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 text-red-700 border border-red-200">
            <p class="font-semibold mb-2">অনুগ্রহ করে তথ্যগুলো যাচাই করুন:</p>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="cvForm"
          action="{{ route('dashboard.job-seeker.cv-builder.update') }}"
          method="POST">

        @csrf
        @method('PUT')

<input type="hidden"
       name="active_tab"
       id="activeTabInput"
       value="{{ old('active_tab', request('tab', session('cv_active_tab', 'personal'))) }}">

    <input type="hidden" name="education_present" value="1">
    <input type="hidden" name="experiences_present" value="1">
    <input type="hidden" name="certifications_present" value="1">
    <input type="hidden" name="special_qualifications_present" value="1">
    <input type="hidden" name="trainings_present" value="1">

        {{-- Auto Save Status --}}
        <div class="bg-white border border-slate-200 rounded-xl p-3 flex flex-wrap items-center justify-between gap-3">

            <div class="flex items-center gap-2 text-sm">

                <span id="saveIndicator"
                      class="w-2.5 h-2.5 rounded-full bg-gray-400"></span>

                <span id="saveStatus" class="text-gray-500">
                    পরিবর্তন করলে স্বয়ংক্রিয়ভাবে Draft সংরক্ষিত হবে।
                </span>

            </div>

            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">

                খসড়া সংরক্ষণ করুন

            </button>

        </div>


        {{-- Tabs --}}
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden mt-5">

            <div class="overflow-x-auto border-b border-slate-200">

                <div class="flex min-w-max" id="cvTabs">

                    <button type="button" class="cv-tab active" data-tab="personal">
                        ১. ব্যক্তিগত তথ্য
                    </button>

                    <button type="button" class="cv-tab" data-tab="education">
                        ২. Academic Education
                    </button>

                    <button type="button" class="cv-tab" data-tab="experience">
                        ৩. Job Experience
                    </button>

                    <button type="button" class="cv-tab" data-tab="skills">
                        ৪. Skills
                    </button>

                    <button type="button" class="cv-tab" data-tab="additional">
                        ৫. Additional
                    </button>

                    <button type="button" class="cv-tab" data-tab="privacy">
                        ৬. Privacy
                    </button>

                </div>

            </div>


            {{-- TAB 1: Personal Information --}}
            <section class="cv-tab-panel active p-5 md:p-7"
                     data-panel="personal">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        ব্যক্তিগত ও পেশাগত পরিচয়
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        আপনার CV-এর পরিচিতি ও Career Summary লিখুন।
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-5">

                    <div>
                        <label class="cv-label">পূর্ণ নাম</label>

                        <input type="text"
                               value="{{ $user->name }}"
                               disabled
                               class="cv-field">
                    </div>

                    <div>
                        <label class="cv-label">ইমেইল</label>

                        <input type="text"
                               value="{{ $user->email }}"
                               disabled
                               class="cv-field">
                    </div>

                    <div>
                        <label class="cv-label">মোবাইল নম্বর</label>

                        <input type="text"
                               name="cv_phone"
                               value="{{ old('cv_phone', $data['cv_phone'] ?? '') }}"
                               placeholder="মোবাইল নম্বর"
                               class="cv-field">
                    </div>

                    <div>
                        <label class="cv-label">জন্মতারিখ</label>

                        <input type="date"
                               name="date_of_birth"
                               value="{{ old('date_of_birth', $data['date_of_birth'] ?? '') }}"
                               class="cv-field">
                    </div>

                    <div>
                        <label class="cv-label">জাতীয়তা</label>

                        <input type="text"
                               name="nationality"
                               value="{{ old('nationality', $data['nationality'] ?? '') }}"
                               placeholder="যেমন: বাংলাদেশী"
                               class="cv-field">
                    </div>

                    <div>
                        <label class="cv-label">বর্তমান ঠিকানা</label>

                        <input type="text"
                               name="cv_address"
                               value="{{ old('cv_address', $data['cv_address'] ?? '') }}"
                               placeholder="আপনার ঠিকানা"
                               class="cv-field">
                    </div>

                    <div class="md:col-span-2">
                        <label class="cv-label">পেশাগত পরিচয়</label>

                        <input type="text"
                               name="professional_title"
                               value="{{ old('professional_title', $data['professional_title'] ?? '') }}"
                               placeholder="যেমন: Software Engineer, Accountant, Teacher"
                               class="cv-field">
                    </div>

                    <div class="md:col-span-2">
                        <label class="cv-label">
                            Career Summary
                        </label>

                        <textarea name="career_summary"
                                  rows="4"
                                  placeholder="আপনার দক্ষতা, অভিজ্ঞতা ও পেশাগত অর্জনের সংক্ষিপ্ত বিবরণ লিখুন..."
                                  class="cv-field">{{ old('career_summary', $data['career_summary'] ?? '') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="cv-label">
                            Personal Statement
                        </label>

                        <textarea name="personal_statement"
                                  rows="4"
                                  placeholder="আপনার ব্যক্তিগত পরিচয়, কাজের মানসিকতা ও পেশাগত দৃষ্টিভঙ্গি লিখুন..."
                                  class="cv-field">{{ old('personal_statement', $data['personal_statement'] ?? '') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="cv-label">
                            Career Objective
                        </label>

                        <textarea name="career_objective"
                                  rows="3"
                                  placeholder="আপনার ভবিষ্যৎ ক্যারিয়ার লক্ষ্য লিখুন..."
                                  class="cv-field">{{ old('career_objective', $data['career_objective'] ?? '') }}</textarea>
                    </div>

                </div>

            </section>


            {{-- TAB 2: Academic Education --}}
            <section class="cv-tab-panel p-5 md:p-7"
                     data-panel="education">

                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">

                    <div>
                        <h2 class="text-xl font-bold text-gray-800">
                            Academic Education
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            একাধিক শিক্ষাগত যোগ্যতা যোগ করতে পারবেন।
                        </p>
                    </div>

                    <button type="button"
                            onclick="addCvItem('education')"
                            class="px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold">

                        + শিক্ষা যোগ করুন

                    </button>

                </div>

                <div id="educationContainer" class="space-y-4">

                    @foreach($educationRows as $i => $item)

                        <div class="cv-repeater education-item">

                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-bold text-gray-700">
                                    শিক্ষাগত যোগ্যতা #{{ $i + 1 }}
                                </h3>

                                <button type="button"
                                        onclick="removeCvItem(this)"
                                        class="text-red-600 text-sm font-semibold">
                                    মুছে ফেলুন
                                </button>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4">

                                <div>
                                    <label class="cv-label">ডিগ্রি / পরীক্ষার নাম</label>
                                    <input type="text"
                                           name="education[{{ $i }}][degree]"
                                           value="{{ $item['degree'] ?? '' }}"
                                           placeholder="BSc, HSC, Diploma"
                                           class="cv-field">
                                </div>

                                <div>
                                    <label class="cv-label">বিষয় / বিভাগ</label>
                                    <input type="text"
                                           name="education[{{ $i }}][subject]"
                                           value="{{ $item['subject'] ?? '' }}"
                                           placeholder="Computer Science"
                                           class="cv-field">
                                </div>

                                <div>
                                    <label class="cv-label">প্রতিষ্ঠানের নাম</label>
                                    <input type="text"
                                           name="education[{{ $i }}][institution]"
                                           value="{{ $item['institution'] ?? '' }}"
                                           placeholder="শিক্ষাপ্রতিষ্ঠানের নাম"
                                           class="cv-field">
                                </div>

                                <div>
                                    <label class="cv-label">ফলাফল / GPA</label>
                                    <input type="text"
                                           name="education[{{ $i }}][result]"
                                           value="{{ $item['result'] ?? '' }}"
                                           placeholder="যেমন: CGPA 3.50"
                                           class="cv-field">
                                </div>

                                <div>
                                    <label class="cv-label">শুরুর বছর</label>
                                    <input type="number"
                                           name="education[{{ $i }}][start_year]"
                                           value="{{ $item['start_year'] ?? '' }}"
                                           placeholder="2019"
                                           class="cv-field">
                                </div>

                                <div>
                                    <label class="cv-label">পাসের বছর</label>
                                    <input type="number"
                                           name="education[{{ $i }}][passing_year]"
                                           value="{{ $item['passing_year'] ?? '' }}"
                                           placeholder="2023"
                                           class="cv-field">
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </section>


            {{-- TAB 3: Job Experience --}}
            <section class="cv-tab-panel p-5 md:p-7"
                     data-panel="experience">

                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">

                    <div>
                        <h2 class="text-xl font-bold text-gray-800">
                            Job Experience
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            আপনার একাধিক চাকরি বা কর্ম অভিজ্ঞতা যোগ করুন।
                        </p>
                    </div>

                    <button type="button"
                            onclick="addCvItem('experience')"
                            class="px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold">

                        + অভিজ্ঞতা যোগ করুন

                    </button>

                </div>

                <div id="experienceContainer" class="space-y-4">

                    @foreach($experienceRows as $i => $item)

                        <div class="cv-repeater experience-item">

                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-bold text-gray-700">
                                    কর্ম অভিজ্ঞতা #{{ $i + 1 }}
                                </h3>

                                <button type="button"
                                        onclick="removeCvItem(this)"
                                        class="text-red-600 text-sm font-semibold">
                                    মুছে ফেলুন
                                </button>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4">

                                <div>
                                    <label class="cv-label">প্রতিষ্ঠানের নাম</label>
                                    <input type="text"
                                           name="experiences[{{ $i }}][company]"
                                           value="{{ $item['company'] ?? '' }}"
                                           placeholder="প্রতিষ্ঠানের নাম"
                                           class="cv-field">
                                </div>

                                <div>
                                    <label class="cv-label">পদবি</label>
                                    <input type="text"
                                           name="experiences[{{ $i }}][designation]"
                                           value="{{ $item['designation'] ?? '' }}"
                                           placeholder="যেমন: Software Engineer"
                                           class="cv-field">
                                </div>

                                <div>
                                    <label class="cv-label">চাকরির ধরন</label>
                                    <select name="experiences[{{ $i }}][employment_type]"
                                            class="cv-field">
                                        <option value="">নির্বাচন করুন</option>
                                        @foreach([
                                            'Full-time' => 'পূর্ণকালীন',
                                            'Part-time' => 'খণ্ডকালীন',
                                            'Contract' => 'চুক্তিভিত্তিক',
                                            'Internship' => 'ইন্টার্নশিপ',
                                            'Freelance' => 'ফ্রিল্যান্স',
                                        ] as $value => $label)
                                            <option value="{{ $value }}"
                                                @selected(($item['employment_type'] ?? '') == $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="cv-label">শুরুর তারিখ</label>
                                    <input type="date"
                                           name="experiences[{{ $i }}][start_date]"
                                           value="{{ $item['start_date'] ?? '' }}"
                                           class="cv-field">
                                </div>

                                <div>
                                    <label class="cv-label">শেষের তারিখ</label>
                                    <input type="date"
                                           name="experiences[{{ $i }}][end_date]"
                                           value="{{ $item['end_date'] ?? '' }}"
                                           class="cv-field">
                                </div>

                                <div class="flex items-center pt-6">
                                    <label class="flex items-center gap-2 text-sm text-gray-700">
                                        <input type="hidden"
                                               name="experiences[{{ $i }}][currently_working]"
                                               value="0">

                                        <input type="checkbox"
                                               name="experiences[{{ $i }}][currently_working]"
                                               value="1"
                                               @checked(!empty($item['currently_working']))
                                               class="rounded border-gray-300 text-blue-600">

                                        বর্তমানে এখানে কর্মরত
                                    </label>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="cv-label">দায়িত্ব ও কাজের বিবরণ</label>
                                    <textarea name="experiences[{{ $i }}][description]"
                                              rows="4"
                                              placeholder="আপনার দায়িত্ব, কাজ ও অর্জন লিখুন..."
                                              class="cv-field">{{ $item['description'] ?? '' }}</textarea>
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </section>


            {{-- TAB 4: Skills --}}
            <section class="cv-tab-panel p-5 md:p-7"
                     data-panel="skills">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        Skills & Online Profiles
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        আপনার দক্ষতা ও অনলাইন প্রোফাইল যোগ করুন।
                    </p>
                </div>

                <div class="space-y-5">

                    <div>
                        <label class="cv-label">দক্ষতা</label>

                        <textarea name="skills"
                                  rows="5"
                                  placeholder="PHP, Laravel, MySQL, Communication, Teamwork..."
                                  class="cv-field">{{ old('skills', $data['skills'] ?? '') }}</textarea>

                        <p class="text-xs text-gray-400 mt-1">
                            প্রতিটি দক্ষতা কমা দিয়ে আলাদা করুন।
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="cv-label">Portfolio URL</label>
                            <input type="url"
                                   name="portfolio_url"
                                   value="{{ old('portfolio_url', $data['portfolio_url'] ?? '') }}"
                                   placeholder="https://example.com"
                                   class="cv-field">
                        </div>

                        <div>
                            <label class="cv-label">LinkedIn Profile</label>
                            <input type="url"
                                   name="linkedin_url"
                                   value="{{ old('linkedin_url', $data['linkedin_url'] ?? '') }}"
                                   placeholder="https://linkedin.com/in/..."
                                   class="cv-field">
                        </div>

                    </div>

                </div>

            </section>


            {{-- TAB 5: Additional --}}
            <section class="cv-tab-panel p-5 md:p-7"
                     data-panel="additional">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        অতিরিক্ত যোগ্যতা
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        প্রয়োজন অনুযায়ী Certification, Special Qualification ও Training যোগ করুন। সবগুলো Optional।
                    </p>
                </div>


                {{-- Certifications --}}
                <div class="mb-8">

                    <div class="flex flex-wrap justify-between items-center gap-3 mb-4">

                        <div>
                            <h3 class="font-bold text-gray-800">
                                Professional Certification
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                অর্জিত সার্টিফিকেট বা পেশাগত সনদ।
                            </p>
                        </div>

                        <button type="button"
                                onclick="addCvItem('certification')"
                                class="px-3 py-2 bg-blue-50 text-blue-700 rounded-lg text-sm font-semibold">
                            + Certification যোগ করুন
                        </button>

                    </div>

                    <div id="certificationContainer" class="space-y-4">

                        @foreach($certificationRows as $i => $item)

                            <div class="cv-repeater">

                                <div class="flex justify-between mb-4">
                                    <strong class="text-sm">Certification #{{ $i + 1 }}</strong>
                                    <button type="button"
                                            onclick="removeCvItem(this)"
                                            class="text-sm text-red-600 font-semibold">
                                        মুছে ফেলুন
                                    </button>
                                </div>

                                <div class="grid md:grid-cols-2 gap-4">

                                    <div>
                                        <label class="cv-label">সার্টিফিকেশনের নাম</label>
                                        <input type="text"
                                               name="certifications[{{ $i }}][name]"
                                               value="{{ $item['name'] ?? '' }}"
                                               class="cv-field">
                                    </div>

                                    <div>
                                        <label class="cv-label">প্রদানকারী প্রতিষ্ঠান</label>
                                        <input type="text"
                                               name="certifications[{{ $i }}][organization]"
                                               value="{{ $item['organization'] ?? '' }}"
                                               class="cv-field">
                                    </div>

                                    <div>
                                        <label class="cv-label">প্রাপ্তির তারিখ</label>
                                        <input type="date"
                                               name="certifications[{{ $i }}][issue_date]"
                                               value="{{ $item['issue_date'] ?? '' }}"
                                               class="cv-field">
                                    </div>

                                    <div>
                                        <label class="cv-label">Credential ID</label>
                                        <input type="text"
                                               name="certifications[{{ $i }}][credential_id]"
                                               value="{{ $item['credential_id'] ?? '' }}"
                                               class="cv-field">
                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- Special Qualifications --}}
                <div class="mb-8">

                    <div class="flex flex-wrap justify-between items-center gap-3 mb-4">

                        <div>
                            <h3 class="font-bold text-gray-800">
                                Special Qualification
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                বিশেষ যোগ্যতা, অর্জন বা অন্যান্য দক্ষতা।
                            </p>
                        </div>

                        <button type="button"
                                onclick="addCvItem('qualification')"
                                class="px-3 py-2 bg-blue-50 text-blue-700 rounded-lg text-sm font-semibold">
                            + যোগ করুন
                        </button>

                    </div>

                    <div id="qualificationContainer" class="space-y-4">

                        @foreach($qualificationRows as $i => $item)

                            <div class="cv-repeater">

                                <div class="flex justify-between mb-4">
                                    <strong class="text-sm">Qualification #{{ $i + 1 }}</strong>
                                    <button type="button"
                                            onclick="removeCvItem(this)"
                                            class="text-sm text-red-600 font-semibold">
                                        মুছে ফেলুন
                                    </button>
                                </div>

                                <div class="space-y-4">

                                    <div>
                                        <label class="cv-label">যোগ্যতার নাম</label>
                                        <input type="text"
                                               name="special_qualifications[{{ $i }}][title]"
                                               value="{{ $item['title'] ?? '' }}"
                                               class="cv-field">
                                    </div>

                                    <div>
                                        <label class="cv-label">বিস্তারিত</label>
                                        <textarea name="special_qualifications[{{ $i }}][description]"
                                                  rows="3"
                                                  class="cv-field">{{ $item['description'] ?? '' }}</textarea>
                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- Training --}}
                <div>

                    <div class="flex flex-wrap justify-between items-center gap-3 mb-4">

                        <div>
                            <h3 class="font-bold text-gray-800">
                                Training
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                সম্পন্ন করা প্রশিক্ষণের তথ্য।
                            </p>
                        </div>

                        <button type="button"
                                onclick="addCvItem('training')"
                                class="px-3 py-2 bg-blue-50 text-blue-700 rounded-lg text-sm font-semibold">
                            + Training যোগ করুন
                        </button>

                    </div>

                    <div id="trainingContainer" class="space-y-4">

                        @foreach($trainingRows as $i => $item)

                            <div class="cv-repeater">

                                <div class="flex justify-between mb-4">
                                    <strong class="text-sm">Training #{{ $i + 1 }}</strong>
                                    <button type="button"
                                            onclick="removeCvItem(this)"
                                            class="text-sm text-red-600 font-semibold">
                                        মুছে ফেলুন
                                    </button>
                                </div>

                                <div class="grid md:grid-cols-2 gap-4">

                                    <div>
                                        <label class="cv-label">প্রশিক্ষণের নাম</label>
                                        <input type="text"
                                               name="trainings[{{ $i }}][name]"
                                               value="{{ $item['name'] ?? '' }}"
                                               class="cv-field">
                                    </div>

                                    <div>
                                        <label class="cv-label">প্রশিক্ষণ প্রতিষ্ঠান</label>
                                        <input type="text"
                                               name="trainings[{{ $i }}][organization]"
                                               value="{{ $item['organization'] ?? '' }}"
                                               class="cv-field">
                                    </div>

                                    <div>
                                        <label class="cv-label">সময়কাল</label>
                                        <input type="text"
                                               name="trainings[{{ $i }}][duration]"
                                               value="{{ $item['duration'] ?? '' }}"
                                               placeholder="যেমন: ৩ মাস"
                                               class="cv-field">
                                    </div>

                                    <div>
                                        <label class="cv-label">বছর</label>
                                        <input type="number"
                                               name="trainings[{{ $i }}][year]"
                                               value="{{ $item['year'] ?? '' }}"
                                               placeholder="2025"
                                               class="cv-field">
                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </section>


            {{-- TAB 6: Privacy --}}
            <section class="cv-tab-panel p-5 md:p-7"
                     data-panel="privacy">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        CV Privacy
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        আপনার CV-এর গোপনীয়তা নির্ধারণ করুন।
                    </p>
                </div>

                <div class="space-y-4">

                    <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 cursor-pointer">

                        <input type="radio"
                               name="cv_visibility"
                               value="private"
                               class="mt-1"
                               @checked(old('cv_visibility', $data['cv_visibility'] ?? 'private') === 'private')>

                        <span>
                            <strong class="block text-gray-800">
                                Private — ব্যক্তিগত
                            </strong>

                            <span class="block text-sm text-gray-500 mt-1">
                                শুধু আপনি CV দেখতে ও PDF করতে পারবেন।
                            </span>
                        </span>

                    </label>

                    <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 cursor-pointer">

                        <input type="radio"
                               name="cv_visibility"
                               value="public"
                               class="mt-1"
                               @checked(old('cv_visibility', $data['cv_visibility'] ?? 'private') === 'public')>

                        <span>
                            <strong class="block text-gray-800">
                                Public — নিয়োগদাতাদের জন্য উন্মুক্ত
                            </strong>

                            <span class="block text-sm text-gray-500 mt-1">
                                ভবিষ্যতে নিয়োগদাতাদের CV Search-এ আপনার CV দেখানোর অনুমতি থাকবে।
                            </span>
                        </span>

                    </label>

                </div>

            </section>


            {{-- Bottom Actions --}}
            <div class="p-5 md:p-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between gap-3">

                <button type="button"
                        id="previousTab"
                        class="px-5 py-3 border border-slate-300 rounded-xl text-gray-700 font-semibold">
                    ← পূর্ববর্তী
                </button>

                <div class="flex flex-col sm:flex-row gap-3">

                    <a href="{{ route('dashboard.job-seeker.cv-builder.print') }}"
                       target="_blank"
                       class="px-5 py-3 border border-slate-300 rounded-xl text-center text-gray-700 font-semibold">
                        Preview দেখুন
                    </a>

                    <button type="submit"
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold">
                        খসড়া সংরক্ষণ করুন
                    </button>

                    <button type="button"
                            id="nextTab"
                            class="px-5 py-3 bg-gray-800 hover:bg-gray-900 text-white rounded-xl font-semibold">
                        পরবর্তী →
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>


{{-- Dynamic Repeater Templates --}}
<template id="educationTemplate">
    <div class="cv-repeater education-item">
        <div class="flex justify-between mb-4">
            <strong>নতুন শিক্ষাগত যোগ্যতা</strong>
            <button type="button" onclick="removeCvItem(this)" class="text-red-600 text-sm">মুছে ফেলুন</button>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="cv-label">ডিগ্রি / পরীক্ষার নাম</label>
                <input name="education[__INDEX__][degree]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">বিষয় / বিভাগ</label>
                <input name="education[__INDEX__][subject]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">প্রতিষ্ঠান</label>
                <input name="education[__INDEX__][institution]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">ফলাফল / GPA</label>
                <input name="education[__INDEX__][result]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">শুরুর বছর</label>
                <input type="number" name="education[__INDEX__][start_year]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">পাসের বছর</label>
                <input type="number" name="education[__INDEX__][passing_year]" class="cv-field">
            </div>
        </div>
    </div>
</template>

<template id="experienceTemplate">
    <div class="cv-repeater experience-item">
        <div class="flex justify-between mb-4">
            <strong>নতুন কর্ম অভিজ্ঞতা</strong>
            <button type="button" onclick="removeCvItem(this)" class="text-red-600 text-sm">মুছে ফেলুন</button>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="cv-label">প্রতিষ্ঠান</label>
                <input name="experiences[__INDEX__][company]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">পদবি</label>
                <input name="experiences[__INDEX__][designation]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">চাকরির ধরন</label>
                <select name="experiences[__INDEX__][employment_type]" class="cv-field">
                    <option value="">নির্বাচন করুন</option>
                    <option value="Full-time">পূর্ণকালীন</option>
                    <option value="Part-time">খণ্ডকালীন</option>
                    <option value="Contract">চুক্তিভিত্তিক</option>
                    <option value="Internship">ইন্টার্নশিপ</option>
                    <option value="Freelance">ফ্রিল্যান্স</option>
                </select>
            </div>
            <div>
                <label class="cv-label">শুরুর তারিখ</label>
                <input type="date" name="experiences[__INDEX__][start_date]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">শেষের তারিখ</label>
                <input type="date" name="experiences[__INDEX__][end_date]" class="cv-field">
            </div>
            <div class="flex items-center pt-6">
                <label class="flex items-center gap-2 text-sm">
                    <input type="hidden" name="experiences[__INDEX__][currently_working]" value="0">
                    <input type="checkbox" name="experiences[__INDEX__][currently_working]" value="1">
                    বর্তমানে কর্মরত
                </label>
            </div>
            <div class="md:col-span-2">
                <label class="cv-label">কাজের বিবরণ</label>
                <textarea name="experiences[__INDEX__][description]" rows="4" class="cv-field"></textarea>
            </div>
        </div>
    </div>
</template>

<template id="certificationTemplate">
    <div class="cv-repeater">
        <div class="flex justify-between mb-4">
            <strong>নতুন Certification</strong>
            <button type="button" onclick="removeCvItem(this)" class="text-red-600 text-sm">মুছে ফেলুন</button>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="cv-label">সার্টিফিকেটের নাম</label>
                <input name="certifications[__INDEX__][name]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">প্রদানকারী প্রতিষ্ঠান</label>
                <input name="certifications[__INDEX__][organization]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">প্রাপ্তির তারিখ</label>
                <input type="date" name="certifications[__INDEX__][issue_date]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">Credential ID</label>
                <input name="certifications[__INDEX__][credential_id]" class="cv-field">
            </div>
        </div>
    </div>
</template>

<template id="qualificationTemplate">
    <div class="cv-repeater">
        <div class="flex justify-between mb-4">
            <strong>নতুন Special Qualification</strong>
            <button type="button" onclick="removeCvItem(this)" class="text-red-600 text-sm">মুছে ফেলুন</button>
        </div>
        <div class="space-y-4">
            <div>
                <label class="cv-label">যোগ্যতার নাম</label>
                <input name="special_qualifications[__INDEX__][title]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">বিস্তারিত</label>
                <textarea name="special_qualifications[__INDEX__][description]" rows="3" class="cv-field"></textarea>
            </div>
        </div>
    </div>
</template>

<template id="trainingTemplate">
    <div class="cv-repeater">
        <div class="flex justify-between mb-4">
            <strong>নতুন Training</strong>
            <button type="button" onclick="removeCvItem(this)" class="text-red-600 text-sm">মুছে ফেলুন</button>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="cv-label">প্রশিক্ষণের নাম</label>
                <input name="trainings[__INDEX__][name]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">প্রশিক্ষণ প্রতিষ্ঠান</label>
                <input name="trainings[__INDEX__][organization]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">সময়কাল</label>
                <input name="trainings[__INDEX__][duration]" class="cv-field">
            </div>
            <div>
                <label class="cv-label">বছর</label>
                <input type="number" name="trainings[__INDEX__][year]" class="cv-field">
            </div>
        </div>
    </div>
</template>



@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | CV Tabs
    |--------------------------------------------------------------------------
    */

    const tabs = [...document.querySelectorAll('.cv-tab')];
    const panels = [...document.querySelectorAll('.cv-tab-panel')];
    const activeTabInput = document.getElementById('activeTabInput');

    const previousButton = document.getElementById('previousTab');
    const nextButton = document.getElementById('nextTab');

    let activeTab = 0;

    function showTab(index) {

        activeTab = Math.max(0, Math.min(index, tabs.length - 1));

        tabs.forEach((tab, i) => {
            tab.classList.toggle('active', i === activeTab);
        });

        panels.forEach((panel, i) => {
            panel.classList.toggle('active', i === activeTab);
        });

        // সবসময় বর্তমান Tab-এর নাম Hidden Input-এ থাকবে
        activeTabInput.value = tabs[activeTab].dataset.tab;

        previousButton.disabled = activeTab === 0;

        previousButton.classList.toggle(
            'opacity-40',
            activeTab === 0
        );

        nextButton.textContent =
            activeTab === tabs.length - 1
                ? 'শেষ ধাপ'
                : 'পরবর্তী →';
    }

    // Tab click
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', function () {
            showTab(index);
        });
    });

    // Previous
    previousButton.addEventListener('click', function () {
        showTab(activeTab - 1);
    });

    // Next
    nextButton.addEventListener('click', function () {

        if (activeTab < tabs.length - 1) {
            showTab(activeTab + 1);
        }

    });

    // পেজ লোড হলে URL অথবা Old Input থেকে Tab নির্ধারণ
const requestedTab = document.getElementById('activeTabInput')?.value || 'personal';

    const requestedIndex = tabs.findIndex(
        tab => tab.dataset.tab === requestedTab
    );

    showTab(requestedIndex >= 0 ? requestedIndex : 0);


    /*
    |--------------------------------------------------------------------------
    | Repeater Counters
    |--------------------------------------------------------------------------
    */

    const counters = {
        education: {{ count($educationRows) }},
        experience: {{ count($experienceRows) }},
        certification: {{ count($certificationRows) }},
        qualification: {{ count($qualificationRows) }},
        training: {{ count($trainingRows) }},
    };

    const repeaterConfig = {

        education: {
            template: 'educationTemplate',
            container: 'educationContainer',
            prefix: 'education'
        },

        experience: {
            template: 'experienceTemplate',
            container: 'experienceContainer',
            prefix: 'experiences'
        },

        certification: {
            template: 'certificationTemplate',
            container: 'certificationContainer',
            prefix: 'certifications'
        },

        qualification: {
            template: 'qualificationTemplate',
            container: 'qualificationContainer',
            prefix: 'special_qualifications'
        },

        training: {
            template: 'trainingTemplate',
            container: 'trainingContainer',
            prefix: 'trainings'
        }

    };


    /*
    |--------------------------------------------------------------------------
    | Auto Save Elements
    |--------------------------------------------------------------------------
    */

    const form = document.getElementById('cvForm');
    const status = document.getElementById('saveStatus');
    const indicator = document.getElementById('saveIndicator');

    let saveTimer = null;
    let saving = false;
    let pendingSave = false;


    function setSaveStatus(message, color) {

        status.textContent = message;

        indicator.className =
            'w-2.5 h-2.5 rounded-full ' + color;

    }


    /*
    |--------------------------------------------------------------------------
    | Add Repeater Item
    |--------------------------------------------------------------------------
    */

    window.addCvItem = function (type) {

        const config = repeaterConfig[type];

        if (!config) return;

        const template = document.getElementById(config.template);
        const container = document.getElementById(config.container);

        if (!template || !container) return;

        const index = counters[type]++;

        const html = template.innerHTML.replaceAll(
            '__INDEX__',
            index
        );

        container.insertAdjacentHTML('beforeend', html);

        scheduleAutoSave();

    };


    /*
    |--------------------------------------------------------------------------
    | Remove Repeater Item
    |--------------------------------------------------------------------------
    */

    window.removeCvItem = function (button) {

        const item = button.closest('.cv-repeater');

        if (!item) return;

        item.remove();

        scheduleAutoSave();

    };


    /*
    |--------------------------------------------------------------------------
    | Auto Save Request
    |--------------------------------------------------------------------------
    */

    async function saveDraft() {

        if (saving) {
            pendingSave = true;
            return;
        }

        saving = true;
        pendingSave = false;

        setSaveStatus(
            'Draft সংরক্ষণ হচ্ছে...',
            'bg-amber-500'
        );

        try {

            const formData = new FormData(form);

            // Auto Save-এ বর্তমান Tab-ই পাঠানো হবে
            formData.set(
                'active_tab',
                activeTabInput.value
            );

            const response = await fetch(form.action, {

                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },

                body: formData,

                credentials: 'same-origin',

            });

            const result = await response.json();

            if (!response.ok) {

                if (response.status === 422) {

                    setSaveStatus(
                        'কিছু তথ্য যাচাই করা প্রয়োজন।',
                        'bg-red-500'
                    );

                } else if (response.status === 419) {

                    setSaveStatus(
                        'Session শেষ হয়েছে। পেজ Refresh করুন।',
                        'bg-red-500'
                    );

                } else {

                    setSaveStatus(
                        'Draft সংরক্ষণ করা যায়নি।',
                        'bg-red-500'
                    );

                }

                return;
            }

            setSaveStatus(
                'সংরক্ষিত হয়েছে · ' + result.saved_at,
                'bg-green-500'
            );

        } catch (error) {

            console.error('CV Auto Save Error:', error);

            setSaveStatus(
                'ইন্টারনেট সংযোগ পরীক্ষা করুন।',
                'bg-red-500'
            );

        } finally {

            saving = false;

            if (pendingSave) {
                pendingSave = false;
                scheduleAutoSave();
            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Schedule Auto Save
    |--------------------------------------------------------------------------
    */

    window.scheduleAutoSave = function () {

        clearTimeout(saveTimer);

        setSaveStatus(
            'পরিবর্তন করা হয়েছে · সংরক্ষণের অপেক্ষায়...',
            'bg-amber-500'
        );

        saveTimer = setTimeout(function () {

            saveTimer = null;

            saveDraft();

        }, 1200);

    };


    /*
    |--------------------------------------------------------------------------
    | Form Change Events
    |--------------------------------------------------------------------------
    */

    form.addEventListener('input', function () {
        scheduleAutoSave();
    });

    form.addEventListener('change', function () {
        scheduleAutoSave();
    });


    /*
    |--------------------------------------------------------------------------
    | Manual Save
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', function () {

        // Manual Save-এর আগে অপেক্ষমাণ Auto Save বাতিল
        clearTimeout(saveTimer);

        saveTimer = null;

        // এখানে activeTabInput পরিবর্তন করা যাবে না।
        // Controller বর্তমান Tab থেকে পরবর্তী Tab নির্ধারণ করবে।

    });


    /*
    |--------------------------------------------------------------------------
    | Prevent accidental close during saving
    |--------------------------------------------------------------------------
    */

    window.addEventListener('beforeunload', function (event) {

        if (saving || saveTimer) {

            clearTimeout(saveTimer);

            event.preventDefault();

            event.returnValue = '';

        }

    });

});
</script>
@endsection


@endsection
