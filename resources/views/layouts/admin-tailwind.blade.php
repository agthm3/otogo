<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Otogo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
    <x-dev-role-switcher />
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-emerald-900 text-emerald-50 transform transition-transform duration-200 lg:static lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="h-16 px-5 flex items-center justify-between border-b border-emerald-800">
                <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-lg tracking-tight text-white">OTOGO ADMIN</a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-emerald-200 hover:text-white">&times;</button>
            </div>
            <nav class="p-3 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-700 text-white font-semibold' : 'text-emerald-100 hover:bg-emerald-800' }}">
                    Ringkasan
                </a>
                @can('admin.verifications.manage')
                    <a href="{{ route('admin.verifications') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.verifications*') ? 'bg-emerald-700 text-white font-semibold' : 'text-emerald-100 hover:bg-emerald-800' }}">
                        Verifikasi Sopir &amp; Mobil
                    </a>
                @endcan
                @can('admin.departures.moderate')
                    <a href="{{ route('admin.departures') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.departures*') ? 'bg-emerald-700 text-white font-semibold' : 'text-emerald-100 hover:bg-emerald-800' }}">
                        Keberangkatan Travel
                    </a>
                @endcan
                @can('admin.catalog.manage')
                    <a href="{{ route('admin.catalog') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.catalog*') ? 'bg-emerald-700 text-white font-semibold' : 'text-emerald-100 hover:bg-emerald-800' }}">
                        Wilayah &amp; Titik Naik
                    </a>
                @endcan
                @can('admin.reports.manage')
                    <a href="{{ route('admin.reports') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.reports*') ? 'bg-emerald-700 text-white font-semibold' : 'text-emerald-100 hover:bg-emerald-800' }}">
                        Laporan Penumpang
                    </a>
                @endcan
                @can('admin.users.manage')
                    <a href="{{ route('admin.users') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.users*') ? 'bg-emerald-700 text-white font-semibold' : 'text-emerald-100 hover:bg-emerald-800' }}">
                        Akun &amp; Role
                    </a>
                @endcan
                <div class="pt-3 mt-3 border-t border-emerald-800">
                    <a href="{{ route('angkot.index') }}" class="block px-3 py-2 rounded-xl text-emerald-200 hover:bg-emerald-800">
                        Angkot Makassar (Publik)
                    </a>
                    <a href="{{ route('travel.home') }}" class="block px-3 py-2 rounded-xl text-emerald-200 hover:bg-emerald-800">
                        Lihat Beranda Travel
                    </a>
                </div>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-800">@yield('header', 'Admin Otogo')</h1>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="hidden sm:inline text-slate-500">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-xl border border-slate-300 text-slate-600 hover:text-rose-600 text-xs font-semibold">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-4 sm:p-6 flex-1">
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
