@extends('layouts.driver')

@section('title', ($mode === 'ngetem' ? 'Mulai Ngetem' : 'Jadwalkan Keberangkatan') . ' — Otogo')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="space-y-5"
     x-data="{
        scheduleMode: @js(old('schedule_mode', $copyFrom?->schedule_mode ?? ($mode === 'ngetem' ? 'waiting' : 'fixed'))),
        useOfficialPoint: @js(old('boarding_point_id', $copyFrom?->boarding_point_id) ? true : false),
        offersPickup: @js((bool) old('offers_pickup', $copyFrom?->offers_pickup ?? false)),
     }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">
                {{ $mode === 'ngetem' ? 'Mulai Ngetem (Hari Ini)' : 'Jadwalkan Keberangkatan' }}
            </h1>
            @if ($copyFrom)
                <p class="text-xs text-emerald-700 font-medium">Menyalin rute &amp; tarif dari trip sebelumnya. Pilih ulang tanggal, waktu, dan kursi.</p>
            @endif
        </div>
        <a href="{{ route('sopir.dashboard') }}" class="text-sm font-semibold text-slate-600">&larr; Batal</a>
    </div>

    <form action="{{ route('sopir.departures.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-5">
        @csrf
        <input type="hidden" name="action_mode" value="{{ $mode }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label for="vehicle_id" class="block text-xs font-semibold text-slate-600 mb-1">Kendaraan Terverifikasi</label>
                <select id="vehicle_id" name="vehicle_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ (int) old('vehicle_id', $copyFrom?->vehicle_id) === $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->brand_model }} ({{ $vehicle->plate_number }}) — Maks {{ $vehicle->passenger_capacity }} kursi
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="origin_region_id" class="block text-xs font-semibold text-slate-600 mb-1">Wilayah Asal</label>
                <select id="origin_region_id" name="origin_region_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}" {{ (int) old('origin_region_id', $copyFrom?->origin_region_id) === $region->id ? 'selected' : '' }}>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="destination_region_id" class="block text-xs font-semibold text-slate-600 mb-1">Wilayah Tujuan</label>
                <select id="destination_region_id" name="destination_region_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Pilih tujuan...</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}" {{ (int) old('destination_region_id', $copyFrom?->destination_region_id) === $region->id ? 'selected' : '' }}>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Daerah yang Dilewati / Transit (opsional)</label>
                <div class="flex flex-wrap gap-2 max-h-36 overflow-y-auto p-2.5 rounded-xl bg-slate-50">
                    @php
                        $selectedVia = collect(old('via_region_ids', $copyFrom?->viaRegions?->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id)->all();
                    @endphp
                    @foreach ($regions as $region)
                        <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white text-xs font-semibold text-slate-700 shadow-xs cursor-pointer">
                            <input type="checkbox" name="via_region_ids[]" value="{{ $region->id }}"
                                   {{ in_array($region->id, $selectedVia, true) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>{{ $region->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="departure_date" class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Perjalanan</label>
                <input type="date" id="departure_date" name="departure_date" value="{{ old('departure_date', today()->format('Y-m-d')) }}" min="{{ today()->format('Y-m-d') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="schedule_mode" class="block text-xs font-semibold text-slate-600 mb-1">Cara Berangkat</label>
                <select id="schedule_mode" name="schedule_mode" x-model="scheduleMode" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="waiting">Menunggu penumpang</option>
                    <option value="fixed">Jam berangkat tetap</option>
                </select>
            </div>

            <div x-show="scheduleMode === 'fixed'" x-cloak>
                <label for="departure_time" class="block text-xs font-semibold text-slate-600 mb-1">Jam Berangkat (WITA)</label>
                <input type="time" id="departure_time" name="departure_time" value="{{ old('departure_time') }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div x-show="scheduleMode === 'waiting'" x-cloak>
                <label for="estimated_departure_time" class="block text-xs font-semibold text-slate-600 mb-1">Perkiraan Berangkat (opsional)</label>
                <input type="time" id="estimated_departure_time" name="estimated_departure_time" value="{{ old('estimated_departure_time') }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="accepting_until_time" class="block text-xs font-semibold text-slate-600 mb-1">Terima Penumpang Sampai Jam (WITA)</label>
                <input type="time" id="accepting_until_time" name="accepting_until_time" value="{{ old('accepting_until_time', now()->addHours(3)->format('H:i')) }}" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="price_per_seat" class="block text-xs font-semibold text-slate-600 mb-1">Tarif per Kursi (Rp)</label>
                <input type="number" id="price_per_seat" name="price_per_seat" value="{{ old('price_per_seat', $copyFrom?->price_per_seat ?? 100000) }}" min="1000" step="1000" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="total_seats" class="block text-xs font-semibold text-slate-600 mb-1">Jumlah Kursi Dibuka</label>
                <input type="number" id="total_seats" name="total_seats" value="{{ old('total_seats', 3) }}" min="1" max="20" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Titik Naik &amp; Lokasi</h2>
                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" x-model="useOfficialPoint" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Pilih titik naik resmi
                </label>
            </div>

            <div x-show="useOfficialPoint" x-cloak>
                <label for="boarding_point_id" class="block text-xs font-semibold text-slate-600 mb-1">Titik Naik Resmi</label>
                <select id="boarding_point_id" name="boarding_point_id" :disabled="!useOfficialPoint" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Pilih titik naik...</option>
                    @foreach ($boardingPoints as $bp)
                        <option value="{{ $bp->id }}" {{ (int) old('boarding_point_id', $copyFrom?->boarding_point_id) === $bp->id ? 'selected' : '' }}>
                            {{ $bp->region?->name }} — {{ $bp->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div x-show="!useOfficialPoint" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="boarding_name" class="block text-xs font-semibold text-slate-600 mb-1">Nama Titik Naik</label>
                    <input type="text" id="boarding_name" name="boarding_name" :disabled="useOfficialPoint" value="{{ old('boarding_name', $copyFrom?->boarding_name) }}" placeholder="Contoh: Pertigaan Alauddin - Pettarani" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="boarding_landmark" class="block text-xs font-semibold text-slate-600 mb-1">Patokan (opsional)</label>
                    <input type="text" id="boarding_landmark" name="boarding_landmark" :disabled="useOfficialPoint" value="{{ old('boarding_landmark', $copyFrom?->boarding_landmark) }}" placeholder="Contoh: Depan SPBU" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="boarding_latitude" class="block text-xs font-semibold text-slate-600 mb-1">Latitude</label>
                    <input type="text" id="boarding_latitude" name="boarding_latitude" :disabled="useOfficialPoint" value="{{ old('boarding_latitude', $copyFrom?->boarding_latitude ?? '-5.147665') }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="boarding_longitude" class="block text-xs font-semibold text-slate-600 mb-1">Longitude</label>
                    <input type="text" id="boarding_longitude" name="boarding_longitude" :disabled="useOfficialPoint" value="{{ old('boarding_longitude', $copyFrom?->boarding_longitude ?? '119.432731') }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div class="sm:col-span-2">
                    <div id="pin-map" class="w-full h-52 rounded-xl bg-slate-100 border border-slate-200 z-10"></div>
                    <p class="text-xs text-slate-500 mt-1">Klik pada peta atau geser pin untuk menentukan titik naik.</p>
                </div>
            </div>

            <div>
                <label for="dropoff_area" class="block text-xs font-semibold text-slate-600 mb-1">Area Turun Tujuan</label>
                <input type="text" id="dropoff_area" name="dropoff_area" value="{{ old('dropoff_area', $copyFrom?->dropoff_area) }}" placeholder="Contoh: Kota Bulukumba / Bundaran Pinisi" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="offers_pickup" value="1" x-model="offersPickup" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Tawarkan layanan jemput penumpang
                </label>

                <div x-show="offersPickup" x-cloak class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="pickup_area" class="block text-xs font-semibold text-slate-600 mb-1">Area Jemput</label>
                        <input type="text" id="pickup_area" name="pickup_area" value="{{ old('pickup_area', $copyFrom?->pickup_area) }}" placeholder="Contoh: Pettarani, Alauddin, Sungguminasa" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label for="pickup_notes" class="block text-xs font-semibold text-slate-600 mb-1">Keterangan Jemput</label>
                        <input type="text" id="pickup_notes" name="pickup_notes" value="{{ old('pickup_notes', $copyFrom?->pickup_notes) }}" placeholder="Contoh: Searah jalan poros" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100">
            <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-sm transition">
                {{ $mode === 'ngetem' ? 'Terbitkan & Mulai Ngetem' : 'Simpan Jadwal Keberangkatan' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof L === 'undefined') return;
        const latInput = document.getElementById('boarding_latitude');
        const lngInput = document.getElementById('boarding_longitude');
        if (!latInput || !lngInput) return;

        const initLat = parseFloat(latInput.value) || -5.147665;
        const initLng = parseFloat(lngInput.value) || 119.432731;
        const map = L.map('pin-map').setView([initLat, initLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);
        marker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            latInput.value = pos.lat.toFixed(6);
            lngInput.value = pos.lng.toFixed(6);
        });
        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            latInput.value = e.latlng.lat.toFixed(6);
            lngInput.value = e.latlng.lng.toFixed(6);
        });
    });
</script>
@endpush
