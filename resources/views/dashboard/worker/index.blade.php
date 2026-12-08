
@extends('layouts.dashboard')

@section('title', 'স্থানীয় কাজের ড্যাশবোর্ড')

@section('content')
<div class="space-y-5">

    <div>
        <h1 class="text-xl font-bold text-gray-800">স্থানীয় কাজের ড্যাশবোর্ড</h1>
        <p class="text-sm text-gray-500 mt-1">কাজ খুঁজুন, কাজ পোস্ট করুন এবং আবেদন পরিচালনা করুন।</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach([
            ['আমার পোস্ট', $stats['my_posts'], '🧰'],
            ['প্রকাশিত পোস্ট', $stats['published'], '📢'],
            ['পোস্টে আবেদন', $stats['applications_received'], '👥'],
            ['আমার আবেদন', $stats['my_applications'], '📨'],
        ] as $item)
            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <div class="text-2xl">{{ $item[2] }}</div>
                <div class="text-xl font-bold text-gray-800 mt-2">{{ $item[1] }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ $item[0] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid sm:grid-cols-2 gap-3">
        <a href="{{ route('dashboard.worker.works.index') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl p-4">
            <div class="text-lg">🔎 কাজ খুঁজুন</div>
            <p class="text-xs text-emerald-50 mt-1">স্থানীয় কাজ দেখুন এবং আবেদন করুন।</p>
        </a>

        <a href="{{ route('dashboard.worker.works.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl p-4">
            <div class="text-lg">➕ নতুন কাজ পোস্ট</div>
            <p class="text-xs text-blue-50 mt-1">কর্মী খুঁজতে আপনার কাজ প্রকাশ করুন।</p>
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="p-4 border-b font-semibold text-gray-800">সাম্প্রতিক পোস্ট</div>

        @forelse($recentPosts as $work)
            <div class="p-4 border-b last:border-0 flex flex-wrap justify-between gap-3">
                <div>
                    <div class="font-semibold text-gray-800">{{ $work->title }}</div>
                    <div class="text-xs text-gray-500 mt-1">
                        {{ $work->applications_count }} জন আবেদনকারী
                    </div>
                </div>

                <a href="{{ route('dashboard.worker.applicants.index', $work) }}"
                   class="text-sm text-emerald-700 font-semibold">
                    আবেদন দেখুন
                </a>
            </div>
        @empty
            <p class="p-6 text-center text-sm text-gray-500">এখনো কোনো কাজ পোস্ট করেননি।</p>
        @endforelse
    </div>

</div>
@endsection
