
@php
    $value = function ($key, $default = '') use ($product) {
        return old($key, $product->{$key} ?? $default);
    };
@endphp

<style>
    input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
    select,
    textarea {
        border: 1px solid #d1d5db !important;
        border-radius: 0.75rem;
        background-color: #fff;
        padding: 10px 12px;
        color: #1f2937;
        width: 100%;
    }

    input:focus,
    select:focus,
    textarea:focus {
        border-color: #10b981 !important;
        outline: none;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.12);
    }
</style>

<div class="space-y-6">

    {{-- Basic Information --}}
    <div class="bg-white border rounded-2xl p-5 md:p-6 space-y-5">

        <h2 class="font-bold text-lg text-gray-800">
            পণ্য ও সেবার তথ্য
        </h2>

        <div class="grid md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    পণ্য/সেবার নাম <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ $value('name') }}"
                    required
                    maxlength="180"
                    placeholder="নাম লিখুন"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >

                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div>
                <label class="block text-sm font-semibold mb-2">
                    ধরন <span class="text-red-500">*</span>
                </label>

                <select
                    name="item_type"
                    id="itemType"
                    required
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >
                    <option value="product" @selected($value('item_type', 'product') === 'product')>
                        পণ্য
                    </option>

                    <option value="service" @selected($value('item_type') === 'service')>
                        সেবা
                    </option>
                </select>
            </div>


            <div>
                <label class="block text-sm font-semibold mb-2">
                    ক্যাটাগরি
                </label>

                <select
                    name="category_id"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >
                    <option value="">ক্যাটাগরি নির্বাচন করুন</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected((string) $value('category_id') === (string) $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @if($categories->isEmpty())
                    <p class="text-xs text-amber-600 mt-2">
                        এখনো কোনো ক্যাটাগরি তৈরি করা হয়নি।
                    </p>
                @endif

                @error('category_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div>
                <label class="block text-sm font-semibold mb-2">
                    পণ্য কোড / SKU
                </label>

                <input
                    type="text"
                    name="sku"
                    value="{{ $value('sku') }}"
                    maxlength="80"
                    placeholder="যেমন: PRD-001"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >
            </div>


            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">
                    সংক্ষিপ্ত বিবরণ
                </label>

                <input
                    type="text"
                    name="short_description"
                    value="{{ $value('short_description') }}"
                    maxlength="500"
                    placeholder="এক লাইনে পণ্য/সেবার পরিচিতি"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >
            </div>


            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">
                    বিস্তারিত বিবরণ
                </label>

                <textarea
                    name="description"
                    rows="5"
                    maxlength="15000"
                    placeholder="পণ্য বা সেবার বিস্তারিত লিখুন..."
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >{{ $value('description') }}</textarea>
            </div>

        </div>

    </div>


    {{-- Pricing --}}
    <div class="bg-white border rounded-2xl p-5 md:p-6 space-y-5">

        <h2 class="font-bold text-lg text-gray-800">
            মূল্য ও বিক্রয় সংক্রান্ত তথ্য
        </h2>

        <div class="grid md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    মূল্য নির্ধারণের ধরন
                </label>

                <select
                    name="pricing_type"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >
                    <option value="fixed" @selected($value('pricing_type', 'fixed') === 'fixed')>
                        নির্দিষ্ট মূল্য
                    </option>

                    <option value="starting_from" @selected($value('pricing_type') === 'starting_from')>
                        সর্বনিম্ন মূল্য থেকে
                    </option>

                    <option value="negotiable" @selected($value('pricing_type') === 'negotiable')>
                        আলোচনা সাপেক্ষে
                    </option>

                    <option value="free" @selected($value('pricing_type') === 'free')>
                        বিনামূল্যে
                    </option>
                </select>
            </div>


            <div>
                <label class="block text-sm font-semibold mb-2">
                    মূল্য (৳)
                </label>

                <input
                    type="number"
                    name="price"
                    value="{{ $value('price') }}"
                    min="0"
                    step="0.01"
                    placeholder="যেমন: 1500"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >
            </div>


            <div>
                <label class="block text-sm font-semibold mb-2">
                    পূর্বের / তুলনামূলক মূল্য (৳)
                </label>

                <input
                    type="number"
                    name="compare_at_price"
                    value="{{ $value('compare_at_price') }}"
                    min="0"
                    step="0.01"
                    placeholder="যেমন: 1800"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >
            </div>


            <div>
                <label class="block text-sm font-semibold mb-2">
                    একক
                </label>

                <input
                    type="text"
                    name="unit_label"
                    value="{{ $value('unit_label') }}"
                    maxlength="50"
                    placeholder="যেমন: পিস, কেজি, ঘণ্টা, মাস"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
                >
            </div>

        </div>

    </div>


    {{-- Inventory --}}
    <div
        id="inventorySection"
        class="bg-white border rounded-2xl p-5 md:p-6 space-y-4"
    >

        <h2 class="font-bold text-lg text-gray-800">
            স্টক ব্যবস্থাপনা
        </h2>

        <label class="flex items-center gap-3">
            <input
                type="checkbox"
                name="track_inventory"
                value="1"
                id="trackInventory"
                @checked($value('track_inventory', false))
                class="rounded border-gray-300 text-emerald-600"
            >

            <span class="text-sm font-medium text-gray-700">
                এই পণ্যের স্টক পরিমাণ সংরক্ষণ করতে চাই
            </span>
        </label>

        <div id="stockQuantityWrapper">
            <label class="block text-sm font-semibold mb-2">
                বর্তমান স্টক পরিমাণ
            </label>

            <input
                type="number"
                name="stock_quantity"
                value="{{ $value('stock_quantity') }}"
                min="0"
                step="0.001"
                placeholder="যেমন: ৫০"
                class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
            >
        </div>

        <p class="text-xs text-gray-500">
            সেবা প্রদানের ক্ষেত্রে স্টক ব্যবস্থাপনা প্রযোজ্য নয়।
        </p>

    </div>


    {{-- Image --}}
    <div class="bg-white border rounded-2xl p-5 md:p-6 space-y-4">

        <h2 class="font-bold text-lg text-gray-800">
            পণ্যের ছবি
        </h2>

        @if($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                class="w-32 h-32 object-cover rounded-xl border"
            >
        @endif

        <input
            type="file"
            name="image"
            accept="image/jpeg,image/png,image/webp"
            class="w-full border border-gray-300 rounded-xl p-2 text-sm"
        >

        <p class="text-xs text-gray-500">
            JPG, PNG অথবা WebP। সর্বোচ্চ ৩ MB।
        </p>

        @error('image')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

    </div>


    {{-- Status --}}
    <div class="bg-white border rounded-2xl p-5 md:p-6">

        <label class="block text-sm font-semibold mb-2">
            প্রকাশের অবস্থা
        </label>

        <select
            name="status"
            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-gray-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 focus:outline-none"
        >
            <option value="draft" @selected($value('status', 'draft') === 'draft')>
                খসড়া
            </option>

            <option value="published" @selected($value('status') === 'published')>
                প্রকাশ করুন
            </option>

            <option value="paused" @selected($value('status') === 'paused')>
                সাময়িক বন্ধ
            </option>
        </select>

    </div>


    <div class="flex justify-end gap-3">

        <a
            href="{{ route('dashboard.entrepreneur.products.index') }}"
            class="px-5 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold"
        >
            ফিরে যান
        </a>

        <button
            type="submit"
            class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold"
        >
            সংরক্ষণ করুন
        </button>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const itemType = document.getElementById('itemType');
    const inventorySection = document.getElementById('inventorySection');
    const trackInventory = document.getElementById('trackInventory');
    const stockWrapper = document.getElementById('stockQuantityWrapper');

    function updateInventoryVisibility() {

        if (itemType.value === 'service') {
            inventorySection.style.display = 'none';
            trackInventory.checked = false;
        } else {
            inventorySection.style.display = 'block';
        }

        stockWrapper.style.display =
            trackInventory.checked && itemType.value === 'product'
                ? 'block'
                : 'none';
    }

    itemType.addEventListener('change', updateInventoryVisibility);
    trackInventory.addEventListener('change', updateInventoryVisibility);

    updateInventoryVisibility();

});
</script>
