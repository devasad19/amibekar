
@extends('layouts.dashboard')

@section('title', 'চাকরির তথ্য সম্পাদনা')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            চাকরির তথ্য সম্পাদনা
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            প্রয়োজন অনুযায়ী নিয়োগ বিজ্ঞপ্তির তথ্য পরিবর্তন করুন।
        </p>
    </div>

    @include('dashboard.employer.jobs._form', [
        'action' => route('dashboard.employer.jobs.update', $job),
        'method' => 'PUT',
        'job' => $job,
    ])

</div>
@endsection
