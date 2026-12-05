@extends('layouts.public')

@section('title', "{$departure->originRegion?->name} ke {$departure->destinationRegion?->name} — Otogo")

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="max-w-3xl mx-auto px-4 py-5"
     x-data="{
        seats: 1,
        copied: false,
        showReport: false,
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

    <!-- Top App Action Row -->
    <div class="mb-4 flex items-center justify-between gap-2">
        <a href="{{ route('travel.search', ['origin' => $departure->originRegion?->slug, 'destination' => $departure->destinationRegion?->slug, 'date' => $departure->departure_date?->format('Y-m-d')]) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white shadow-sm text-xs font-bold text-slate-700 hover:bg-slate-50 active:scale-95 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali</span>
        </a>
        <div class="flex items-center gap-2">
            <button type="button" @click="shareTrip()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white shadow-sm text-xs font-bold text-slate-700 hover:bg-slate-50 active:scale-95 transition">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                <span x-show="!copied">Bagikan</span>
                <span x-show="copied" x-cloak class="text-emerald-700">Disalin!</span>
            </button>
            <button type="button" @click="showReport = !showReport" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-rose-50 text-xs font-bold text-rose-700 hover:bg-rose-100 active:scale-95 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Laporkan</span>
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-2xl bg-emerald-50 p-3.5 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-800">{{ session('error') }}</div>
    @endif

    <!-- Main Trip Card -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 shadow-sm mb-4">
        <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
            <div>
                <p class="text-xs font-semibold text-slate-400 mb-0.5">
                    {{ $departure->departure_date->translatedFormat('l, d M Y') }}
                </p>
                <h1 class="text-2xl font-black text-slate-900">
                    {{ $departure->originRegion?->name }} &rarr; {{ $departure->destinationRegion?->name }}
                </h1>
                @if ($departure->viaRegions->isNotEmpty())
                    <p class="text-xs font-semibold text-emerald-700 mt-1">
                        Melewati: {{ $departure->viaRegions->pluck('name')->join(' → ') }}
                    </p>
                @endif
            </div>
            <x-travel.status-badge :departure="$departure" class="text-xs px-3 py-1" />
        </div>

        <div class="grid grid-cols-3 gap-2.5 p-3.5 rounded-2xl bg-emerald-50 mb-5">
            <div>
                <span class="text-[11px] font-medium text-emerald-700 block">Tarif</span>
                <span class="text-lg sm:text-xl font-black text-emerald-700">{{ $departure->formattedPrice() }}</span>
            </div>
            <div>
                <span class="text-[11px] font-medium text-slate-500 block">Sisa Kursi</span>
                <span class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $departure->available_seats }}/{{ $departure->total_seats }}</span>
            </div>
            <div>
                <span class="text-[11px] font-medium text-slate-500 block">Jadwal</span>
                <span class="text-xs sm:text-sm font-bold text-slate-900">
                    @if ($departure->schedule_mode === \App\Models\TravelDeparture::SCHEDULE_FIXED && $departure->departure_time)
                        {{ \Illuminate\Support\Str::substr($departure->departure_time, 0, 5) }} WITA
                    @else
                        Ngetem
                    @endif
                </span>
            </div>
        </div>

        <!-- Driver Info -->
        @php
            $driverRating = $departure->driverProfile?->averageRating();
            $reviewsCount = $departure->driverProfile?->reviewsCount() ?? 0;
            $driverPhoto = $departure->driverProfile?->photoUrl();
        @endphp
        <div class="flex items-center justify-between gap-3.5 pb-5 border-b border-slate-100">
            <div class="flex items-center gap-3.5 min-w-0">
                @if ($driverPhoto)
                    <img src="{{ $driverPhoto }}" alt="{{ $departure->driver_display_name }}" class="w-14 h-14 object-cover rounded-2xl shrink-0">
                @else
                    <x-user-avatar :user="$departure->driverProfile?->user" size="lg" class="w-14 h-14" />
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="font-extrabold text-slate-900 truncate">{{ $departure->driver_display_name }}</p>
                        @if ($driverRating)
                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs font-bold shrink-0">
                                &#9733; {{ $driverRating }} ({{ $reviewsCount }})
                            </span>
                        @endif
                    </div>
                    <p class="text-xs font-medium text-slate-600">{{ $departure->vehicle_snapshot }}</p>
                    @if ($departure->driverProfile?->bio)
                        <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-2">{{ $departure->driverProfile->bio }}</p>
                    @endif
                </div>
            </div>
            @if ($departure->vehiclePhotoUrl())
                <img src="{{ $departure->vehiclePhotoUrl() }}" alt="{{ $departure->vehicle_snapshot }}" class="w-16 h-12 object-cover rounded-2xl shrink-0">
            @endif
        </div>

        <!-- Mobile-App Action Buttons -->
        @if ($departure->isAcceptingPassengers())
            <div class="pt-5 space-y-3">
                <div class="flex items-center justify-between bg-slate-100 rounded-2xl px-4 py-2.5">
                    <label for="seat-count" class="text-xs font-bold text-slate-700">Pilih Jumlah Kursi</label>
                    <select id="seat-count" x-model.number="seats" class="rounded-xl border-0 bg-white text-sm font-bold text-slate-900 py-1.5 px-3 shadow-xs focus:ring-2 focus:ring-emerald-500">
                        @for ($i = 1; $i <= $departure->available_seats; $i++)
                            <option value="{{ $i }}">{{ $i }} kursi</option>
                        @endfor
                    </select>
                </div>

                @auth
                    <form action="{{ route('travel.book', $departure) }}" method="POST">
                        @csrf
                        <input type="hidden" name="seats_count" :value="seats">
                        <button type="submit" class="w-full py-3.5 px-5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm active:scale-[0.98] transition flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            <span>Pesan Kursi &amp; Dapat Tiket</span>
                        </button>
                    </form>

                    <div class="grid grid-cols-2 gap-2.5">
                        <form action="{{ route('travel.chat.start', $departure) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-3 px-4 rounded-2xl bg-emerald-100 hover:bg-emerald-200 text-emerald-900 font-bold text-xs sm:text-sm active:scale-[0.98] transition flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                <span>Chat Sopir</span>
                            </button>
                        </form>
                        <a :href="whatsappUrl" target="_blank" rel="noopener noreferrer"
                           class="w-full py-3 px-4 rounded-2xl bg-green-600 hover:bg-green-700 text-white font-bold text-xs sm:text-sm active:scale-[0.98] transition flex items-center justify-center gap-1.5">
                            <span>WhatsApp</span>
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <a href="{{ route('login') }}" class="w-full py-3.5 px-5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm active:scale-[0.98] transition text-center">
                            Masuk untuk Pesan &amp; Chat
                        </a>
                        <a :href="whatsappUrl" target="_blank" rel="noopener noreferrer"
                           class="w-full py-3.5 px-5 rounded-2xl bg-green-600 hover:bg-green-700 text-white font-extrabold text-sm shadow-sm active:scale-[0.98] transition text-center">
                            Hubungi via WhatsApp
                        </a>
                    </div>
                @endauth
            </div>
        @else
            <div class="mt-4 rounded-2xl bg-slate-100 p-4 text-center text-sm font-semibold text-slate-600">
                Keberangkatan ini sudah tidak menerima penumpang ({{ $departure->publicStatusLabel() }}).
            </div>
        @endif
    </div>

    <!-- Boarding & Map Card -->
    <div class="bg-white rounded-3xl p-5 shadow-sm mb-4 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <h2 class="text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">Titik Naik</h2>
                <p class="font-bold text-slate-900">{{ $departure->boarding_name }}</p>
                @if ($departure->boarding_landmark)
                    <p class="text-xs text-slate-500 mt-0.5">Patokan: {{ $departure->boarding_landmark }}</p>
                @endif
            </div>
            <div>
                <h2 class="text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">Area Turun</h2>
                <p class="text-sm font-medium text-slate-800">{{ $departure->dropoff_area }}</p>
            </div>
        </div>

        @if ($departure->offers_pickup)
            <div class="p-3.5 rounded-2xl bg-emerald-50">
                <p class="text-xs font-bold text-emerald-800">Tersedia Layanan Jemput</p>
                @if ($departure->pickup_area)
                    <p class="text-xs text-slate-700 mt-0.5">Area: {{ $departure->pickup_area }}</p>
                @endif
                @if ($departure->pickup_notes)
                    <p class="text-xs text-slate-500 mt-0.5">{{ $departure->pickup_notes }}</p>
                @endif
            </div>
        @endif

        <div id="boarding-map" class="w-full h-56 rounded-2xl bg-slate-100 z-10"></div>

        <a href="{{ $departure->googleMapsDirectionsUrl() }}" target="_blank" rel="noopener noreferrer"
           class="w-full py-2.5 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold flex items-center justify-center gap-1.5 transition">
            <span>Buka Petunjuk Arah di Google Maps</span>
        </a>
    </div>

    @if ($departure->driverProfile && $departure->driverProfile->reviews->isNotEmpty())
        <div class="bg-white rounded-3xl p-5 shadow-sm mb-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">Ulasan Penumpang</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">
                    &#9733; {{ $departure->driverProfile->averageRating() }} ({{ $departure->driverProfile->reviewsCount() }})
                </span>
            </div>
            <div class="space-y-2.5">
                @foreach ($departure->driverProfile->reviews->take(5) as $rev)
                    <div class="p-3 rounded-2xl bg-slate-50">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-slate-800">{{ $rev->passenger?->name ?? 'Penumpang' }}</span>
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

    <!-- Report Form -->
    <div x-show="showReport" x-cloak class="bg-white rounded-3xl p-5 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-3">Laporkan Keberangkatan</h2>
        <form action="{{ route('travel.report', $departure) }}" method="POST" class="space-y-3">
            @csrf
            <select name="category" required class="w-full rounded-2xl border-0 bg-slate-100 text-sm font-medium">
                @foreach (\App\Models\DepartureReport::CATEGORIES as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
            <textarea name="description" rows="2" class="w-full rounded-2xl border-0 bg-slate-100 text-sm" placeholder="Keterangan tambahan (opsional)..."></textarea>
            <div class="flex justify-end gap-2">
                <button type="button" @click="showReport = false" class="px-4 py-2 rounded-2xl bg-slate-100 text-xs font-bold text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-2xl bg-rose-600 text-white text-xs font-bold">Kirim Laporan</button>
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
        L.marker([lat, lng]).addTo(map).bindPopup(@js($departure->boarding_name)).openPopup();
    });
</script>
@endpush
