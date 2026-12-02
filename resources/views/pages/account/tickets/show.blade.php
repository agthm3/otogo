@extends('layouts.public')

@section('title', "Tiket {$booking->ticket_code} — Otogo")

@section('content')
<div class="max-w-xl mx-auto px-4 py-5">
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('akun.tickets.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white shadow-sm text-xs font-bold text-slate-700">
            &larr; Tiket Saya
        </a>
        <span class="px-3 py-1.5 rounded-full bg-white shadow-sm text-xs font-bold text-slate-600">{{ $booking->booking_code }}</span>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-2xl bg-emerald-50 p-3.5 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-3xl overflow-hidden shadow-sm">
        <div class="bg-emerald-700 text-white p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider">E-Tiket Otogo</p>
                <h1 class="text-2xl font-black tracking-tight mt-0.5">{{ $booking->ticket_code }}</h1>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-white text-emerald-800">
                {{ $booking->statusLabel() }}
            </span>
        </div>

        <div class="p-5 space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-dashed border-slate-200">
                <div>
                    <p class="text-xs text-slate-400 font-medium">Rute</p>
                    <p class="text-lg font-extrabold text-slate-900">
                        {{ $booking->departure?->originRegion?->name }} &rarr; {{ $booking->departure?->destinationRegion?->name }}
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $booking->departure?->departure_date?->translatedFormat('l, d M Y') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-400">{{ $booking->seats_count }} kursi</p>
                    <p class="text-xl font-black text-emerald-700">{{ $booking->formattedTotal() }}</p>
                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $booking->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $booking->paymentStatusLabel() }}
                    </span>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div class="p-3 rounded-2xl bg-slate-50">
                    <dt class="text-[11px] font-bold text-slate-400">Penumpang</dt>
                    <dd class="font-bold text-slate-900 mt-0.5">{{ $booking->passenger?->name }}</dd>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 flex items-center gap-3">
                    @php
                        $ticketThumb = $booking->departure?->vehiclePhotoUrl() ?? $booking->departure?->driverProfile?->photoUrl();
                    @endphp
                    @if ($ticketThumb)
                        <img src="{{ $ticketThumb }}" alt="Mobil" class="w-12 h-10 rounded-xl object-cover shrink-0">
                    @else
                        <x-user-avatar :user="$booking->departure?->driverProfile?->user" size="sm" />
                    @endif
                    <div class="min-w-0">
                        <dt class="text-[11px] font-bold text-slate-400">Sopir &amp; Mobil</dt>
                        <dd class="font-bold text-slate-900 mt-0.5 truncate">{{ $booking->departure?->driver_display_name }}</dd>
                        <dd class="text-xs text-slate-500 truncate">{{ $booking->departure?->vehicle_snapshot }}</dd>
                    </div>
                </div>
                <div class="sm:col-span-2 p-3 rounded-2xl bg-slate-50">
                    <dt class="text-[11px] font-bold text-slate-400">Titik Naik</dt>
                    <dd class="font-bold text-slate-900 mt-0.5">{{ $booking->departure?->boarding_name }}</dd>
                </div>
            </dl>

            <div class="space-y-2.5 pt-2">
                @if ($booking->departure)
                    <form action="{{ route('travel.chat.start', $booking->departure) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-extrabold shadow-sm active:scale-[0.98] transition">
                            Chat Sopir di Otogo
                        </button>
                    </form>
                    <a href="{{ route('travel.show', $booking->departure) }}" class="block w-full py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-center text-sm font-bold transition">
                        Lihat Detail &amp; Peta Trip
                    </a>
                @endif

                @if ($booking->status === 'confirmed' && $booking->departure && ! $booking->departure->isTerminal() && ! $booking->departure->isExpired())
                    <form action="{{ route('akun.tickets.cancel', $booking) }}" method="POST" onsubmit="return confirm('Batalkan pesanan dan kembalikan kursi?')">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-sm font-bold transition">
                            Batalkan Pesanan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if ($booking->status !== 'cancelled')
        <div class="bg-white rounded-3xl p-5 shadow-sm mt-4" x-data="{ rating: {{ old('rating', $booking->review?->rating ?? 5) }} }">
            <h2 class="text-base font-extrabold text-slate-900 mb-1">
                {{ $booking->review ? 'Ulasan Anda untuk Sopir' : 'Beri Bintang & Ulasan Sopir' }}
            </h2>
            <p class="text-xs text-slate-500 mb-3">Bantu penumpang lain dengan menilai pelayanan {{ $booking->departure?->driver_display_name }}.</p>

            <form action="{{ route('akun.tickets.review', $booking) }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="rating" :value="rating">
                <div class="flex items-center gap-2">
                    @for ($star = 1; $star <= 5; $star++)
                        <button type="button" @click="rating = {{ $star }}"
                                class="w-10 h-10 rounded-2xl text-lg font-bold transition active:scale-95"
                                :class="rating >= {{ $star }} ? 'bg-amber-400 text-white shadow-xs' : 'bg-slate-100 text-slate-400'">
                            &#9733;
                        </button>
                    @endfor
                    <span class="text-xs font-bold text-slate-600 ml-1" x-text="rating + ' / 5 bintang'"></span>
                </div>

                <textarea name="comment" rows="2" maxlength="500" placeholder="Tulis ulasan singkat Anda (opsional)..."
                          class="w-full rounded-2xl border-0 bg-slate-100 text-sm focus:ring-2 focus:ring-emerald-500">{{ old('comment', $booking->review?->comment) }}</textarea>

                <button type="submit" class="w-full py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold transition">
                    {{ $booking->review ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
