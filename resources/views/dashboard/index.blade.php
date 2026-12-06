
@extends('layouts.dashboard')

@section('title', $dashboardSetting?->title ?? 'ড্যাশবোর্ড')

@section('content')

@php
    $settings = $dashboardSetting?->design_settings ?? [];
    $widgets = $dashboardSetting?->widgets ?? [];
@endphp

<div class="space-y-6">

    <div class="bg-white border border-gray-100 rounded-2xl p-5 md:p-7">

        <h1 class="text-xl md:text-2xl font-bold text-gray-800">
            {{ $dashboardSetting?->title ?? $currentRole->name }}
        </h1>

        <p class="text-sm text-gray-500 mt-2">
            {{ $dashboardSetting?->subtitle ?? 'আপনার কার্যক্রম পরিচালনা করুন।' }}
        </p>

        @if($dashboardSetting?->welcome_text)
            <p class="text-gray-600 mt-4 leading-7">
                {{ $dashboardSetting->welcome_text }}
            </p>
        @endif

    </div>

    {{-- Dynamic Dashboard Widgets --}}
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">

        @foreach($widgets as $widget)

            <div class="bg-white border border-gray-100 rounded-2xl p-5">

                <div class="text-2xl mb-3">
                    {{ $widget['icon'] ?? '📊' }}
                </div>

                <h2 class="font-semibold text-gray-800">
                    {{ $widget['title'] ?? '' }}
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    {{ $widget['description'] ?? '' }}
                </p>

            </div>

        @endforeach

    </div>

    {{-- Role-specific modules can be added here later --}}

</div>

@endsection
