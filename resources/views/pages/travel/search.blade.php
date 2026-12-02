@extends('layouts.public')

@section('title', 'Hasil Pencarian Travel — Otogo')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
    <form action="{{ route('travel.search') }}" method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <div>
                <label for="origin" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Dari mana?</label>
                <select id="origin" name="origin" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua asal</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->slug }}" {{ $originSlug === $region->slug ? 'selected' : '' }}>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="destination" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Mau ke mana?</label>
                <select id="destination" name="destination" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua tujuan</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->slug }}" {{ $destinationSlug === $region->slug ? 'selected' : '' }}>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="date" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Kapan berangkat?</label>
                <input type="date" id="date" name="date" value="{{ $date }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition">
                    Cari
                </button>
                <a href="{{ route('travel.search', ['date' => today()->format('Y-m-d')]) }}" class="py-2.5 px-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-medium">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">
                @if ($originRegion && $destinationRegion)
                    Travel {{ $originRegion->name }} &rarr; {{ $destinationRegion->name }}
                @elseif ($destinationRegion)
                    Travel ke {{ $destinationRegion->name }}
                @elseif ($originRegion)
                    Travel dari {{ $originRegion->name }}
                @else
                    Semua Keberangkatan Travel
                @endif
            </h1>
            <p class="text-sm text-slate-500">
                Tanggal {{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }} (WITA) &bull; {{ $departures->total() }} keberangkatan tersedia
            </p>
        </div>
    </div>

    @if ($departures->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
            <h2 class="text-lg font-bold text-slate-800 mb-2">Belum ada keberangkatan yang cocok</h2>
            <p class="text-sm text-slate-500 max-w-md mx-auto mb-5">
                Tidak ada mobil dengan kursi tersedia untuk filter ini. Anda bisa mencoba tanggal besok atau melihat semua tujuan yang tersedia.
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('travel.search', ['origin' => $originSlug, 'destination' => $destinationSlug, 'date' => \Carbon\Carbon::parse($date)->addDay()->format('Y-m-d')]) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                    Cek Tanggal Besok
                </a>
                <a href="{{ route('travel.search', ['origin' => $originSlug, 'date' => $date]) }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">
                    Lihat Semua Tujuan
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($departures as $departure)
                <x-travel.departure-card :departure="$departure" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $departures->links() }}
        </div>
    @endif
</div>
@endsection
