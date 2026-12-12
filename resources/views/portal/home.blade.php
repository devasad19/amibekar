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


{{-- Business Opportunities & Partnerships --}}
<section class="bg-gradient-to-b from-emerald-50/70 to-white border-y border-emerald-100">

    <div class="max-w-7xl mx-auto px-4 py-14 md:py-16">

        {{-- Section Heading --}}
        <div class="text-center max-w-2xl mx-auto mb-10">

            <span class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-xs font-bold">
                <span>🤝</span> ব্যবসা ও উদ্যোক্তা
            </span>

            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mt-4">
                ব্যবসার সুযোগ খুঁজুন, সঠিক পার্টনার খুঁজে নিন
            </h2>

            <p class="text-gray-500 text-sm md:text-base mt-3 leading-7">
                নতুন ব্যবসা শুরু, ব্যবসা সম্প্রসারণ, বিনিয়োগ কিংবা
                ব্যবসায়িক সহযোগিতার জন্য প্রয়োজনীয় মানুষ খুঁজুন Amibekar-এ।
            </p>

        </div>


        {{-- Business Opportunities --}}
        <div class="mb-14">

            <div class="flex items-center justify-between gap-3 mb-6">

                <div>
                    <h3 class="text-xl font-bold text-gray-900">
                        <span class="text-emerald-600">▰</span>
                        নতুন ব্যবসার সুযোগ
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        ডিলারশিপ, ডিস্ট্রিবিউটরশিপ, রিসেলার ও ফ্র্যাঞ্চাইজি।
                    </p>
                </div>

                <a href="{{ route('opportunities.index') }}"
                   class="shrink-0 text-sm font-bold text-emerald-700 hover:text-emerald-900">
                    সব সুযোগ →
                </a>

            </div>


            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

                @forelse($latestOpportunities as $post)

                    <a href="{{ route('opportunities.show', $post->slug) }}"
                       class="group bg-white border border-emerald-100 rounded-2xl p-5 hover:border-emerald-400 hover:shadow-lg transition">

                        <div class="flex items-center justify-between gap-2">

                            <span class="text-xs font-semibold bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full">
                                {{ $post->category?->name ?? 'ব্যবসার সুযোগ' }}
                            </span>

                            <span class="text-xs text-gray-400">
                                {{ $post->published_at?->diffForHumans() }}
                            </span>

                        </div>

                        <h4 class="font-bold text-lg text-gray-900 mt-4 group-hover:text-emerald-700">
                            {{ $post->title }}
                        </h4>

                        <p class="text-sm text-gray-500 mt-2 leading-6">
                            {{ \Illuminate\Support\Str::limit($post->short_description ?: $post->description, 100) }}
                        </p>

                        <div class="mt-4 space-y-2 text-sm text-gray-500">

                            <p>📍 {{ $post->location ?: 'স্থান উল্লেখ নেই' }}</p>

                            @if($post->investment_required)
                                <p>💰 বিনিয়োগ প্রয়োজন</p>
                            @endif

                            <p>👥 {{ $post->applications_count }} টি আবেদন</p>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100 flex justify-between items-center">

                            <span class="text-xs text-gray-500">
                                {{ $post->user?->name ?? 'উদ্যোক্তা' }}
                            </span>

                            <span class="text-sm font-bold text-emerald-600">
                                বিস্তারিত →
                            </span>

                        </div>

                    </a>

                @empty

                    <div class="col-span-full text-center py-8 bg-white rounded-xl border border-dashed border-gray-300 text-gray-500">
                        এখনো কোনো ব্যবসার সুযোগ প্রকাশিত হয়নি।
                    </div>

                @endforelse

            </div>

        </div>


        {{-- Business Partnerships --}}
        <div>

            <div class="flex items-center justify-between gap-3 mb-6">

                <div>
                    <h3 class="text-xl font-bold text-gray-900">
                        <span class="text-blue-600">▰</span>
                        ব্যবসায়িক সহযোগিতা
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        বিনিয়োগকারী, ব্যবসায়িক পার্টনার ও যৌথ উদ্যোগ খুঁজুন।
                    </p>
                </div>

                <a href="{{ route('partnerships.index') }}"
                   class="shrink-0 text-sm font-bold text-blue-700 hover:text-blue-900">
                    সব সহযোগিতা →
                </a>

            </div>


            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

                @forelse($latestPartnerships as $post)

                    <a href="{{ route('partnerships.show', $post->slug) }}"
                       class="group bg-white border border-blue-100 rounded-2xl p-5 hover:border-blue-400 hover:shadow-lg transition">

                        <div class="flex items-center justify-between gap-2">

                            <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full">
                                {{ $post->category?->name ?? 'ব্যবসায়িক সহযোগিতা' }}
                            </span>

                            <span class="text-xs text-gray-400">
                                {{ $post->published_at?->diffForHumans() }}
                            </span>

                        </div>

                        <h4 class="font-bold text-lg text-gray-900 mt-4 group-hover:text-blue-700">
                            {{ $post->title }}
                        </h4>

                        <p class="text-sm text-gray-500 mt-2 leading-6">
                            {{ \Illuminate\Support\Str::limit($post->short_description ?: $post->description, 100) }}
                        </p>

                        <div class="mt-4 space-y-2 text-sm text-gray-500">

                            <p>📍 {{ $post->location ?: 'স্থান উল্লেখ নেই' }}</p>

                            @if($post->investment_required)
                                <p>💰 বিনিয়োগ প্রয়োজন</p>
                            @endif

                            <p>👥 {{ $post->applications_count }} টি আবেদন</p>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100 flex justify-between items-center">

                            <span class="text-xs text-gray-500">
                                {{ $post->user?->name ?? 'উদ্যোক্তা' }}
                            </span>

                            <span class="text-sm font-bold text-blue-600">
                                বিস্তারিত →
                            </span>

                        </div>

                    </a>

                @empty

                    <div class="col-span-full text-center py-8 bg-white rounded-xl border border-dashed border-gray-300 text-gray-500">
                        এখনো কোনো ব্যবসায়িক সহযোগিতার পোস্ট প্রকাশিত হয়নি।
                    </div>

                @endforelse

            </div>

        </div>


        {{-- Call to Action --}}
        <div class="mt-12 bg-gradient-to-r from-emerald-700 to-teal-600 rounded-2xl p-6 md:p-8 text-white flex flex-col md:flex-row items-center justify-between gap-5">

            <div>
                <h3 class="text-xl font-bold">
                    আপনারও কি ব্যবসার সুযোগ বা সহযোগিতা প্রয়োজন?
                </h3>

                <p class="text-emerald-50 text-sm mt-2">
                    Amibekar-এ আপনার প্রস্তাব প্রকাশ করুন এবং আগ্রহী মানুষের সঙ্গে যুক্ত হন।
                </p>
            </div>

            <a href="{{ route('login') }}"
               class="shrink-0 bg-white text-emerald-700 font-bold px-6 py-3 rounded-xl hover:bg-emerald-50 transition">
                শুরু করুন →
            </a>

        </div>

    </div>

