<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Otogo — Travel Antarkota')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased pb-20 md:pb-10">
    <x-dev-role-switcher />
    <!-- Top App Bar -->
    <header class="bg-emerald-700 text-white sticky top-0 z-40 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between gap-3">
            <a href="{{ route('travel.home') }}" class="flex items-center gap-2.5 font-extrabold text-lg tracking-tight">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white text-emerald-700 text-sm font-black shadow-sm">O</span>
                <span>OTOGO</span>
            </a>

            <nav class="hidden md:flex items-center gap-1.5 text-sm font-semibold">
                <a href="{{ route('travel.home') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('travel.home') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Beranda</a>
                <a href="{{ route('travel.search') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('travel.search') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Cari Travel</a>
                <a href="{{ route('travel.drivers') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('travel.drivers*') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Daftar Sopir</a>
                @auth
                    <a href="{{ route('akun.tickets.index') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('akun.tickets.*') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Tiket</a>
                    <a href="{{ route('chat.index') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('chat.*') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Pesan</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2 text-xs font-bold">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl bg-white text-emerald-800 hover:bg-emerald-50 shadow-sm active:scale-95 transition">
                        {{ auth()->user()->isActiveDriver() ? 'Mode Sopir' : (auth()->user()->can('admin.access') ? 'Admin' : 'Akun') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm active:scale-95 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex px-3.5 py-2 rounded-xl bg-white text-emerald-800 hover:bg-emerald-50 shadow-sm active:scale-95 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="min-h-[calc(100vh-8rem)]">
        @yield('content')
    </main>

    <!-- Mobile App Bottom Navigation -->
    <nav class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur border-t border-slate-200 z-40 md:hidden shadow-[0_-4px_20px_rgba(15,23,42,0.06)]">
        <div class="grid grid-cols-5 h-16 text-[11px] font-semibold">
            <a href="{{ route('travel.home') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('travel.home') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('travel.search') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('travel.search', 'travel.show') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span>Cari</span>
            </a>
            <a href="{{ auth()->check() ? route('akun.tickets.index') : route('login') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('akun.tickets.*') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                <span>Tiket</span>
            </a>
            <a href="{{ auth()->check() ? route('chat.index') : route('login') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('chat.*') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span>Pesan</span>
            </a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('account.*', 'sopir.*', 'admin.*') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Akun</span>
            </a>
        </div>
    </nav>

    @stack('scripts')
</body>
</html>
