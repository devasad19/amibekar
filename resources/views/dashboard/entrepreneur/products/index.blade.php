
@extends('layouts.dashboard')

@section('title', 'আমার পণ্য ও সেবা')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                আমার পণ্য ও সেবা
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                আপনার ব্যবসার পণ্য ও সেবা পরিচালনা করুন।
            </p>
        </div>

        <a
            href="{{ route('dashboard.entrepreneur.products.create') }}"
            class="inline-flex justify-center items-center px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold text-sm"
        >
            + নতুন পণ্য / সেবা
        </a>

    </div>


    {{-- Success --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4">
            {{ session('success') }}
        </div>
    @endif


    {{-- Summary --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-3">

        @foreach([
            ['label' => 'মোট পণ্য/সেবা', 'value' => $counts['all']],
            ['label' => 'পণ্য', 'value' => $counts['products']],
            ['label' => 'সেবা', 'value' => $counts['services']],
            ['label' => 'প্রকাশিত', 'value' => $counts['published']],
            ['label' => 'খসড়া', 'value' => $counts['draft']],
        ] as $item)

            <div class="bg-white border rounded-xl p-4">
                <p class="text-xs text-gray-500">
                    {{ $item['label'] }}
                </p>

                <p class="text-2xl font-bold text-gray-800 mt-2">
                    {{ $item['value'] }}
                </p>
            </div>

        @endforeach

    </div>


    {{-- Filters --}}
    <div class="bg-white border rounded-2xl p-4">

        <form
            action="{{ route('dashboard.entrepreneur.products.index') }}"
            method="GET"
            class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3"
        >

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="নাম বা SKU দিয়ে খুঁজুন"
                class="rounded-xl border-gray-300 text-sm"
            >

            <select
                name="item_type"
                class="rounded-xl border-gray-300 text-sm"
            >
                <option value="">সব ধরন</option>
                <option value="product" @selected(request('item_type') === 'product')>
                    পণ্য
                </option>
                <option value="service" @selected(request('item_type') === 'service')>
                    সেবা
                </option>
            </select>


            <select
                name="category_id"
                class="rounded-xl border-gray-300 text-sm"
            >
                <option value="">সব ক্যাটাগরি</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) request('category_id') === (string) $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>


            <select
                name="status"
                class="rounded-xl border-gray-300 text-sm"
            >
                <option value="">সব অবস্থা</option>
                <option value="draft" @selected(request('status') === 'draft')>
                    খসড়া
                </option>
                <option value="published" @selected(request('status') === 'published')>
                    প্রকাশিত
                </option>
                <option value="paused" @selected(request('status') === 'paused')>
                    সাময়িক বন্ধ
                </option>
            </select>


            <div class="flex gap-2">

                <button
                    type="submit"
                    class="flex-1 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold"
                >
                    খুঁজুন
                </button>

                <a
                    href="{{ route('dashboard.entrepreneur.products.index') }}"
                    class="px-4 py-2 rounded-xl border text-sm"
                >
                    রিসেট
                </a>

            </div>

        </form>

    </div>


    {{-- Products --}}
    <div class="bg-white border rounded-2xl overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="font-bold text-gray-800">
                পণ্য ও সেবার তালিকা
            </h2>
        </div>


        @forelse($products as $product)

            <div class="p-4 md:p-5 border-b last:border-0">

                <div class="flex flex-col sm:flex-row gap-4">

                    {{-- Image --}}
                    <div class="shrink-0">

                        @if($product->image)
                            <img
                                src="{{ asset('storage/app/public/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-24 h-24 rounded-xl object-cover border"
                            >
                        @else
                            <div class="w-24 h-24 rounded-xl bg-gray-100 flex items-center justify-center text-3xl">
                                {{ $product->item_type === 'service' ? '🛠️' : '📦' }}
                            </div>
                        @endif

                    </div>


                    {{-- Information --}}
                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h3 class="font-bold text-gray-800">
                                {{ $product->name }}
                            </h3>

                            @if($product->item_type === 'product')
                                <span class="text-xs bg-blue-50 text-blue-700 px-2 py-1 rounded-full">
                                    পণ্য
                                </span>
                            @else
                                <span class="text-xs bg-purple-50 text-purple-700 px-2 py-1 rounded-full">
                                    সেবা
                                </span>
                            @endif


                            @if($product->status === 'published')
                                <span class="text-xs bg-green-50 text-green-700 px-2 py-1 rounded-full">
                                    প্রকাশিত
                                </span>
                            @elseif($product->status === 'paused')
                                <span class="text-xs bg-amber-50 text-amber-700 px-2 py-1 rounded-full">
                                    সাময়িক বন্ধ
                                </span>
                            @else
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                                    খসড়া
                                </span>
                            @endif

                        </div>


                        <p class="text-sm text-gray-500 mt-2">
                            {{ $product->short_description ?: 'কোনো সংক্ষিপ্ত বিবরণ দেওয়া হয়নি।' }}
                        </p>


                        <div class="flex flex-wrap gap-x-4 gap-y-2 mt-3 text-xs text-gray-500">

                            @if($product->category)
                                <span>
                                    ক্যাটাগরি: {{ $product->category->name }}
                                </span>
                            @endif

                            @if($product->sku)
                                <span>
                                    SKU: {{ $product->sku }}
                                </span>
                            @endif

                            @if($product->track_inventory)
                                <span>
                                    স্টক: {{ $product->stock_quantity }}
                                </span>
                            @endif

                        </div>


                        <div class="mt-3 font-bold text-emerald-700">

                            @if($product->pricing_type === 'free')
                                বিনামূল্যে

                            @elseif($product->pricing_type === 'negotiable')
                                আলোচনা সাপেক্ষে

                            @elseif($product->price !== null)
                                ৳ {{ number_format((float) $product->price, 2) }}

                                @if($product->pricing_type === 'starting_from')
                                    থেকে
                                @endif

                            @else
                                মূল্য উল্লেখ করা হয়নি
                            @endif

                        </div>

                    </div>


                    {{-- Actions --}}
                    <div class="flex sm:flex-col flex-wrap gap-2 sm:items-end">

                        <a
                            href="{{ route('dashboard.entrepreneur.products.edit', $product) }}"
                            class="px-3 py-2 rounded-lg border text-sm font-semibold hover:bg-gray-50"
                        >
                            সম্পাদনা
                        </a>


                        <form
                            action="{{ route('dashboard.entrepreneur.products.status', $product) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="status"
                                value="{{ $product->status === 'published' ? 'paused' : 'published' }}"
                            >

                            <button
                                type="submit"
                                class="px-3 py-2 rounded-lg text-sm font-semibold
                                {{ $product->status === 'published'
                                    ? 'bg-amber-50 text-amber-700'
                                    : 'bg-green-50 text-green-700' }}"
                            >
                                {{ $product->status === 'published' ? 'বন্ধ করুন' : 'প্রকাশ করুন' }}
                            </button>

                        </form>


                        <form
                            action="{{ route('dashboard.entrepreneur.products.destroy', $product) }}"
                            method="POST"
                            onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই পণ্য/সেবা মুছে ফেলতে চান?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="px-3 py-2 rounded-lg bg-red-50 text-red-600 text-sm font-semibold"
                            >
                                মুছুন
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="text-center py-14 px-5">

                <div class="text-5xl mb-4">📦</div>

                <h3 class="font-bold text-gray-800">
                    এখনো কোনো পণ্য বা সেবা যোগ করা হয়নি।
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    আপনার প্রথম পণ্য বা সেবা যোগ করে শুরু করুন।
                </p>

                <a
                    href="{{ route('dashboard.entrepreneur.products.create') }}"
                    class="inline-block mt-5 px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold text-sm"
                >
                    নতুন পণ্য / সেবা যোগ করুন
                </a>

            </div>

        @endforelse

    </div>


    <div>
        {{ $products->links() }}
    </div>

</div>

@endsection
