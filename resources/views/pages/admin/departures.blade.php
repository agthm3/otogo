@extends('layouts.admin-tailwind')

@section('title', 'Moderasi Keberangkatan — Otogo')
@section('header', 'Keberangkatan Travel')

@section('content')
<div class="mb-5 flex flex-wrap gap-2">
    @foreach (['all' => 'Semua', 'ngetem' => 'Sedang Ngetem', 'scheduled' => 'Dijadwalkan', 'departed' => 'Sudah Berangkat', 'hidden' => 'Disembunyikan'] as $key => $label)
        <a href="{{ route('admin.departures', ['status' => $key]) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ $status === $key ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="space-y-3">
    @forelse ($departures as $trip)
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-2">
                <div>
                    <p class="text-xs text-slate-500">ID: {{ $trip->public_id }} &bull; {{ $trip->departure_date->translatedFormat('d M Y') }}</p>
                    <h3 class="font-bold text-slate-900">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</h3>
                    <p class="text-xs text-slate-600">{{ $trip->driver_display_name }} &bull; {{ $trip->vehicle_snapshot }} &bull; {{ $trip->formattedPrice() }}</p>
                    @if ($trip->is_hidden && $trip->moderation_reason)
                        <p class="text-xs text-rose-700 mt-1">Alasan disembunyikan: {{ $trip->moderation_reason }}</p>
                    @endif
                </div>
                <x-travel.status-badge :departure="$trip" />
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('travel.show', $trip) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">Lihat Publik</a>
                @if (! $trip->is_hidden)
                    <form action="{{ route('admin.departures.hide', $trip) }}" method="POST" class="flex items-center gap-1.5">
                        @csrf
                        <input type="text" name="reason" placeholder="Alasan menyembunyikan" required class="rounded-lg border-slate-300 text-xs py-1">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold">Sembunyikan</button>
                    </form>
                @else
                    <form action="{{ route('admin.departures.restore', $trip) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Pulihkan</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
            Tidak ada keberangkatan pada filter ini.
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $departures->links() }}
</div>
@endsection
