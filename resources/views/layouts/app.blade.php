@php
    $locale = app()->getLocale();
    $isRtl = $locale === 'fa';
    $locales = [
        'fa' => '🇮🇷 فارسی',
        'en' => '🇬🇧 English',
        'de' => '🇩🇪 Deutsch',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('سامانه آزمون آنلاین اداره آموزش و پرورش'))</title>

    <!-- Prevent dark-mode flash on initial load -->
    <script>
        (function () {
            try {
                const saved = localStorage.getItem('quiz_theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', saved === 'dark' || (!saved && prefersDark));
            } catch (e) {}
        })();
    </script>

    @if($isRtl)
        <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
        <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    @endif

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { fontFamily: { sans: ['Vazirmatn', 'system-ui', 'Tahoma', 'sans-serif'] } } }
        };
    </script>

    <style>
        html.dark { color-scheme: dark; }
        input[dir=ltr] { text-align: left; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, .4); border-radius: 9999px; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp .35s ease-out both; }
        @media (prefers-reduced-motion: reduce) { .animate-fade-in-up { animation: none; } }
        @media print {
            .no-print { display: none !important; }
            html, body { background: #fff !important; color: #0f172a !important; }
            .certificate-print { box-shadow: none !important; }
        }
    </style>

    <style type="text/tailwindcss">
        @layer components {
            .inp { @apply w-full h-10 px-3.5 rounded-xl text-sm bg-slate-50/70 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder:text-slate-400 transition focus:outline-none focus:bg-white dark:focus:bg-slate-950 focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500; }
            .btn { @apply inline-flex items-center justify-center gap-2 h-10 px-5 rounded-xl text-sm font-bold whitespace-nowrap cursor-pointer transition active:scale-[0.98] motion-reduce:transition-none; }
            .btn-p { @apply bg-gradient-to-l from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white shadow-sm shadow-sky-600/20; }
            .btn-s { @apply bg-slate-900 hover:bg-slate-700 dark:bg-sky-600 dark:hover:bg-sky-500 text-white shadow-sm; }
            .btn-g { @apply bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700; }
            .btn-d { @apply bg-rose-50 hover:bg-rose-600 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 hover:text-white border border-rose-200/80 dark:border-rose-800/70 hover:border-rose-600; }
            .btn-sm { @apply h-8 px-3 text-xs rounded-lg; }
            .tbl { @apply w-full text-sm text-start; }
            .tbl th, .tbl td { @apply py-2.5 px-4 whitespace-nowrap; }
            .tbl th { @apply text-xs font-bold text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-800; }
            .tbl td { @apply text-slate-600 dark:text-slate-300 border-b border-slate-100 dark:border-slate-800/80; }
            .tbl tbody tr { @apply transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/50; }
            .tbl tbody tr:last-child td { @apply border-b-0; }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col font-sans tabular-nums antialiased bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 transition-colors duration-200 selection:bg-sky-500 selection:text-white">
    <!-- Top accent gradient bar -->
    <div class="h-0.5 shrink-0 bg-gradient-to-l from-emerald-500 via-sky-500 to-indigo-600 no-print"></div>

    <!-- Main sticky header -->
    <header class="sticky top-0 z-30 h-16 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 no-print">
        <div class="h-full px-4 sm:px-6 flex items-center justify-between gap-3 @sectionMissing('sidebar') max-w-6xl mx-auto @endif">
            <!-- Brand & mobile menu trigger -->
            <div class="flex items-center gap-3 min-w-0">
                @hasSection('sidebar')
                    <button type="button" onclick="toggleSidebar()" class="btn btn-g btn-sm !px-2 lg:hidden" aria-label="{{ __('باز کردن منو') }}"><x-icon i="menu" /></button>
                @endif
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-600 to-indigo-600 text-white shadow-sm shadow-sky-600/25 flex items-center justify-center shrink-0"><x-icon i="book" s="w-5 h-5" /></span>
                <div class="min-w-0 leading-tight">
                    <b class="block text-sm font-extrabold tracking-tight truncate text-slate-900 dark:text-white">@yield('brand_title', __('سامانه آزمون الکترونیک کارکنان'))</b>
                    <span class="block text-[11px] mt-0.5 truncate text-slate-500 dark:text-slate-400">@yield('brand_subtitle', __('وزارت آموزش و پرورش'))</span>
                </div>
            </div>

            <!-- Header controls: Theme, Language, User & Logout -->
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="toggleTheme()" class="btn btn-g !h-9 !px-2.5" aria-label="{{ __('تغییر حالت روشن / تاریک') }}" title="{{ __('تغییر حالت روشن / تاریک') }}">
                    <x-icon i="sun" class="hidden dark:block text-amber-400" /><x-icon i="moon" class="dark:hidden text-indigo-600" />
                </button>

                <!-- Language dropdown -->
                <div class="relative" id="lang-switcher">
                    <button type="button" onclick="toggleLangMenu()" class="btn btn-g !h-9 !px-2.5 text-xs font-extrabold uppercase tracking-wider" aria-label="{{ __('تغییر زبان') }}">
                        <span>🌐 {{ $locale }}</span>
                        <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div id="lang-menu" class="hidden absolute top-11 end-0 z-50 w-36 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-xl py-1 overflow-hidden">
                        @foreach($locales as $code => $label)
                            <a href="{{ route('lang.switch', $code) }}" class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold transition-colors {{ $locale === $code ? 'bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                                <span>{{ $label }}</span>
                                @if($locale === $code) <span class="font-bold">✓</span> @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                @yield('header_actions')

                @auth
                    <span class="hidden md:inline-flex items-center gap-2 h-9 px-3 rounded-xl text-xs font-semibold bg-slate-100 dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700">
                        <i class="w-2 h-2 rounded-full bg-emerald-500"></i><span class="max-w-[140px] truncate">{{ __(auth()->user()->name) }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-d !h-9 !px-3 text-xs"><x-icon i="logout" /><span>{{ __('خروج') }}</span></button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main body & optional sidebar -->
    <div class="flex-1 flex relative">
        @hasSection('sidebar')
            <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 z-30 hidden lg:hidden bg-slate-950/50 backdrop-blur-sm"></div>
            <aside id="app-sidebar" class="fixed lg:sticky top-0 lg:top-16 start-0 z-40 lg:z-20 w-64 h-screen lg:h-[calc(100vh-4rem)] shrink-0 flex flex-col overflow-y-auto bg-white dark:bg-slate-900 border-e border-slate-200/80 dark:border-slate-800 shadow-2xl lg:shadow-none max-lg:rtl:translate-x-full max-lg:ltr:-translate-x-full transition-transform duration-300 ease-out motion-reduce:transition-none no-print">
    <div class="p-3 space-y-2">
        <div class="flex items-center justify-between px-2 pt-1">
            <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500">{{ __('منوی مدیریت سامانه') }}</span>
            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1 rounded-lg text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer" aria-label="{{ __('بستن منو') }}"><x-icon i="x" /></button>
        </div>
        @yield('sidebar')
    </div>
</aside>
        @endif

        <div class="flex-1 flex flex-col min-w-0">
            <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-6 @hasSection('sidebar') sm:px-8 @else sm:px-6 @endif">
                @if(session('success'))
                    <x-alert>{{ session('success') }}</x-alert>
                @endif
                @if($errors->any())
                    <x-alert c="rose" i="warn">
                        <ul class="list-disc list-inside space-y-0.5 font-medium">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </x-alert>
                @endif
                <div class="animate-fade-in-up">@yield('content')</div>
            </main>

            <!-- Footer -->
            <footer class="py-3 px-4 text-center text-xs text-slate-500 dark:text-slate-400 bg-white/80 dark:bg-slate-900/80 border-t border-slate-200/80 dark:border-slate-800 no-print">
                {{ __('سامانه برگزاری آزمون‌های تخصصی کارکنان دولت — اداره آموزش و پرورش') }}
            </footer>
        </div>
    </div>

    <script>
        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('quiz_theme', isDark ? 'dark' : 'light'); } catch (e) {}
        }

        function toggleLangMenu() {
            document.getElementById('lang-menu')?.classList.toggle('hidden');
        }

        function togglePassword(id = 'password') {
            const el = document.getElementById(id);
            if (el) el.type = el.type === 'password' ? 'text' : 'password';
        }

        function toggleSidebar(force) {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            const hideCls = document.documentElement.dir === 'rtl' ? 'max-lg:rtl:translate-x-full' : 'max-lg:ltr:-translate-x-full';
            const open = typeof force === 'boolean' ? force : sidebar.classList.contains(hideCls);
            sidebar.classList.toggle(hideCls, !open);
            backdrop.classList.toggle('hidden', !open);
            document.body.classList.toggle('overflow-hidden', open);
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#lang-switcher')) {
                document.getElementById('lang-menu')?.classList.add('hidden');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                toggleSidebar(false);
                document.getElementById('lang-menu')?.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
