<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">

    <title>
        @yield(
            'title',
            $currentRole?->dashboardSetting?->title ?? 'ড্যাশবোর্ড'
        ) - Amibekar.com
    </title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .sidebar-link {
            transition: all .2s ease;
        }

        .sidebar-link.active {
            background: #059669;
            color: white;
        }

        .sidebar-link:not(.active):hover {
            background: #ecfdf5;
            color: #047857;
        }

        .mobile-sidebar {
            transition: transform .25s ease;
        }
    </style>

</head>

<body class="bg-gray-50 text-gray-800 antialiased">

@php

    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Active Roles
    |--------------------------------------------------------------------------
    */

    $activeRoles = $user
        ? $user->activeRoles()->get()
        : collect();

    /*
    |--------------------------------------------------------------------------
    | Current Role
    |--------------------------------------------------------------------------
    */

    $currentRole = $user?->currentRole();

    /*
    |--------------------------------------------------------------------------
    | Dashboard Settings
    |--------------------------------------------------------------------------
    */

    $dashboardSetting = $currentRole?->dashboardSetting;

    $dashboardTitle = $dashboardSetting?->title
        ?? $currentRole?->name
        ?? 'ড্যাশবোর্ড';

    $dashboardSubtitle = $dashboardSetting?->subtitle
        ?? 'আপনার কার্যক্রম পরিচালনা করুন।';

    $currentRoute = request()->route()?->getName();

@endphp


<div class="min-h-screen flex">

    {{-- MOBILE OVERLAY --}}
    <div id="sidebarOverlay"
         class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden">
    </div>


    {{-- SIDEBAR --}}
    <div id="sidebar"
         class="mobile-sidebar fixed lg:sticky top-0 left-0
                z-50 h-screen w-72 shrink-0
                -translate-x-full lg:translate-x-0">

        @include('layouts.partials.sidebar')

    </div>


    {{-- MAIN CONTENT AREA --}}
    <div class="flex-1 min-w-0 flex flex-col min-h-screen">


        {{-- HEADER --}}
        <header class="h-16 bg-white border-b border-gray-200
                       sticky top-0 z-30 px-4 md:px-6
                       flex items-center justify-between">

            {{-- Left Header --}}
            <div class="flex items-center gap-3">

                {{-- Mobile Sidebar Button --}}
                <button id="openSidebar"
                        type="button"
                        class="lg:hidden p-2 rounded-lg hover:bg-gray-100">

                    <i data-lucide="menu" class="w-6 h-6"></i>

                </button>


                {{-- Page Heading --}}
                <div class="min-w-0">

                    <h2 class="font-semibold text-gray-800 truncate">

                        @yield('page-heading', $dashboardTitle)

                    </h2>

                    <p class="hidden sm:block text-xs text-gray-400 truncate">

                        {{ $dashboardSubtitle }}

                    </p>

                </div>

            </div>


            {{-- Right Header --}}
            <div class="flex items-center gap-2 sm:gap-4">


                {{-- Role Switcher --}}
               
{{-- Role Switcher --}}
@if($activeRoles->count() > 0)


<form id="roleSwitchForm"
      action="{{ route('dashboard.roles.switch') }}"
      method="POST">

    @csrf

    <select id="roleSwitcher"
            name="role_id"
            aria-label="সক্রিয় প্রোফাইল পরিবর্তন"
            class="max-w-36 sm:max-w-48
                   text-xs sm:text-sm
                   rounded-lg border-gray-200
                   focus:border-emerald-500
                   focus:ring-emerald-500 py-2">

        @foreach($activeRoles as $role)

            <option value="{{ $role->id }}"
                @selected($currentRole?->id === $role->id)>

                {{ $role->name }}

            </option>

        @endforeach

    </select>

</form>


@else

    <a href="{{ route('dashboard.roles.index') }}"
       class="text-xs sm:text-sm bg-emerald-600
              text-white px-3 py-2 rounded-lg">

        প্রোফাইল তৈরি করুন

    </a>

@endif



                {{-- User Profile --}}
                <a href="{{ route('dashboard.profile.edit') }}"
                   title="আমার প্রোফাইল"
                   class="w-9 h-9 rounded-full bg-emerald-100
                          text-emerald-700 flex items-center
                          justify-center font-bold shrink-0">

                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}

                </a>

            </div>

        </header>


        {{-- PAGE CONTENT --}}
        <main class="flex-1 p-4 md:p-6 lg:p-8">

            {{-- Success Message --}}
            @if(session('success'))

                <div class="mb-5 p-4 rounded-xl bg-emerald-50
                            border border-emerald-200 text-emerald-700
                            text-sm">

                    {{ session('success') }}

                </div>

            @endif


            {{-- Error Message --}}
            @if(session('error'))

                <div class="mb-5 p-4 rounded-xl bg-red-50
                            border border-red-200 text-red-700
                            text-sm">

                    {{ session('error') }}

                </div>

            @endif


            {{-- Validation Errors --}}
            @if($errors->any())

                <div class="mb-5 p-4 rounded-xl bg-red-50
                            border border-red-200 text-red-700">

                    <p class="font-semibold text-sm mb-2">
                        অনুগ্রহ করে নিচের ভুলগুলো সংশোধন করুন:
                    </p>

                    <ul class="list-disc list-inside text-sm space-y-1">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- Main Page --}}
            @yield('content')

        </main>


        {{-- FOOTER --}}
        <footer class="bg-white border-t border-gray-200
                       px-5 py-4 text-center text-xs
                       text-gray-400">

            © {{ date('Y') }} Amibekar.com.
            সর্বস্বত্ব সংরক্ষিত।

        </footer>

    </div>

