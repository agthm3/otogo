@extends('layouts.public')

@section('title', "{$departure->originRegion?->name} ke {$departure->destinationRegion?->name} — Otogo")

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8"
     x-data="{
        seats: 1,
        maxSeats: {{ max(1, $departure->available_seats) }},
        copied: false,
        showReport: false,
        baseWhatsappUrl: @js($departure->whatsappUrl(1)),
        driverName: @js($departure->driver_display_name),
        routeLabel: @js(($departure->originRegion?->name ?? '-') . ' - ' . ($departure->destinationRegion?->name ?? '-')),
        dateLabel: @js($departure->departure_date?->translatedFormat('d M Y') ?? '-'),
        boardingName: @js($departure->boarding_name),
        phone: @js(\App\Services\DepartureService::normalizeWhatsappNumber($departure->driverProfile?->whatsapp_number ?? '')),
        get whatsappUrl() {
            const msg = `Halo Pak/Bang ${this.driverName}, saya lihat info travel di Otogo:\nRute: ${this.routeLabel}\nTanggal: ${this.dateLabel}\nTitik naik: ${this.boardingName}\nSaya ingin pesan ${this.seats} kursi. Apakah masih tersedia?`;
            return `https://wa.me/${this.phone}?text=${encodeURIComponent(msg)}`;
        },
        shareTrip() {
            const url = window.location.href;
            if (navigator.share) {
                navigator.share({ title: `Travel ${this.routeLabel}`, url }).catch(() => {});
            } else if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2500);
                });
            }
        }
     }">

    <div class="mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('travel.search', ['origin' => $departure->originRegion?->slug, 'destination' => $departure->destinationRegion?->slug, 'date' => $departure->departure_date?->format('Y-m-d')]) }}"
           class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-emerald-700">
            &larr; Kembali ke pencarian
        </a>
        <div class="flex items-center gap-2">
            <button type="button" @click="shareTrip()" class="px-3 py-1.5 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <span x-show="!copied">Bagikan</span>
                <span x-show="copied" x-cloak class="text-emerald-700">Tautan disalin!</span>
            </button>
            <button type="button" @click="showReport = !showReport" class="px-3 py-1.5 rounded-xl border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50">
                Laporkan
            </button>
        </div>
    </div>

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

    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm mb-5">
        <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
            <div>
                <p class="text-xs font-medium text-slate-500 mb-1">
                    {{ $departure->departure_date->translatedFormat('l, d M Y') }}
                </p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    {{ $departure->originRegion?->name }} &rarr; {{ $departure->destinationRegion?->name }}
                </h1>
            </div>
            <x-travel.status-badge :departure="$departure" class="text-sm px-3 py-1" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-2xl bg-emerald-50/70 border border-emerald-100 mb-5">
            <div>
                <span class="text-xs text-emerald-800 block">Tarif per kursi</span>
                <span class="text-xl font-extrabold text-emerald-700">{{ $departure->formattedPrice() }}</span>
            </div>
            <div>
                <span class="text-xs text-slate-600 block">Sisa kursi</span>
                <span class="text-xl font-bold text-slate-900">{{ $departure->available_seats }} / {{ $departure->total_seats }}</span>
            </div>
            <div>
                <span class="text-xs text-slate-600 block">Keberangkatan</span>
                <span class="text-sm font-semibold text-slate-900">
                    @if ($departure->schedule_mode === \App\Models\TravelDeparture::SCHEDULE_FIXED && $departure->departure_time)
                        Jam {{ \Illuminate\Support\Str::substr($departure->departure_time, 0, 5) }} WITA
                    @else
                        Menunggu penumpang
                        @if ($departure->estimated_departure_time)
                            (± {{ \Illuminate\Support\Str::substr($departure->estimated_departure_time, 0, 5) }} WITA)
                        @endif
                    @endif
                </span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
            <div class="flex items-center gap-4">
                @if ($departure->vehiclePhotoUrl())
                    <img src="{{ $departure->vehiclePhotoUrl() }}" alt="{{ $departure->vehicle_snapshot }}" class="w-20 h-16 object-cover rounded-xl border border-slate-200">
                @else
                    <div class="w-20 h-16 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-xs font-semibold text-slate-400">
                        Mobil
                    </div>
                @endif
                <div>
                    <p class="text-xs text-slate-500">Sopir &amp; Kendaraan</p>
                    <p class="font-bold text-slate-900">{{ $departure->driver_display_name }}</p>
                    <p class="text-sm text-slate-600">{{ $departure->vehicle_snapshot }}</p>
                </div>
            </div>

            @if ($departure->isAcceptingPassengers())
                <div class="flex flex-col sm:items-end gap-2">
                    <div class="flex items-center gap-2">
                        <label for="seat-count" class="text-xs font-semibold text-slate-600">Jumlah kursi:</label>
                        <select id="seat-count" x-model.number="seats" class="rounded-xl border-slate-300 text-sm py-1.5 focus:border-emerald-500 focus:ring-emerald-500">
                            @for ($i = 1; $i <= $departure->available_seats; $i++)
                                <option value="{{ $i }}">{{ $i }} kursi</option>
                            @endfor
                        </select>
                    </div>
                    <a :href="whatsappUrl" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-sm transition">
                        Hubungi via WhatsApp
                    </a>
                </div>
            @else
                <div class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-medium text-slate-600">
                    Keberangkatan ini sudah tidak menerima penumpang ({{ $departure->publicStatusLabel() }}).
                </div>
            @endif
        </div>

        <div class="pt-5 grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wide text-slate-500 mb-2">Titik Naik</h2>
                <p class="font-semibold text-slate-900">{{ $departure->boarding_name }}</p>
                @if ($departure->boarding_landmark)
                    <p class="text-sm text-slate-600 mt-0.5">Patokan: {{ $departure->boarding_landmark }}</p>
                @endif
                <a href="{{ $departure->googleMapsDirectionsUrl() }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center mt-3 px-3.5 py-2 rounded-xl border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-xs font-semibold">
                    Buka Petunjuk Arah &rarr;
                </a>
            </div>

            <div class="space-y-3">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wide text-slate-500 mb-1">Area Turun</h2>
                    <p class="text-sm text-slate-800">{{ $departure->dropoff_area }}</p>
                </div>

                @if ($departure->offers_pickup)
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-emerald-800 mb-1">Tersedia Layanan Jemput</h3>
                        @if ($departure->pickup_area)
                            <p class="text-sm font-medium text-slate-800">Area: {{ $departure->pickup_area }}</p>
                        @endif
                        @if ($departure->pickup_notes)
                            <p class="text-xs text-slate-600 mt-1">{{ $departure->pickup_notes }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm mb-5">
        <h2 class="text-sm font-bold uppercase tracking-wide text-slate-500 mb-3">Peta Lokasi Titik Naik</h2>
        <div id="boarding-map" class="w-full h-64 rounded-xl bg-slate-100 z-10"></div>
        <p class="text-xs text-slate-500 mt-2">
            Koordinat: {{ $departure->boarding_latitude }}, {{ $departure->boarding_longitude }} &bull;
            <a href="{{ $departure->googleMapsDirectionsUrl() }}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 font-semibold underline">Buka di Google Maps</a>
        </p>
    </div>

    <div x-show="showReport" x-cloak class="bg-white rounded-2xl border border-rose-200 p-5 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-2">Laporkan Keberangkatan Ini</h2>
        <form action="{{ route('travel.report', $departure) }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label for="category" class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <select id="category" name="category" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach (\App\Models\DepartureReport::CATEGORIES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="description" class="block text-xs font-semibold text-slate-600 mb-1">Keterangan tambahan (opsional)</label>
                <textarea id="description" name="description" rows="2" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Jelaskan kendala yang Anda temukan..."></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" @click="showReport = false" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-600">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold">Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof L === 'undefined') return;
        const lat = {{ $departure->boarding_latitude }};
        const lng = {{ $departure->boarding_longitude }};
        const map = L.map('boarding-map').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map)
            .bindPopup(@js($departure->boarding_name))
            .openPopup();
    });
</script>
@endpush