</section>


{{-- Investment Opportunities --}}
<section class="bg-gradient-to-b from-blue-50/70 to-white border-y border-blue-100">

    <div class="max-w-7xl mx-auto px-4 py-14 md:py-16">

        {{-- Heading --}}
        <div class="text-center max-w-2xl mx-auto mb-10">

            <span class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 px-4 py-1.5 rounded-full text-xs font-bold">
                🤝 বিনিয়োগ ও উদ্যোক্তা
            </span>

            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mt-4">
                বিনিয়োগের সুযোগ খুঁজুন, ব্যবসায় বিনিয়োগ পান
            </h2>

            <p class="text-gray-500 text-sm md:text-base mt-3 leading-7">
                বিনিয়োগকারী ও উদ্যোক্তাদের মধ্যে সরাসরি যোগাযোগের সুযোগ।
                নিজের বিনিয়োগের প্রস্তাব প্রকাশ করুন অথবা উপযুক্ত বিনিয়োগকারী খুঁজুন।
            </p>

        </div>


        {{-- Investor Offers --}}
        <div class="mb-14">

            <div class="flex items-center justify-between gap-3 mb-6">

                <div>
                    <h3 class="text-xl font-bold text-gray-900">
                        <span class="text-emerald-600">▰</span>
                        বিনিয়োগের সুযোগ
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        বিনিয়োগকারীদের প্রকাশিত নতুন অফার।
                    </p>
                </div>

                <a href="{{ route('investments.offers.index') }}"
                   class="shrink-0 text-sm font-bold text-emerald-700 hover:text-emerald-900">
                    সব অফার →
                </a>

            </div>


            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

                @forelse($latestInvestmentOffers as $offer)

                    <a href="{{ route('investments.offers.show', $offer->slug) }}"
                       class="group bg-white border border-emerald-100 rounded-2xl p-5 hover:border-emerald-400 hover:shadow-lg transition">

                        <div class="flex items-center justify-between gap-2">

                            <span class="text-xs font-semibold bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full">
                                {{ $offer->category?->name ?? 'বিনিয়োগ' }}
                            </span>

                            <span class="text-xs text-gray-400">
                                {{ $offer->published_at?->diffForHumans() }}
                            </span>

                        </div>

                        <h4 class="font-bold text-lg text-gray-900 mt-4 group-hover:text-emerald-700">
                            {{ $offer->title }}
                        </h4>

                        <p class="text-sm text-gray-500 mt-2 leading-6">
                            {{ \Illuminate\Support\Str::limit($offer->description, 100) }}
                        </p>

                        <div class="mt-4 space-y-2 text-sm text-gray-500">

                            <p>
                                📍 {{ $offer->location ?: 'স্থান উল্লেখ নেই' }}
                            </p>

                            <p>
                                💰 বিনিয়োগ:
                                @if($offer->investment_min || $offer->investment_max)
                                    {{ $offer->investment_min ? number_format((float) $offer->investment_min) : '—' }}
                                    -
                                    {{ number_format((float) $offer->investment_max) }} টাকা
                                @else
                                    আলোচনা সাপেক্ষে
                                @endif
                            </p>

                            <p>
                                🤝 {{ $offer->investment_type ?: 'বিনিয়োগের ধরন উল্লেখ নেই' }}
                            </p>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100 flex justify-between items-center">

                            <span class="text-xs text-gray-500">
                                {{ $offer->user?->name ?? 'বিনিয়োগকারী' }}
                            </span>

                            <span class="text-sm font-bold text-emerald-600">
                                বিস্তারিত →
                            </span>

                        </div>

                    </a>

                @empty

                    <div class="col-span-full text-center py-8 bg-white rounded-xl border border-dashed border-gray-300 text-gray-500">
                        এখনো কোনো বিনিয়োগ অফার প্রকাশিত হয়নি।
                    </div>

                @endforelse

            </div>

        </div>


        {{-- Investment Requests --}}
        <div>

            <div class="flex items-center justify-between gap-3 mb-6">

                <div>
                    <h3 class="text-xl font-bold text-gray-900">
                        <span class="text-blue-600">▰</span>
                        বিনিয়োগ প্রত্যাশী উদ্যোক্তা
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        যাঁরা ব্যবসার জন্য বিনিয়োগ খুঁজছেন।
                    </p>
                </div>

                <a href="{{ route('investments.requests.index') }}"
                   class="shrink-0 text-sm font-bold text-blue-700 hover:text-blue-900">
                    সব আবেদন →
                </a>

            </div>


            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

                @forelse($latestInvestmentRequests as $item)

                    <a href="{{ route('investments.requests.show', $item->slug) }}"
                       class="group bg-white border border-blue-100 rounded-2xl p-5 hover:border-blue-400 hover:shadow-lg transition">

                        <div class="flex items-center justify-between gap-2">

                            <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full">
                                {{ $item->category?->name ?? 'বিনিয়োগ প্রয়োজন' }}
                            </span>

                            <span class="text-xs text-gray-400">
                                {{ $item->published_at?->diffForHumans() }}
                            </span>

                        </div>

                        <h4 class="font-bold text-lg text-gray-900 mt-4 group-hover:text-blue-700">
                            {{ $item->title }}
                        </h4>

                        @if($item->business_name)
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $item->business_name }}
                            </p>
                        @endif

                        <p class="text-sm text-gray-500 mt-2 leading-6">
                            {{ \Illuminate\Support\Str::limit($item->business_description, 100) }}
                        </p>

                        <div class="mt-4 space-y-2 text-sm text-gray-500">

                            <p>
                                💰 প্রয়োজন:
                                {{ number_format((float) $item->amount_required) }} টাকা
                            </p>

                            <p>
                                📍 {{ $item->location ?: 'স্থান উল্লেখ নেই' }}
                            </p>

                            <p>
                                🏢 {{ $item->business_stage ?: 'ব্যবসার পর্যায় উল্লেখ নেই' }}
                            </p>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100 flex justify-between items-center">

                            <span class="text-xs text-gray-500">
                                {{ $item->user?->name ?? 'উদ্যোক্তা' }}
                            </span>

                            <span class="text-sm font-bold text-blue-600">
                                বিস্তারিত →
                            </span>

                        </div>

                    </a>

                @empty

                    <div class="col-span-full text-center py-8 bg-white rounded-xl border border-dashed border-gray-300 text-gray-500">
                        এখনো কোনো বিনিয়োগের আবেদন প্রকাশিত হয়নি।
                    </div>

                @endforelse

            </div>

        </div>


        {{-- CTA --}}
        <div class="mt-12 bg-gradient-to-r from-blue-700 to-emerald-600 rounded-2xl p-6 md:p-8 text-white flex flex-col md:flex-row items-center justify-between gap-5">

            <div>
                <h3 class="text-xl font-bold">
                    আপনার কি বিনিয়োগ প্রয়োজন অথবা বিনিয়োগ করার পরিকল্পনা আছে?
                </h3>

                <p class="text-blue-50 text-sm mt-2">
                    Amibekar-এ আপনার প্রস্তাব প্রকাশ করুন এবং আগ্রহী মানুষের সঙ্গে যুক্ত হন।
                </p>
            </div>

            <a href="{{ route('login') }}"
               class="shrink-0 bg-white text-blue-700 font-bold px-6 py-3 rounded-xl hover:bg-blue-50 transition">
                শুরু করুন →
            </a>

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