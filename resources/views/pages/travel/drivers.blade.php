@extends('layouts.public')

@section('title', 'Daftar Sopir Travel — Otogo')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Sopir Travel Terverifikasi</h1>
            <p class="text-xs text-slate-500">Ketuk kartu sopir untuk melihat profil lengkap &amp; riwayat perjalanan.</p>
        </div>
        <a href="{{ route('travel.home') }}" class="px-3.5 py-2 rounded-2xl bg-white shadow-sm text-xs font-bold text-slate-700">
            &larr; Beranda
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($drivers as $driver)
            @php
                $rating = $driver->averageRating();
                $vehicle = $driver->approvedVehicles->first();
            @endphp
            <a href="{{ route('travel.drivers.show', $driver) }}" class="bg-white rounded-3xl p-4 shadow-sm hover:shadow-md transition flex flex-col justify-between gap-3 active:scale-[0.99]">
                <div class="flex items-center gap-3.5">
                    @if ($driver->photoUrl())
                        <img src="{{ $driver->photoUrl() }}" alt="{{ $driver->display_name }}" class="w-14 h-14 rounded-2xl object-cover shrink-0">
                    @else
                        <x-user-avatar :user="$driver->user" size="lg" class="w-14 h-14" />
                    @endif
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <h2 class="font-extrabold text-slate-900 truncate">{{ $driver->display_name }}</h2>
                            @if ($rating)
                                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold shrink-0">
                                    &#9733; {{ $rating }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs font-semibold text-emerald-700 truncate">
                            {{ $vehicle ? $vehicle->displayLabel() : 'Mobil Travel' }}
                        </p>
                        @if ($driver->bio)
                            <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ $driver->bio }}</p>
                        @endif
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400 font-medium">{{ $driver->reviews->count() }} ulasan</span>
                    <span class="px-3.5 py-1.5 rounded-xl bg-emerald-600 text-white font-bold">
                        Lihat Profil &rarr;
                    </span>
                </div>
            </a>
        @empty
            <div class="sm:col-span-2 lg:col-span-3 bg-white rounded-3xl p-8 text-center text-sm text-slate-500">
                Belum ada sopir terverifikasi.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $drivers->links() }}
    </div>
</div>
@endsection
