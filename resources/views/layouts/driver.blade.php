<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Area Sopir — Otogo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased pb-20 sm:pb-8">
    <header class="bg-emerald-700 text-white sticky top-0 z-40 shadow-sm">
        <div class="max-w-4xl mx-auto px-4 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('travel.home') }}" class="font-extrabold tracking-tight text-lg">OTOGO</a>
                <span class="text-xs px-2 py-0.5 rounded-full bg-white/15 font-semibold">Sopir</span>
            </div>
            <div class="flex items-center gap-3 text-xs sm:text-sm">
                <a href="{{ route('chat.index') }}" class="text-emerald-100 hover:text-white font-semibold">Pesan</a>
                <a href="{{ route('travel.home') }}" class="text-emerald-100 hover:text-white">Lihat Publik</a>
                <a href="{{ route('account.driver') }}" class="text-emerald-100 hover:text-white">Profil</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-emerald-100 hover:text-white font-medium">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-5">
        @if (session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3.5 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3.5 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3.5 text-sm text-rose-800">
                <p class="font-semibold mb-1">Periksa kembali data Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <nav class="fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 sm:hidden z-40">
        <div class="grid grid-cols-4 text-xs font-medium text-center">
            <a href="{{ route('sopir.dashboard') }}" class="py-2.5 {{ request()->routeIs('sopir.dashboard') ? 'text-emerald-700 font-bold' : 'text-slate-600' }}">
                Keberangkatan
            </a>
            <a href="{{ route('sopir.departures.create', ['mode' => 'ngetem']) }}" class="py-2.5 {{ request()->routeIs('sopir.departures.create') ? 'text-emerald-700 font-bold' : 'text-slate-600' }}">
                Mulai Ngetem
            </a>
            <a href="{{ route('sopir.vehicles.index') }}" class="py-2.5 {{ request()->routeIs('sopir.vehicles.*') ? 'text-emerald-700 font-bold' : 'text-slate-600' }}">
                Kendaraan
            </a>
            <a href="{{ route('account.driver') }}" class="py-2.5 {{ request()->routeIs('account.*') ? 'text-emerald-700 font-bold' : 'text-slate-600' }}">
                Akun
            </a>
        </div>
    </nav>

    @stack('scripts')
</body>
</html>
