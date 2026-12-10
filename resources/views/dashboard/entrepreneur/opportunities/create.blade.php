
@extends('layouts.dashboard')

@section('title', 'নতুন ব্যবসার সুযোগ')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">নতুন ব্যবসার সুযোগ</h1>
        <p class="text-sm text-gray-500 mt-1">
            ডিলারশিপ, ডিস্ট্রিবিউটরশিপ, রিসেলারসহ ব্যবসার সুযোগ প্রকাশ করুন।
        </p>
    </div>

    <form method="POST"
          action="{{ route('dashboard.entrepreneur.opportunities.store') }}">
        @csrf

        @include('dashboard.entrepreneur.opportunities._form')

    </form>

</div>
@endsection
