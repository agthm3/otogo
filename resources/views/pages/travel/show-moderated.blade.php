@extends('layouts.public')

@section('title', 'Keberangkatan Tidak Tersedia — Otogo')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center shadow-sm">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 mb-3">
            Tidak Tersedia
        </span>
        <h1 class="text-xl font-bold text-slate-900 mb-2">Keberangkatan ini sedang tidak tersedia</h1>
        <p class="text-sm text-slate-600 mb-6">
            Informasi keberangkatan ini sedang disembunyikan atau dalam peninjauan oleh tim Otogo.
        </p>
        <a href="{{ route('travel.search') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
            Cari Keberangkatan Lain
        </a>
    </div>
</div>
@endsection
