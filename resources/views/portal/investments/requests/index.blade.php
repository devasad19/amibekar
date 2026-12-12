@extends('layouts.portal')

@section('title', 'বিনিয়োগ প্রত্যাশীদের আবেদন | Amibekar.com')

@section('content')

<section class="max-w-7xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
            বিনিয়োগ প্রত্যাশীদের আবেদন
        </h1>

        <p class="text-gray-500 mt-2">
            যেসব উদ্যোক্তা ব্যবসা শুরু বা সম্প্রসারণের জন্য বিনিয়োগ খুঁজছেন, তাঁদের প্রস্তাব দেখুন।
        </p>
    </div>

    <form method="GET" action="{{ route('investments.requests.index') }}"
          class="bg-white border rounded-xl p-4 mb-7 flex flex-col sm:flex-row gap-3">

        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="ব্যবসা বা বিনিয়োগের ক্ষেত্র লিখুন"
               class="flex-1 border rounded-lg px-4 py-3">

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
            খুঁজুন
        </button>

    </form>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

        @forelse($investmentRequests as $item)

            <a href="{{ route('investments.requests.show', $item->slug) }}"
               class="bg-white border rounded-xl p-5 hover:border-blue-400 hover:shadow-md transition">

                <div class="flex justify-between items-center gap-2">

                    <span class="text-xs bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full">
                        {{ $item->category?->name ?? 'বিনিয়োগ প্রয়োজন' }}
                    </span>

                    <span class="text-xs text-gray-400">
                        {{ $item->published_at?->diffForHumans() }}
                    </span>

                </div>

                <h2 class="font-bold text-lg text-gray-900 mt-4">
                    {{ $item->title }}
                </h2>

                @if($item->business_name)
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $item->business_name }}
                    </p>
                @endif

                <p class="text-sm text-gray-500 mt-3 leading-6">
                    {{ \Illuminate\Support\Str::limit($item->business_description, 120) }}
                </p>

                <div class="mt-4 space-y-2 text-sm text-gray-600">

                    <p>
                        💰 প্রয়োজন:
                        {{ number_format((float) $item->amount_required) }} টাকা
                    </p>

                    <p>
                        📍 {{ $item->location ?: 'স্থান উল্লেখ নেই' }}
                    </p>

                    <p>
                        🏢 ব্যবসার পর্যায়:
                        {{ $item->business_stage ?: 'উল্লেখ নেই' }}
                    </p>

                    <p>
                        🤝 বিনিয়োগের ধরন:
                        {{ $item->investment_model ?: 'আলোচনা সাপেক্ষে' }}
                    </p>

                </div>

                <div class="mt-5 pt-4 border-t flex justify-between items-center">

                    <span class="text-sm text-gray-500">
                        {{ $item->user?->name ?? 'উদ্যোক্তা' }}
                    </span>

                    <span class="text-sm font-bold text-blue-600">
                        বিস্তারিত →
                    </span>

                </div>

            </a>

        @empty

            <div class="col-span-full text-center bg-white border border-dashed rounded-xl py-12 text-gray-500">
                এখনো কোনো বিনিয়োগের আবেদন প্রকাশিত হয়নি।
            </div>

        @endforelse

    </div>

    <div class="mt-8">
        {{ $investmentRequests->links() }}
    </div>

</section>

@endsection