</div>



{{-- ROLE SWITCH LOADING MODAL --}}
<div id="roleLoadingModal"
     class="fixed inset-0 z-[100] hidden
            items-center justify-center
            bg-gray-900/50 backdrop-blur-sm
            px-4">

    <div class="w-full max-w-xs bg-white
                rounded-2xl shadow-2xl
                p-7 text-center
                transform transition-all">

        {{-- Loading Spinner --}}
        <div class="relative w-16 h-16 mx-auto mb-5">

            <div class="absolute inset-0 rounded-full
                        border-4 border-emerald-100">
            </div>

            <div class="absolute inset-0 rounded-full
                        border-4 border-transparent
                        border-t-emerald-600
                        animate-spin">
            </div>

            <div class="absolute inset-0 flex
                        items-center justify-center">

                <i data-lucide="refresh-cw"
                   class="w-6 h-6 text-emerald-600">
                </i>

            </div>

        </div>

        {{-- Loading Text --}}
        <h3 class="text-lg font-bold text-gray-800 mb-2">

            প্রোফাইল পরিবর্তন হচ্ছে...

        </h3>

        <p class="text-sm text-gray-500 leading-relaxed">

            আপনার নির্বাচিত প্রোফাইলের
            ড্যাশবোর্ড প্রস্তুত করা হচ্ছে।
            অনুগ্রহ করে অপেক্ষা করুন।

        </p>

        {{-- Loading Indicator --}}
        <div class="flex justify-center gap-1.5 mt-5">

            <span class="w-2 h-2 rounded-full
                         bg-emerald-600 animate-bounce"
                  style="animation-delay: 0ms">
            </span>

            <span class="w-2 h-2 rounded-full
                         bg-emerald-600 animate-bounce"
                  style="animation-delay: 150ms">
            </span>

            <span class="w-2 h-2 rounded-full
                         bg-emerald-600 animate-bounce"
                  style="animation-delay: 300ms">
            </span>

        </div>

    </div>

</div>







{{-- SCRIPTS --}}
<script>

    const sidebar = document.getElementById('sidebar');

    const overlay = document.getElementById('sidebarOverlay');

    const openBtn = document.getElementById('openSidebar');

    function openSidebar() {

        sidebar?.classList.remove('-translate-x-full');

        overlay?.classList.remove('hidden');

        document.body.classList.add('overflow-hidden');

    }


    function closeSidebar() {

        sidebar?.classList.add('-translate-x-full');

        overlay?.classList.add('hidden');

        document.body.classList.remove('overflow-hidden');

    }


    openBtn?.addEventListener('click', openSidebar);

    overlay?.addEventListener('click', closeSidebar);


    window.addEventListener('resize', () => {

        if (window.innerWidth >= 1024) {

            closeSidebar();

        }

    });


    // Close mobile sidebar after navigation
    sidebar?.querySelectorAll('a').forEach(link => {

        link.addEventListener('click', () => {

            if (window.innerWidth < 1024) {

                closeSidebar();

            }

        });

    });


    // Lucide Icons
    if (window.lucide) {

        lucide.createIcons();

    }


</script>
<script>
 
// Role Switch
document.addEventListener('DOMContentLoaded', function () {

    const roleSwitcher = document.getElementById('roleSwitcher');
    const roleSwitchForm = document.getElementById('roleSwitchForm');
    const roleLoadingModal = document.getElementById('roleLoadingModal');

    if (!roleSwitcher || !roleSwitchForm) {
        return;
    }

    roleSwitcher.addEventListener('change', function () {

        const selectedRoleId = this.value;

        if (!selectedRoleId) {
            return;
        }

        // Form-এর role_id নিশ্চিত করা
        const roleInput = roleSwitchForm.querySelector('[name="role_id"]');

        if (!roleInput) {
            console.error('role_id input পাওয়া যায়নি');
            return;
        }

        roleInput.value = selectedRoleId;

        // Loading Modal দেখানো
        if (roleLoadingModal) {
            roleLoadingModal.classList.remove('hidden');
            roleLoadingModal.classList.add('flex');
        }

        document.body.classList.add('overflow-hidden');

        // Form submit
        roleSwitchForm.submit();

    });

});


</script>


@yield('scripts')

 
</body>
</html>
