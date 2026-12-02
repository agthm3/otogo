@extends('layouts.driver')

@section('title', 'Dashboard Sopir — Otogo')

@section('content')
<div class="space-y-6">
    @if (! $profile || ! $profile->isApproved())
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
            <h2 class="text-base font-bold text-amber-900 mb-1">
                {{ $profile ? 'Status Profil: ' . $profile->statusLabel() : 'Anda belum mengajukan profil sopir' }}
            </h2>
            <p class="text-sm text-amber-800 mb-3">
                Profil sopir dan minimal 1 kendaraan harus disetujui admin sebelum Anda dapat menerbitkan keberangkatan.
            </p>
            <a href="{{ route('account.driver') }}" class="inline-flex px-4 py-2 rounded-xl bg-amber-600 text-white text-sm font-semibold hover:bg-amber-700">
                Kelola Pengajuan Sopir
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('sopir.departures.create', ['mode' => 'ngetem']) }}"
               class="flex flex-col items-center justify-center p-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-center shadow-sm transition">
                <span class="text-base font-extrabold">Mulai Ngetem</span>
                <span class="text-xs text-emerald-100 mt-0.5">Berangkat hari ini</span>
            </a>
            <a href="{{ route('sopir.departures.create', ['mode' => 'scheduled']) }}"
               class="flex flex-col items-center justify-center p-4 rounded-2xl bg-white border-2 border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-center shadow-sm transition">
                <span class="text-base font-extrabold">Jadwalkan Keberangkatan</span>
                <span class="text-xs text-slate-500 mt-0.5">Trip hari ini / nanti</span>
            </a>
        </div>

        @if ($approvedVehiclesCount === 0)
            <div class="bg-sky-50 border border-sky-200 rounded-2xl p-4 flex items-center justify-between gap-3">
                <p class="text-sm text-sky-900">Anda belum memiliki kendaraan yang disetujui.</p>
                <a href="{{ route('sopir.vehicles.index') }}" class="px-3.5 py-2 rounded-xl bg-sky-600 text-white text-xs font-semibold whitespace-nowrap">
                    Kelola Kendaraan
                </a>
            </div>
        @endif
    @endif

    <!-- Aktif Hari Ini -->
    <section>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-bold text-slate-900">Keberangkatan Aktif Hari Ini</h2>
            <a href="{{ route('sopir.vehicles.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Kelola Kendaraan &rarr;</a>
        </div>

        @forelse ($activeToday as $trip)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-3">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <div>
                        <h3 class="font-bold text-slate-900">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</h3>
                        <p class="text-xs text-slate-500">
                            {{ $trip->vehicle_snapshot }} &bull; {{ $trip->formattedPrice() }}/kursi &bull;
                            Batas {{ $trip->accepting_until->format('H:i') }} WITA
                        </p>
                    </div>
                    <x-travel.status-badge :departure="$trip" />
                </div>

                <p class="text-xs text-slate-600 mb-3">
                    <strong>Titik naik:</strong> {{ $trip->boarding_name }}
                </p>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500 font-medium">Sisa kursi:</span>
                        <form action="{{ route('sopir.departures.seats', $trip) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="delta" value="-1">
                            <button type="submit" class="w-9 h-9 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 font-bold text-slate-800">&minus;1</button>
                        </form>
                        <span class="px-2.5 font-extrabold text-base text-slate-900">{{ $trip->available_seats }} / {{ $trip->total_seats }}</span>
                        <form action="{{ route('sopir.departures.seats', $trip) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="delta" value="1">
                            <button type="submit" class="w-9 h-9 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 font-bold text-slate-800">+1</button>
                        </form>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($trip->status === 'scheduled')
                            <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="ngetem">
                                <button type="submit" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                    Mulai Ngetem
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="departed">
                            <button type="submit" class="px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                                Tandai Berangkat
                            </button>
                        </form>

                        <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan keberangkatan ini?')">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="px-3 py-2 rounded-xl border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-semibold">
                                Batal
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-sm text-slate-500">
                Belum ada keberangkatan aktif hari ini.
            </div>
        @endforelse
    </section>

    <!-- Mendatang -->
    @if ($upcoming->isNotEmpty())
        <section>
            <h2 class="text-lg font-bold text-slate-900 mb-3">Keberangkatan Mendatang</h2>
            <div class="space-y-3">
                @foreach ($upcoming as $trip)
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-slate-500">{{ $trip->departure_date->translatedFormat('D, d M Y') }}</p>
                            <h3 class="font-bold text-slate-900">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</h3>
                            <p class="text-xs text-slate-600">{{ $trip->available_seats }}/{{ $trip->total_seats }} kursi &bull; {{ $trip->formattedPrice() }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-travel.status-badge :departure="$trip" />
                            <a href="{{ route('sopir.departures.create', ['copy' => $trip->public_id]) }}" class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">
                                Salin
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Riwayat -->
    <section>
        <h2 class="text-lg font-bold text-slate-900 mb-3">Riwayat Keberangkatan</h2>
        @forelse ($history as $trip)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-2.5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs text-slate-500">{{ $trip->departure_date->translatedFormat('d M Y') }}</p>
                    <h3 class="font-semibold text-slate-900">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $trip->vehicle_snapshot }} &bull; {{ $trip->formattedPrice() }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-travel.status-badge :departure="$trip" />
                    @if ($trip->status === 'departed')
                        <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold">Selesai</button>
                        </form>
                    @endif
                    <a href="{{ route('sopir.departures.create', ['copy' => $trip->public_id]) }}" class="px-3 py-1.5 rounded-xl border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-xs font-semibold">
                        Salin Keberangkatan
                    </a>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada riwayat keberangkatan.</p>
        @endforelse
    </section>
</div>
@endsection
