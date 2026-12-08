
@extends('layouts.dashboard')

@section('title', 'কাজের আবেদনকারী')

@section('content')
<div class="space-y-4">

    <div>
        <h1 class="text-xl font-bold text-gray-800">কাজের আবেদনকারী</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $work->title }}</p>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white border rounded-xl overflow-hidden">
        @forelse($applications as $application)
            <div class="p-4 border-b last:border-0 space-y-3">

                <div class="flex flex-wrap justify-between gap-2">
                    <div>
                        <h2 class="font-semibold text-gray-800">
                            {{ $application->user->name ?? 'নাম পাওয়া যায়নি' }}
                        </h2>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $application->user->email ?? '' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            আবেদন: {{ $application->applied_at?->format('d-m-Y h:i A') ?? '-' }}
                        </p>
                    </div>

                    <span class="text-xs px-2.5 py-1 rounded-full h-fit
                        {{ $application->status === 'accepted' ? 'bg-green-50 text-green-700' : '' }}
                        {{ $application->status === 'rejected' ? 'bg-red-50 text-red-700' : '' }}
                        {{ $application->status === 'pending' ? 'bg-amber-50 text-amber-700' : '' }}">
                        {{ ['pending'=>'অপেক্ষমাণ','accepted'=>'গৃহীত','rejected'=>'বাতিল'][$application->status] ?? $application->status }}
                    </span>
                </div>

                @if($application->message)
                    <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-700">
                        {{ $application->message }}
                    </div>
                @endif

                @if($application->status === 'pending')
                    <div class="flex flex-wrap gap-2">
                        <form method="POST"
                              action="{{ route('dashboard.worker.applicants.status', [$work, $application]) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="accepted">
                            <button class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold">
                                আবেদন গ্রহণ করুন
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('dashboard.worker.applicants.status', [$work, $application]) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button class="px-3 py-2 bg-red-50 text-red-700 rounded-lg text-xs font-semibold">
                                আবেদন বাতিল
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        @empty
            <div class="p-10 text-center text-sm text-gray-500">
                এই কাজের জন্য এখনো কোনো আবেদন আসেনি।
            </div>
        @endforelse

        <div class="p-3">{{ $applications->links() }}</div>
    </div>
</div>
@endsection
