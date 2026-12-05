@extends('layouts.admin-tailwind')

@section('title', 'Laporan Penumpang — Otogo')
@section('header', 'Laporan Keberangkatan')

@section('content')
<div class="mb-5 flex flex-wrap gap-2">
    @foreach (['open' => 'Terbuka', 'reviewed' => 'Ditinjau', 'closed' => 'Ditutup', 'all' => 'Semua'] as $key => $label)
        <a href="{{ route('admin.reports', ['status' => $key]) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ $status === $key ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="space-y-3">
    @forelse ($reports as $report)
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-2">
                <div>
                    <h3 class="font-bold text-slate-900">{{ $report->categoryLabel() }}</h3>
                    <p class="text-xs text-slate-500">
                        Keberangkatan: {{ $report->departure?->originRegion?->name }} &rarr; {{ $report->departure?->destinationRegion?->name }}
                        ({{ $report->departure?->public_id }})
                    </p>
                    @if ($report->description)
                        <p class="text-sm text-slate-700 mt-1">{{ $report->description }}</p>
                    @endif
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800">{{ $report->statusLabel() }}</span>
            </div>

            <form action="{{ route('admin.reports.update', $report) }}" method="POST" class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                @csrf
                <input type="text" name="resolution_notes" value="{{ $report->resolution_notes }}" placeholder="Catatan penanganan" class="flex-1 rounded-lg border-slate-300 text-xs py-1.5">
                <button type="submit" name="status" value="reviewed" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white text-xs font-semibold">Tandai Ditinjau</button>
                <button type="submit" name="status" value="closed" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Tutup Laporan</button>
            </form>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
            Tidak ada laporan pada status ini.
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $reports->links() }}
</div>
@endsection
