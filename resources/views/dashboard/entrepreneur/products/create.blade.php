@extends('layouts.dashboard')

@section('title', 'নতুন পণ্য বা সেবা')

@section('content')

<div class="space-y-5">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            নতুন পণ্য বা সেবা যোগ করুন
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            আপনার ব্যবসার পণ্য অথবা সেবার তথ্য প্রকাশ করুন।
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
        action="{{ route('dashboard.entrepreneur.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        @include('dashboard.entrepreneur.products._form')

    </form>

</div>

@endsection