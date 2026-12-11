
@extends('layouts.dashboard')

@section('title', 'ব্যবসায়িক সহযোগিতা সম্পাদনা')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            ব্যবসায়িক সহযোগিতা সম্পাদনা
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            পোস্টের তথ্য পরিবর্তন করুন।
        </p>
    </div>

    <form method="POST"
          action="{{ route('dashboard.entrepreneur.partnerships.update', $businessPost) }}">
        @csrf
        @method('PUT')

        @include('dashboard.entrepreneur.partnerships._form')
    </form>

</div>
@endsection
