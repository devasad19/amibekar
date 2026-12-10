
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

    {{-- Basic Information --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 space-y-5">

        <h2 class="font-bold text-lg text-gray-800">ব্যবসার সুযোগের তথ্য</h2>

        <div>
            <label class="block text-sm font-semibold mb-2">
                ক্যাটাগরি <span class="text-red-500">*</span>
            </label>

            <select name="category_id" required
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5">
                <option value="">ক্যাটাগরি নির্বাচন করুন</option>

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

            <input type="text" name="title"
                   value="{{ $value('title') }}"
                   maxlength="200" required
                   placeholder="যেমন: ময়মনসিংহ অঞ্চলে ডিলার নিয়োগ দেওয়া হবে"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2.5">

            @error('title')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">
                সংক্ষিপ্ত বিবরণ
            </label>

            <input type="text" name="short_description"
                   value="{{ $value('short_description') }}"
                   maxlength="500"
                   placeholder="এক লাইনে সুযোগটির পরিচিতি"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2.5">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">
                বিস্তারিত বিবরণ <span class="text-red-500">*</span>
            </label>

            <textarea name="description" rows="7" required
                      placeholder="ব্যবসার সুযোগ, শর্ত, দায়িত্ব ও অন্যান্য তথ্য বিস্তারিত লিখুন..."
                      class="w-full rounded-xl border border-gray-300 px-3 py-2.5">{{ $value('description') }}</textarea>

            @error('description')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">এলাকা / অবস্থান</label>

            <input type="text" name="location"
                   value="{{ $value('location') }}"
                   placeholder="যেমন: ময়মনসিংহ, বাংলাদেশ"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2.5">
        </div>

    </div>

    {{-- Investment --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 space-y-5">

        <h2 class="font-bold text-lg text-gray-800">বিনিয়োগ সংক্রান্ত তথ্য</h2>

        <label class="flex items-center gap-3">
            <input type="checkbox" name="investment_required"
                   value="1"
                   @checked($value('investment_required', false))
                   class="rounded border-gray-300 text-emerald-600">

            <span class="text-sm font-medium text-gray-700">
                এই সুযোগের জন্য বিনিয়োগ প্রয়োজন
            </span>
        </label>

        <div class="grid md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    সর্বনিম্ন বিনিয়োগ (৳)
                </label>

                <input type="number" name="investment_min"
                       value="{{ $value('investment_min') }}"
                       min="0" step="0.01"
                       placeholder="যেমন: 50000"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    সর্বোচ্চ বিনিয়োগ (৳)
                </label>

                <input type="number" name="investment_max"
                       value="{{ $value('investment_max') }}"
                       min="0" step="0.01"
                       placeholder="যেমন: 200000"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2.5">
            </div>

        </div>

        <p class="text-xs text-gray-500">
            বিনিয়োগের পরিমাণ নির্দিষ্ট না থাকলে ফাঁকা রাখতে পারবেন।
        </p>

    </div>

    {{-- Application --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 space-y-4">

        <h2 class="font-bold text-lg text-gray-800">আবেদন সংক্রান্ত তথ্য</h2>

        <div>
            <label class="block text-sm font-semibold mb-2">
                আবেদনের শেষ তারিখ
            </label>

            <input type="date" name="application_deadline"
                   value="{{ $value('application_deadline') ? \Illuminate\Support\Carbon::parse($value('application_deadline'))->format('Y-m-d') : '' }}"
                   min="{{ now()->format('Y-m-d') }}"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2.5">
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

    <div class="flex justify-end gap-3">

        <a href="{{ route('dashboard.entrepreneur.opportunities.index') }}"
           class="px-5 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold">
            ফিরে যান
        </a>

        <button type="submit"
                class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
            সংরক্ষণ করুন
        </button>

    </div>

</div>
