@extends('layouts.portal')

@section('title', 'স্থানীয় কাজ - Amibekar.com')

@section('content')

<section class="bg-emerald-700 text-white py-10">

    <div class="max-w-7xl mx-auto px-4">

        <h1 class="text-3xl font-bold">
            স্থানীয় কাজ খুঁজুন
        </h1>

        <p class="mt-2 text-emerald-100">
            দৈনিক, অস্থায়ী, চুক্তিভিত্তিক ও অন্যান্য কাজের সুযোগ।
        </p>

    </div>

</section>


<section class="max-w-7xl mx-auto px-4 py-10">

    <form method="GET"
        action="{{ route('works.index') }}"
        class="bg-white border border-gray-200 rounded-xl
        p-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-8">

        <input type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="কী ধরনের কাজ খুঁজছেন?"
            class="border border-gray-300 rounded-lg px-3 py-2.5">

        <select name="category"
            class="border border-gray-300 rounded-lg px-3 py-2.5">

            <option value="">সকল ক্যাটাগরি</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(request('category') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach

        </select>

        <select name="location"
            class="border border-gray-300 rounded-lg px-3 py-2.5">

            <option value="">সকল এলাকা</option>

            @foreach($locations as $location)
                <option value="{{ $location->id }}"
                    @selected(request('location') == $location->id)>
                    {{ $location->name }}
                </option>
            @endforeach

        </select>

        <button type="submit"
            class="bg-emerald-600 hover:bg-emerald-700
            text-white rounded-lg px-4 py-2.5 font-semibold">
            কাজ খুঁজুন
        </button>

    </form>


    <div class="flex items-center justify-between mb-5">

        <h2 class="text-xl font-bold">
            স্থানীয় কাজের তালিকা
        </h2>

        <span class="text-sm text-gray-500">
            {{ $works->total() }} টি কাজ পাওয়া গেছে
        </span>

    </div>


    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

        @forelse($works as $work)

            <a href="{{ route('works.show', $work->slug) }}"
                class="bg-white border border-gray-200 rounded-xl
                p-5 hover:border-emerald-400 hover:shadow-sm transition">

                <h3 class="font-bold text-lg text-gray-900">
                    {{ $work->title }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    প্রকাশ করেছেন: {{ $work->poster->name }}
                </p>

                <div class="mt-5 space-y-2 text-sm text-gray-600">

                    <p>📍 {{ $work->location?->name ?? 'স্থান উল্লেখ নেই' }}</p>

                    <p>👥 প্রয়োজন {{ $work->workers_needed }} জন</p>

                    <p>
                        💰
                        @if($work->payment_amount)
                            {{ number_format((float) $work->payment_amount, 2) }} টাকা
                        @else
                            আলোচনা সাপেক্ষে
                        @endif
                    </p>

                    <p>
                        📅
                        @if($work->work_date)
                            কাজের তারিখ: {{ $work->work_date->format('d M Y') }}
                        @else
                            কাজের তারিখ উল্লেখ নেই
                        @endif
                    </p>

                </div>

                <div class="mt-5 pt-4 border-t border-gray-100
                    text-emerald-700 text-sm font-semibold">
                    বিস্তারিত দেখুন →
                </div>

            </a>

        @empty

            <div class="col-span-full bg-white border rounded-xl
                text-center py-12 text-gray-500">
                বর্তমানে কোনো স্থানীয় কাজ পাওয়া যায়নি।
            </div>

        @endforelse

    </div>


    <div class="mt-8">
        {{ $works->links() }}
    </div>

</section>

@endsection