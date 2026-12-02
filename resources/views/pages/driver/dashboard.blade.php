@extends('layouts.driver')

@section('title', 'Dashboard Sopir — Otogo')

@section('content')
<div class="space-y-6">
    @if (! $profile || ! $profile->isApproved())
        <div class="bg-amber-50 rounded-3xl p-5 shadow-sm">
            <h2 class="text-base font-extrabold text-amber-900 mb-1">
                {{ $profile ? 'Status Profil: ' . $profile->statusLabel() : 'Belum ada profil sopir' }}
            </h2>
            <p class="text-sm text-amber-800 mb-4">
                Profil sopir dan minimal 1 kendaraan harus disetujui admin sebelum menerbitkan keberangkatan.
            </p>
            <a href="{{ route('account.driver') }}" class="inline-flex px-5 py-2.5 rounded-2xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700">
                Kelola Pengajuan Sopir
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('sopir.departures.create', ['mode' => 'ngetem']) }}"
               class="flex flex-col items-center justify-center p-4 rounded-3xl bg-emerald-600 hover:bg-emerald-700 text-white text-center shadow-sm active:scale-[0.98] transition">
                <span class="text-base font-black">Mulai Ngetem</span>
                <span class="text-xs text-emerald-100 mt-0.5">Berangkat hari ini</span>
            </a>
            <a href="{{ route('sopir.departures.create', ['mode' => 'scheduled']) }}"
               class="flex flex-col items-center justify-center p-4 rounded-3xl bg-emerald-100 hover:bg-emerald-200 text-emerald-900 text-center shadow-sm active:scale-[0.98] transition">
                <span class="text-base font-black">Buat Jadwal</span>
                <span class="text-xs text-emerald-700 mt-0.5">Trip hari ini / nanti</span>
            </a>
        </div>
    @endif

    <!-- Aktif Hari Ini -->
    <section>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Trip Aktif Hari Ini</h2>
            <a href="{{ route('sopir.vehicles.index') }}" class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Mobil Saya</a>
        </div>

        @forelse ($activeToday as $trip)
            <div class="bg-white rounded-3xl p-4 shadow-sm mb-3">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <div>
                        <h3 class="font-extrabold text-slate-900">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</h3>
                        <p class="text-xs text-slate-500">
                            {{ $trip->vehicle_snapshot }} &bull; {{ $trip->formattedPrice() }}/kursi &bull;
                            Batas {{ $trip->accepting_until->format('H:i') }} WITA
                        </p>
                    </div>
                    <x-travel.status-badge :departure="$trip" />
                </div>

                <p class="text-xs text-slate-600 mb-3">
                    <strong>Titik naik:</strong> {{ $trip->boarding_name }}
                </p>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500 font-semibold">Kursi:</span>
                        <form action="{{ route('sopir.departures.seats', $trip) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="delta" value="-1">
                            <button type="submit" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 font-black text-slate-800 active:scale-95 transition">&minus;1</button>
                        </form>
                        <span class="px-2 font-black text-base text-slate-900">{{ $trip->available_seats }}/{{ $trip->total_seats }}</span>
                        <form action="{{ route('sopir.departures.seats', $trip) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="delta" value="1">
                            <button type="submit" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 font-black text-slate-800 active:scale-95 transition">+1</button>
                        </form>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($trip->status === 'scheduled')
                            <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="ngetem">
                                <button type="submit" class="px-3.5 py-2 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold active:scale-95 transition">
                                    Mulai Ngetem
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="departed">
                            <button type="submit" class="px-3.5 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold active:scale-95 transition">
                                Berangkat
                            </button>
                        </form>

                        <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan keberangkatan ini?')">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="px-3.5 py-2 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold active:scale-95 transition">
                                Batal
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-6 text-center text-sm text-slate-500 shadow-sm">
                Belum ada keberangkatan aktif hari ini.
            </div>
        @endforelse
    </section>

    <!-- Pesanan & Tiket Masuk -->
    @if (isset($recentBookings) && $recentBookings->isNotEmpty())
        <section>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-extrabold text-slate-900">Pesanan Masuk</h2>
                <a href="{{ route('chat.index') }}" class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Buka Chat</a>
            </div>
            <div class="space-y-2.5">
                @foreach ($recentBookings as $booking)
                    <div class="bg-white rounded-3xl p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">{{ $booking->ticket_code }}</span>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $booking->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $booking->paymentStatusLabel() }}
                                </span>
                            </div>
                            <p class="font-bold text-sm text-slate-900">{{ $booking->passenger?->name }} ({{ $booking->seats_count }} kursi &bull; {{ $booking->formattedTotal() }})</p>
                            <p class="text-xs text-slate-500">{{ $booking->departure?->originRegion?->name }} &rarr; {{ $booking->departure?->destinationRegion?->name }}</p>
                        </div>
                        @if ($booking->status === 'confirmed' && $booking->payment_status !== 'paid')
                            <form action="{{ route('sopir.bookings.paid', $booking) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3.5 py-2 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold active:scale-95 transition">
                                    Tandai Lunas
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Riwayat -->
    <section>
        <h2 class="text-lg font-extrabold text-slate-900 mb-3">Riwayat Trip</h2>
        @forelse ($history as $trip)
            <div class="bg-white rounded-3xl p-4 shadow-sm mb-2.5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs text-slate-400">{{ $trip->departure_date->translatedFormat('d M Y') }}</p>
                    <h3 class="font-bold text-slate-900">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $trip->vehicle_snapshot }} &bull; {{ $trip->formattedPrice() }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-travel.status-badge :departure="$trip" />
                    @if ($trip->status === 'departed')
                        <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="px-3.5 py-2 rounded-2xl bg-emerald-600 text-white text-xs font-bold">Selesai</button>
                        </form>
                    @endif
                    <a href="{{ route('sopir.departures.create', ['copy' => $trip->public_id]) }}" class="px-3.5 py-2 rounded-2xl bg-emerald-100 hover:bg-emerald-200 text-emerald-900 text-xs font-bold">
                        Salin Trip
                    </a>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada riwayat keberangkatan.</p>
        @endforelse
    </section>
</div>
@endsection
