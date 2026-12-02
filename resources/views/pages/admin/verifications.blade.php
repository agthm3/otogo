@extends('layouts.admin-tailwind')

@section('title', 'Verifikasi Sopir & Kendaraan — Otogo')
@section('header', 'Verifikasi Sopir & Kendaraan')

@section('content')
<div class="mb-5 flex flex-wrap gap-2">
    @foreach (['all' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'suspended' => 'Ditangguhkan'] as $key => $label)
        <a href="{{ route('admin.verifications', ['status' => $key]) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ $status === $key ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="space-y-6">
    <section class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Profil Sopir</h2>
        <div class="space-y-4">
            @forelse ($profiles as $profile)
                <div class="border border-slate-200 rounded-xl p-4">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-3">
                            @if ($profile->photoUrl())
                                <img src="{{ $profile->photoUrl() }}" alt="{{ $profile->display_name }}" class="w-12 h-12 rounded-2xl object-cover">
                            @else
                                <x-user-avatar :user="$profile->user" size="md" />
                            @endif
                            <div>
                                <h3 class="font-bold text-slate-900">{{ $profile->display_name }}</h3>
                                <p class="text-xs text-slate-500">Akun: {{ $profile->user?->email }} &bull; WA: {{ $profile->whatsapp_number }}</p>
                                @if ($profile->bio)
                                    <p class="text-xs text-slate-600 mt-0.5">{{ $profile->bio }}</p>
                                @endif
                                @if ($profile->verification_document_path)
                                    <a href="{{ route('account.driver.document', $profile) }}" class="text-xs font-semibold text-emerald-700 underline mt-1 inline-block">Unduh Dokumen Verifikasi</a>
                                @endif
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                            {{ $profile->statusLabel() }}
                        </span>
                    </div>

                    <form action="{{ route('admin.profiles.photo', $profile) }}" method="POST" enctype="multipart/form-data" class="mb-3 flex flex-wrap items-center gap-2 bg-slate-50 p-2.5 rounded-xl">
                        @csrf
                        <span class="text-xs font-semibold text-slate-600">Foto Profil Sopir (Khusus Operator):</span>
                        <input type="file" name="photo" accept="image/*" required class="text-xs text-slate-600">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-semibold">Unggah Foto</button>
                    </form>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($profile->status !== 'approved')
                            <form action="{{ route('admin.profiles.approve', $profile) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Setujui &amp; Beri Role Sopir</button>
                            </form>
                        @endif

                        <form action="{{ route('admin.profiles.reject', $profile) }}" method="POST" class="flex items-center gap-1.5">
                            @csrf
                            <input type="text" name="reason" placeholder="Alasan penolakan" required class="rounded-lg border-slate-300 text-xs py-1">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white text-xs font-semibold">Tolak</button>
                        </form>

                        @if ($profile->status !== 'suspended')
                            <form action="{{ route('admin.profiles.suspend', $profile) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                <input type="text" name="reason" placeholder="Alasan penangguhan" required class="rounded-lg border-slate-300 text-xs py-1">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold">Tangguhkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Tidak ada profil sopir pada filter ini.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Kendaraan Sopir</h2>
        <div class="space-y-4">
            @forelse ($vehicles as $vehicle)
                <div class="border border-slate-200 rounded-xl p-4">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $vehicle->brand_model }} ({{ $vehicle->plate_number }})</h3>
                            <p class="text-xs text-slate-500">Sopir: {{ $vehicle->driverProfile?->display_name }} &bull; Kapasitas: {{ $vehicle->passenger_capacity }} kursi {{ $vehicle->color ? '• ' . $vehicle->color : '' }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                            {{ $vehicle->statusLabel() }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($vehicle->status !== 'approved')
                            <form action="{{ route('admin.vehicles.approve', $vehicle) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Setujui Kendaraan</button>
                            </form>
                        @endif

                        <form action="{{ route('admin.vehicles.reject', $vehicle) }}" method="POST" class="flex items-center gap-1.5">
                            @csrf
                            <input type="text" name="reason" placeholder="Alasan penolakan" required class="rounded-lg border-slate-300 text-xs py-1">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white text-xs font-semibold">Tolak</button>
                        </form>

                        @if ($vehicle->status !== 'suspended')
                            <form action="{{ route('admin.vehicles.suspend', $vehicle) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                <input type="text" name="reason" placeholder="Alasan penangguhan" required class="rounded-lg border-slate-300 text-xs py-1">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold">Tangguhkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Tidak ada kendaraan pada filter ini.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
