<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CampusDesk')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased" lang="{{ app()->getLocale() }}">
    <div class="min-h-screen flex">
        @auth
        {{-- Desktop sidebar --}}
        <aside class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 bg-[#1d1d1f] text-white">
            <div class="px-5 py-5 border-b border-white/10">
                <a href="/" class="text-lg font-semibold tracking-tight text-white">CampusDesk</a>
                <p class="text-xs text-[#a1a1a6] mt-1">{{ auth()->user()->role?->label() }}</p>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @yield('sidebar')
            </nav>
            <div class="px-3 py-4 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full text-left">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                        </svg>
                        {{ __('navigation.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile drawer --}}
        <div id="mobile-backdrop" class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm hidden md:hidden" aria-hidden="true"></div>
        <aside id="mobile-drawer" class="fixed inset-y-0 left-0 z-50 w-[min(100%,18rem)] bg-[#1d1d1f] text-white shadow-2xl -translate-x-full transition-transform duration-300 ease-out md:hidden flex flex-col">
            <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between">
                <div>
                    <a href="/" class="text-lg font-semibold tracking-tight text-white">CampusDesk</a>
                    <p class="text-xs text-[#a1a1a6] mt-0.5">{{ auth()->user()->role?->label() }}</p>
                </div>
                <button type="button" id="mobile-menu-close" class="p-2 rounded-lg text-[#a1a1a6] hover:bg-white/10 hover:text-white" aria-label="Close menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @yield('sidebar')
            </nav>
            <div class="px-3 py-4 border-t border-white/10">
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

        <div class="flex-1 flex flex-col min-w-0 @auth md:pl-64 @endauth">
            <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-[#e8e8ed]">
                <div class="px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @auth
                        <button type="button" id="mobile-menu-open" class="md:hidden p-2 -ml-2 rounded-xl text-[#1d1d1f] hover:bg-black/5" aria-label="Open menu">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        </button>
                        @endauth
                        <span class="font-semibold text-[#1d1d1f] truncate @auth md:hidden @else @endauth">CampusDesk</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-language-switcher />
                        @auth
                        <div class="hidden sm:flex items-center gap-2 text-sm text-[#6e6e73]">
                            <span class="w-8 h-8 rounded-full bg-[#f5f5f7] flex items-center justify-center text-xs font-semibold text-[#1d1d1f]">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="max-w-[10rem] truncate">{{ auth()->user()->name }}</span>
                        </div>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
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
</body>
</html>
