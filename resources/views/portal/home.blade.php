@extends('layouts.portal')

@section('title', 'Amibekar.com - চাকরি ও কাজ খুঁজুন')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-br from-emerald-700 to-emerald-500 text-white">

    <div class="max-w-7xl mx-auto px-4 py-16 md:py-24">

        <div class="max-w-3xl mx-auto text-center">

            <span class="inline-block px-4 py-1.5 rounded-full
                bg-white/15 text-sm mb-5">
                সবার জন্য কর্মসংস্থানের সুযোগ
            </span>

            <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                আপনার কাজের সন্ধান শুরু হোক এখান থেকেই
            </h1>

            <p class="mt-5 text-emerald-50 text-base md:text-lg">
                চাকরি খুঁজুন, স্থানীয় কাজ খুঁজুন,
                নিজের দক্ষতা কাজে লাগান।
            </p>

            <form action="{{ route('jobs.index') }}"
                method="GET"
                class="mt-9 bg-white rounded-xl p-2
                flex flex-col sm:flex-row gap-2 shadow-xl">

                <input type="text"
                    name="q"
                    placeholder="কী ধরনের চাকরি খুঁজছেন?"
                    class="flex-1 px-4 py-3 text-gray-800
                    outline-none rounded-lg">

                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700
                    text-white font-semibold px-7 py-3 rounded-lg">
                    চাকরি খুঁজুন
                </button>

            </form>

            <div class="mt-5 flex flex-wrap justify-center gap-3">

                <a href="{{ route('jobs.index') }}"
                    class="px-5 py-2.5 rounded-lg bg-white
                    text-emerald-700 font-semibold text-sm">
                    চাকরি দেখুন
                </a>

                <a href="{{ route('works.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-white/60
                    hover:bg-white/10 font-semibold text-sm">
                    স্থানীয় কাজ দেখুন
                </a>

            </div>

        </div>

    </div>

</section>


{{-- Statistics --}}
<section class="max-w-7xl mx-auto px-4 -mt-8 relative">

    <div class="grid grid-cols-2 gap-4">

        <div class="bg-white rounded-xl shadow-sm border
            border-gray-100 p-5 text-center">

            <div class="text-3xl font-bold text-emerald-600">
                {{ number_format($jobCount) }}
            </div>

            <div class="text-sm text-gray-500 mt-1">
                প্রকাশিত চাকরি
            </div>

        </div>

        <div class="bg-white rounded-xl shadow-sm border
            border-gray-100 p-5 text-center">

            <div class="text-3xl font-bold text-emerald-600">
                {{ number_format($workCount) }}
            </div>

            <div class="text-sm text-gray-500 mt-1">
                প্রকাশিত স্থানীয় কাজ
            </div>

        </div>

    </div>

</section>


{{-- Job Categories --}}
<section class="max-w-7xl mx-auto px-4 py-14">

    <div class="flex items-center justify-between mb-7">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                ক্যাটাগরি অনুযায়ী চাকরি
            </h2>

            <p class="text-gray-500 text-sm mt-2">
                আপনার পছন্দের ক্ষেত্র থেকে চাকরি খুঁজুন।
            </p>
        </div>

        <a href="{{ route('jobs.index') }}"
            class="text-emerald-600 text-sm font-semibold">
            সব দেখুন →
        </a>

    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3
        md:grid-cols-4 lg:grid-cols-4 gap-4">

        @forelse($jobCategories as $category)

            <a href="{{ route('jobs.index', ['category' => $category->id]) }}"
                class="bg-white border border-gray-200 rounded-xl
                p-5 hover:border-emerald-400 hover:shadow-sm transition">

                <h3 class="font-semibold text-gray-800">
                    {{ $category->name }}
                </h3>

                <p class="text-xs text-gray-500 mt-2">
                    {{ $category->jobs_count }} টি চাকরি
                </p>

            </a>

        @empty

            <div class="col-span-full text-center text-gray-500 py-8">
                এখনো কোনো ক্যাটাগরি যুক্ত করা হয়নি।
            </div>

        @endforelse

    </div>

</section>


{{-- Latest Jobs --}}
<section class="bg-white border-y border-gray-100">

    <div class="max-w-7xl mx-auto px-4 py-14">

        <div class="flex justify-between items-center mb-7">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    সর্বশেষ চাকরি
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    নতুন প্রকাশিত চাকরির সুযোগ।
                </p>
            </div>

            <a href="{{ route('jobs.index') }}"
                class="text-emerald-600 text-sm font-semibold">
                সব চাকরি →
            </a>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

            @forelse($latestJobs as $job)

                <a href="{{ route('jobs.show', $job->slug) }}"
                    class="border border-gray-200 rounded-xl p-5
                    hover:border-emerald-400 hover:shadow-sm transition">

                    <div class="flex items-start justify-between gap-3">

                        <div>
                            <h3 class="font-bold text-gray-900">
                                {{ $job->title }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-2">
                                {{ $job->organization->name }}
                            </p>
                        </div>

                        <span class="text-xs px-2 py-1 rounded
                            bg-emerald-50 text-emerald-700">
                            নতুন
                        </span>

                    </div>

                    <div class="mt-5 space-y-2 text-sm text-gray-500">

                        <p>
                            📍 {{ $job->location?->name ?? 'স্থান উল্লেখ নেই' }}
                        </p>

                        <p>
                            💼 {{ $job->employment_type ?? 'চাকরির ধরন উল্লেখ নেই' }}
                        </p>

                        <p>
                            💰
                            @if($job->salary_min || $job->salary_max)
                                {{ $job->salary_min ?? '—' }}
                                -
                                {{ $job->salary_max ?? '—' }} টাকা
                            @else
                                বেতন আলোচনা সাপেক্ষে
                            @endif
                        </p>

                    </div>

                </a>

            @empty

                <div class="col-span-full text-center py-10 text-gray-500">
                    এখনো কোনো চাকরি প্রকাশিত হয়নি।
                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- Latest Local Works --}}
<section class="max-w-7xl mx-auto px-4 py-14">

    <div class="flex justify-between items-center mb-7">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                স্থানীয় কাজের সুযোগ
            </h2>

            <p class="text-gray-500 text-sm mt-2">
                দৈনিক, অস্থায়ী ও বিভিন্ন ধরনের কাজ।
            </p>
        </div>

        <a href="{{ route('works.index') }}"
            class="text-emerald-600 text-sm font-semibold">
            সব কাজ →
        </a>

    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

        @forelse($latestWorks as $work)

            <a href="{{ route('works.show', $work->slug) }}"
                class="bg-white border border-gray-200 rounded-xl
                p-5 hover:border-emerald-400 hover:shadow-sm transition">

                <h3 class="font-bold text-gray-900">
                    {{ $work->title }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    {{ $work->poster->name }}
                </p>

                <div class="mt-5 space-y-2 text-sm text-gray-500">

                    <p>
                        📍 {{ $work->location?->name ?? 'স্থান উল্লেখ নেই' }}
                    </p>

                    <p>
                        👥 প্রয়োজন {{ $work->workers_needed }} জন
                    </p>

                    <p>
                        💰
                        @if($work->payment_amount)
                            {{ number_format((float) $work->payment_amount, 2) }} টাকা
                        @else
                            আলোচনা সাপেক্ষে
                        @endif
                    </p>

                </div>

            </a>

        @empty

            <div class="col-span-full text-center py-10 text-gray-500">
                এখনো কোনো স্থানীয় কাজ প্রকাশিত হয়নি।
            </div>

        @endforelse

    </div>

</section>

@endsection