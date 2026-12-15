<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CampusDesk')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', 'Noto Sans Khmer', system-ui, sans-serif; }
        [lang="km"] body, .font-khmer { font-family: 'Noto Sans Khmer', 'Inter', system-ui, sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased" lang="{{ app()->getLocale() }}">
    <div class="min-h-screen flex">
        @auth
        <aside class="hidden md:flex md:w-64 flex-col bg-slate-900 text-slate-100">
            <div class="px-5 py-4 border-b border-slate-700">
                <a href="/" class="text-lg font-semibold tracking-tight">CampusDesk</a>
                <p class="text-xs text-slate-400 mt-0.5">{{ auth()->user()->role?->label() }}</p>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                @yield('sidebar')
            </nav>
            <div class="px-3 py-4 border-t border-slate-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-800 text-slate-300">
                        {{ __('navigation.logout') }}
                    </button>
                </form>
            </div>
        </aside>
        @endauth

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between gap-3">
                <div class="md:hidden font-semibold">CampusDesk</div>
                <div class="flex-1"></div>
                <x-language-switcher />
                @auth
                <span class="text-sm text-slate-600 hidden sm:inline">{{ auth()->user()->name }}</span>
                @endauth
            </header>

            <main class="flex-1 p-4 md:p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                        <ul class="list-disc list-inside">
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
