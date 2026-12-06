@extends('layouts.portal')

@section('title', 'সকল চাকরি - Amibekar.com')

@section('content')

<section class="bg-emerald-700 text-white py-10">

    <div class="max-w-7xl mx-auto px-4">

        <h1 class="text-3xl font-bold">
            চাকরি খুঁজুন
        </h1>

        <p class="mt-2 text-emerald-100">
            আপনার যোগ্যতা ও পছন্দ অনুযায়ী চাকরি খুঁজে নিন।
        </p>

    </div>

</section>


<section class="max-w-7xl mx-auto px-4 py-10">

    <form method="GET"
        action="{{ route('jobs.index') }}"
        class="bg-white border border-gray-200 rounded-xl
        p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-8">

        <input type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="চাকরির নাম লিখুন"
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

        <select name="employment_type"
            class="border border-gray-300 rounded-lg px-3 py-2.5">

            <option value="">সকল চাকরির ধরন</option>
            <option value="full_time" @selected(request('employment_type') == 'full_time')>Full Time</option>
            <option value="part_time" @selected(request('employment_type') == 'part_time')>Part Time</option>
            <option value="contract" @selected(request('employment_type') == 'contract')>Contract</option>
            <option value="internship" @selected(request('employment_type') == 'internship')>Internship</option>

        </select>

        <button type="submit"
            class="bg-emerald-600 hover:bg-emerald-700
            text-white rounded-lg px-4 py-2.5 font-semibold">
            খুঁজুন
        </button>

    </form>


    <div class="flex items-center justify-between mb-5">

        <h2 class="text-xl font-bold">
            চাকরির তালিকা
        </h2>

        <span class="text-sm text-gray-500">
            {{ $jobs->total() }} টি চাকরি পাওয়া গেছে
        </span>

    </div>


    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

        @forelse($jobs as $job)

            <a href="{{ route('jobs.show', $job->slug) }}"
                class="bg-white border border-gray-200 rounded-xl
                p-5 hover:border-emerald-400 hover:shadow-sm transition">

                <h3 class="font-bold text-lg text-gray-900">
                    {{ $job->title }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    {{ $job->organization->name }}
                </p>

                <div class="mt-5 space-y-2 text-sm text-gray-600">

                    <p>📍 {{ $job->location?->name ?? 'স্থান উল্লেখ নেই' }}</p>

                    <p>💼 {{ $job->employment_type ?? 'উল্লেখ নেই' }}</p>

                    <p>
                        💰
                        @if($job->salary_min || $job->salary_max)
                            {{ $job->salary_min ?? '—' }} -
                            {{ $job->salary_max ?? '—' }} টাকা
                        @else
                            আলোচনা সাপেক্ষে
                        @endif
                    </p>

                    <p>
                        📅
                        @if($job->application_deadline)
                            আবেদনের শেষ তারিখ:
                            {{ $job->application_deadline->format('d M Y') }}
                        @else
                            আবেদনের শেষ তারিখ উল্লেখ নেই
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
                আপনার অনুসন্ধানের সঙ্গে মিলে এমন কোনো চাকরি পাওয়া যায়নি।
            </div>

        @endforelse

    </div>


    <div class="mt-8">
        {{ $jobs->links() }}
    </div>

</section>

@endsection