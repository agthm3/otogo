@extends('layouts.driver')

@section('title', 'Kendaraan Sopir — Otogo')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-extrabold text-slate-900">Kendaraan Saya</h1>
        <a href="{{ route('sopir.dashboard') }}" class="text-sm font-semibold text-emerald-700">&larr; Dashboard</a>
    </div>

    @if (! $profile)
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-sm text-amber-800">
            Ajukan profil sopir terlebih dahulu di <a href="{{ route('account.driver') }}" class="font-bold underline">halaman akun sopir</a>.
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 mb-3">Daftarkan Kendaraan Baru</h2>
            <form action="{{ route('sopir.vehicles.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label for="brand_model" class="block text-xs font-semibold text-slate-600 mb-1">Merek &amp; Model</label>
                    <input type="text" id="brand_model" name="brand_model" value="{{ old('brand_model') }}" placeholder="Contoh: Toyota Avanza" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="plate_number" class="block text-xs font-semibold text-slate-600 mb-1">Nomor Pelat</label>
                    <input type="text" id="plate_number" name="plate_number" value="{{ old('plate_number') }}" placeholder="Contoh: DD 1234 AB" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="passenger_capacity" class="block text-xs font-semibold text-slate-600 mb-1">Kapasitas Penumpang (di luar sopir)</label>
                    <input type="number" id="passenger_capacity" name="passenger_capacity" value="{{ old('passenger_capacity', 6) }}" min="1" max="20" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="color" class="block text-xs font-semibold text-slate-600 mb-1">Warna (opsional)</label>
                    <input type="text" id="color" name="color" value="{{ old('color') }}" placeholder="Contoh: Putih" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div class="sm:col-span-2">
                    <label for="photo" class="block text-xs font-semibold text-slate-600 mb-1">Foto Kendaraan (opsional)</label>
                    <input type="file" id="photo" name="photo" accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                        Simpan Kendaraan
                    </button>
                </div>
            </form>
        </div>

        <div class="space-y-3">
            @forelse ($vehicles as $vehicle)
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if ($vehicle->photoUrl())
                                <img src="{{ $vehicle->photoUrl() }}" alt="{{ $vehicle->brand_model }}" class="w-16 h-12 object-cover rounded-xl border border-slate-200">
                            @endif
                            <div>
                                <h3 class="font-bold text-slate-900">{{ $vehicle->brand_model }} {{ $vehicle->color ? "({$vehicle->color})" : '' }}</h3>
                                <p class="text-xs text-slate-500">Pelat: <strong>{{ $vehicle->plate_number }}</strong> &bull; Kapasitas: {{ $vehicle->passenger_capacity }} kursi</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold
                            {{ $vehicle->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                            {{ $vehicle->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                            {{ $vehicle->status === 'rejected' || $vehicle->status === 'suspended' ? 'bg-rose-100 text-rose-800' : '' }}">
                            {{ $vehicle->statusLabel() }}
                        </span>
                    </div>

                    @if ($vehicle->rejection_reason)
                        <p class="mt-2 text-xs text-rose-700 bg-rose-50 p-2 rounded-lg">Alasan penolakan: {{ $vehicle->rejection_reason }}</p>
                    @endif

                    <form action="{{ route('sopir.vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data" class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="brand_model" value="{{ $vehicle->brand_model }}">
                        <input type="hidden" name="plate_number" value="{{ $vehicle->plate_number }}">
                        <input type="hidden" name="passenger_capacity" value="{{ $vehicle->passenger_capacity }}">
                        <input type="hidden" name="color" value="{{ $vehicle->color }}">
                        <input type="file" name="photo" accept="image/*" required class="text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700">
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                            {{ $vehicle->photoUrl() ? 'Ganti Foto Mobil' : 'Tambah Foto Mobil' }}
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-slate-500 text-center py-6">Belum ada kendaraan terdaftar.</p>
            @endforelse
        </div>
    @endif
</div>
@endsection
