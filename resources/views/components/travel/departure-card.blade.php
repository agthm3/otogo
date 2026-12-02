@props(['departure'])

<article class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:border-emerald-300 transition flex flex-col justify-between gap-4">
    <div>
        <div class="flex items-start justify-between gap-3 mb-3">
            <div>
                <p class="text-xs font-medium text-slate-500 mb-0.5">
                    {{ $departure->departure_date->translatedFormat('D, d M Y') }}
                </p>
                <h3 class="text-lg font-bold text-slate-900 leading-snug">
                    {{ $departure->originRegion?->name }} &rarr; {{ $departure->destinationRegion?->name }}
                </h3>
            </div>
            <x-travel.status-badge :departure="$departure" />
        </div>

        <div class="flex items-baseline justify-between gap-2 py-2.5 px-3 rounded-xl bg-emerald-50/70 border border-emerald-100 mb-3">
            <div>
                <span class="text-xs text-emerald-800 block">Tarif per kursi</span>
                <span class="text-lg font-extrabold text-emerald-700">{{ $departure->formattedPrice() }}</span>
            </div>
            <div class="text-right">
                <span class="text-xs text-slate-600 block">Sisa kursi</span>
                <span class="text-base font-bold text-slate-900">{{ $departure->available_seats }} kursi</span>
            </div>
        </div>

        <dl class="space-y-1.5 text-sm text-slate-600">
            <div class="flex items-start gap-2">
                <dt class="text-slate-400 shrink-0 font-medium">Waktu:</dt>
                <dd class="font-medium text-slate-800">
                    @if ($departure->schedule_mode === \App\Models\TravelDeparture::SCHEDULE_FIXED && $departure->departure_time)
                        Berangkat {{ \Illuminate\Support\Str::substr($departure->departure_time, 0, 5) }} WITA
                    @else
                        Menunggu penumpang
                        @if ($departure->estimated_departure_time)
                            <span class="text-slate-500 font-normal">(perkiraan {{ \Illuminate\Support\Str::substr($departure->estimated_departure_time, 0, 5) }} WITA)</span>
                        @endif
                    @endif
                </dd>
            </div>
            <div class="flex items-start gap-2">
                <dt class="text-slate-400 shrink-0 font-medium">Titik naik:</dt>
                <dd class="text-slate-700">
                    <span class="font-medium">{{ $departure->boarding_name }}</span>
                    @if ($departure->boarding_landmark)
                        <span class="text-slate-500"> &bull; {{ $departure->boarding_landmark }}</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>

    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
        <span class="text-xs text-slate-400">
            Diperbarui {{ $departure->updated_at->diffForHumans() }}
        </span>
        <a href="{{ route('travel.show', $departure) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
            Lihat detail
        </a>
    </div>
</article>
