
@extends('layouts.dashboard')

@section('title', 'নতুন ব্যবসায়িক সহযোগিতা')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            নতুন ব্যবসায়িক সহযোগিতা
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            বিনিয়োগকারী, ব্যবসায়িক পার্টনার অথবা যৌথ উদ্যোগের জন্য পোস্ট তৈরি করুন।
        </p>
    </div>

    <form method="POST"
          action="{{ route('dashboard.entrepreneur.partnerships.store') }}">
        @csrf

        @include('dashboard.entrepreneur.partnerships._form')
    </form>

</div>
@endsection
