
@extends('layouts.dashboard')

@section('title', 'আমার আবেদন')

@section('content')
<div class="space-y-4">

    <div>
        <h1 class="text-xl font-bold text-gray-800">আমার আবেদন</h1>
        <p class="text-xs text-gray-500 mt-1">আপনি যেসব স্থানীয় কাজে আবেদন করেছেন।</p>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-red-50 text-red-700 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    <div class="bg-white border rounded-xl overflow-hidden">
        @forelse($applications as $application)
            <div class="p-4 border-b last:border-0 flex flex-wrap justify-between gap-3">

                <div class="min-w-0">
                    <h2 class="font-semibold text-gray-800">
                        {{ $application->workPost->title ?? 'কাজটি আর পাওয়া যাচ্ছে না' }}
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        পোস্টদাতা: {{ $application->workPost->poster->name ?? '-' }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        আবেদনের তারিখ: {{ $application->applied_at?->format('d-m-Y h:i A') ?? '-' }}
                    </p>

                    @if($application->message)
                        <p class="text-sm text-gray-600 mt-2">{{ $application->message }}</p>
                    @endif

                    @php
                        $labels = [
                            'pending' => 'অপেক্ষমাণ',
                            'accepted' => 'গৃহীত',
                            'rejected' => 'বাতিল',
                        ];

                        $colors = [
                            'pending' => 'bg-amber-50 text-amber-700',
                            'accepted' => 'bg-green-50 text-green-700',
                            'rejected' => 'bg-red-50 text-red-700',
                        ];
                    @endphp

                    <span class="inline-flex mt-2 px-2.5 py-1 rounded-full text-xs {{ $colors[$application->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ $labels[$application->status] ?? $application->status }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    @if($application->workPost)
                        <a href="{{ route('dashboard.worker.works.show', $application->workPost) }}"
                           class="text-xs text-emerald-700 font-semibold">
                            কাজ দেখুন
                        </a>
                    @endif

                    @if($application->status === 'pending')
                        <form method="POST"
                              action="{{ route('dashboard.worker.applications.destroy', $application) }}"
                              onsubmit="return confirm('আপনার আবেদন বাতিল করতে চান?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs text-red-600">বাতিল</button>
                        </form>
                    @endif
                </div>

            </div>
        @empty
            <div class="p-10 text-center text-sm text-gray-500">
                আপনি এখনো কোনো কাজে আবেদন করেননি।
            </div>
        @endforelse

        <div class="p-3">{{ $applications->links() }}</div>
    </div>
</div>
@endsection
