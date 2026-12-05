@extends('layouts.public')

@section('title', 'Profil Saya — Otogo')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6 space-y-5">
    <div class="bg-white rounded-3xl p-5 shadow-sm flex items-center gap-4">
        <x-user-avatar :user="$user" size="lg" />
        <div class="min-w-0">
            <h1 class="text-lg font-extrabold text-slate-900 truncate">{{ $user->name }}</h1>
            <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
            <p class="text-[11px] text-emerald-700 font-semibold mt-1">
                Avatar ikon wajah menjaga privasi akun Anda
            </p>
        </div>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="rounded-2xl bg-emerald-50 p-3.5 text-sm font-medium text-emerald-800">
            Profil berhasil diperbarui.
        </div>
    @endif

    <!-- Form Profil Ringkas -->
    <div class="bg-white rounded-3xl p-5 shadow-sm">
        <h2 class="text-base font-extrabold text-slate-900 mb-4">Informasi Akun</h2>
        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('patch')

            <div>
                <label class="block text-xs font-bold text-slate-500 mb-2">Pilih Ikon Wajah (Privasi Terjaga)</label>
                <div class="flex flex-wrap gap-2.5">
                    @foreach (['emerald', 'sky', 'amber', 'indigo', 'rose', 'teal'] as $style)
                        <label class="cursor-pointer flex flex-col items-center gap-1">
                            <input type="radio" name="avatar_style" value="{{ $style }}" class="sr-only peer"
                                   {{ old('avatar_style', $user->avatar_style ?? 'emerald') === $style ? 'checked' : '' }}>
                            <div class="p-1 rounded-2xl ring-2 ring-transparent peer-checked:ring-emerald-600 transition">
                                <x-user-avatar :style="$style" size="md" />
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="name" class="block text-xs font-bold text-slate-600 mb-1">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-2xl border-0 bg-slate-100 text-sm font-semibold focus:ring-2 focus:ring-emerald-500">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-600 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-2xl border-0 bg-slate-100 text-sm font-semibold focus:ring-2 focus:ring-emerald-500">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="address" class="block text-xs font-bold text-slate-600 mb-1">Kota / Alamat Singkat</label>
                <input id="address" name="address" type="text" value="{{ old('address', $user->address) }}"
                       class="w-full rounded-2xl border-0 bg-slate-100 text-sm font-semibold focus:ring-2 focus:ring-emerald-500">
                @error('address') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-extrabold shadow-sm active:scale-[0.98] transition">
                Simpan Profil
            </button>
        </form>
    </div>

    <!-- Akses Cepat -->
    <div class="grid grid-cols-2 gap-3">
        <a href="{{ route('akun.tickets.index') }}" class="p-4 rounded-3xl bg-white shadow-sm text-center hover:bg-emerald-50 transition">
            <span class="block text-sm font-extrabold text-slate-900">Tiket Saya</span>
            <span class="text-xs text-slate-500">Riwayat &amp; Ulasan</span>
        </a>
        <a href="{{ route('account.driver') }}" class="p-4 rounded-3xl bg-white shadow-sm text-center hover:bg-emerald-50 transition">
            <span class="block text-sm font-extrabold text-emerald-700">Profil Sopir</span>
            <span class="text-xs text-slate-500">Daftar / Kelola</span>
        </a>
    </div>
</div>
@endsection
