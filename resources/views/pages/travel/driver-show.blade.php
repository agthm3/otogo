@extends('layouts.public')

@section('title', "{$driverProfile->display_name} — Profil Sopir Otogo")

@section('content')
@php
    $rating = $driverProfile->averageRating();
    $reviewsCount = $driverProfile->reviewsCount();
@endphp

<div class="max-w-3xl mx-auto px-4 py-6 space-y-5">
    <div class="flex items-center justify-between">
        <a href="{{ route('travel.drivers') }}" class="px-3.5 py-2 rounded-2xl bg-white shadow-sm text-xs font-bold text-slate-700">
            &larr; Daftar Sopir
        </a>
        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
            Sopir Terverifikasi
        </span>
    </div>

    <!-- Header Profil Sopir -->
    <div class="bg-white rounded-3xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            @if ($driverProfile->photoUrl())
                <img src="{{ $driverProfile->photoUrl() }}" alt="{{ $driverProfile->display_name }}" class="w-16 h-16 rounded-2xl object-cover shrink-0">
            @else
                <x-user-avatar :user="$driverProfile->user" size="lg" />
            @endif
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-black text-slate-900">{{ $driverProfile->display_name }}</h1>
                    @if ($rating)
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">
                            &#9733; {{ $rating }} ({{ $reviewsCount }})
                        </span>
                    @endif
                </div>
                @if ($driverProfile->bio)
                    <p class="text-xs text-slate-600 mt-1">{{ $driverProfile->bio }}</p>
                @endif
                <p class="text-[11px] text-slate-400 mt-1">
                    {{ $tripHistory->count() }} perjalanan tercatat &bull; {{ $passengerHistory->count() }} riwayat penumpang
                </p>
            </div>
        </div>
    </div>

    <!-- Kendaraan -->
    @if ($driverProfile->approvedVehicles->isNotEmpty())
        <div class="bg-white rounded-3xl p-5 shadow-sm space-y-3">
            <h2 class="text-sm font-extrabold text-slate-900">Kendaraan Sopir</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($driverProfile->approvedVehicles as $vehicle)
                    <div class="p-3 rounded-2xl bg-slate-50 flex items-center gap-3">
                        @if ($vehicle->photoUrl())
                            <img src="{{ $vehicle->photoUrl() }}" alt="{{ $vehicle->brand_model }}" class="w-14 h-12 rounded-xl object-cover shrink-0">
                        @else
                            <div class="w-14 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">
                                Mobil
                            </div>
                        @endif
                        <div>
                            <p class="font-bold text-sm text-slate-900">{{ $vehicle->displayLabel() }}</p>
                            <p class="text-xs text-slate-500">Kapasitas: {{ $vehicle->passenger_capacity }} kursi</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Keberangkatan Aktif -->
    @if ($activeDepartures->isNotEmpty())
        <div class="space-y-3">
            <h2 class="text-sm font-extrabold text-slate-900 px-1">Sedang Buka / Ngetem Sekarang</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($activeDepartures as $departure)
                    <x-travel.departure-card :departure="$departure" />
                @endforeach
            </div>
        </div>
    @endif

    <!-- Riwayat Rute (Sudah narik ke mana saja) -->
    <div class="bg-white rounded-3xl p-5 shadow-sm space-y-3">
        <h2 class="text-sm font-extrabold text-slate-900">Riwayat Rute Perjalanan</h2>
        @forelse ($tripHistory as $trip)
            <div class="flex items-center justify-between gap-3 py-2 border-b border-slate-100 last:border-0">
                <div>
                    <p class="text-sm font-bold text-slate-800">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</p>
                    <p class="text-xs text-slate-500">{{ $trip->departure_date->translatedFormat('d M Y') }} &bull; {{ $trip->formattedPrice() }}</p>
                </div>
                <x-travel.status-badge :departure="$trip" />
            </div>
        @empty
            <p class="text-xs text-slate-500">Belum ada riwayat perjalanan.</p>
        @endforelse
    </div>

    <!-- Riwayat Penumpang (Nama Disensor) -->
    <div class="bg-white rounded-3xl p-5 shadow-sm space-y-3">
        <div>
            <h2 class="text-sm font-extrabold text-slate-900">Riwayat Penumpang Diantar</h2>
            <p class="text-[11px] text-slate-400">Nama penumpang disensor untuk menjaga privasi pengguna.</p>
        </div>
        @forelse ($passengerHistory as $booking)
            <div class="flex items-center justify-between gap-3 py-2 border-b border-slate-100 last:border-0">
                <div class="flex items-center gap-2.5">
                    <x-user-avatar :user="$booking->passenger" size="sm" />
                    <div>
                        <p class="text-sm font-bold text-slate-800">
                            {{ \App\Models\DriverProfile::censorName($booking->passenger?->name) }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $booking->departure?->originRegion?->name }} &rarr; {{ $booking->departure?->destinationRegion?->name }}
                            &bull; {{ $booking->seats_count }} kursi
                        </p>
                    </div>
                </div>
                <span class="text-[11px] text-slate-400">{{ $booking->created_at->translatedFormat('d M Y') }}</span>
            </div>
        @empty
            <p class="text-xs text-slate-500">Belum ada riwayat penumpang yang tercatat.</p>
        @endforelse
    </div>

    <!-- Ulasan -->
    @if ($driverProfile->reviews->isNotEmpty())
        <div class="bg-white rounded-3xl p-5 shadow-sm space-y-3">
            <h2 class="text-sm font-extrabold text-slate-900">Ulasan Penumpang</h2>
            <div class="space-y-2.5">
                @foreach ($driverProfile->reviews->take(10) as $rev)
                    <div class="p-3 rounded-2xl bg-slate-50">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-slate-800">{{ \App\Models\DriverProfile::censorName($rev->passenger?->name) }}</span>
                            <span class="font-bold text-amber-600">&#9733; {{ $rev->rating }}/5</span>
                        </div>
                        @if ($rev->comment)
                            <p class="text-xs text-slate-600">{{ $rev->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
