
@extends('layouts.auth')

@section('title', 'নতুন অ্যাকাউন্ট তৈরি | Amibekar.com')

@section('content')

<div class="bg-white border border-slate-200 rounded-3xl shadow-sm p-5 sm:p-8">

    <div class="text-center mb-7">

        <div class="mx-auto w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-2xl mb-4">
            👋
        </div>

        <h1 class="text-2xl font-bold text-slate-900">
            নতুন অ্যাকাউন্ট তৈরি করুন
        </h1>

        <p class="text-sm text-slate-500 mt-2">
            আপনার কর্মজীবনের নতুন যাত্রা শুরু করুন
        </p>

    </div>


    <form action="{{ route('register.store') }}" method="POST" class="space-y-4">

        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-sm font-semibold mb-2">
                আপনার নাম <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="সম্পূর্ণ নাম লিখুন"
                autocomplete="name"
                required
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >

            @error('name')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Phone --}}
        <div>
            <label class="block text-sm font-semibold mb-2">
                মোবাইল নম্বর
            </label>

            <input
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="01XXXXXXXXX"
                autocomplete="tel"
                inputmode="tel"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >

            @error('phone')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Email --}}
        <div>
            <label class="block text-sm font-semibold mb-2">
                ইমেইল ঠিকানা
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="example@gmail.com"
                autocomplete="email"
                inputmode="email"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >

            @error('email')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror

            <p class="text-xs text-slate-500 mt-1">
                মোবাইল নম্বর অথবা ইমেইল—যেকোনো একটি দিতে হবে।
            </p>
        </div>


        {{-- Role --}}
        <div>
            <label class="block text-sm font-semibold mb-2">
                আপনি কোন ধরনের অ্যাকাউন্ট তৈরি করতে চান?
                <span class="text-red-500">*</span>
            </label>

            <select
                name="role"
                required
                class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-white outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >
                <option value="">নির্বাচন করুন</option>

                <option value="job-seeker" @selected(old('role') === 'job-seeker')>
                    চাকরিপ্রার্থী
                </option>

                <option value="worker" @selected(old('role') === 'worker')>
                    দক্ষ / সাধারণ কর্মী
                </option>

                <option value="employer" @selected(old('role') === 'employer')>
                    নিয়োগদাতা
                </option>

                <option value="entrepreneur" @selected(old('role') === 'entrepreneur')>
                    উদ্যোক্তা
                </option>

                <option value="investor" @selected(old('role') === 'investor')>
                    বিনিয়োগকারী
                </option>

                <option value="learner" @selected(old('role') === 'learner')>
                    শিক্ষার্থী
                </option>

                <option value="trainer" @selected(old('role') === 'trainer')>
                    প্রশিক্ষক
                </option>

            </select>

            @error('role')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Password --}}
        <div>
            <label class="block text-sm font-semibold mb-2">
                পাসওয়ার্ড <span class="text-red-500">*</span>
            </label>

            <input
                type="password"
                name="password"
                placeholder="কমপক্ষে ৮ অক্ষর"
                autocomplete="new-password"
                required
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >

            @error('password')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Confirm Password --}}
        <div>
            <label class="block text-sm font-semibold mb-2">
                পাসওয়ার্ড নিশ্চিত করুন
                <span class="text-red-500">*</span>
            </label>

            <input
                type="password"
                name="password_confirmation"
                placeholder="আবার পাসওয়ার্ড লিখুন"
                autocomplete="new-password"
                required
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >
        </div>


        @if($errors->has('login'))
            <p class="text-red-600 text-sm">{{ $errors->first('login') }}</p>
        @endif


        <button
            type="submit"
            class="w-full bg-emerald-700 hover:bg-emerald-800 active:scale-[.99] text-white font-bold rounded-xl py-3.5 transition"
        >
            অ্যাকাউন্ট তৈরি করুন
        </button>

    </form>


    <div class="text-center mt-6 text-sm text-slate-600">
        আগে থেকেই অ্যাকাউন্ট আছে?

        <a href="{{ route('login') }}"
           class="font-bold text-emerald-700 hover:underline">
            Login করুন
        </a>
    </div>

</div>

@endsection
