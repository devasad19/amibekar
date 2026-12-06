
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <meta name="theme-color" content="#047857">

    <title>@yield('title', 'Amibekar.com')</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .auth-bg {
            background:
                radial-gradient(circle at 10% 10%, rgba(16,185,129,.13), transparent 35%),
                radial-gradient(circle at 90% 90%, rgba(5,150,105,.12), transparent 35%),
                #f8fafc;
        }

        .safe-bottom {
            padding-bottom: max(1rem, env(safe-area-inset-bottom));
        }

        input, select, button {
            font-size: 16px;
        }
    </style>

    @stack('styles')
</head>

<body class="auth-bg min-h-screen text-slate-800">

    <main class="min-h-screen flex flex-col">

        <header class="px-4 py-4 sm:px-8">
            <div class="max-w-6xl mx-auto flex items-center justify-between">

                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-xl">
                        আ
                    </div>

                    <div>
                        <div class="font-extrabold text-xl tracking-tight">
                            Amibekar<span class="text-emerald-700">.com</span>
                        </div>
                        <div class="text-xs text-slate-500">
                            কাজের সুযোগ, সম্ভাবনার নতুন ঠিকানা
                        </div>
                    </div>
                </a>

                <a href="{{ url('/') }}"
                   class="text-sm text-slate-600 hover:text-emerald-700">
                    হোম
                </a>

            </div>
        </header>


        <section class="flex-1 flex items-center justify-center px-4 py-7 sm:py-10">

            <div class="w-full max-w-md">

                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')

            </div>

        </section>


        <footer class="safe-bottom px-4 py-5 text-center text-xs text-slate-500">
            © {{ date('Y') }} Amibekar.com. সর্বস্বত্ব সংরক্ষিত।
        </footer>

    </main>

    @stack('scripts')

</body>
</html>
