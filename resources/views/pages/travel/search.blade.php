@extends('layouts.public')

@section('title', 'Hasil Pencarian Travel — Otogo')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-5">
    <form action="{{ route('travel.search') }}" method="GET" class="bg-white rounded-3xl p-4 shadow-sm mb-5">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <x-region-select name="origin" label="Dari mana?" :regions="$regions" :selected="$originSlug ?? ''" all-label="Semua asal" />
            <x-region-select name="destination" label="Mau ke mana?" :regions="$regions" :selected="$destinationSlug ?? ''" all-label="Semua tujuan" />
            <div>
                <label for="date" class="block text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">Kapan berangkat?</label>
                <input type="date" id="date" name="date" value="{{ $date }}" class="w-full rounded-2xl border-0 bg-slate-100 text-sm font-semibold focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm active:scale-95 transition">
                    Cari
                </button>
                <a href="{{ route('travel.search', ['date' => today()->format('Y-m-d')]) }}" class="py-2.5 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold transition">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div class="mb-4">
        <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">
            @if ($originRegion && $destinationRegion)
                {{ $originRegion->name }} &rarr; {{ $destinationRegion->name }}
            @elseif ($destinationRegion)
                Tujuan {{ $destinationRegion->name }}
            @elseif ($originRegion)
                Dari {{ $originRegion->name }}
            @else
                Semua Keberangkatan
            @endif
        </h1>
        <p class="text-xs text-slate-500">
            {{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }} (WITA) &bull; {{ $departures->total() }} mobil tersedia
        </p>
    </div>

    @if ($departures->isEmpty())
        <div class="bg-white rounded-3xl p-8 text-center shadow-sm">
            <h2 class="text-base font-bold text-slate-800 mb-1">Belum ada mobil yang cocok</h2>
            <p class="text-sm text-slate-500 max-w-md mx-auto mb-5">
                Coba cek tanggal besok atau lihat semua tujuan yang sedang tersedia.
            </p>
            <div class="flex flex-wrap justify-center gap-2.5">
                <a href="{{ route('travel.search', ['origin' => $originSlug, 'destination' => $destinationSlug, 'date' => \Carbon\Carbon::parse($date)->addDay()->format('Y-m-d')]) }}" class="px-5 py-2.5 rounded-2xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">
                    Cek Besok
                </a>
                <a href="{{ route('travel.search', ['origin' => $originSlug, 'date' => $date]) }}" class="px-5 py-2.5 rounded-2xl bg-slate-100 text-slate-800 text-sm font-bold hover:bg-slate-200">
                    Semua Tujuan
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($departures as $departure)
                <x-travel.departure-card :departure="$departure" />
            @endforeach
        </div>

        <div class="mt-6">
            {{ $departures->links() }}
        </div>
    @endif
</div>
@endsection
