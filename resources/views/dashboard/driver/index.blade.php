@extends('layouts.admin.admin-layout')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Daftar Semua Driver</h4>
                        <a href="{{ route('pending.index') }}" class="btn btn-sm btn-outline-warning">Lihat Pending</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-responsive-sm">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Driver</th>
                                        <th>Email</th>
                                        <th>Alamat</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($allDriver as $index => $item)
                                    <tr>
                                        <th>{{ $index + 1 }}</th>
                                        <td>{{ $item->name ?? 'N/A' }}</td>
                                        <td>{{ $item->email ?? '-' }}</td>
                                        <td>{{ $item->address ?? '-' }}</td>
                                        <td><span class="badge badge-success">{{ $item->status ?? 'Aktif' }}</span></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada data driver terdaftar.</td>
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
