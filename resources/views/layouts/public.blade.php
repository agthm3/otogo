<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Otogo — Travel Antarkota Sulawesi Selatan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40" x-data="{ open: false }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-6">
                    <a href="{{ route('travel.home') }}" class="flex items-center gap-2 font-bold text-xl text-emerald-700 tracking-tight">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-600 text-white text-sm font-extrabold">O</span>
                        <span>OTOGO</span>
                    </a>
                    <nav class="hidden md:flex items-center gap-5 text-sm font-medium">
                        <a href="{{ route('travel.home') }}" class="{{ request()->routeIs('travel.home') ? 'text-emerald-700 font-semibold' : 'text-slate-600 hover:text-emerald-700' }}">Beranda Travel</a>
                        <a href="{{ route('travel.search') }}" class="{{ request()->routeIs('travel.search') ? 'text-emerald-700 font-semibold' : 'text-slate-600 hover:text-emerald-700' }}">Cari Keberangkatan</a>
                        <a href="{{ route('angkot.index') }}" class="{{ request()->routeIs('angkot.*') ? 'text-emerald-700 font-semibold' : 'text-slate-500 hover:text-emerald-700' }}">Angkot Makassar</a>
                    </nav>
                </div>

                <div class="hidden md:flex items-center gap-3 text-sm">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition">
                            Dashboard
                        </a>
                        <a href="{{ route('account.driver') }}" class="px-3.5 py-2 rounded-xl font-medium text-slate-700 hover:bg-slate-100 transition">
                            Akun
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-xl text-slate-500 hover:text-red-600 font-medium transition">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl font-medium text-slate-700 hover:bg-slate-100 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">Daftar</a>
                    @endauth
                </div>

                <button type="button" @click="open = !open" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500" aria-label="Buka menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="open" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('travel.home') }}" class="block py-2 font-medium text-slate-800">Beranda Travel</a>
            <a href="{{ route('travel.search') }}" class="block py-2 font-medium text-slate-800">Cari Keberangkatan</a>
            <a href="{{ route('angkot.index') }}" class="block py-2 text-slate-600">Angkot Makassar</a>
            <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 text-center py-2 rounded-xl bg-emerald-600 text-white font-semibold">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-xl border border-slate-200 text-slate-600">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-xl border border-slate-300 font-medium text-slate-700">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-xl bg-emerald-600 text-white font-semibold">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} Otogo — Platform Pencarian Travel Antarkota &amp; Angkot Makassar.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('travel.search') }}" class="hover:text-emerald-700">Cari Travel</a>
                <a href="{{ route('angkot.index') }}" class="hover:text-emerald-700">Angkot Makassar</a>
                @auth
                    <a href="{{ route('account.driver') }}" class="hover:text-emerald-700">Daftar Jadi Sopir</a>
                @else
                    <a href="{{ route('register') }}" class="hover:text-emerald-700">Daftar Sopir</a>
                @endauth
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
