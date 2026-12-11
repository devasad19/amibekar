@extends('layouts.portal')

@section('title', 'ব্যবসায়িক সহযোগিতা | Amibekar')

@section('content')

<section class="bg-gradient-to-br from-emerald-800 to-emerald-600 text-white">
    <div class="max-w-7xl mx-auto px-4 py-12 md:py-16">
        <span class="text-sm bg-white/15 px-3 py-1.5 rounded-full">
            ব্যবসা সম্প্রসারণের সুযোগ
        </span>

        <h1 class="text-3xl md:text-4xl font-bold mt-5">
            আপনার ব্যবসার পরবর্তী সুযোগ খুঁজুন
        </h1>

        <p class="mt-3 text-emerald-50">
            ডিলারশিপ, ডিস্ট্রিবিউটরশিপ, রিসেলার ও ফ্র্যাঞ্চাইজির সুযোগ খুঁজুন।
        </p>

        <form method="GET" class="mt-7 grid sm:grid-cols-3 gap-2 bg-white p-2 rounded-xl">
            <input name="q" value="{{ request('q') }}"
                   placeholder="কী খুঁজছেন?"
                   class="min-w-0 px-3 py-3 text-gray-800 rounded-lg outline-none">

            <input name="location" value="{{ request('location') }}"
                   placeholder="এলাকা বা জেলা"
                   class="min-w-0 px-3 py-3 text-gray-800 rounded-lg outline-none">

            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg px-5 py-3">
                সুযোগ খুঁজুন
            </button>
        </form>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-10">

    <div class="flex flex-wrap gap-2 mb-7">
        <a href="{{ route('opportunities.index') }}"
           class="px-4 py-2 rounded-full text-sm border
           {{ !request('category') ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-700' }}">
            সব ক্যাটাগরি
        </a>

        @foreach($categories as $category)
            <a href="{{ route('opportunities.index', array_merge(request()->query(), ['category' => $category->id])) }}"
               class="px-4 py-2 rounded-full text-sm border
               {{ request('category') == $category->id ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-700 hover:border-emerald-400' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">প্রকাশিত ব্যবসার সুযোগ</h2>
            <p class="text-sm text-gray-500 mt-1">
                আপনার পছন্দের সুযোগটি খুঁজে বিস্তারিত দেখুন।
            </p>
        </div>

        <span class="text-sm text-gray-500">
            {{ $posts->total() }} টি সুযোগ
        </span>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

        @forelse($posts as $post)
            <a href="{{ route('opportunities.show', $post->slug) }}"
               class="group bg-white border border-gray-200 rounded-2xl p-5 hover:border-emerald-400 hover:shadow-lg transition">

                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full">
                        {{ $post->category?->name ?? 'ব্যবসার সুযোগ' }}
                    </span>

                    <span class="text-xs text-gray-400">
                        {{ $post->published_at?->diffForHumans() }}
                    </span>
                </div>

                <h3 class="font-bold text-lg text-gray-900 mt-4 group-hover:text-emerald-700">
                    {{ $post->title }}
                </h3>

                <p class="text-sm text-gray-500 mt-2 leading-6">
                    {{ \Illuminate\Support\Str::limit($post->short_description ?: $post->description, 120) }}
                </p>

                <div class="mt-5 space-y-2 text-sm text-gray-600">
                    <p>📍 {{ $post->location ?: 'স্থান উল্লেখ নেই' }}</p>

                    @if($post->investment_required)
                        <p>
                            💰 বিনিয়োগ:
                            @if($post->investment_min || $post->investment_max)
                                {{ $post->investment_min ? number_format((float) $post->investment_min) : '—' }}
                                -
                                {{ $post->investment_max ? number_format((float) $post->investment_max) : '—' }} টাকা
                            @else
                                আলোচনা সাপেক্ষে
                            @endif
                        </p>
                    @endif

                    <p>👥 {{ $post->applications_count }} টি আবেদন</p>
                </div>

                <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-xs text-gray-400">
                        {{ $post->user?->name ?? 'উদ্যোক্তা' }}
                    </span>

                    <span class="text-sm font-bold text-emerald-600">
                        বিস্তারিত দেখুন →
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-16 bg-white border border-dashed border-gray-300 rounded-2xl">
                <div class="text-4xl mb-3">🔎</div>
                <h3 class="font-bold text-gray-800">এখনো কোনো ব্যবসার সুযোগ পাওয়া যায়নি</h3>
                <p class="text-sm text-gray-500 mt-2">নতুন সুযোগ প্রকাশিত হলে এখানে দেখা যাবে।</p>
            </div>
        @endforelse

    </div>

    <div class="mt-8">
        {{ $posts->links() }}
    </div>

</section>

@endsection