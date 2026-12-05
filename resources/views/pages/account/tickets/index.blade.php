@extends('layouts.public')

@section('title', 'Tiket Travel Saya — Otogo')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Tiket Travel Saya</h1>
            <p class="text-sm text-slate-500">Daftar pesanan kursi dan e-tiket Travel Antarkota Anda.</p>
        </div>
        <a href="{{ route('travel.search') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
            Cari Travel
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3.5 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @forelse ($bookings as $booking)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">{{ $booking->ticket_code }}</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">{{ $booking->statusLabel() }}</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $booking->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                            {{ $booking->paymentStatusLabel() }}
                        </span>
                    </div>
                    <h2 class="text-lg font-bold text-slate-900">
                        {{ $booking->departure?->originRegion?->name }} &rarr; {{ $booking->departure?->destinationRegion?->name }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $booking->departure?->departure_date?->translatedFormat('D, d M Y') }} &bull;
                        {{ $booking->seats_count }} kursi &bull; <strong>{{ $booking->formattedTotal() }}</strong>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('akun.tickets.show', $booking) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                        Lihat Tiket
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                <p class="text-sm text-slate-500 mb-4">Anda belum memiliki tiket travel.</p>
                <a href="{{ route('travel.search') }}" class="inline-flex px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold">
                    Cari Keberangkatan
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
