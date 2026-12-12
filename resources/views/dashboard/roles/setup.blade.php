@extends('layouts.dashboard')

@section('title', $role->name . ' Profile Setup')
@section('page-heading', $role->name . ' Profile Setup')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">
@if(session('warning'))
    <div class="mb-4 p-4 rounded-xl border border-amber-200 bg-amber-50 text-amber-800 text-sm">
        <i class="fa-solid fa-circle-exclamation mr-2"></i>
        {{ session('warning') }}
    </div>
@endif
    <div>
        <h2 class="text-xl font-bold text-gray-800">
            {{ $role->name }} Profile তৈরি করুন
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            প্রয়োজনীয় তথ্য পূরণ করে Submit করুন। Profile সম্পন্ন হলে এই Role Active হবে।
        </p>
    </div>

    <form method="POST"
          action="{{ route('dashboard.roles.store', $role) }}"
          class="bg-white border border-gray-200 rounded-2xl p-5 md:p-7 space-y-5">

        @csrf

        @foreach($fields as $key => $field)

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $field['label'] }}

                    @if($field['required'])
                        <span class="text-red-500">*</span>
                    @endif
                </label>

                <textarea
                    name="{{ $key }}"
                    rows="3"
                    class="profile-input"
                    placeholder="{{ $field['label'] }} লিখুন"
                    {{ $field['required'] ? 'required' : '' }}
                >{{ old($key, $roleProfile?->data[$key] ?? '') }}</textarea>

                @error($key)
                    <p class="text-sm text-red-600 mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

        @endforeach

        <div class="flex flex-col sm:flex-row gap-3 pt-3">

            <button type="submit"
                    class="flex-1 bg-emerald-600 text-white rounded-xl py-3 font-medium hover:bg-emerald-700">
                Profile Save ও Role Active করুন
            </button>

            <a href="{{ route('dashboard.roles.index') }}"
               class="text-center px-6 py-3 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50">
                ফিরে যান
            </a>

        </div>

    </form>

</div>

@endsection