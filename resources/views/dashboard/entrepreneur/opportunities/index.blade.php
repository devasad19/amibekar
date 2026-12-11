
@extends('layouts.dashboard')

@section('title', 'আমার ব্যবসার সুযোগ')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">আমার ব্যবসার সুযোগ</h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার প্রকাশিত ও সংরক্ষিত ব্যবসার সুযোগ পরিচালনা করুন।
            </p>
        </div>

        <a href="{{ route('dashboard.entrepreneur.opportunities.create') }}"
           class="px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold text-center">
            + নতুন সুযোগ প্রকাশ
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        @foreach([
            'মোট পোস্ট' => $counts['total'],
            'প্রকাশিত' => $counts['published'],
            'খসড়া' => $counts['draft'],
            'মোট আবেদন' => $counts['applications'],
        ] as $label => $count)

            <div class="bg-white border rounded-xl p-4">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="text-2xl font-bold text-gray-800 mt-2">{{ $count }}</p>
            </div>

        @endforeach

    </div>

    <form method="GET" class="bg-white border rounded-xl p-4 flex flex-col md:flex-row gap-3">

        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="শিরোনাম দিয়ে খুঁজুন..."
               class="flex-1 rounded-lg border border-gray-300 px-3 py-2">

        <select name="status"
                class="rounded-lg border border-gray-300 px-3 py-2">
            <option value="">সব অবস্থা</option>
            <option value="draft" @selected(request('status') === 'draft')>খসড়া</option>
            <option value="published" @selected(request('status') === 'published')>প্রকাশিত</option>
            <option value="paused" @selected(request('status') === 'paused')>সাময়িক বন্ধ</option>
            <option value="closed" @selected(request('status') === 'closed')>বন্ধ</option>
        </select>

        <button class="px-5 py-2 rounded-lg bg-gray-800 text-white">
            খুঁজুন
        </button>

    </form>

    <div class="space-y-4">

        @forelse($posts as $post)

            <div class="bg-white border rounded-xl p-4 md:p-5">

                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap gap-2 mb-2">

                            <span class="text-xs px-2 py-1 rounded-lg bg-blue-50 text-blue-700">
                                {{ $post->category->name }}
                            </span>

                            @php
                                $statusLabels = [
                                    'draft' => 'খসড়া',
                                    'published' => 'প্রকাশিত',
                                    'paused' => 'সাময়িক বন্ধ',
                                    'closed' => 'বন্ধ',
                                ];
                            @endphp

                            <span class="text-xs px-2 py-1 rounded-lg bg-gray-100 text-gray-700">
                                {{ $statusLabels[$post->status] ?? $post->status }}
                            </span>

                        </div>

                        <h2 class="font-bold text-lg text-gray-800">
                            {{ $post->title }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ $post->short_description }}
                        </p>

                        <div class="flex flex-wrap gap-4 text-xs text-gray-500 mt-3">
                            <span>📍 {{ $post->location ?: 'অবস্থান উল্লেখ নেই' }}</span>
                            <span>👁 {{ $post->views }} বার দেখা</span>
                            <a href="{{ route('dashboard.entrepreneur.posts.applications.index', $post) }}"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg
                                        bg-blue-50 text-blue-700 hover:bg-blue-100
                                        text-xs font-semibold">

                                    👥 আবেদনকারী

                                    <span class="bg-blue-200 text-blue-800 px-2 py-0.5 rounded-full">
                                        {{ $post->applications_count ?? $post->applications()->count() }}
                                    </span>

                                </a>
                        </div>

                    </div>

                    <div class="flex flex-wrap gap-2">

                        <a href="{{ route('dashboard.entrepreneur.opportunities.edit', $post) }}"
                           class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-sm font-semibold">
                            সম্পাদনা
                        </a>

                        <form method="POST"
                              action="{{ route('dashboard.entrepreneur.opportunities.status', $post) }}">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status"
                                   value="{{ $post->status === 'published' ? 'paused' : 'published' }}">

                            <button class="px-3 py-2 rounded-lg bg-amber-50 text-amber-700 text-sm font-semibold">
                                {{ $post->status === 'published' ? 'বন্ধ করুন' : 'প্রকাশ করুন' }}
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('dashboard.entrepreneur.opportunities.destroy', $post) }}"
                              onsubmit="return confirm('আপনি কি পোস্টটি মুছে ফেলতে চান?')">
                            @csrf
                            @method('DELETE')

                            <button class="px-3 py-2 rounded-lg bg-red-50 text-red-700 text-sm font-semibold">
                                মুছুন
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white border rounded-xl p-10 text-center">
                <p class="text-gray-500">এখনো কোনো ব্যবসার সুযোগ প্রকাশ করেননি।</p>

                <a href="{{ route('dashboard.entrepreneur.opportunities.create') }}"
                   class="inline-block mt-4 text-emerald-700 font-semibold">
                    প্রথম ব্যবসার সুযোগ প্রকাশ করুন
                </a>
            </div>

        @endforelse

    </div>

    {{ $posts->links() }}

</div>
@endsection
