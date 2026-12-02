@extends('layouts.carter')

@section('content')
<div class="container pb-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="header-title mb-0">Carter OTOGO</h5>
            <small class="text-muted">Pesan angkot khusus untuk perjalanan rombongan atau acara Anda</small>
        </div>
        <a href="{{ route('home.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Home
        </a>
    </div>

    @if (session('carter_success'))
        @php $booking = session('carter_success'); @endphp
        <div class="alert alert-success shadow-sm border-0 mb-4">
            <h6 class="font-weight-bold mb-2"><i class="fas fa-check-circle mr-1"></i> Pesanan Carter Berhasil Dibuat!</h6>
            <p class="mb-1 small">Kode Booking: <strong>{{ $booking['booking_code'] }}</strong></p>
            <p class="mb-1 small">Pemesan: <strong>{{ $booking['name'] }}</strong> ({{ $booking['phone'] }})</p>
            <p class="mb-1 small">Rute: <strong>{{ $booking['pickup'] }}</strong> &rarr; <strong>{{ $booking['destination'] }}</strong></p>
            <p class="mb-1 small">Jadwal: <strong>{{ $booking['date'] }} {{ $booking['time'] }}</strong> ({{ $booking['passengers'] }} penumpang)</p>
            <p class="mb-0 small">Paket: <strong>{{ $booking['package_label'] }}</strong> &bull; Total: <strong>Rp {{ number_format($booking['total_price'], 0, ',', '.') }}</strong></p>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Mohon periksa kembali isian Anda:</strong>
            <ul class="mb-0 mt-1 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Pilihan Paket Tarif -->
    <div class="row mb-4">
        <div class="col-md-4 mb-2">
            <div class="card h-100 shadow-sm border-primary package-card" style="cursor:pointer;" onclick="selectPackage('one_way')">
                <div class="card-header text-white py-2" style="background-color: #007bff;">
                    <strong>Sekali Jalan (One Way)</strong>
                </div>
                <div class="card-body py-2">
                    <p class="small text-muted mb-1"><i class="fas fa-route mr-1"></i> Jarak maks. 20 km</p>
                    <p class="small text-muted mb-2"><i class="fas fa-users mr-1"></i> Maks. 12 penumpang</p>
                    <h6 class="text-primary font-weight-bold mb-0">Rp 100.000</h6>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card h-100 shadow-sm border-warning package-card" style="cursor:pointer;" onclick="selectPackage('half_day')">
                <div class="card-header text-white py-2" style="background-color: #f39c12;">
                    <strong>Half Day (8 Jam)</strong>
                </div>
                <div class="card-body py-2">
                    <p class="small text-muted mb-1"><i class="fas fa-route mr-1"></i> Jarak maks. 45 km</p>
                    <p class="small text-muted mb-2"><i class="fas fa-clock mr-1"></i> Durasi 8 Jam</p>
                    <h6 class="text-warning font-weight-bold mb-0">Rp 150.000</h6>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card h-100 shadow-sm border-success package-card" style="cursor:pointer;" onclick="selectPackage('full_day')">
                <div class="card-header text-white py-2" style="background-color: #27ae60;">
                    <strong>Full Day (18 Jam)</strong>
                </div>
                <div class="card-body py-2">
                    <p class="small text-muted mb-1"><i class="fas fa-route mr-1"></i> Jarak maks. 80 km</p>
                    <p class="small text-muted mb-2"><i class="fas fa-clock mr-1"></i> Durasi 18 Jam</p>
                    <h6 class="text-success font-weight-bold mb-0">Rp 350.000</h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pemesanan Carter -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h6 class="font-weight-bold mb-3">Form Pemesanan Carter</h6>
            <form action="{{ route('carter.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="phone">No. WhatsApp / HP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="pickup">Titik Jemput <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="pickup" name="pickup" value="{{ old('pickup') }}" placeholder="Contoh: Jl. A.P. Pettarani No. 10" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="destination">Titik Tujuan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="destination" name="destination" value="{{ old('destination') }}" placeholder="Contoh: Pantai Losari" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="date">Tanggal Carter <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="time">Jam Penjemputan <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="time" name="time" value="{{ old('time', '08:00') }}" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="passengers">Jumlah Penumpang <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="passengers" name="passengers" value="{{ old('passengers', 4) }}" min="1" max="12" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="carter_type">Paket Carter <span class="text-danger">*</span></label>
                    <select class="form-control" id="carter_type" name="carter_type" onchange="updateEstimate()">
                        <option value="one_way" {{ old('carter_type') == 'one_way' ? 'selected' : '' }}>Sekali Jalan (One Way) - Rp 100.000</option>
                        <option value="half_day" {{ old('carter_type', 'half_day') == 'half_day' ? 'selected' : '' }}>Setengah Hari (Half Day - 8 Jam) - Rp 150.000</option>
                        <option value="full_day" {{ old('carter_type') == 'full_day' ? 'selected' : '' }}>Pulang Pergi (Full Day - 18 Jam) - Rp 350.000</option>
                    </select>
                </div>

                <div class="p-3 bg-light rounded d-flex justify-content-between align-items-center mb-3">
                    <span class="font-weight-bold">Estimasi Total Biaya:</span>
                    <h5 class="mb-0 text-primary font-weight-bold" id="estimate-price">Rp 150.000</h5>
                </div>

                <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold">
                    <i class="fas fa-car mr-1"></i> Pesan Carter Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    var priceMap = {
        'one_way': 'Rp 100.000',
        'half_day': 'Rp 150.000',
        'full_day': 'Rp 350.000'
    };

    function selectPackage(type) {
        document.getElementById('carter_type').value = type;
        updateEstimate();
    }

    function updateEstimate() {
        var val = document.getElementById('carter_type').value;
        document.getElementById('estimate-price').textContent = priceMap[val] || 'Rp 150.000';
    }

    document.addEventListener('DOMContentLoaded', updateEstimate);
</script>
@endsection
