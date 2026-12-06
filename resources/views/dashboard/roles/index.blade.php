
@extends('layouts.dashboard')

@section('title', 'আমার ভূমিকা')
@section('page-heading', 'আমার ভূমিকা')

@section('content')

<div class="max-w-7xl mx-auto space-y-7">

    {{-- Page Header --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-700 to-teal-600 p-6 md:p-8 text-white">

        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-2 text-sm text-emerald-100 mb-3">
                <i class="fa-solid fa-layer-group"></i>
                ভূমিকা ব্যবস্থাপনা
            </span>

            <h2 class="text-2xl md:text-3xl font-bold">
                আপনার কাজের ক্ষেত্র নির্বাচন করুন
            </h2>

            <p class="text-emerald-50 text-sm md:text-base mt-3 leading-7">
                আপনার প্রয়োজন অনুযায়ী এক বা একাধিক ভূমিকা তৈরি করুন।
                প্রতিটি ভূমিকার জন্য আলাদা প্রোফাইল ও কাজের ড্যাশবোর্ড থাকবে।
            </p>
        </div>

        <div class="absolute -right-10 -bottom-16 opacity-10">
            <i class="fa-solid fa-briefcase text-[190px]"></i>
        </div>
    </div>


    {{-- Information --}}
    <div class="flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50 p-4">

        <i class="fa-solid fa-circle-info text-blue-600 mt-1"></i>

        <p class="text-sm text-blue-800 leading-6">
            একটি ভূমিকা সক্রিয় করলে সেই ভূমিকার জন্য আলাদা ড্যাশবোর্ড পাবেন।
            অন্য ভূমিকা যুক্ত করতে চাইলে সেটির প্রোফাইলও তৈরি করতে পারবেন।
        </p>

    </div>


    {{-- Role Groups --}}
    <div class="space-y-7">

        @foreach($roleGroups as $group)

            <section class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">

                {{-- Group Header --}}
                <div class="flex items-start gap-4 p-5 md:p-6 border-b border-gray-100">

                    <div class="w-12 h-12 shrink-0 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                        <i class="fa-solid fa-layer-group text-xl"></i>
                    </div>

                    <div class="min-w-0">
                        <h3 class="text-lg md:text-xl font-bold text-gray-800">
                            {{ $group['title'] }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1 leading-6">
                            {{ $group['description'] }}
                        </p>
                    </div>

                </div>


                {{-- Individual Roles --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 md:p-6">

                    @foreach($group['roles'] as $slug => $item)

                        @if($item['role'])

                            @php
                                $role = $item['role'];
                                $isActive = $item['is_active'];
                                $hasProfile = (bool) $item['profile'];
                            @endphp

                            <div class="group rounded-xl border border-gray-200 p-5 hover:border-emerald-300 hover:shadow-md transition duration-200">

                                {{-- Role Information --}}
                                <div class="flex items-start gap-3">

                                    <div class="w-11 h-11 shrink-0 rounded-xl bg-gray-100 text-gray-700 flex items-center justify-center group-hover:bg-emerald-50 group-hover:text-emerald-700 transition">
                                        <i class="fa-solid fa-user text-lg"></i>
                                    </div>

                                    <div class="flex-1 min-w-0">

                                        <div class="flex flex-wrap items-center gap-2">

                                            <h4 class="font-bold text-gray-800">
                                                {{ $item['label'] }}
                                            </h4>

                                            @if($isActive)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                    <i class="fa-solid fa-check-circle"></i>
                                                    সক্রিয়
                                                </span>
                                            @elseif($hasProfile)
                                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                    প্রোফাইল সংরক্ষিত
                                                </span>
                                            @else
                                                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                    তৈরি করা হয়নি
                                                </span>
                                            @endif

                                        </div>

                                        <p class="text-sm text-gray-500 mt-2 leading-6">
                                            {{ $item['description'] }}
                                        </p>

                                    </div>

                                </div>


                                {{-- Actions --}}
                                <div class="flex flex-col sm:flex-row gap-2 mt-5">

                                    @if($isActive)

                                        <a href="{{ route('dashboard.roles.show', $role) }}"
                                           class="flex-1 inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">

                                            <i class="fa-solid fa-gauge-high"></i>
                                            ড্যাশবোর্ড খুলুন

                                        </a>

                                        <a href="{{ route('dashboard.roles.setup', $role) }}"
                                           class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">

                                            <i class="fa-solid fa-pen-to-square"></i>
                                            প্রোফাইল সম্পাদনা

                                        </a>

                                    @else

                                        <a href="{{ route('dashboard.roles.setup', $role) }}"
                                           class="flex-1 inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">

                                            @if($hasProfile)
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                প্রোফাইল সম্পাদনা ও সক্রিয় করুন
                                            @else
                                                <i class="fa-solid fa-plus"></i>
                                                প্রোফাইল তৈরি করুন
                                            @endif

                                        </a>

                                    @endif

                                </div>

                            </div>

                        @endif

                    @endforeach

                </div>

            </section>

        @endforeach

    </div>

</div>

@endsection
