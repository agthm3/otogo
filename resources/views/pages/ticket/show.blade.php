@extends('layouts.ticket')

@section('content')
<style>
    @media (min-width: 768px) {
        .responsive-qr { width: 140px; }
    }
    @media (max-width: 767px) {
        .responsive-qr { width: 120px; }
    }
</style>

<div class="container pb-5 mb-5">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('ticket.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Tiket
        </a>
        <span class="badge badge-success px-3 py-2" id="ticket-status-badge">TIKET AKTIF</span>
    </div>

    <ul class="nav nav-pills mb-3" id="ticketTab" role="tablist">
        <li class="nav-item mr-2">
            <a class="nav-link active" id="aktif-tab" data-toggle="tab" href="#aktif" role="tab">Tiket Aktif</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="riwayat-tab" data-toggle="tab" href="#riwayat" role="tab">Riwayat</a>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="aktif" role="tabpanel">
            <div class="card shadow-sm border-0 mb-3" id="active-ticket-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="font-weight-bold mb-0">
                            {{ $route ? $route->name : 'Tiket Perjalanan OTOGO' }}
                        </h6>
                        @if($route)
                            <span class="badge text-white px-2 py-1" style="background-color: {{ $route->route_color }};">
                                {{ $route->route_code }}
                            </span>
                        @endif
                    </div>

                    <p class="small mb-1">
                        <i class="fas fa-map-marker-alt text-primary mr-1"></i>
                        <strong>Berangkat:</strong> {{ $route?->streets->where('pivot.type', 'depart')->first()?->name ?? 'Titik Awal' }}
                    </p>
                    <p class="small mb-1">
                        <i class="fas fa-map-marker-alt text-danger mr-1"></i>
                        <strong>Tujuan:</strong> {{ $route?->streets->where('pivot.type', 'depart')->last()?->name ?? 'Titik Akhir' }}
                    </p>
                    <p class="small mb-2 text-muted">
                        <i class="far fa-clock mr-1"></i> {{ now()->format('H:i') }} WITA &bull; <strong>Rp 5.000</strong> (QRIS / Tunai)
                    </p>

                    <div class="text-center my-3">
                        <img src="{{ asset('asset/img/qr-code.jpg') }}" class="responsive-qr img-thumbnail" alt="QR Code Tiket">
                        <div class="small text-muted mt-1">Tunjukkan QR Code ini kepada driver saat naik</div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between pt-2 border-top">
                        @if($route)
                            <a href="{{ route('direction.show', $route->id) }}" class="btn btn-outline-primary btn-sm mb-2">
                                <i class="fas fa-map mr-1"></i> Lihat Peta Rute
                            </a>
                        @endif
                        <button type="button" class="btn btn-success btn-sm mb-2" id="completeTripBtn">
                            <i class="fas fa-check mr-1"></i> Selesaikan Perjalanan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="riwayat" role="tabpanel">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body" id="history-container">
                    <p class="text-muted small mb-0" id="empty-history-msg">Belum ada riwayat perjalanan yang diselesaikan pada sesi ini.</p>
                </div>
            </div>
        </div>
    </div>

    <button type="button" class="btn btn-danger btn-block py-2 font-weight-bold" id="emergencyBtn">
        <i class="fas fa-exclamation-triangle mr-1"></i> EMERGENCY (DARURAT)
    </button>

    <div class="alert alert-danger mt-3" id="emergencyAlert" style="display: none;">
        <h6 class="font-weight-bold mb-1"><i class="fas fa-phone-alt mr-1"></i> Bantuan Darurat OTOGO</h6>
        <p class="small mb-2">Lokasi & rute Anda ({{ $route?->route_code ?? 'OTOGO' }}) siap dilaporkan. Hubungi layanan darurat:</p>
        <div class="d-flex">
            <a href="tel:112" class="btn btn-light btn-sm mr-2 font-weight-bold">Hubungi 112</a>
            <button type="button" class="btn btn-outline-light btn-sm" id="closeEmergencyBtn">Tutup</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var completeBtn = document.getElementById('completeTripBtn');
        var statusBadge = document.getElementById('ticket-status-badge');
        var historyContainer = document.getElementById('history-container');
        var emptyHistory = document.getElementById('empty-history-msg');

        completeBtn.addEventListener('click', function() {
            statusBadge.textContent = 'SELESAI';
            statusBadge.className = 'badge badge-secondary px-3 py-2';
            completeBtn.disabled = true;
            completeBtn.textContent = 'Perjalanan Selesai';

            if (emptyHistory) emptyHistory.style.display = 'none';
            var item = document.createElement('div');
            item.className = 'border-bottom pb-2 mb-2';
            item.innerHTML =
                '<strong>{{ $route?->name ?? "Perjalanan OTOGO" }}</strong>' +
                '<div class="small text-muted">Selesai pada ' + new Date().toLocaleTimeString() + ' WITA &bull; Rp 5.000</div>';
            historyContainer.appendChild(item);
        });

        var emergencyBtn = document.getElementById('emergencyBtn');
        var emergencyAlert = document.getElementById('emergencyAlert');
        var closeEmergencyBtn = document.getElementById('closeEmergencyBtn');

        emergencyBtn.addEventListener('click', function() {
            emergencyAlert.style.display = 'block';
            emergencyAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        closeEmergencyBtn.addEventListener('click', function() {
            emergencyAlert.style.display = 'none';
        });
    });
</script>
@endsection
