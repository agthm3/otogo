@extends('layouts.public')

@section('title', 'Fitur Tidak Disupport — Otogo')

@section('content')
<div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" x-data="{ open: true }" x-show="open">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl text-center space-y-4">
        <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>

        <div>
            <h1 class="text-lg font-extrabold text-slate-900">Fitur Sudah Tidak Disupport</h1>
            <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                Fitur Otogo versi lama sudah tidak disupport pada versi ini. Silakan kembali ke fitur <strong>Travel &amp; Rental Antarkota</strong> kami.
            </p>
        </div>

        <div class="pt-2 space-y-2">
            <a href="{{ route('travel.home') }}" class="block w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-extrabold shadow-sm active:scale-[0.98] transition">
                Kembali ke Fitur Rental / Travel
            </a>
            <a href="{{ route('travel.search') }}" class="block w-full py-2.5 rounded-2xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition">
                Cari Mobil Sedang Ngetem
            </a>
        </div>
    </div>
</div>
@endsection
