@extends('layouts.public')

@section('title', 'Profil Sopir Travel — Otogo')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6 space-y-5">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Profil Sopir Travel</h1>
            <p class="text-xs text-slate-500">Daftar sebagai sopir perorangan untuk menerbitkan trip.</p>
        </div>
        @if ($user->isActiveDriver())
            <a href="{{ route('sopir.dashboard') }}" class="px-4 py-2 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                Mode Sopir &rarr;
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="rounded-2xl bg-emerald-50 p-3.5 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-800">{{ session('error') }}</div>
    @endif

    @if ($profile)
        <div class="bg-white rounded-3xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    @if ($profile->photoUrl())
                        <img src="{{ $profile->photoUrl() }}" alt="{{ $profile->display_name }}" class="w-14 h-14 rounded-2xl object-cover">
                    @else
                        <x-user-avatar :user="$user" size="lg" />
                    @endif
                    <div>
                        <h2 class="font-extrabold text-slate-900">{{ $profile->display_name }}</h2>
                        <p class="text-xs text-slate-500">WA: {{ $profile->whatsapp_number }}</p>
                        @if ($profile->averageRating())
                            <p class="text-xs font-bold text-amber-600 mt-0.5">&#9733; {{ $profile->averageRating() }} ({{ $profile->reviewsCount() }} ulasan)</p>
                        @endif
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $profile->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                    {{ $profile->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                    {{ $profile->status === 'rejected' || $profile->status === 'suspended' ? 'bg-rose-100 text-rose-800' : '' }}">
                    {{ $profile->statusLabel() }}
                </span>
            </div>

            <p class="text-[11px] text-slate-400">
                Foto profil resmi sopir hanya dapat diunggah oleh operator/admin saat verifikasi.
            </p>

            @if ($profile->status === 'rejected' && $profile->rejection_reason)
                <div class="p-3 rounded-2xl bg-rose-50 text-xs text-rose-800">
                    <strong>Alasan Penolakan:</strong> {{ $profile->rejection_reason }}
                </div>
            @endif
            @if ($profile->status === 'suspended' && $profile->suspension_reason)
                <div class="p-3 rounded-2xl bg-rose-50 text-xs text-rose-800">
                    <strong>Alasan Penangguhan:</strong> {{ $profile->suspension_reason }}
                </div>
            @endif
        </div>
    @endif

    <div class="bg-white rounded-3xl p-5 shadow-sm">
        <h2 class="text-base font-extrabold text-slate-900 mb-4">
            {{ $profile ? 'Perbarui Data Sopir' : 'Ajukan Pendaftaran Sopir' }}
        </h2>

        <form action="{{ route('account.driver.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label for="display_name" class="block text-xs font-bold text-slate-600 mb-1">Nama Tampilan Sopir</label>
                <input type="text" id="display_name" name="display_name" value="{{ old('display_name', $profile?->display_name ?? $user->name) }}" required
                       class="w-full rounded-2xl border-0 bg-slate-100 text-sm font-semibold focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="whatsapp_number" class="block text-xs font-bold text-slate-600 mb-1">Nomor WhatsApp Aktif</label>
                <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $profile?->whatsapp_number) }}" placeholder="081234567890" required
                       class="w-full rounded-2xl border-0 bg-slate-100 text-sm font-semibold focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="bio" class="block text-xs font-bold text-slate-600 mb-1">Catatan / Pengalaman Singkat (opsional)</label>
                <textarea id="bio" name="bio" rows="2" maxlength="300" placeholder="Contoh: Rute Makassar-Bulukumba rutin, AC dingin, ramah keluarga."
                          class="w-full rounded-2xl border-0 bg-slate-100 text-sm focus:ring-2 focus:ring-emerald-500">{{ old('bio', $profile?->bio) }}</textarea>
            </div>

            <div>
                <label for="verification_document" class="block text-xs font-bold text-slate-600 mb-1">Dokumen Verifikasi (SIM / STNK, privat)</label>
                <input type="file" id="verification_document" name="verification_document" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-2xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700">
            </div>

            <button type="submit" class="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-extrabold shadow-sm active:scale-[0.98] transition">
                {{ $profile ? 'Simpan Perubahan' : 'Kirim Pengajuan Sopir' }}
            </button>
        </form>
    </div>
</div>
@endsection
