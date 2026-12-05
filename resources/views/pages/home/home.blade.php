@extends('layouts.app')

@section('content')
<div class="container">
    <div class="oto-card" style="background-color: ">
        <div class="oto-card-content">
            <h5>Carter Otogo</h5>
            <p>Carter Angkot dengan lebih mudah dan cepat</p>
            <a href="{{ route('carter.index') }}"><button class="btn btn-light">Carter Sekarang</button></a>
        </div>
        <img src="{{ asset('asset/img/otogo-mobil.svg') }}" alt="Kendaraan">
    </div>
    <div class="destination-card">
        <h5>Mau Kemana Hari ini?</h5>
        <p>Pilih destinasi kamu dibawah ini.</p>
        <form action="{{ route('search.routes') }}" method="GET">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-map-marker-alt red-icon"></i></span>
                </div>
                <input type="text" name="street_name" list="street-suggestions" class="form-control" placeholder="Masukkan atau pilih nama jalan..." aria-label="Destination" aria-describedby="basic-addon1" required>
                <datalist id="street-suggestions">
                    @foreach ($streets ?? [] as $street)
                        <option value="{{ $street }}">
                    @endforeach
                </datalist>
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">Cari</button>
                </div>
            </div>
        </form>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <div id="map" style="width: 100%; height: 400px; border-radius: 12px; z-index: 1;"></div>

    <h3>Rute OTOGO</h3>
    @foreach ($latestRoutes as $route)
    <div class="oto-card" style="background-color: {{ $route->route_color }}">
        <div class="oto-card-content">
            <h5>{{ $route->name }}</h5>
            <p>{{ $route->streets->first()?->name ?? '-' }} - {{ $route->streets->last()?->name ?? '-' }}</p>
            <a href="{{ route('direction.show', $route->id) }}"><button class="btn btn-light">Pilih</button></a>
        </div>
        <img src="{{ asset('asset/img/otogo-mobil.svg') }}" alt="Kendaraan">
    </div>
    @endforeach
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var defaultLocation = [-5.147665, 119.432731]; // Makassar
        var map = L.map('map').setView(defaultLocation, 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var marker = L.marker(defaultLocation).addTo(map)
            .bindPopup('Kota Makassar (Lokasi Default)')
            .openPopup();

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var userLocation = [position.coords.latitude, position.coords.longitude];
                map.setView(userLocation, 15);
                marker.setLatLng(userLocation)
                    .bindPopup('Lokasi Anda Saat Ini')
                    .openPopup();
            }, function() {
                // Tetap gunakan lokasi default Makassar jika geolocation ditolak/gagal
            });
        }
    });
</script>
@endsection