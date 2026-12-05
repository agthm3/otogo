<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mode Sopir — Otogo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased pb-24 md:pb-10">
    <x-dev-role-switcher />

    <!-- Top App Bar -->
    <header class="bg-emerald-700 text-white sticky top-0 z-40 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('sopir.dashboard') }}" class="flex items-center gap-2 font-extrabold tracking-tight text-lg shrink-0">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white text-emerald-700 text-sm font-black shadow-sm">O</span>
                    <span>OTOGO</span>
                </a>
                <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-white/20 text-white font-bold shrink-0">Sopir</span>
            </div>

            <!-- Tablet & Laptop Navigation -->
            <nav class="hidden md:flex items-center gap-1.5 text-sm font-semibold">
                <a href="{{ route('sopir.dashboard') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('sopir.dashboard') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Trip Saya</a>
                <a href="{{ route('sopir.departures.create', ['mode' => 'ngetem']) }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('sopir.departures.create') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Mulai Ngetem</a>
                <a href="{{ route('sopir.vehicles.index') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('sopir.vehicles.*') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Mobil Saya</a>
                <a href="{{ route('chat.index') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('chat.*') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Pesan</a>
                <a href="{{ route('account.driver') }}" class="px-3.5 py-1.5 rounded-xl transition {{ request()->routeIs('account.*') ? 'bg-white/20 text-white' : 'text-emerald-100 hover:bg-white/10' }}">Profil</a>
            </nav>

            <div class="flex items-center gap-2 text-xs font-bold shrink-0">
                <a href="{{ route('travel.home') }}" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white transition">
                    Beranda
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-white/15 hover:bg-rose-600 text-white transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-5">
        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-50 p-3.5 text-sm font-medium text-emerald-800 shadow-xs">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-800 shadow-xs">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-2xl bg-rose-50 p-3.5 text-sm text-rose-800 shadow-xs">
                <p class="font-bold mb-1">Periksa kembali data Anda:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Mobile App Bottom Navigation (Driver) -->
    <nav class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur border-t border-slate-200 md:hidden z-40 shadow-[0_-4px_20px_rgba(15,23,42,0.06)]">
        <div class="grid grid-cols-5 h-16 text-[11px] font-semibold">
            <a href="{{ route('sopir.dashboard') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('sopir.dashboard') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Trip</span>
            </a>
            <a href="{{ route('sopir.departures.create', ['mode' => 'ngetem']) }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('sopir.departures.create') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Ngetem</span>
            </a>
            <a href="{{ route('sopir.vehicles.index') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('sopir.vehicles.*') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 4h8m-4 4v3m-6 0h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v9a2 2 0 002 2z"/></svg>
                <span>Mobil</span>
            </a>
            <a href="{{ route('chat.index') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('chat.*') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span>Pesan</span>
            </a>
            <a href="{{ route('account.driver') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('account.*') ? 'text-emerald-700' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Profil</span>
            </a>
        </div>
    </nav>

    @stack('scripts')
</body>
</html>
