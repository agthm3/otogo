@extends('layouts.public')

@section('title', 'Otogo — Cari Travel Antarkota Makassar & Sulawesi Selatan')

@section('content')
<section class="bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-700 text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
        <div class="max-w-2xl mb-8">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-emerald-50 mb-3">
                Travel Antarkota Perorangan
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight mb-3">
                Temukan mobil travel yang sedang ngetem atau siap berangkat
            </h1>
            <p class="text-emerald-50/90 text-base sm:text-lg">
                Cek tujuan, lokasi titik naik, tarif per kursi, dan sisa kursi secara langsung, lalu hubungi sopir via WhatsApp.
            </p>
        </div>

        <form action="{{ route('travel.search') }}" method="GET" class="bg-white text-slate-900 rounded-2xl p-4 sm:p-6 shadow-xl">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="origin" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Dari mana?</label>
                    <select id="origin" name="origin" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Semua asal</option>
                        @foreach ($regions as $region)
                            <option value="{{ $region->slug }}" {{ $region->slug === 'makassar' ? 'selected' : '' }}>
                                {{ $region->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="destination" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Mau ke mana?</label>
                    <select id="destination" name="destination" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Semua tujuan</option>
                        @foreach ($regions as $region)
                            <option value="{{ $region->slug }}">{{ $region->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Kapan berangkat?</label>
                    <input type="date" id="date" name="date" value="{{ $today }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <button type="submit" class="w-full py-2.5 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                        Cari Travel
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Keberangkatan Aktif</h2>
            <p class="text-sm text-slate-500">Mobil yang sedang ngetem diprioritaskan paling atas untuk hari ini.</p>
        </div>
        <a href="{{ route('travel.search', ['date' => $today]) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 whitespace-nowrap">
            Lihat semua &rarr;
        </a>
    </div>

    @if ($featuredDepartures->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
            <h3 class="text-base font-semibold text-slate-800 mb-1">Belum ada keberangkatan aktif saat ini</h3>
            <p class="text-sm text-slate-500 mb-4">Coba cari tanggal lain atau daftar sebagai sopir untuk menerbitkan keberangkatan.</p>
            <a href="{{ route('travel.search') }}" class="inline-flex px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                Buka Pencarian
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($featuredDepartures as $departure)
                <x-travel.departure-card :departure="$departure" />
            @endforeach
        </div>
    @endif
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 pb-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Layanan Pendukung</span>
            <h3 class="text-lg font-bold text-slate-900 mt-0.5">Butuh info trayek Pete-pete / Angkot Makassar?</h3>
            <p class="text-sm text-slate-500">Lihat daftar trayek, jalur jalan, dan peta rute angkot dalam kota Makassar.</p>
        </div>
        <a href="{{ route('angkot.index') }}" class="px-4 py-2.5 rounded-xl border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-sm font-semibold whitespace-nowrap transition">
            Buka Angkot Makassar
        </a>
    </div>
</section>
@endsection
