@extends('layouts.portal')

@section('title', $businessPost->title . ' | Amibekar')

@section('content')

<section class="bg-gradient-to-br from-emerald-800 to-emerald-600 text-white">
    <div class="max-w-5xl mx-auto px-4 py-12">

        <a href="{{ $businessPost->post_type === 'opportunity'
            ? route('opportunities.index')
            : route('partnerships.index') }}"
           class="text-sm text-emerald-100 hover:text-white">
            ← ফিরে যান
        </a>

        <div class="mt-7">
            <span class="bg-white/15 px-3 py-1.5 rounded-full text-sm">
                {{ $businessPost->category?->name }}
            </span>

            <h1 class="text-3xl md:text-4xl font-bold mt-5">
                {{ $businessPost->title }}
            </h1>

            <p class="mt-4 text-emerald-50">
                {{ $businessPost->short_description }}
            </p>

            <div class="flex flex-wrap gap-4 mt-6 text-sm text-emerald-50">
                <span>📍 {{ $businessPost->location ?: 'স্থান উল্লেখ নেই' }}</span>
                <span>👁 {{ number_format($businessPost->views) }} বার দেখা হয়েছে</span>
                <span>📅 প্রকাশিত {{ $businessPost->published_at?->format('d-m-Y') }}</span>
            </div>
        </div>

    </div>
</section>

<section class="max-w-5xl mx-auto px-4 py-10">

    @if(session('success'))
        <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-7">

        {{-- Details --}}
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl p-5 md:p-7">

            <h2 class="text-xl font-bold text-gray-900 mb-5">
                বিস্তারিত বিবরণ
            </h2>

            <div class="text-gray-700 leading-8 whitespace-pre-line">
                {{ $businessPost->description }}
            </div>

            @if($businessPost->investment_required)
                <div class="mt-8 bg-emerald-50 border border-emerald-100 rounded-xl p-5">
                    <h3 class="font-bold text-emerald-800">বিনিয়োগের তথ্য</h3>

                    <p class="text-sm text-gray-700 mt-2">
                        @if($businessPost->investment_min || $businessPost->investment_max)
                            সম্ভাব্য বিনিয়োগ:
                            {{ $businessPost->investment_min ? number_format((float) $businessPost->investment_min) : '—' }}
                            থেকে
                            {{ $businessPost->investment_max ? number_format((float) $businessPost->investment_max) : '—' }}
                            টাকা
                        @else
                            বিনিয়োগের পরিমাণ আলোচনা সাপেক্ষে।
                        @endif
                    </p>
                </div>
            @endif

            @if($businessPost->application_deadline)
                <div class="mt-5 text-sm text-gray-600">
                    <strong>আবেদনের শেষ তারিখ:</strong>
                    {{ $businessPost->application_deadline->format('d-m-Y') }}
                </div>
            @endif

        </div>








        {{-- Apply Box --}}
        <aside class="space-y-5">


<div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
    <div class="flex items-start gap-3">
        <span class="text-xl">🔒</span>

        <div>
            <h3 class="font-semibold text-gray-800">
                কর্তৃপক্ষের যোগাযোগের তথ্য
            </h3>

            <p class="text-sm text-gray-700 mt-1 leading-6">
                আপনার আবেদন গৃহীত হলে আপনি আপনার ড্যাশবোর্ড
                থেকে কর্তৃপক্ষের যোগাযোগের তথ্য দেখতে পারবেন।
                আবেদন গ্রহণের আগে এই তথ্য প্রকাশ করা হবে না।
            </p>
        </div>
    </div>
</div>




            <div class="bg-white border border-gray-200 rounded-2xl p-5">

                <h2 class="font-bold text-lg text-gray-900">
                    আবেদন করুন
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    আগ্রহী হলে আপনার প্রস্তাব পাঠান। পোস্টদাতা আপনার আবেদন পর্যালোচনা করবেন।
                </p>

                @auth

                    @if($businessPost->user_id === auth()->id())

                        <div class="mt-5 bg-amber-50 text-amber-800 p-3 rounded-lg text-sm">
                            এটি আপনার নিজের প্রকাশিত পোস্ট। এখানে আবেদন করতে পারবেন না।
                        </div>

                    @elseif($hasApplied)

                        <div class="mt-5 bg-emerald-50 text-emerald-800 p-3 rounded-lg text-sm">
                            <strong>✓</strong> আপনি ইতোমধ্যে আবেদন করেছেন।
                        </div>

                    @elseif($businessPost->application_deadline && $businessPost->application_deadline->lt(today()))

                        <div class="mt-5 bg-red-50 text-red-700 p-3 rounded-lg text-sm">
                            আবেদনের সময়সীমা শেষ হয়েছে।
                        </div>

                    @else

                        <form action="{{ route('business-posts.apply', $businessPost) }}"
                              method="POST"
                              class="mt-5 space-y-4">

                            @csrf

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    আপনার প্রস্তাব ও আগ্রহের বিবরণ
                                </label>

                                <textarea name="message"
                                          rows="6"
                                          required
                                          minlength="20"
                                          maxlength="3000"
                                          placeholder="আপনি কেন আগ্রহী, কীভাবে সহযোগিতা করতে চান এবং আপনার অভিজ্ঞতা সম্পর্কে লিখুন..."
                                          class="w-full rounded-xl border border-gray-300 px-3 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">{{ old('message') }}</textarea>

                                @error('message')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            @if($businessPost->investment_required)
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        আপনার প্রস্তাবিত বিনিয়োগ (টাকা)
                                    </label>

                                    <input type="number"
                                           name="offered_investment"
                                           min="0"
                                           step="0.01"
                                           value="{{ old('offered_investment') }}"
                                           placeholder="যেমন: ৫০০০০"
                                           class="w-full rounded-xl border border-gray-300 px-3 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                                    @error('offered_investment')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            <button type="submit"
                                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl transition">
                                আবেদন জমা দিন
                            </button>

                        </form>

                    @endif

                @else

                    <a href="{{ route('login') }}"
                       class="block text-center mt-5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl">
                        লগইন করে আবেদন করুন
                    </a>

                    <p class="text-xs text-gray-500 text-center mt-3">
                        অ্যাকাউন্ট না থাকলে প্রথমে নিবন্ধন করুন।
                    </p>

                @endauth

            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">
                <h3 class="font-semibold text-gray-800">পোস্টদাতা</h3>
                <p class="text-sm text-gray-600 mt-2">
                    {{ $businessPost->user?->name ?? 'উদ্যোক্তা' }}
                </p>
                <p class="text-xs text-gray-500 mt-2">
                    যোগাযোগের জন্য আবেদন জমা দিন।
                </p>
            </div>

        </aside>

    </div>

</section>

@endsection