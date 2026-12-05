@extends('layouts.direction')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="container pb-5 mb-5">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('direction.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Rute
        </a>
        <span class="badge px-3 py-2" style="background-color: {{ $route->route_color }}; color: white; font-size: 0.9rem;">
            Trayek {{ $route->route_code }}
        </span>
    </div>

    <div class="detail-card mb-3 p-3 bg-white rounded shadow-sm">
        <h5 class="mb-2">{{ $route->name }}</h5>
        <div class="route-overview mb-3">
            <p class="mb-1"><i class="fas fa-map-marker-alt mr-2" style="color: #007bff;"></i> <strong>Berangkat:</strong> {{ $departStreets->first()?->name ?? '-' }}</p>
            <p class="mb-1"><i class="fas fa-map-marker-alt mr-2" style="color: #dc3545;"></i> <strong>Tujuan:</strong> {{ $departStreets->last()?->name ?? $returnStreets->last()?->name ?? '-' }}</p>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 border-top">
            <div class="small text-muted">
                <span class="mr-3"><i class="fas fa-money-bill-wave mr-1 text-success"></i> Estimasi Tarif: <strong>Rp 5.000</strong></span>
                <span><i class="far fa-clock mr-1 text-primary"></i> 06:00 - 21:00 WITA</span>
            </div>
            <a href="{{ route('payment.show', $route->id) }}" class="btn btn-primary btn-sm mt-2 mt-sm-0">
                <i class="fas fa-ticket-alt mr-1"></i> Pesan Tiket
            </a>
        </div>
    </div>

    <div class="detail-card mb-3 p-3 bg-white rounded shadow-sm">
        <h5 class="mb-2">Peta Jalur {{ $route->route_code }}</h5>
        <div id="route-map" style="width: 100%; height: 320px; border-radius: 10px; z-index: 1;"></div>
    </div>

    <div class="detail-card p-3 bg-white rounded shadow-sm">
        <h5 class="mb-3">Rute Perhentian OTOGO</h5>
        <div class="route-details">
            <div class="route-section mb-3">
                <h6><i class="fas fa-circle mr-1" style="color: #28a745;"></i> Rute Berangkat ({{ $departStreets->count() }} titik)</h6>
                <ul class="mb-0">
                    @forelse ($departStreets as $street)
                    <li>{{ $street->name }}</li>
                    @empty
                    <li class="text-muted">Belum ada data jalan berangkat.</li>
                    @endforelse
                </ul>
            </div>
            <div class="route-section">
                <h6><i class="fas fa-circle mr-1" style="color: #dc3545;"></i> Rute Kembali ({{ $returnStreets->count() }} titik)</h6>
                <ul class="mb-0">
                    @forelse ($returnStreets as $street)
                    <li>{{ $street->name }}</li>
                    @empty
                    <li class="text-muted">Belum ada data jalan kembali.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var streetCoords = {
            'Jl. Ahmad Yani (Sentral)': [-5.1345, 119.4130],
            'Jl. Jenderal Sudirman': [-5.1408, 119.4165],
            'Jl. Boulevard Panakkukang': [-5.1558, 119.4435],
            'Jl. A.P. Pettarani': [-5.1510, 119.4330],
            'Jl. Perintis Kemerdekaan (Tamalanrea)': [-5.1305, 119.4880],
            'Jl. Penghibur (Losari)': [-5.1436, 119.4073],
            'Jl. Sultan Hasanuddin (Sungguminasa)': [-5.2045, 119.4520]
        };

        var departNames = @json($departStreets->pluck('name')->values());
        var points = [];

        departNames.forEach(function(name, idx) {
            if (streetCoords[name]) {
                points.push({ name: name, coords: streetCoords[name] });
            } else {
                points.push({
                    name: name,
                    coords: [-5.147665 + (idx * 0.008), 119.432731 + (idx * 0.008)]
                });
            }
        });

        var center = points.length > 0 ? points[0].coords : [-5.147665, 119.432731];
        var map = L.map('route-map').setView(center, 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        if (points.length > 0) {
            var routeColor = @json($route->route_color ?: '#007bff');
            var latlngs = points.map(function(p) { return p.coords; });

            points.forEach(function(p, idx) {
                L.marker(p.coords).addTo(map)
                    .bindPopup('<strong>' + (idx + 1) + '. ' + p.name + '</strong>');
            });

            if (latlngs.length > 1) {
                map.fitBounds(latlngs, { padding: [30, 30] });

                var osrmCoords = points.map(function(p) {
                    return p.coords[1] + ',' + p.coords[0];
                }).join(';');

                fetch('https://router.project-osrm.org/route/v1/driving/' + osrmCoords + '?overview=full&geometries=geojson')
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                            var roadCoords = data.routes[0].geometry.coordinates.map(function(c) {
                                return [c[1], c[0]];
                            });
                            var roadLine = L.polyline(roadCoords, {
                                color: routeColor,
                                weight: 5,
                                opacity: 0.9
                            }).addTo(map);
                            map.fitBounds(roadLine.getBounds(), { padding: [30, 30] });
                        } else {
                            L.polyline(latlngs, { color: routeColor, weight: 5, opacity: 0.85 }).addTo(map);
                        }
                    })
                    .catch(function() {
                        L.polyline(latlngs, { color: routeColor, weight: 5, opacity: 0.85 }).addTo(map);
                    });
            }
        }
    });
</script>
@endsection
