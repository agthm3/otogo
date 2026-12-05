@extends('layouts.app')

@section('content')
<div class="container pb-5 mb-5">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('home.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
        <a href="{{ route('direction.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua Rute
        </a>
    </div>

    <div class="card-custom mb-3 p-3 bg-white rounded shadow-sm">
        <p class="mb-1 text-muted small"><strong>Tujuan Pencarian</strong></p>
        <h6 class="mb-0"><i class="fas fa-map-marker-alt mr-2" style="color: #dc3545;"></i> {{ $streetName ?: 'Semua Jalan' }}</h6>
    </div>

    @if($routes->isEmpty())
        <div class="alert alert-info text-center p-4 shadow-sm border-0">
            <i class="fas fa-route fa-2x mb-2 text-info d-block"></i>
            <h6 class="font-weight-bold">Rute Tidak Ditemukan</h6>
            <p class="small text-muted mb-3">Belum ada trayek OTOGO yang melewati jalan "<strong>{{ $streetName }}</strong>".</p>
            <a href="{{ route('direction.index') }}" class="btn btn-primary btn-sm">Lihat Daftar Trayek Tersedia</a>
        </div>
    @else
        <h6 class="mb-3 text-muted">Ditemukan {{ $routes->count() }} trayek yang sesuai:</h6>
        @foreach ($routes as $route)
            @php
                $estimationTime = rand(15, 45) . ' menit';
                $estimationPrice = 5000;
            @endphp
        <a href="{{ route('direction.show', $route->id) }}" class="text-decoration-none" style="color: black;">
            <div class="route-card mb-3 p-3 bg-white rounded shadow-sm">
                <div class="route-row d-flex justify-content-between align-items-center mb-2">
                    <div class="route-icons px-2 py-1 rounded text-white font-weight-bold" style="background-color: {{ $route->route_color }};">
                        <span>{{ $route->route_code }}</span> - {{ $route->name }}
                    </div>
                    <div class="text-right small text-muted">
                        <i class="far fa-clock mr-1"></i> {{ $estimationTime }}
                    </div>
                </div>
                <div class="route-row d-flex justify-content-between align-items-center pt-2 border-top">
                    <div class="small text-muted">
                        {{ $route->streets->first()?->name ?? '-' }} &rarr; {{ $route->streets->last()?->name ?? '-' }}
                    </div>
                    <div class="route-estimation">
                        <span class="font-weight-bold text-success">Rp {{ number_format($estimationPrice, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    @endif
</div>
@endsection
