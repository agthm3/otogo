@extends('layouts.admin.admin-layout')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row page-titles mx-0 mb-3">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Dashboard OTOGO</h4>
                    <p class="mb-0 text-muted">Ringkasan data trayek, driver, dan pengguna aktif.</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <a href="{{ route('dashboard-jalur.create') }}" class="btn btn-primary btn-sm">+ Tambah Trayek</a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 col-sm-6">
                <div class="card">
                    <div class="stat-widget-two card-body">
                        <div class="stat-content">
                            <div class="stat-text">Total Trayek / Rute</div>
                            <div class="stat-digit">{{ $totalRoutes ?? 0 }}</div>
                        </div>
                        <div class="progress mt-2">
                            <div class="progress-bar progress-bar-primary w-100" role="progressbar"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="card">
                    <div class="stat-widget-two card-body">
                        <div class="stat-content">
                            <div class="stat-text">Total Driver</div>
                            <div class="stat-digit">{{ $totalDrivers ?? 0 }}</div>
                        </div>
                        <div class="progress mt-2">
                            <div class="progress-bar progress-bar-success w-100" role="progressbar"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-12">
                <div class="card">
                    <div class="stat-widget-two card-body">
                        <div class="stat-content">
                            <div class="stat-text">Total Pengguna</div>
                            <div class="stat-digit">{{ $totalUsers ?? 0 }}</div>
                        </div>
                        <div class="progress mt-2">
                            <div class="progress-bar progress-bar-warning w-100" role="progressbar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Trayek Terbaru</h4>
                        <a href="{{ route('dashboard-jalur.index') }}" class="btn btn-sm btn-outline-primary">Kelola Semua Trayek</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-responsive-sm">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Trayek</th>
                                        <th>Warna</th>
                                        <th>Jumlah Titik</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($latestRoutes ?? [] as $route)
                                    <tr>
                                        <td><span class="badge" style="background-color: {{ $route->route_color }}; color: #fff;">{{ $route->route_code }}</span></td>
                                        <td>{{ $route->name }}</td>
                                        <td><code>{{ $route->route_color }}</code></td>
                                        <td>{{ $route->streets->count() }} titik</td>
                                        <td>
                                            <a href="{{ route('jalur.edit', $route->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="{{ route('direction.show', $route->id) }}" class="btn btn-info btn-sm" target="_blank">Lihat Peta</a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada data trayek.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
