@extends('layouts.dashboard')

@section('title', 'নতুন কোর্স তৈরি')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <h1 class="text-xl font-bold text-gray-800">নতুন কোর্স তৈরি</h1>
    @include('dashboard.trainer.courses._form')
</div>
@endsection