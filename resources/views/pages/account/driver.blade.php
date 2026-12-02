@extends('layouts.public')

@section('title', 'Pendaftaran & Profil Sopir — Otogo')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-6 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Profil Sopir Travel</h1>
            <p class="text-sm text-slate-500">Daftar sebagai sopir perorangan agar bisa menerbitkan jadwal &amp; lokasi ngetem.</p>
        </div>
        @if ($user->isActiveDriver())
            <a href="{{ route('sopir.dashboard') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                Dashboard Sopir &rarr;
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    @if ($profile)
        <div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6 shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-2">
                <span class="text-sm font-semibold text-slate-600">Status Verifikasi Profil</span>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $profile->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                    {{ $profile->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                    {{ $profile->status === 'rejected' || $profile->status === 'suspended' ? 'bg-rose-100 text-rose-800' : '' }}">
                    {{ $profile->statusLabel() }}
                </span>
            </div>

            @if ($profile->status === 'rejected' && $profile->rejection_reason)
                <div class="mt-2 p-3 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
                    <strong>Alasan Penolakan:</strong> {{ $profile->rejection_reason }}
                </div>
            @endif

            @if ($profile->status === 'suspended' && $profile->suspension_reason)
                <div class="mt-2 p-3 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
                    <strong>Alasan Penangguhan:</strong> {{ $profile->suspension_reason }}
                </div>
            @endif

            @if ($profile->verification_document_path)
                <p class="mt-3 text-xs text-slate-500">
                    Dokumen terunggah:
                    <a href="{{ route('account.driver.document', $profile) }}" class="text-emerald-700 font-semibold underline">Unduh Dokumen</a>
                </p>
            @endif
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 mb-4">
            {{ $profile ? 'Perbarui Data Profil Sopir' : 'Ajukan Pendaftaran Sopir' }}
        </h2>

        <form action="{{ route('account.driver.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label for="display_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Tampilan Sopir</label>
                <input type="text" id="display_name" name="display_name" value="{{ old('display_name', $profile?->display_name ?? $user->name) }}" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                @error('display_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="whatsapp_number" class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif</label>
                <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $profile?->whatsapp_number) }}" placeholder="Contoh: 081234567890" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <p class="text-xs text-slate-500 mt-1">Nomor ini akan dibuka penumpang saat menekan tombol Hubungi via WhatsApp.</p>
                @error('whatsapp_number') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="verification_document" class="block text-sm font-semibold text-slate-700 mb-1">Dokumen Verifikasi (SIM / STNK, opsional)</label>
                <input type="file" id="verification_document" name="verification_document" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                <p class="text-xs text-slate-500 mt-1">Disimpan privat dan hanya dapat diakses oleh Anda serta admin verifikasi.</p>
                @error('verification_document') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                    {{ $profile ? 'Simpan & Ajukan Ulang' : 'Kirim Pengajuan Sopir' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
