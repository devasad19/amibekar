
@extends('layouts.portal')

@section('title', 'চাকরিতে আবেদন - ' . $job->title)

@section('content')

<div class="min-h-screen bg-slate-50 py-10">

    <div class="max-w-3xl mx-auto px-4">

        <a href="{{ route('jobs.show', $job->slug) }}"
           class="text-sm text-emerald-700 font-semibold">
            ← চাকরির বিবরণে ফিরে যান
        </a>

        <div class="bg-white border border-gray-200 rounded-2xl p-6 md:p-9 mt-5">

            <h1 class="text-2xl font-bold text-gray-900">
                চাকরিতে আবেদন
            </h1>

            <div class="mt-4 p-4 bg-slate-50 rounded-xl">

                <h2 class="font-bold text-gray-800">
                    {{ $job->title }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $job->organization?->name }}
                </p>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $job->location?->name }}
                </p>

            </div>

            <form action="{{ route('jobs.apply.store', $job->slug) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="mt-8 space-y-6">

                @csrf

                {{-- Applicant Information --}}
                <div>

                    <h2 class="font-bold text-gray-800 mb-4">
                        আবেদনকারীর তথ্য
                    </h2>

                    <div class="grid sm:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                নাম
                            </label>

                            <input type="text"
                                   value="{{ auth()->user()->name }}"
                                   readonly
                                   class="w-full border border-gray-300 bg-gray-50 rounded-lg px-4 py-3 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                ইমেইল
                            </label>

                            <input type="email"
                                   value="{{ auth()->user()->email }}"
                                   readonly
                                   class="w-full border border-gray-300 bg-gray-50 rounded-lg px-4 py-3 text-sm">
                        </div>

                    </div>

                </div>


                {{-- Cover Letter --}}
                <div>

                    <label for="cover_letter"
                           class="block text-sm font-bold text-gray-800 mb-2">
                        আবেদনপত্র / Cover Letter
                    </label>

                    <textarea name="cover_letter"
                              id="cover_letter"
                              rows="7"
                              maxlength="5000"
                              placeholder="কেন আপনি এই চাকরির জন্য উপযুক্ত, আপনার অভিজ্ঞতা ও দক্ষতা সংক্ষেপে লিখুন..."
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">{{ old('cover_letter') }}</textarea>

                    @error('cover_letter')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Resume --}}
                <div>

                    <label for="resume"
                           class="block text-sm font-bold text-gray-800 mb-2">
                        CV / Resume (PDF)
                    </label>

                    <input type="file"
                           name="resume"
                           id="resume"
                           accept=".pdf,application/pdf"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">

                    <p class="text-xs text-gray-500 mt-2">
                        PDF ফাইল আপলোড করতে পারবেন। সর্বোচ্চ ৫ MB। এটি ঐচ্ছিক।
                    </p>

                    @error('resume')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Confirmation --}}
                <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4">

                    <p class="text-sm text-emerald-800 leading-6">
                        আবেদন জমা দেওয়ার পর নিয়োগদাতা আপনার আবেদন ও সংযুক্ত তথ্য দেখতে পারবেন।
                        জমা দেওয়ার আগে তথ্যগুলো যাচাই করে নিন।
                    </p>

                </div>


                @error('application')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror


                <div class="flex flex-col sm:flex-row gap-3">

                    <button type="submit"
                            class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl">
                        আবেদন জমা দিন
                    </button>

                    <a href="{{ route('jobs.show', $job->slug) }}"
                       class="text-center px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold">
                        বাতিল করুন
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
