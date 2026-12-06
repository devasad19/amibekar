
@extends('layouts.dashboard')

@section('title', $roleLabel . ' ড্যাশবোর্ড')

@section('page-heading', $roleLabel . ' ড্যাশবোর্ড')

@section('content')

    @php
        $dashboardView = 'dashboard.roles.dashboards.' . $role->slug;
    @endphp

    @if(View::exists($dashboardView))

        @include($dashboardView)

    @else

        <div class="max-w-7xl mx-auto bg-white border border-gray-200 rounded-2xl p-8 text-center">

            <div class="text-4xl mb-4">🚧</div>

            <h2 class="text-lg font-bold text-gray-800">
                ড্যাশবোর্ড প্রস্তুত করা হচ্ছে
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                এই ভূমিকার ড্যাশবোর্ড শিগগিরই যুক্ত করা হবে।
            </p>

        </div>

    @endif

@endsection
