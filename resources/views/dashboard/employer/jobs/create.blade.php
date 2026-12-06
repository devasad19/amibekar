
@extends('layouts.dashboard')

@section('title', 'নতুন চাকরি প্রকাশ')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            নতুন চাকরি প্রকাশ করুন
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            আপনার প্রতিষ্ঠানের জন্য নতুন নিয়োগ বিজ্ঞপ্তি তৈরি করুন।
        </p>
    </div>

    @include('dashboard.employer.jobs._form', [
        'action' => route('dashboard.employer.jobs.store'),
        'method' => 'POST',
        'job' => null,
    ])

</div>
@endsection
