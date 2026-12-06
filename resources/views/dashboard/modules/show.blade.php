
@extends('layouts.dashboard')

@section('title', $module->name)

@section('content')

@php
    $variant = $design['variant'] ?? 'default';

    $containerClass = match($variant) {
        'compact' => 'max-w-5xl',
        'wide' => 'max-w-full',
        default => 'max-w-7xl',
    };
@endphp

<div class="{{ $containerClass }} mx-auto space-y-6">

    {{-- Page Heading --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 md:p-7">

        <div class="flex items-start gap-4">

            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0">
                {{ $module->icon ?? '📁' }}
            </div>

            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                    {{ $module->name }}
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    {{ $module->description }}
                </p>
            </div>

        </div>

    </div>

    {{-- Dynamic Introduction --}}
    @if(!empty($content['intro']))
        <div class="bg-white rounded-2xl border border-gray-100 p-5 md:p-6">

            <p class="text-gray-600 leading-7">
                {{ $content['intro'] }}
            </p>

        </div>
    @endif

    {{-- Dynamic Cards --}}
    @if(!empty($content['cards']))
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">

            @foreach($content['cards'] as $card)

                <div class="bg-white rounded-2xl border border-gray-100 p-5 hover:shadow-sm transition">

                    <div class="text-2xl mb-3">
                        {{ $card['icon'] ?? '📌' }}
                    </div>

                    <h2 class="font-semibold text-gray-800">
                        {{ $card['title'] ?? '' }}
                    </h2>

                    <p class="text-sm text-gray-500 mt-2 leading-6">
                        {{ $card['description'] ?? '' }}
                    </p>

                </div>

            @endforeach

        </div>
    @endif

    {{-- Empty State --}}
    @if(empty($content['intro']) && empty($content['cards']))
        <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-10 text-center">

            <div class="text-4xl mb-3">🚧</div>

            <h2 class="font-semibold text-gray-700">
                এই মডিউলের কার্যক্রম প্রস্তুত করা হচ্ছে
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                খুব শিগগিরই এখানে প্রয়োজনীয় সুবিধাগুলো যুক্ত করা হবে।
            </p>

        </div>
    @endif

</div>

@endsection
