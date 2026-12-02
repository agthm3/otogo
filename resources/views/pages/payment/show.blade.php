@extends('layouts.app')

@section('content')
<div class="container pb-5 mb-5">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('direction.show', $route->id) }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Rute
        </a>
        <span class="badge px-3 py-2" style="background-color: {{ $route->route_color }}; color: #fff;">
            Trayek {{ $route->route_code }}
        </span>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <small class="text-muted d-block">Waktu Keberangkatan</small>
                <strong><i class="far fa-clock mr-1 text-primary"></i> {{ now()->format('H:i') }} WITA</strong>
            </div>
            <div class="text-right">
                <small class="text-muted d-block">Estimasi Perjalanan</small>
                <strong>{{ $estimationTime }}</strong>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <h6 class="font-weight-bold mb-2">Rute Rekomendasi</h6>
            <p class="small text-muted mb-2">
                <i class="fas fa-map-marker-alt mr-1 text-danger"></i>
                @forelse ($route->streets->where('pivot.type', 'depart') as $street)
                    {{ $street->name }}{{ $loop->last ? '' : ' → ' }}
                @empty
                    {{ $route->name }}
                @endforelse
            </p>
            <div class="d-flex align-items-center pt-2 border-top">
                <img src="{{ asset('asset/img/icon/otogo-icon.svg') }}" alt="Icon" style="width: 32px; height: 32px;" class="mr-2">
                <span class="small">
                    Naik OTO Kode <strong>{{ $route->route_code }}</strong> dari
                    <strong>{{ $route->streets->first()?->name ?? 'Titik Keberangkatan' }}</strong>
                </span>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small font-weight-bold">TOTAL TARIF</span>
                <span class="badge badge-success">Tarif Tetap</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                <span>Tarif OTO - {{ $route->route_code }}</span>
                <h5 class="mb-0 text-primary font-weight-bold">Rp {{ number_format($estimationPrice, 0, ',', '.') }}</h5>
            </div>
            <small class="text-muted d-block mt-2">Pembayaran tarif Transport Publik dilakukan di awal sebelum keberangkatan.</small>
        </div>
    </div>

    <button type="button" class="btn btn-primary btn-block py-2 font-weight-bold mb-3" id="payBtn">
        SETUJU DAN BAYAR
    </button>

    <!-- Pilihan Metode Pembayaran -->
    <div class="card shadow-sm border-primary mb-4" id="paymentModal" style="display: none;">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0">Pilih Metode Pembayaran</h6>
            <button type="button" class="close text-white" id="closeModal">&times;</button>
        </div>
        <div class="card-body">
            <a href="{{ route('payment.success') }}" class="btn btn-outline-primary btn-block mb-2 font-weight-bold">
                <i class="fas fa-qrcode mr-1"></i> Bayar dengan QRIS
            </a>
            <a href="{{ route('payment.success') }}" class="btn btn-outline-success btn-block mb-2 font-weight-bold">
                <i class="fas fa-money-bill-wave mr-1"></i> Bayar Tunai (CASH)
            </a>
            <button type="button" class="btn btn-secondary btn-block btn-sm" id="cancelBtn">BATAL</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var payBtn = document.getElementById('payBtn');
        var modal = document.getElementById('paymentModal');
        var closeBtn = document.getElementById('closeModal');
        var cancelBtn = document.getElementById('cancelBtn');

        payBtn.addEventListener('click', function() {
            modal.style.display = 'block';
            modal.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        cancelBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    });
</script>
@endsection
