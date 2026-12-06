
@extends('layouts.auth')

@section('title', 'Login | Amibekar.com')

@section('content')

<div class="bg-white border border-slate-200 rounded-3xl shadow-sm p-5 sm:p-8">

    <div class="text-center mb-8">

        <div class="mx-auto w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-2xl mb-4">
            🔐
        </div>

        <h1 class="text-2xl font-bold text-slate-900">
            স্বাগতম!
        </h1>

        <p class="text-sm text-slate-500 mt-2">
            আপনার অ্যাকাউন্টে Login করুন
        </p>

    </div>


    <form action="{{ route('login.store') }}" method="POST" class="space-y-5">

        @csrf

        {{-- Email or Phone --}}
        <div>
            <label class="block text-sm font-semibold mb-2">
                মোবাইল নম্বর অথবা ইমেইল
            </label>

            <input
                type="text"
                name="login"
                value="{{ old('login') }}"
                placeholder="মোবাইল নম্বর / ইমেইল"
                autocomplete="username"
                required
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >

            @error('login')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Password --}}
        <div>
            <label class="block text-sm font-semibold mb-2">
                পাসওয়ার্ড
            </label>

            <input
                type="password"
                name="password"
                placeholder="আপনার পাসওয়ার্ড"
                autocomplete="current-password"
                required
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >

            @error('password')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Remember --}}
        <div class="flex items-center justify-between">

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="w-4 h-4 accent-emerald-700"
                >
                আমাকে মনে রাখুন
            </label>

            <span class="text-xs text-slate-400">
                পাসওয়ার্ড ভুলে গেছেন?
            </span>

        </div>


        <button
            type="submit"
            class="w-full bg-emerald-700 hover:bg-emerald-800 active:scale-[.99] text-white font-bold rounded-xl py-3.5 transition"
        >
            Login করুন
        </button>

    </form>


    <div class="text-center mt-7 text-sm text-slate-600">
        নতুন ব্যবহারকারী?

        <a href="{{ route('register') }}"
           class="font-bold text-emerald-700 hover:underline">
            অ্যাকাউন্ট তৈরি করুন
        </a>
    </div>

</div>

@endsection
