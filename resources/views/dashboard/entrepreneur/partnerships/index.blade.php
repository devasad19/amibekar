
@extends('layouts.dashboard')

@section('title', 'আমার ব্যবসায়িক সহযোগিতা')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                আমার ব্যবসায়িক সহযোগিতা
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                বিনিয়োগকারী ও ব্যবসায়িক অংশীদার খোঁজার পোস্ট পরিচালনা করুন।
            </p>
        </div>

        <a href="{{ route('dashboard.entrepreneur.partnerships.create') }}"
           class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-center">
            + নতুন সহযোগিতা প্রকাশ
        </a>

    </div>

    {{-- Flash Messages --}}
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

    {{-- Statistics --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        @foreach([
            'মোট পোস্ট' => $counts['total'],
            'প্রকাশিত' => $counts['published'],
            'খসড়া' => $counts['draft'],
            'মোট আবেদন' => $counts['applications'],
        ] as $label => $count)

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="text-2xl font-bold text-gray-800 mt-2">
                    {{ $count }}
                </p>
            </div>

        @endforeach

    </div>

    {{-- Filters --}}
    <form method="GET"
          class="bg-white border border-gray-200 rounded-xl p-4 flex flex-col md:flex-row gap-3">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="শিরোনাম দিয়ে খুঁজুন..."
               class="flex-1 rounded-lg border border-gray-300 px-3 py-2">

        <select name="status"
                class="rounded-lg border border-gray-300 px-3 py-2">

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

            <option value="closed" @selected(request('status') === 'closed')>
                বন্ধ
            </option>

        </select>

        <button type="submit"
                class="px-5 py-2 rounded-lg bg-gray-800 hover:bg-gray-900 text-white font-semibold">
            খুঁজুন
        </button>

    </form>

    {{-- Posts --}}
    <div class="space-y-4">

        @forelse($posts as $post)

            <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-5">

                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap gap-2 mb-2">

                            <span class="text-xs px-2 py-1 rounded-lg bg-purple-50 text-purple-700">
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

                        @if($post->short_description)
                            <p class="text-sm text-gray-500 mt-2">
                                {{ $post->short_description }}
                            </p>
                        @endif

                        <div class="flex flex-wrap gap-4 text-xs text-gray-500 mt-3">

                            <span>
                                📍 {{ $post->location ?: 'অবস্থান উল্লেখ নেই' }}
                            </span>

                            <span>
                                👁 {{ $post->views }} বার দেখা
                            </span>

<a href="{{ route('dashboard.entrepreneur.posts.applications.index', $post) }}"
   class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition">

    📩 আবেদনকারীদের বিস্তারিত দেখুন

    <span class="bg-blue-200 text-blue-800 px-2 py-0.5 rounded-full">
        {{ $post->applications_count ?? 0 }}
    </span>
</a>

                        </div>

                    </div>

                    <div class="flex flex-wrap gap-2">

                        <a href="{{ route('dashboard.entrepreneur.partnerships.edit', $post) }}"
                           class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-sm font-semibold">
                            সম্পাদনা
                        </a>

                        <form method="POST"
                              action="{{ route('dashboard.entrepreneur.partnerships.status', $post) }}">
                            @csrf
                            @method('PATCH')

                            <input type="hidden"
                                   name="status"
                                   value="{{ $post->status === 'published' ? 'paused' : 'published' }}">

                            <button type="submit"
                                    class="px-3 py-2 rounded-lg bg-amber-50 text-amber-700 text-sm font-semibold">
                                {{ $post->status === 'published' ? 'বন্ধ করুন' : 'প্রকাশ করুন' }}
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('dashboard.entrepreneur.partnerships.destroy', $post) }}"
                              onsubmit="return confirm('আপনি কি পোস্টটি মুছে ফেলতে চান?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="px-3 py-2 rounded-lg bg-red-50 text-red-700 text-sm font-semibold">
                                মুছুন
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">

                <p class="text-gray-500">
                    এখনো কোনো ব্যবসায়িক সহযোগিতার পোস্ট তৈরি করেননি।
                </p>

                <a href="{{ route('dashboard.entrepreneur.partnerships.create') }}"
                   class="inline-block mt-4 text-emerald-700 font-semibold">
                    প্রথম সহযোগিতার পোস্ট তৈরি করুন
                </a>

            </div>

        @endforelse

    </div>

    {{ $posts->links() }}

</div>
@endsection
