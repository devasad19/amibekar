
@extends('layouts.dashboard')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                আমার বিনিয়োগ আবেদন
            </h1>
            <p class="text-gray-500 mt-1">
                আপনার প্রকাশিত ব্যবসায়িক বিনিয়োগের আবেদনসমূহ।
            </p>
        </div>

        <a href="{{ route('investments.requests.create') }}"
           class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-center font-semibold">
            নতুন আবেদন প্রকাশ করুন
        </a>

    </div>

    <div class="bg-white border rounded-xl overflow-hidden">

        @forelse($applications as $application)

            <div class="p-4 md:p-5 border-b last:border-0">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div class="min-w-0">

                        <h2 class="font-bold text-gray-900">
                            {{ $application->title }}
                        </h2>

                        @if($application->business_name)
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $application->business_name }}
                            </p>
                        @endif

                        <div class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-gray-600 mt-3">

                            <span>
                                প্রয়োজন:
                                <strong>
                                    {{ number_format((float) $application->amount_required, 2) }} টাকা
                                </strong>
                            </span>

                            <span>
                                প্রস্তাব পেয়েছেন:
                                <strong>
                                    {{ $application->received_proposals_count }}
                                </strong>
                            </span>

                            <span>
                                প্রকাশ:
                                {{ $application->published_at?->format('d-m-Y') ?? 'প্রকাশিত নয়' }}
                            </span>

                        </div>

                    </div>

                    <div class="flex items-center gap-3">

                        @if($application->status === 'published')
                            <span class="text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                প্রকাশিত
                            </span>
                        @elseif($application->status === 'paused')
                            <span class="text-xs px-3 py-1 rounded-full bg-amber-50 text-amber-700">
                                স্থগিত
                            </span>
                        @elseif($application->status === 'closed')
                            <span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-600">
                                বন্ধ
                            </span>
                        @else
                            <span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-600">
                                খসড়া
                            </span>
                        @endif

                        <a href="{{ route('dashboard.seeking-investment.my-applications.show', $application) }}"
                           class="px-4 py-2 rounded-lg border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-sm font-semibold">
                            বিস্তারিত
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="p-10 text-center">

                <h3 class="font-semibold text-gray-800">
                    আপনি এখনো কোনো বিনিয়োগ আবেদন প্রকাশ করেননি।
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    আপনার ব্যবসার জন্য বিনিয়োগ প্রয়োজন হলে নতুন আবেদন প্রকাশ করুন।
                </p>

                <a href="{{ route('investments.requests.create') }}"
                   class="inline-block mt-5 px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold">
                    বিনিয়োগের আবেদন প্রকাশ করুন
                </a>

            </div>

        @endforelse

    </div>

    <div class="mt-6">
        {{ $applications->links() }}
    </div>

</div>

@endsection
