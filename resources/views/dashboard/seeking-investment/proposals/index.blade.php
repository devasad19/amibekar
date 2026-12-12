
@extends('layouts.dashboard')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            প্রাপ্ত বিনিয়োগ প্রস্তাবসমূহ
        </h1>
        <p class="text-gray-500 mt-1">
            বিনিয়োগকারীরা আপনার ব্যবসার জন্য যেসব প্রস্তাব পাঠিয়েছেন।
        </p>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">সর্বমোট প্রস্তাব</p>
            <p class="text-2xl font-bold mt-2">
                {{ $counts->total ?? 0 }}
            </p>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">অপেক্ষমাণ</p>
            <p class="text-2xl font-bold text-amber-600 mt-2">
                {{ $counts->pending ?? 0 }}
            </p>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">গৃহীত</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">
                {{ $counts->accepted ?? 0 }}
            </p>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">প্রত্যাখ্যাত</p>
            <p class="text-2xl font-bold text-red-600 mt-2">
                {{ $counts->rejected ?? 0 }}
            </p>
        </div>

    </div>

    {{-- Filter --}}
    <form method="GET" class="mb-5 flex flex-wrap gap-3">

        <select name="status"
                class="rounded-lg border-gray-300 text-sm"
                onchange="this.form.submit()">

            <option value="">সকল প্রস্তাব</option>

            <option value="pending" @selected(request('status') === 'pending')>
                অপেক্ষমাণ
            </option>

            <option value="accepted" @selected(request('status') === 'accepted')>
                গৃহীত
            </option>

            <option value="rejected" @selected(request('status') === 'rejected')>
                প্রত্যাখ্যাত
            </option>

        </select>

        @if(request('status'))
            <a href="{{ route('dashboard.seeking-investment.proposals.index') }}"
               class="px-4 py-2 text-sm rounded-lg border text-gray-600">
                ফিল্টার মুছুন
            </a>
        @endif

    </form>

    {{-- Proposals --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        @forelse($proposals as $proposal)

            <div class="p-4 md:p-5 border-b last:border-b-0">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div class="min-w-0">

                        <h2 class="font-semibold text-gray-900">
                            {{ $proposal->investmentRequest->title ?? 'আবেদন পাওয়া যায়নি' }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            বিনিয়োগকারী:
                            {{ $proposal->sender->name ?? 'অজানা ব্যবহারকারী' }}
                        </p>

                        <p class="text-sm text-gray-600 mt-2">
                            প্রস্তাবিত বিনিয়োগ:
                            <strong class="text-emerald-700">
                                {{ number_format((float) $proposal->proposed_amount, 2) }} টাকা
                            </strong>
                        </p>

                        <p class="text-xs text-gray-400 mt-2">
                            পাঠানো হয়েছে:
                            {{ $proposal->created_at?->format('d-m-Y h:i A') }}
                        </p>

                    </div>

                    <div class="flex flex-wrap items-center gap-3">

                        @if($proposal->status === 'pending')
                            <span class="px-3 py-1 rounded-full text-xs bg-amber-50 text-amber-700">
                                অপেক্ষমাণ
                            </span>
                        @elseif($proposal->status === 'accepted')
                            <span class="px-3 py-1 rounded-full text-xs bg-emerald-50 text-emerald-700">
                                গৃহীত
                            </span>
                        @elseif($proposal->status === 'rejected')
                            <span class="px-3 py-1 rounded-full text-xs bg-red-50 text-red-700">
                                প্রত্যাখ্যাত
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-600">
                                {{ $proposal->status }}
                            </span>
                        @endif

                        <a href="{{ route('dashboard.seeking-investment.proposals.show', $proposal) }}"
                           class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">
                            বিস্তারিত
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="p-10 text-center">
                <h3 class="font-semibold text-gray-800">
                    এখনো কোনো বিনিয়োগ প্রস্তাব পাওয়া যায়নি।
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    আপনার প্রকাশিত আবেদন দেখে বিনিয়োগকারীরা প্রস্তাব পাঠালে এখানে দেখা যাবে।
                </p>
            </div>

        @endforelse

    </div>

    <div class="mt-6">
        {{ $proposals->links() }}
    </div>

</div>

@endsection
