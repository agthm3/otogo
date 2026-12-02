@props(['departure'])

@php
    $rating = $departure->driverProfile?->averageRating();
    $thumbUrl = $departure->vehiclePhotoUrl() ?? $departure->driverProfile?->photoUrl();
@endphp

<article class="bg-white rounded-3xl p-4 sm:p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between gap-4">
    <div>
        <div class="flex items-start justify-between gap-3 mb-3">
            <div class="flex items-center gap-2.5 min-w-0">
                @if ($thumbUrl)
                    <img src="{{ $thumbUrl }}" alt="{{ $departure->vehicle_snapshot }}" class="w-12 h-10 rounded-xl object-cover shrink-0">
                @else
                    <x-user-avatar :user="$departure->driverProfile?->user" size="sm" />
                @endif
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                        {{ $departure->departure_date->translatedFormat('D, d M Y') }}
                    </p>
                    <h3 class="text-base font-extrabold text-slate-900 leading-snug truncate">
                        {{ $departure->originRegion?->name }} &rarr; {{ $departure->destinationRegion?->name }}
                    </h3>
                    @if ($departure->viaRegions->isNotEmpty())
                        <p class="text-[11px] text-emerald-700 font-semibold truncate">
                            Lewat: {{ $departure->viaRegions->pluck('name')->join(', ') }}
                        </p>
                    @endif
                </div>
            </div>
            <x-travel.status-badge :departure="$departure" />
        </div>

        <div class="flex items-center justify-between gap-2 py-2.5 px-3.5 rounded-2xl bg-emerald-50 mb-3">
            <div>
                <span class="text-[11px] font-medium text-emerald-700 block">Tarif / kursi</span>
                <span class="text-lg font-black text-emerald-700">{{ $departure->formattedPrice() }}</span>
            </div>
            <div class="text-right">
                <span class="text-[11px] font-medium text-slate-500 block">Sisa kursi</span>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white text-slate-900 text-xs font-extrabold shadow-xs">
                    {{ $departure->available_seats }} kursi
                </span>
            </div>
        </div>

        <div class="space-y-1.5 text-xs sm:text-sm text-slate-600">
            <div class="flex items-center justify-between gap-2">
                <span class="font-semibold text-slate-800 truncate">{{ $departure->driver_display_name }} &bull; {{ $departure->vehicle_snapshot }}</span>
                @if ($rating)
                    <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold shrink-0">
                        &#9733; {{ $rating }}
                    </span>
                @endif
            </div>
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="text-slate-700 leading-snug">
                    <strong class="font-semibold">{{ $departure->boarding_name }}</strong>
                    @if ($departure->boarding_landmark)
                        <span class="text-slate-400"> &bull; {{ $departure->boarding_landmark }}</span>
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
        <span class="text-[11px] text-slate-400">
            {{ $departure->updated_at->diffForHumans() }}
        </span>
        <a href="{{ route('travel.show', $departure) }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm active:scale-95 transition">
            <span>Pilih &amp; Detail</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</article>
