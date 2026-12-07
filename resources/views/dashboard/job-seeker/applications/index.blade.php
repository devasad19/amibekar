
@extends('layouts.dashboard')

@section('title', 'আমার আবেদনসমূহ')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">আমার আবেদনসমূহ</h1>
        <p class="text-sm text-gray-500 mt-1">
            যেসব চাকরিতে আবেদন করেছেন সেগুলোর তালিকা ও অবস্থা দেখুন।
        </p>
    </div>

    <div class="bg-white border rounded-2xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">চাকরির পদ</th>
                        <th class="px-5 py-4">প্রতিষ্ঠান</th>
                        <th class="px-5 py-4">আবেদনের তারিখ</th>
                        <th class="px-5 py-4">আবেদনের অবস্থা</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($applications as $application)

                        @php
                            $labels = [
                                'pending' => 'অপেক্ষমাণ',
                                'reviewing' => 'পর্যালোচনাধীন',
                                'shortlisted' => 'প্রাথমিকভাবে নির্বাচিত',
                                'selected' => 'নির্বাচিত',
                                'rejected' => 'বাতিল',
                            ];

                            $colors = [
                                'pending' => 'bg-amber-50 text-amber-700',
                                'reviewing' => 'bg-blue-50 text-blue-700',
                                'shortlisted' => 'bg-indigo-50 text-indigo-700',
                                'selected' => 'bg-green-50 text-green-700',
                                'rejected' => 'bg-red-50 text-red-700',
                            ];
                        @endphp

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $application->job?->title ?? 'চাকরি পাওয়া যায়নি' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $application->job?->organization?->name ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $application->applied_at?->format('d-m-Y') ?? $application->created_at?->format('d-m-Y') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex px-3 py-1.5 rounded-full text-xs font-semibold
                                    {{ $colors[$application->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $labels[$application->status] ?? $application->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-gray-500">
                                আপনি এখনো কোনো চাকরিতে আবেদন করেননি।
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($applications->hasPages())
            <div class="p-5 border-t">
                {{ $applications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
