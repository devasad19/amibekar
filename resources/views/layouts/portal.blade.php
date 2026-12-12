
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#059669">

    <title>@yield('title', 'Amibekar.com - কাজ ও কর্মসংস্থানের প্ল্যাটফর্ম')</title>

    <meta name="description"
        content="@yield('meta_description', 'চাকরি, স্থানীয় কাজ ও কর্মসংস্থানের সুযোগ খুঁজুন Amibekar.com-এ।')">
   
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: Arial, 'Noto Sans Bengali', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-4">

            <div class="h-16 flex items-center justify-between gap-4">

                {{-- Logo --}}
                <a href="{{ route('home') }}"
                    class="flex items-center gap-2 shrink-0">

                    <div class="w-10 h-10 rounded-xl bg-emerald-600
                        flex items-center justify-center text-white
                        font-bold text-xl">
                        A
                    </div>

                    <div>
                        <div class="text-xl font-bold text-emerald-700 leading-tight">
                            Amibekar<span class="text-gray-700">.com</span>
                        </div>

                        <div class="text-[10px] text-gray-500">
                            কাজের সন্ধানে, সম্ভাবনার পথে
                        </div>
                    </div>

                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-7 text-sm font-medium">

                    <a href="{{ route('home') }}"
                        class="hover:text-emerald-600">
                        হোম
                    </a>

                    <a href="{{ route('jobs.index') }}"
                        class="hover:text-emerald-600">
                        চাকরি
                    </a>

                    <a href="{{ route('works.index') }}"
                        class="hover:text-emerald-600">
                        স্থানীয় কাজ
                    </a>

                    <a href="#"
                        class="text-gray-400 cursor-not-allowed">
                        প্রশিক্ষণ
                    </a>

                    <a href="#"
                        class="text-gray-400 cursor-not-allowed">
                        উদ্যোক্তা
                    </a>

                </nav>

                {{-- Account --}}
                <div class="flex items-center gap-2 shrink-0">

                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-4 py-2 rounded-lg bg-emerald-600
                            text-white text-sm font-medium hover:bg-emerald-700">
                            ড্যাশবোর্ড
                        </a>
                    @else
                        <a href="{{ url('/login') }}"
                            class="hidden sm:inline-block px-4 py-2
                            text-sm font-medium hover:text-emerald-700">
                            লগইন
                        </a>

                        <a href="{{ url('/register') }}"
                            class="px-4 py-2 rounded-lg bg-emerald-600
                            text-white text-sm font-medium hover:bg-emerald-700">
                            নিবন্ধন
                        </a>
                    @endauth

                </div>

            </div>

        </div>

        {{-- Mobile Navigation --}}
        <div class="lg:hidden border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 flex gap-6
                overflow-x-auto whitespace-nowrap py-3 text-sm">

                <a href="{{ route('home') }}">হোম</a>
                <a href="{{ route('jobs.index') }}">চাকরি</a>
                <a href="{{ route('works.index') }}">স্থানীয় কাজ</a>
                <span class="text-gray-400">প্রশিক্ষণ</span>
                <span class="text-gray-400">উদ্যোক্তা</span>

            </div>
        </div>

    </header>


    {{-- Main Content --}}
    <main class="min-h-[65vh]">

        @yield('content')

    </main>


    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 mt-16">

        <div class="max-w-7xl mx-auto px-4 py-12">

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <div>
                    <h3 class="text-white text-xl font-bold mb-3">
                        Amibekar.com
                    </h3>

                    <p class="text-sm leading-7 text-gray-400">
                        চাকরি, স্থানীয় কাজ ও দক্ষতার মাধ্যমে
                        মানুষের কর্মসংস্থানের সুযোগ তৈরি করাই
                        আমাদের লক্ষ্য।
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">
                        কর্মসংস্থান
                    </h4>

                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="{{ route('jobs.index') }}"
                                class="hover:text-white">
                                সকল চাকরি
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('works.index') }}"
                                class="hover:text-white">
                                স্থানীয় কাজ
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">
                        আমাদের সম্পর্কে
                    </h4>

                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-white">আমাদের সম্পর্কে</a></li>
                        <li><a href="#" class="hover:text-white">যোগাযোগ</a></li>
                        <li><a href="#" class="hover:text-white">গোপনীয়তা নীতি</a></li>
                        <li><a href="#" class="hover:text-white">শর্তাবলি</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">
                        গুরুত্বপূর্ণ
                    </h4>

                    <p class="text-sm leading-7 text-gray-400">
                        চাকরি বা কাজের আবেদন করার আগে
                        নিয়োগদাতার তথ্য যাচাই করুন।
                        কোনো চাকরির জন্য অগ্রিম টাকা
                        দেওয়ার আগে সতর্ক থাকুন।
                    </p>
                </div>

            </div>

            <div class="border-t border-gray-700 mt-10 pt-6
                text-center text-sm text-gray-500">

                © {{ date('Y') }} Amibekar.com.
                সর্বস্বত্ব সংরক্ষিত।

            </div>

        </div>

    </footer>

    @stack('scripts')

</body>
</html>
