@extends('layouts.direction')

@section('content')
<div class="container pb-5 mb-4">
    <form action="{{ route('direction.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
            </div>
            <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari kode trayek, rute, atau nama jalan...">
            @if(!empty($search))
            <div class="input-group-append">
                <a href="{{ route('direction.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
            @endif
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </div>
    </form>

    @forelse ($routes as $route)
    @php
        $departStreets = $route->streets->where('pivot.type', 'depart');
        $firstStreet = $departStreets->first()?->name ?? $route->streets->first()?->name ?? '-';
        $lastStreet = $departStreets->last()?->name ?? $route->streets->last()?->name ?? '-';
        $stopCount = $departStreets->count() ?: $route->streets->count();
    @endphp
    <a href="{{ route('direction.show', $route->id) }}" class="text-decoration-none" style="color: black">
        <div class="custom-route-card mb-3 p-3 shadow-sm rounded bg-white">
            <div class="custom-route-content d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <span class="custom-route-badge mr-3 px-3 py-2 rounded font-weight-bold" style="background-color: {{ $route->route_color }}; color: white;">
                        {{ $route->route_code }}
                    </span>
                    <div>
                        <p class="mb-1 font-weight-bold">{{ $route->name }}</p>
                        <small class="text-muted d-block">
                            <i class="fas fa-route mr-1"></i> {{ $firstStreet }} &rarr; {{ $lastStreet }}
                        </small>
                        <small class="text-muted">
                            <i class="fas fa-map-pin mr-1"></i> {{ $stopCount }} titik perhentian &bull; <i class="far fa-clock mr-1"></i> 06:00 - 21:00 WITA
                        </small>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-muted"></i>
            </div>
        </div>
    </a>
    @empty
    <div class="alert alert-info text-center">
        Rute tidak ditemukan{{ !empty($search) ? ' untuk "' . e($search) . '"' : '' }}.
    </div>
    @endforelse
</div>
@endsection
