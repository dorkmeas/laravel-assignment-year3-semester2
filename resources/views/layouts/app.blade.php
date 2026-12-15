<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CampusDesk')</title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased bg-surface text-ink" lang="{{ app()->getLocale() }}">
    <div class="min-h-screen @auth md:flex md:gap-4 md:p-4 @endauth">
        @auth
        {{-- Desktop sidebar: floating card, aligned with content --}}
        <aside class="hidden md:flex md:w-60 lg:w-64 md:flex-col md:sticky md:top-4 md:h-[calc(100vh-2rem)] shrink-0 rounded-2xl bg-sidebar text-sidebar-ink shadow-soft overflow-hidden border border-white/5">
            <div class="px-5 h-[3.25rem] flex flex-col justify-center border-b border-white/10">
                <a href="/" class="text-base font-semibold tracking-tight text-white leading-tight">CampusDesk</a>
                <p class="text-[11px] text-sidebar-muted mt-0.5 leading-tight">{{ auth()->user()->role?->label() }}</p>
            </div>
            <nav class="flex-1 px-3 py-3 space-y-1 overflow-y-auto">
                <x-sidebar-nav />
            </nav>
            <div class="px-3 py-3 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full text-left">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        {{ __('navigation.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile drawer --}}
        <div id="mobile-backdrop" class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm hidden md:hidden" aria-hidden="true"></div>
        <aside id="mobile-drawer" class="fixed inset-y-0 left-0 z-50 m-3 w-[min(100%-1.5rem,18rem)] max-h-[calc(100vh-1.5rem)] rounded-2xl bg-sidebar text-sidebar-ink shadow-2xl -translate-x-[120%] transition-transform duration-300 ease-out md:hidden flex flex-col overflow-hidden border border-white/5">
            <div class="px-5 h-[3.25rem] flex items-center justify-between border-b border-white/10">
                <div>
                    <a href="/" class="text-base font-semibold tracking-tight text-white leading-tight">CampusDesk</a>
                    <p class="text-[11px] text-sidebar-muted leading-tight">{{ auth()->user()->role?->label() }}</p>
                </div>
                <button type="button" id="mobile-menu-close" class="p-2 rounded-xl text-sidebar-muted hover:bg-white/10 hover:text-white" aria-label="Close menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="flex-1 px-3 py-3 space-y-1 overflow-y-auto">
                <x-sidebar-nav />
            </nav>
            <div class="px-3 py-3 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full text-left">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        {{ __('navigation.logout') }}
                    </button>
                </form>
            </div>
        </aside>
        @endauth

        <div class="flex-1 flex flex-col min-w-0 @auth md:min-h-[calc(100vh-2rem)] md:rounded-2xl md:border md:border-edge md:bg-card md:shadow-soft md:overflow-hidden @endauth">
            <header class="sticky top-0 z-30 bg-header/90 backdrop-blur-xl @auth md:rounded-t-2xl @endauth border-b border-edge">
                <div class="px-4 sm:px-6 h-[3.25rem] flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @auth
                        <button type="button" id="mobile-menu-open" class="md:hidden p-2 -ml-2 rounded-xl theme-toggle" aria-label="Open menu">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        </button>
                        @endauth
                        <span class="font-semibold text-ink truncate @auth md:hidden @endauth">CampusDesk</span>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3">
                        <button type="button" id="theme-toggle" class="theme-toggle" aria-label="Toggle theme">
                            <svg data-theme-icon="sun" class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                            <svg data-theme-icon="moon" class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                        </button>
                        <x-language-switcher />
                        @auth
                        <div class="hidden sm:flex items-center gap-2 text-sm text-muted">
                            <span class="w-8 h-8 rounded-full bg-chip flex items-center justify-center text-xs font-semibold text-ink">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="max-w-40 truncate">{{ auth()->user()->name }}</span>
                        </div>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-auto">
                @if (session('success'))
                    <div class="alert-success" role="alert">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Image lightbox --}}
    <div id="lightbox" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-8" role="dialog" aria-modal="true" aria-label="Image preview">
        <div id="lightbox-backdrop" class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
        <button type="button" id="lightbox-close" class="absolute top-4 right-4 z-10 p-2 rounded-full bg-white/10 text-white hover:bg-white/20 transition" aria-label="Close">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <img id="lightbox-image" src="" alt="" class="relative z-[1] max-h-[90vh] max-w-[min(100%,56rem)] rounded-2xl shadow-2xl object-contain bg-black/20">
    </div>
</body>
</html>
