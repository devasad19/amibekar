@extends('layouts.dashboard')

@section('title', 'কোর্স সম্পাদনা')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <h1 class="text-xl font-bold text-gray-800">কোর্স সম্পাদনা</h1>
    @include('dashboard.trainer.courses._form')
</div>
@endsection
