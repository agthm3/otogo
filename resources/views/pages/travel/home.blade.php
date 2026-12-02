@extends('layouts.public')

@section('title', 'Otogo — Travel Antarkota Sulawesi Selatan')

@section('content')
<section class="bg-gradient-to-b from-emerald-700 to-emerald-600 text-white pb-10 pt-6 rounded-b-[2rem] shadow-sm">
    <div class="max-w-5xl mx-auto px-4">
        <div class="mb-5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/20 text-white mb-2">
                <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                Travel Antarkota Sulsel
            </span>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
                Mau berangkat ke mana hari ini?
            </h1>
        </div>

        <form action="{{ route('travel.search') }}" method="GET" class="bg-white text-slate-900 rounded-3xl p-4 sm:p-5 shadow-lg space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                <x-region-select name="origin" label="Dari mana?" :regions="$regions" selected="makassar" all-label="Semua asal" />

                <x-region-select name="destination" label="Mau ke mana?" :regions="$regions" selected="" all-label="Semua tujuan" />

                <div>
                    <label for="date" class="block text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">Kapan berangkat?</label>
                    <input type="date" id="date" name="date" value="{{ $today }}" class="w-full rounded-2xl border-0 bg-slate-100 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <button type="submit" class="w-full py-3 px-5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm active:scale-95 transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cari Travel</span>
                    </button>
                </div>
            </div>

            <!-- Quick Route Chips -->
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <span class="text-[11px] font-semibold text-slate-400">Populer:</span>
                @foreach (['bulukumba' => 'Bulukumba', 'parepare' => 'Parepare', 'bone' => 'Bone', 'toraja' => 'Toraja'] as $slug => $label)
                    <a href="{{ route('travel.search', ['origin' => 'makassar', 'destination' => $slug, 'date' => $today]) }}"
                       class="px-3 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition">
                        Makassar &rarr; {{ $label }}
                    </a>
                @endforeach
            </div>
        </form>
    </div>
</section>

<!-- Gojek-Style Flat-Icon Menu Card -->
<section class="max-w-5xl mx-auto px-4 -mt-5 relative z-10">
    <div class="bg-white rounded-3xl p-4 sm:p-5 shadow-md">
        <div class="grid grid-cols-4 gap-y-4 gap-x-2 text-center">
            <a href="{{ route('travel.search', ['date' => $today]) }}" class="flex flex-col items-center gap-1.5 group active:scale-95 transition">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center group-hover:bg-emerald-200 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-700 leading-tight">Cari Travel</span>
            </a>

            <a href="{{ route('travel.drivers') }}" class="flex flex-col items-center gap-1.5 group active:scale-95 transition">
                <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center group-hover:bg-sky-200 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-700 leading-tight">Daftar Sopir</span>
            </a>

            <a href="{{ auth()->check() ? route('akun.tickets.index') : route('login') }}" class="flex flex-col items-center gap-1.5 group active:scale-95 transition">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center group-hover:bg-amber-200 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22 10V6c0-1.1-.9-2-2-2H4c-1.1 0-1.99.9-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-9 7.5h-2v-2h2v2zm0-4.5h-2v-2h2v2zm0-4.5h-2v-2h2v2z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-700 leading-tight">Riwayat &amp; Tiket</span>
            </a>

            <a href="{{ auth()->check() ? route('chat.index') : route('login') }}" class="flex flex-col items-center gap-1.5 group active:scale-95 transition">
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center group-hover:bg-indigo-200 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-700 leading-tight">Chat Sopir</span>
            </a>

            <a href="{{ route('travel.search', ['date' => \Carbon\Carbon::parse($today)->addDay()->format('Y-m-d')]) }}" class="flex flex-col items-center gap-1.5 group active:scale-95 transition">
                <div class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center group-hover:bg-teal-200 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-700 leading-tight">Jadwal Besok</span>
            </a>

            <a href="{{ route('travel.search', ['origin' => 'makassar', 'date' => $today]) }}" class="flex flex-col items-center gap-1.5 group active:scale-95 transition">
                <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center group-hover:bg-purple-200 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-700 leading-tight">Dari Makassar</span>
            </a>

            <a href="{{ auth()->check() ? route('account.driver') : route('register') }}" class="flex flex-col items-center gap-1.5 group active:scale-95 transition">
                <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-700 flex items-center justify-center group-hover:bg-orange-200 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-700 leading-tight">Jadi Sopir</span>
            </a>

            <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="flex flex-col items-center gap-1.5 group active:scale-95 transition">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center group-hover:bg-rose-200 transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-slate-700 leading-tight">Profil Saya</span>
            </a>
        </div>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 py-7">
    <div class="flex items-center justify-between gap-3 mb-4">
        <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Mobil Sedang Ngetem</h2>
            <p class="text-xs text-slate-500">Siap berangkat hari ini, langsung chat atau pesan kursi</p>
        </div>
        <a href="{{ route('travel.search', ['date' => $today]) }}" class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold hover:bg-emerald-200 transition whitespace-nowrap">
            Lihat Semua
        </a>
    </div>

    @if ($featuredDepartures->isEmpty())
        <div class="bg-white rounded-3xl p-8 text-center shadow-sm">
            <h3 class="text-base font-bold text-slate-800 mb-1">Belum ada keberangkatan aktif saat ini</h3>
            <p class="text-sm text-slate-500 mb-4">Coba cari tanggal lain atau buka semua jadwal.</p>
            <a href="{{ route('travel.search') }}" class="inline-flex px-5 py-2.5 rounded-2xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">
                Buka Pencarian
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($featuredDepartures as $departure)
                <x-travel.departure-card :departure="$departure" />
            @endforeach
        </div>
    @endif
</section>

@endsection
