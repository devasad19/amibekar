
@php
    $editing = isset($job) && $job;

    $requirementsValue = old(
        'requirements_text',
        $editing ? implode("\n", $job->requirements ?? []) : ''
    );

    $benefitsValue = old(
        'benefits_text',
        $editing ? implode("\n", $job->benefits ?? []) : ''
    );

    $value = fn ($field, $default = '') =>
        old($field, $editing ? ($job->{$field} ?? $default) : $default);

    /*
    |--------------------------------------------------------------------------
    | Category Options
    |--------------------------------------------------------------------------
    | Parent category এবং child category দুটোই Seeder থেকে আসবে।
    | Child category থাকলে সেটি Parent > Child আকারে দেখানো হবে।
    */

    $categoryMap = $categories->keyBy('id');

    $childCategories = $categories->whereNotNull('parent_id');

    $categoryOptions = $childCategories->isNotEmpty()
        ? $childCategories
        : $categories;

    /*
    |--------------------------------------------------------------------------
    | Manual Dropdown Options
    |--------------------------------------------------------------------------
    */

    $employmentTypes = [
        'full_time' => 'পূর্ণকালীন',
        'part_time' => 'খণ্ডকালীন',
        'contract' => 'চুক্তিভিত্তিক',
        'internship' => 'ইন্টার্নশিপ',
        'temporary' => 'অস্থায়ী',
    ];

    $workplaceTypes = [
        'onsite' => 'প্রতিষ্ঠানে উপস্থিত থেকে',
        'remote' => 'সম্পূর্ণ অনলাইন / রিমোট',
        'hybrid' => 'অফিস ও রিমোট উভয়',
    ];

    $salaryPeriods = [
        'monthly' => 'মাসিক',
        'yearly' => 'বার্ষিক',
        'weekly' => 'সাপ্তাহিক',
        'daily' => 'দৈনিক',
        'hourly' => 'ঘণ্টাভিত্তিক',
    ];

    $genderOptions = [
        'any' => 'নারী ও পুরুষ উভয়',
        'male' => 'পুরুষ',
        'female' => 'নারী',
    ];

    $applicationMethods = [
        'platform' => 'Amibekar-এর মাধ্যমে আবেদন',
        'email' => 'ইমেইলের মাধ্যমে আবেদন',
        'external' => 'বাইরের ওয়েবসাইটের মাধ্যমে আবেদন',
    ];
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6">

    @csrf

    @if($method === 'PUT')
        @method('PUT')
    @endif

    {{-- Basic Information --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-6 space-y-5">

        <div>
            <h2 class="text-lg font-bold text-gray-900">
                চাকরির সাধারণ তথ্য
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                পদের নাম, বিভাগ ও চাকরির বিবরণ দিন।
            </p>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                পদের নাম <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                name="title"
                value="{{ $value('title') }}"
                required
                placeholder="যেমন: অফিস সহকারী"
                class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
            >

            @error('title')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Category --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    চাকরির বিভাগ
                </label>

                <select
                    name="category_id"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >
                    <option value="">বিভাগ নির্বাচন করুন</option>

                    @foreach($categoryOptions as $category)
                        @php
                            $parentName = $category->parent_id
                                ? ($categoryMap->get($category->parent_id)?->name ?? '')
                                : '';
                        @endphp

                        <option
                            value="{{ $category->id }}"
                            @selected((string) $value('category_id') === (string) $category->id)
                        >
                            {{ $parentName ? $parentName . ' — ' : '' }}{{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Location --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    কর্মস্থল
                </label>

                <select
                    name="location_id"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >
                    <option value="">জেলা / এলাকা নির্বাচন করুন</option>

                    @foreach($locations as $location)
                        <option
                            value="{{ $location->id }}"
                            @selected((string) $value('location_id') === (string) $location->id)
                        >
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>

                @error('location_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                চাকরির বিস্তারিত বিবরণ <span class="text-red-500">*</span>
            </label>

            <textarea
                name="description"
                rows="7"
                required
                placeholder="চাকরির দায়িত্ব, কাজের পরিবেশ ও অন্যান্য বিস্তারিত লিখুন..."
                class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-indigo-500"
            >{{ $value('description') }}</textarea>

            @error('description')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

    </section>

    {{-- Job Type and Qualification --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-6 space-y-5">

        <h2 class="text-lg font-bold text-gray-900">
            চাকরির ধরন ও যোগ্যতা
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Employment Type --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    চাকরির ধরন <span class="text-red-500">*</span>
                </label>

                <select
                    name="employment_type"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >
                    <option value="">নির্বাচন করুন</option>

                    @foreach($employmentTypes as $key => $label)
                        <option
                            value="{{ $key }}"
                            @selected($value('employment_type') === $key)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                @error('employment_type')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Workplace Type --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    কাজের স্থান <span class="text-red-500">*</span>
                </label>

                <select
                    name="workplace_type"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >
                    @foreach($workplaceTypes as $key => $label)
                        <option
                            value="{{ $key }}"
                            @selected($value('workplace_type', 'onsite') === $key)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                @error('workplace_type')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Education --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    শিক্ষাগত যোগ্যতা
                </label>

                <input
                    type="text"
                    name="education_level"
                    value="{{ $value('education_level') }}"
                    placeholder="যেমন: এসএসসি / এইচএসসি / স্নাতক"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('education_level')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Vacancies --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    প্রয়োজনীয় কর্মী সংখ্যা <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    name="vacancies"
                    min="1"
                    value="{{ $value('vacancies', 1) }}"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('vacancies')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Minimum Experience --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    সর্বনিম্ন অভিজ্ঞতা (বছর)
                </label>

                <input
                    type="number"
                    name="experience_min_years"
                    min="0"
                    value="{{ $value('experience_min_years') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('experience_min_years')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Maximum Experience --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    সর্বোচ্চ অভিজ্ঞতা (বছর)
                </label>

                <input
                    type="number"
                    name="experience_max_years"
                    min="0"
                    value="{{ $value('experience_max_years') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('experience_max_years')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Minimum Age --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    সর্বনিম্ন বয়স
                </label>

                <input
                    type="number"
                    name="age_min"
                    min="14"
                    value="{{ $value('age_min') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('age_min')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Maximum Age --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    সর্বোচ্চ বয়স
                </label>

                <input
                    type="number"
                    name="age_max"
                    min="14"
                    value="{{ $value('age_max') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('age_max')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gender --}}
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    লিঙ্গ
                </label>

                <select
                    name="gender_preference"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >
                    @foreach($genderOptions as $key => $label)
                        <option
                            value="{{ $key }}"
                            @selected($value('gender_preference', 'any') === $key)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                @error('gender_preference')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Requirements --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                প্রার্থীর প্রয়োজনীয় দক্ষতা ও শর্ত
            </label>

            <textarea
                name="requirements_text"
                rows="5"
                placeholder="প্রতিটি শর্ত আলাদা লাইনে লিখুন..."
                class="w-full rounded-xl border border-gray-300 px-4 py-3"
            >{{ $requirementsValue }}</textarea>

            <p class="text-xs text-gray-500 mt-1">
                প্রতিটি শর্ত নতুন লাইনে লিখুন।
            </p>

            @error('requirements_text')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Benefits --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                সুযোগ-সুবিধা
            </label>

            <textarea
                name="benefits_text"
                rows="4"
                placeholder="যেমন: বোনাস, যাতায়াত ভাতা, প্রশিক্ষণ..."
                class="w-full rounded-xl border border-gray-300 px-4 py-3"
            >{{ $benefitsValue }}</textarea>

            @error('benefits_text')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

    </section>

    {{-- Salary --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-6 space-y-5">

        <h2 class="text-lg font-bold text-gray-900">
            বেতন ও পারিশ্রমিক
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Minimum Salary --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    সর্বনিম্ন বেতন (টাকা)
                </label>

                <input
                    type="number"
                    name="salary_min"
                    min="0"
                    step="0.01"
                    value="{{ $value('salary_min') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('salary_min')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Maximum Salary --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    সর্বোচ্চ বেতন (টাকা)
                </label>

                <input
                    type="number"
                    name="salary_max"
                    min="0"
                    step="0.01"
                    value="{{ $value('salary_max') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('salary_max')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Salary Period --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    বেতনের সময়কাল
                </label>

                <select
                    name="salary_period"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >
                    <option value="">নির্বাচন করুন</option>

                    @foreach($salaryPeriods as $key => $label)
                        <option
                            value="{{ $key }}"
                            @selected($value('salary_period') === $key)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                @error('salary_period')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Negotiable --}}
            <div class="flex items-center gap-3 pt-7">
                <input
                    type="hidden"
                    name="salary_negotiable"
                    value="0"
                >

                <input
                    type="checkbox"
                    id="salary_negotiable"
                    name="salary_negotiable"
                    value="1"
                    @checked((bool) $value('salary_negotiable', false))
                    class="w-5 h-5 rounded border-gray-300 text-indigo-600"
                >

                <label for="salary_negotiable" class="text-sm text-gray-700">
                    বেতন আলোচনা সাপেক্ষে
                </label>
            </div>

        </div>

    </section>

    {{-- Application --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-6 space-y-5">

        <h2 class="text-lg font-bold text-gray-900">
            আবেদন ও যোগাযোগের তথ্য
        </h2>

        {{-- Application Method --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                আবেদন গ্রহণের পদ্ধতি <span class="text-red-500">*</span>
            </label>

            <select
                name="application_method"
                id="application_method"
                required
                class="w-full rounded-xl border border-gray-300 px-4 py-3"
            >
                @foreach($applicationMethods as $key => $label)
                    <option
                        value="{{ $key }}"
                        @selected($value('application_method', 'platform') === $key)
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            @error('application_method')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div id="email_field">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                আবেদন গ্রহণের ইমেইল
            </label>

            <input
                type="email"
                name="application_email"
                id="application_email"
                value="{{ $value('application_email') }}"
                placeholder="hr@example.com"
                class="w-full rounded-xl border border-gray-300 px-4 py-3"
            >

            @error('application_email')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- External URL --}}
        <div id="url_field">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                আবেদন লিংক
            </label>

            <input
                type="url"
                name="application_url"
                id="application_url"
                value="{{ $value('application_url') }}"
                placeholder="https://example.com/apply"
                class="w-full rounded-xl border border-gray-300 px-4 py-3"
            >

            @error('application_url')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Instructions --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                আবেদন করার নির্দেশনা
            </label>

            <textarea
                name="application_instructions"
                rows="3"
                class="w-full rounded-xl border border-gray-300 px-4 py-3"
                placeholder="প্রার্থীরা কীভাবে আবেদন করবেন তা লিখুন..."
            >{{ $value('application_instructions') }}</textarea>

            @error('application_instructions')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Contact Person --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    যোগাযোগের ব্যক্তির নাম
                </label>

                <input
                    type="text"
                    name="contact_person"
                    value="{{ $value('contact_person') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('contact_person')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Contact Phone --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    যোগাযোগের ফোন নম্বর
                </label>

                <input
                    type="text"
                    name="contact_phone"
                    value="{{ $value('contact_phone') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3"
                >

                @error('contact_phone')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

    </section>

    {{-- Deadline --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-6">

        <label class="block text-sm font-semibold text-gray-700 mb-2">
            আবেদনের শেষ তারিখ
        </label>

        <input
            type="date"
            name="application_deadline"
            value="{{ $value('application_deadline') ? \Illuminate\Support\Carbon::parse($value('application_deadline'))->format('Y-m-d') : '' }}"
            min="{{ now()->toDateString() }}"
            class="w-full sm:max-w-md rounded-xl border border-gray-300 px-4 py-3"
        >

        @error('application_deadline')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror

    </section>

    {{-- Submit --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-6">

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4">
                <p class="font-semibold text-red-700">
                    কিছু তথ্য সঠিকভাবে পূরণ করা হয়নি।
                </p>
                <p class="text-sm text-red-600 mt-1">
                    লাল চিহ্নিত Field-গুলো সংশোধন করুন।
                </p>
            </div>
        @endif

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <button
                type="submit"
                name="submit_action"
                value="draft"
                class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50"
            >
                খসড়া সংরক্ষণ
            </button>

            <button
                type="submit"
                name="submit_action"
                value="review"
                class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700"
            >
                পর্যালোচনার জন্য জমা দিন
            </button>

        </div>

    </section>

</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const method = document.getElementById('application_method');

    const emailField = document.getElementById('email_field');
    const urlField = document.getElementById('url_field');

    const emailInput = document.getElementById('application_email');
    const urlInput = document.getElementById('application_url');

    function updateApplicationFields() {

        const selectedMethod = method.value;

        const showEmail = selectedMethod === 'email';
        const showUrl = selectedMethod === 'external';

        emailField.classList.toggle('hidden', !showEmail);
        urlField.classList.toggle('hidden', !showUrl);

        emailInput.required = showEmail;
        urlInput.required = showUrl;
    }

    method.addEventListener('change', updateApplicationFields);

    updateApplicationFields();

});
</script>
@endpush
