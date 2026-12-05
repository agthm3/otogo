@extends('layouts.admin-tailwind')

@section('title', 'Ringkasan Admin — Otogo')
@section('header', 'Ringkasan Operasional')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Keberangkatan Aktif</p>
        <p class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $activeDeparturesCount }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Antrean Profil Sopir</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $pendingProfilesCount }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Antrean Kendaraan</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $pendingVehiclesCount }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Laporan Terbuka</p>
        <p class="text-3xl font-extrabold text-rose-600 mt-1">{{ $openReportsCount }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Keberangkatan Terbaru</h2>
            <a href="{{ route('admin.departures') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat semua</a>
        </div>
        <div class="space-y-3">
            @forelse ($recentDepartures as $trip)
                <div class="flex items-center justify-between border-b border-slate-100 pb-2.5 last:border-0 last:pb-0">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</p>
                        <p class="text-xs text-slate-500">{{ $trip->driver_display_name }} &bull; {{ $trip->available_seats }}/{{ $trip->total_seats }} kursi</p>
                    </div>
                    <x-travel.status-badge :departure="$trip" />
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada keberangkatan.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Laporan Terbuka</h2>
            <a href="{{ route('admin.reports') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Kelola laporan</a>
        </div>
        <div class="space-y-3">
            @forelse ($recentReports as $report)
                <div class="border-b border-slate-100 pb-2.5 last:border-0 last:pb-0">
                    <p class="text-sm font-semibold text-slate-900">{{ $report->categoryLabel() }}</p>
                    <p class="text-xs text-slate-500">
                        Trip: {{ $report->departure?->originRegion?->name }} &rarr; {{ $report->departure?->destinationRegion?->name }}
                    </p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Tidak ada laporan terbuka.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
