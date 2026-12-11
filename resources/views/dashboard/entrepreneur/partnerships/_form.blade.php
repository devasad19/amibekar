
@php
    $post = $businessPost ?? null;

    $value = function ($key, $default = '') use ($post) {
        return old($key, $post->{$key} ?? $default);
    };
@endphp

<div class="space-y-6">

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
            <p class="font-semibold text-red-700 mb-2">
                অনুগ্রহ করে নিচের ভুলগুলো সংশোধন করুন।
            </p>
            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Partnership Information --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 space-y-5">

        <h2 class="font-bold text-lg text-gray-800">
            সহযোগিতার তথ্য
        </h2>

        <div>
            <label class="block text-sm font-semibold mb-2">
                সহযোগিতার ধরন <span class="text-red-500">*</span>
            </label>

            <select name="category_id" required
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5">
                <option value="">সহযোগিতার ধরন নির্বাচন করুন</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected((string) $value('category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">
                শিরোনাম <span class="text-red-500">*</span>
            </label>

            <input type="text"
                   name="title"
                   value="{{ $value('title') }}"
                   maxlength="200"
                   required
                   placeholder="যেমন: ব্যবসা পরিচালনার জন্য একজন দক্ষ পার্টনার প্রয়োজন"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2.5">

            @error('title')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">
                সংক্ষিপ্ত বিবরণ
            </label>

            <input type="text"
                   name="short_description"
                   value="{{ $value('short_description') }}"
                   maxlength="500"
                   placeholder="এক লাইনে সহযোগিতার বিষয়টি লিখুন"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2.5">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">
                বিস্তারিত বিবরণ <span class="text-red-500">*</span>
            </label>

            <textarea name="description"
                      rows="8"
                      required
                      maxlength="20000"
                      placeholder="আপনার ব্যবসার পরিচিতি, কী ধরনের পার্টনার প্রয়োজন, পার্টনারের দায়িত্ব, বিনিয়োগ বা দক্ষতার প্রয়োজনীয়তা এবং লাভ-লোকসান বণ্টনের প্রস্তাব বিস্তারিত লিখুন..."
                      class="w-full rounded-xl border border-gray-300 px-3 py-2.5">{{ $value('description') }}</textarea>

            @error('description')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">
                ব্যবসার অবস্থান
            </label>

            <input type="text"
                   name="location"
                   value="{{ $value('location') }}"
                   maxlength="255"
                   placeholder="যেমন: ময়মনসিংহ, বাংলাদেশ"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2.5">
        </div>

        
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 space-y-5">

 {{-- যোগাযোগের তথ্য --}}
{{-- যোগাযোগের তথ্য --}}
<div class="col-span-full mt-5">
    <div class="border border-emerald-300 bg-emerald-50 rounded-xl p-4">
        <h3 class="font-semibold text-gray-800">
            পোস্টদাতার যোগাযোগের তথ্য
        </h3>

        <p class="text-sm text-gray-600 mt-1">
            এই তথ্য পাবলিক পোস্টে দেখানো হবে না।
            আপনার আবেদন গৃহীত হলে আবেদনকারী তার ড্যাশবোর্ড থেকে
            যোগাযোগের তথ্য দেখতে পারবেন।
        </p>
    </div>
</div>

{{-- Contact Fields --}}
<div class="col-span-full grid grid-cols-1 md:grid-cols-2 gap-4">

    {{-- যোগাযোগকারীর নাম --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            যোগাযোগকারীর নাম
        </label>

        <input
            type="text"
            name="contact_name"
            value="{{ $value('contact_name') }}"
            maxlength="150"
            class="block w-full border border-gray-400 rounded-lg px-3 py-2.5 bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
            placeholder="নাম লিখুন"
        >

        @error('contact_name')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- মোবাইল নম্বর --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            মোবাইল নম্বর
        </label>

        <input
            type="text"
            name="contact_phone"
            value="{{ $value('contact_phone') }}"
            maxlength="30"
            class="block w-full border border-gray-400 rounded-lg px-3 py-2.5 bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
            placeholder="01XXXXXXXXX"
        >

        @error('contact_phone')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- WhatsApp নম্বর --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            WhatsApp নম্বর
        </label>

        <input
            type="text"
            name="contact_whatsapp"
            value="{{ $value('contact_whatsapp') }}"
            maxlength="30"
            class="block w-full border border-gray-400 rounded-lg px-3 py-2.5 bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
            placeholder="WhatsApp নম্বর (ঐচ্ছিক)"
        >

        @error('contact_whatsapp')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- ইমেইল --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            ইমেইল
        </label>

        <input
            type="email"
            name="contact_email"
            value="{{ $value('contact_email') }}"
            maxlength="150"
            class="block w-full border border-gray-400 rounded-lg px-3 py-2.5 bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none"
            placeholder="ইমেইল (ঐচ্ছিক)"
        >

        @error('contact_email')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>

    </div>

    {{-- Investment --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 space-y-5">

        <h2 class="font-bold text-lg text-gray-800">
            পুঁজি ও বিনিয়োগের তথ্য
        </h2>

        <label class="flex items-center gap-3">
            <input type="checkbox"
                   name="investment_required"
                   value="1"
                   @checked($value('investment_required', false))
                   class="rounded border-gray-300 text-emerald-600">

            <span class="text-sm font-medium text-gray-700">
                এই সহযোগিতার জন্য আর্থিক বিনিয়োগ প্রয়োজন
            </span>
        </label>

        <div class="grid md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    সর্বনিম্ন বিনিয়োগ (৳)
                </label>

                <input type="number"
                       name="investment_min"
                       value="{{ $value('investment_min') }}"
                       min="0"
                       step="0.01"
                       placeholder="যেমন: 100000"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2.5">

                @error('investment_min')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    সর্বোচ্চ বিনিয়োগ (৳)
                </label>

                <input type="number"
                       name="investment_max"
                       value="{{ $value('investment_max') }}"
                       min="0"
                       step="0.01"
                       placeholder="যেমন: 500000"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2.5">

                @error('investment_max')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <p class="text-xs text-gray-500">
            বিনিয়োগের নির্দিষ্ট পরিমাণ জানা না থাকলে ফাঁকা রাখতে পারবেন।
        </p>

    </div>

    {{-- Application --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 space-y-4">

        <h2 class="font-bold text-lg text-gray-800">
            আবেদন সংক্রান্ত তথ্য
        </h2>

        <div>
            <label class="block text-sm font-semibold mb-2">
                আবেদনের শেষ তারিখ
            </label>

            <input type="date"
                   name="application_deadline"
                   value="{{ $value('application_deadline') ? \Illuminate\Support\Carbon::parse($value('application_deadline'))->format('Y-m-d') : '' }}"
                   min="{{ now()->format('Y-m-d') }}"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2.5">

            @error('application_deadline')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>

    {{-- Status --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6">

        <label class="block text-sm font-semibold mb-2">
            প্রকাশের অবস্থা
        </label>

        <select name="status" required
                class="w-full rounded-xl border border-gray-300 px-3 py-2.5">

            <option value="draft"
                @selected($value('status', 'draft') === 'draft')>
                খসড়া
            </option>

            <option value="published"
                @selected($value('status') === 'published')>
                প্রকাশ করুন
            </option>

            <option value="paused"
                @selected($value('status') === 'paused')>
                সাময়িক বন্ধ
            </option>

        </select>

    </div>

    {{-- Buttons --}}
    <div class="flex justify-end gap-3">

        <a href="{{ route('dashboard.entrepreneur.partnerships.index') }}"
           class="px-5 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold">
            ফিরে যান
        </a>

        <button type="submit"
                class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
            সংরক্ষণ করুন
        </button>

    </div>

</div>
