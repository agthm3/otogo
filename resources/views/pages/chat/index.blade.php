@extends('layouts.public')

@section('title', 'Pesan & Chat — Otogo')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Pesan Masuk</h1>
            <p class="text-xs text-slate-500">Percakapan langsung antara penumpang dan sopir travel.</p>
        </div>
        <a href="{{ route('travel.search') }}" class="px-3.5 py-2 rounded-2xl bg-emerald-100 text-emerald-800 text-xs font-bold hover:bg-emerald-200 transition">
            Cari Travel
        </a>
    </div>

    <div class="bg-white rounded-3xl divide-y divide-slate-100 shadow-sm overflow-hidden">
        @forelse ($conversations as $conv)
            @php
                $isPassenger = $conv->passenger_user_id === $user->id;
                $counterpartName = $isPassenger
                    ? ($conv->driverProfile?->display_name ?? 'Sopir')
                    : ($conv->passenger?->name ?? 'Penumpang');
                $driverPhoto = $conv->driverProfile?->photoUrl();
                $driverRating = $conv->driverProfile?->averageRating();
                $lastMsg = $conv->messages->last();
            @endphp
            <a href="{{ route('chat.show', $conv) }}" class="flex items-center gap-3.5 p-4 hover:bg-slate-50 transition">
                @if ($isPassenger && $driverPhoto)
                    <img src="{{ $driverPhoto }}" alt="{{ $counterpartName }}" class="w-12 h-12 rounded-2xl object-cover shrink-0">
                @else
                    <x-user-avatar :user="$isPassenger ? $conv->driverProfile?->user : $conv->passenger" size="md" class="w-12 h-12" />
                @endif

                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <h2 class="font-extrabold text-sm text-slate-900 truncate">{{ $counterpartName }}</h2>
                            @if ($isPassenger && $driverRating)
                                <span class="px-1.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold shrink-0">
                                    &#9733; {{ $driverRating }}
                                </span>
                            @endif
                        </div>
                        <span class="text-[11px] text-slate-400 shrink-0">
                            {{ ($conv->last_message_at ?? $conv->updated_at)?->diffForHumans() }}
                        </span>
                    </div>

                    <p class="text-[11px] font-semibold text-emerald-700 truncate mt-0.5">
                        {{ $conv->departure?->vehicle_snapshot ? $conv->departure->vehicle_snapshot . ' • ' : '' }}
                        {{ $conv->departure?->originRegion?->name }} &rarr; {{ $conv->departure?->destinationRegion?->name }}
                    </p>

                    <p class="text-xs text-slate-500 mt-0.5 truncate">
                        {{ $lastMsg ? $lastMsg->body : 'Belum ada pesan. Ketuk untuk mulai chat.' }}
                    </p>
                </div>
            </a>
        @empty
            <div class="p-8 text-center text-sm text-slate-500">
                Belum ada percakapan. Buka detail keberangkatan travel untuk mulai chat dengan sopir.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $conversations->links() }}
    </div>
</div>
@endsection
