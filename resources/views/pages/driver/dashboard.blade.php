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
        <!-- Quick Actions -->
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('sopir.departures.create', ['mode' => 'ngetem']) }}"
               class="flex items-center justify-center gap-3 p-4 rounded-3xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm active:scale-[0.98] transition">
                <div class="w-10 h-10 rounded-2xl bg-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div class="text-left">
                    <span class="block text-sm sm:text-base font-black leading-tight">Mulai Ngetem</span>
                    <span class="block text-[11px] text-emerald-100">Hari ini</span>
                </div>
            </a>

            <a href="{{ route('sopir.departures.create', ['mode' => 'scheduled']) }}"
               class="flex items-center justify-center gap-3 p-4 rounded-3xl bg-white hover:bg-emerald-50 text-emerald-900 shadow-sm active:scale-[0.98] transition">
                <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div class="text-left">
                    <span class="block text-sm sm:text-base font-black leading-tight">Buat Jadwal</span>
                    <span class="block text-[11px] text-slate-500">Trip terjadwal</span>
                </div>
            </a>
        </div>
    @endif

    <!-- Trip Aktif Hari Ini -->
    <section>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Trip Aktif Hari Ini</h2>
            <a href="{{ route('sopir.vehicles.index') }}" class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                Mobil Saya
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($activeToday as $trip)
                <div class="bg-white rounded-3xl p-4 sm:p-5 shadow-sm flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <div class="min-w-0">
                                <h3 class="font-extrabold text-base text-slate-900 truncate">
                                    {{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}
                                </h3>
                                <p class="text-xs text-slate-500 truncate">
                                    {{ $trip->vehicle_snapshot }} &bull; {{ $trip->formattedPrice() }}/kursi
                                </p>
                            </div>
                            <x-travel.status-badge :departure="$trip" />
                        </div>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="truncate"><strong>Titik naik:</strong> {{ $trip->boarding_name }}</p>
                            <p class="text-slate-400">Terima penumpang s/d {{ $trip->accepting_until->format('H:i') }} WITA</p>
                        </div>
                    </div>

                    <!-- Kontrol Kursi (Full-Width Bar) -->
                    <div class="flex items-center justify-between bg-slate-50 rounded-2xl px-3.5 py-2.5">
                        <span class="text-xs font-bold text-slate-600">Sisa Kursi</span>
                        <div class="flex items-center gap-2.5">
                            <form action="{{ route('sopir.departures.seats', $trip) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="delta" value="-1">
                                <button type="submit" class="w-9 h-9 rounded-xl bg-white shadow-xs hover:bg-slate-100 font-black text-slate-800 active:scale-95 transition">&minus;1</button>
                            </form>
                            <span class="min-w-[3.2rem] text-center font-black text-base text-slate-900">{{ $trip->available_seats }} / {{ $trip->total_seats }}</span>
                            <form action="{{ route('sopir.departures.seats', $trip) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="delta" value="1">
                                <button type="submit" class="w-9 h-9 rounded-xl bg-white shadow-xs hover:bg-slate-100 font-black text-slate-800 active:scale-95 transition">+1</button>
                            </form>
                        </div>
                    </div>

                    <!-- Tombol Aksi Status -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @if ($trip->status === 'scheduled')
                            <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="col-span-2 sm:col-span-1">
                                @csrf
                                <input type="hidden" name="status" value="ngetem">
                                <button type="submit" class="w-full py-2.5 px-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold active:scale-95 transition">
                                    Mulai Ngetem
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('sopir.departures.status', $trip) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="departed">
                            <button type="submit" class="w-full py-2.5 px-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold active:scale-95 transition">
                                Berangkat
                            </button>
                        </form>

                        <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" onsubmit="return confirm('Batalkan keberangkatan ini?')">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="w-full py-2.5 px-3 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold active:scale-95 transition">
                                Batal
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 bg-white rounded-3xl p-6 text-center text-sm text-slate-500 shadow-sm">
                    Belum ada keberangkatan aktif hari ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Pesanan & Tiket Masuk -->
    @if (isset($recentBookings) && $recentBookings->isNotEmpty())
        <section>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Pesanan Masuk</h2>
                <a href="{{ route('chat.index') }}" class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                    Buka Chat
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach ($recentBookings as $booking)
                    <div class="bg-white rounded-3xl p-4 shadow-sm flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">{{ $booking->ticket_code }}</span>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $booking->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $booking->paymentStatusLabel() }}
                                </span>
                            </div>
                            <p class="font-bold text-sm text-slate-900 truncate">{{ $booking->passenger?->name }} ({{ $booking->seats_count }} kursi &bull; {{ $booking->formattedTotal() }})</p>
                            <p class="text-xs text-slate-500 truncate">{{ $booking->departure?->originRegion?->name }} &rarr; {{ $booking->departure?->destinationRegion?->name }}</p>
                        </div>
                        @if ($booking->status === 'confirmed' && $booking->payment_status !== 'paid')
                            <form action="{{ route('sopir.bookings.paid', $booking) }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit" class="px-3.5 py-2 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold active:scale-95 transition">
                                    Lunas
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
        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 mb-3">Riwayat Trip</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @forelse ($history as $trip)
                <div class="bg-white rounded-3xl p-4 shadow-sm flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] text-slate-400">{{ $trip->departure_date->translatedFormat('d M Y') }}</p>
                        <h3 class="font-bold text-sm text-slate-900 truncate">{{ $trip->originRegion?->name }} &rarr; {{ $trip->destinationRegion?->name }}</h3>
                        <p class="text-xs text-slate-500 truncate">{{ $trip->vehicle_snapshot }} &bull; {{ $trip->formattedPrice() }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <x-travel.status-badge :departure="$trip" />
                        @if ($trip->status === 'departed')
                            <form action="{{ route('sopir.departures.status', $trip) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold">Selesai</button>
                            </form>
                        @endif
                        <a href="{{ route('sopir.departures.create', ['copy' => $trip->public_id]) }}" class="px-3 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-900 text-xs font-bold">
                            Salin
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 md:col-span-2">Belum ada riwayat keberangkatan.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
