<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Maternal Health Risk - Klasifikasi Risiko Kehamilan')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FCF7F9] text-[#1E293B] antialiased flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-[#BE3E72] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten utama
    </a>

    <header class="bg-white border-b border-rose-100 sticky top-0 z-30">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('screening.index') }}" class="flex items-center gap-2.5 text-[#1E293B] font-bold text-lg tracking-tight">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#FDF2F6] border border-[#F5C6D8] text-[#BE3E72]" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 21s-6.5-4.35-9-8.5C1 9.2 2.9 5 7 5c2.1 0 3.7 1.1 5 2.7C13.3 6.1 14.9 5 17 5c4.1 0 6 4.2 4 7.5-2.5 4.15-9 8.5-9 8.5z"/>
                            <path d="M12 9.5a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                        </svg>
                    </span>
                    <span>Maternal Health <span class="text-[#BE3E72]">Risk</span></span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden sm:flex items-center gap-6">
                    <a href="{{ route('screening.index') }}"
                       class="min-h-[44px] inline-flex items-center text-sm font-semibold transition-colors {{ request()->routeIs('screening.index') ? 'text-[#BE3E72] border-b-2 border-[#BE3E72]' : 'text-slate-700 hover:text-[#BE3E72]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('screening.result') }}"
                       class="min-h-[44px] inline-flex items-center text-sm font-semibold transition-colors {{ request()->routeIs('screening.result') ? 'text-[#BE3E72] border-b-2 border-[#BE3E72]' : 'text-slate-700 hover:text-[#BE3E72]' }}">
                        Klasifikasi Risiko
                    </a>
                </nav>

                <button type="button"
                        id="mobile-menu-toggle"
                        aria-expanded="false"
                        aria-controls="mobile-menu"
                        class="sm:hidden inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-slate-300 px-3 text-sm font-semibold text-slate-700 hover:bg-rose-50">
                    <span>Menu</span>
                </button>
            </div>

            <nav id="mobile-menu" aria-label="Navigasi seluler" class="hidden sm:hidden border-t border-rose-100 py-3 space-y-1">
                <a href="{{ route('screening.index') }}"
                   class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-semibold {{ request()->routeIs('screening.index') ? 'bg-[#FDF2F6] text-[#BE3E72]' : 'text-slate-700 hover:bg-rose-50' }}">
                    Beranda
                </a>
                <a href="{{ route('screening.result') }}"
                   class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-semibold {{ request()->routeIs('screening.result') ? 'bg-[#FDF2F6] text-[#BE3E72]' : 'text-slate-700 hover:bg-rose-50' }}">
                    Klasifikasi Risiko
                </a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-rose-100 bg-white">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-6 text-center text-sm text-slate-600">
            Sistem Skrining Awal Risiko Kehamilan. Hasil klasifikasi merupakan skrining awal, bukan diagnosis medis.
        </div>
    </footer>

    <script>
        (function () {
            var toggle = document.getElementById('mobile-menu-toggle');
            var menu = document.getElementById('mobile-menu');
            if (!toggle || !menu) return;
            toggle.addEventListener('click', function () {
                var isOpen = !menu.classList.contains('hidden');
                menu.classList.toggle('hidden', isOpen);
                toggle.setAttribute('aria-expanded', String(!isOpen));
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
