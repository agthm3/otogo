@extends('layouts.admin-tailwind')

@section('title', 'Wilayah & Titik Naik — Otogo')
@section('header', 'Katalog Wilayah & Titik Naik Resmi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <section class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-slate-900">Wilayah Asal / Tujuan</h2>
        <form action="{{ route('admin.regions.store') }}" method="POST" class="flex flex-wrap gap-2">
            @csrf
            <input type="text" name="name" placeholder="Nama kota/kabupaten" required class="flex-1 rounded-xl border-slate-300 text-sm">
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold">Tambah</button>
        </form>

        <div class="divide-y divide-slate-100">
            @foreach ($regions as $region)
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <span class="font-semibold text-sm text-slate-900">{{ $region->name }}</span>
                        <span class="ml-2 text-xs px-2 py-0.5 rounded-full {{ $region->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $region->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <form action="{{ route('admin.regions.toggle', $region) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-slate-600 hover:text-emerald-700">
                            {{ $region->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-slate-900">Titik Naik Resmi</h2>
        <form action="{{ route('admin.boarding-points.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            @csrf
            <select name="region_id" required class="rounded-xl border-slate-300 text-sm">
                @foreach ($regions->where('is_active', true) as $region)
                    <option value="{{ $region->id }}">{{ $region->name }}</option>
                @endforeach
            </select>
            <input type="text" name="name" placeholder="Nama titik naik" required class="rounded-xl border-slate-300 text-sm">
            <input type="text" name="landmark" placeholder="Patokan" class="rounded-xl border-slate-300 text-sm sm:col-span-2">
            <input type="text" name="latitude" placeholder="Latitude (-5.1476)" required class="rounded-xl border-slate-300 text-sm">
            <input type="text" name="longitude" placeholder="Longitude (119.4327)" required class="rounded-xl border-slate-300 text-sm">
            <button type="submit" class="sm:col-span-2 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold">Tambah Titik Naik</button>
        </form>

        <div class="divide-y divide-slate-100">
            @foreach ($boardingPoints as $bp)
                <div class="py-2.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">{{ $bp->name }}</p>
                        <p class="text-xs text-slate-500">{{ $bp->region?->name }} &bull; {{ $bp->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                    </div>
                    <form action="{{ route('admin.boarding-points.toggle', $bp) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-slate-600 hover:text-emerald-700">
                            {{ $bp->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
