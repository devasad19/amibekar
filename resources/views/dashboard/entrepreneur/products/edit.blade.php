@extends('layouts.dashboard')

@section('title', 'পণ্য বা সেবা সম্পাদনা')

@section('content')

<div class="space-y-5">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            পণ্য বা সেবা সম্পাদনা
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            {{ $product->name }}-এর তথ্য পরিবর্তন করুন।
        </p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-red-700">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('dashboard.entrepreneur.products.update', $product) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        @include('dashboard.entrepreneur.products._form')

    </form>

</div>

@endsection