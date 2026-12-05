@extends('layouts.public')

@section('title', 'Chat Travel — Otogo')

@section('content')
@php
    $currentUserId = auth()->id();
    $isPassenger = $conversation->passenger_user_id === $currentUserId;
    $counterpartName = $isPassenger
        ? ($conversation->driverProfile?->display_name ?? 'Sopir')
        : ($conversation->passenger?->name ?? 'Penumpang');
@endphp

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-6"
     x-data="{
        messages: @js($messages->map(fn ($m) => [
            'id' => $m->id,
            'sender_id' => $m->sender_user_id,
            'sender_name' => $m->sender?->name ?? 'Pengguna',
            'body' => $m->body,
            'time' => $m->created_at->format('H:i'),
        ])->values()),
        currentUserId: {{ $currentUserId }},
        newMessage: '',
        sending: false,
        init() {
            this.scrollToBottom();
            setInterval(() => this.pollMessages(), 4000);
        },
        scrollToBottom() {
            this.$nextTick(() => {
                const el = this.$refs.chatBox;
                if (el) el.scrollTop = el.scrollHeight;
            });
        },
        async sendMessage() {
            const text = this.newMessage.trim();
            if (!text || this.sending) return;
            this.sending = true;
            try {
                const res = await fetch(@js(route('chat.send', $conversation)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ body: text })
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.message && !this.messages.some(m => m.id === data.message.id)) {
                        this.messages.push(data.message);
                    }
                    this.newMessage = '';
                    this.scrollToBottom();
                }
            } finally {
                this.sending = false;
            }
        },
        async pollMessages() {
            const lastId = this.messages.length > 0 ? this.messages[this.messages.length - 1].id : 0;
            try {
                const res = await fetch(@js(route('chat.poll', $conversation)) + '?after_id=' + lastId, {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.messages && data.messages.length > 0) {
                        data.messages.forEach(m => {
                            if (!this.messages.some(existing => existing.id === m.id)) {
                                this.messages.push(m);
                            }
                        });
                        this.scrollToBottom();
                    }
                }
            } catch (e) {}
        }
     }">

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden flex flex-col" style="height: 76vh;">
        @php
            $driverPhoto = $conversation->driverProfile?->photoUrl();
            $driverRating = $conversation->driverProfile?->averageRating();
            $vehicleLabel = $conversation->departure?->vehicle_snapshot ?? 'Mobil Travel';
        @endphp
        <div class="p-4 bg-emerald-700 text-white flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('chat.index') }}" class="p-2 rounded-xl bg-white/15 hover:bg-white/25 text-white shrink-0" aria-label="Kembali">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
                @if ($isPassenger && $driverPhoto)
                    <img src="{{ $driverPhoto }}" alt="{{ $counterpartName }}" class="w-11 h-11 rounded-2xl object-cover shrink-0">
                @else
                    <x-user-avatar :user="$isPassenger ? $conversation->driverProfile?->user : $conversation->passenger" size="md" />
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 class="font-extrabold text-sm sm:text-base truncate">{{ $counterpartName }}</h1>
                        @if ($isPassenger && $driverRating)
                            <span class="px-2 py-0.5 rounded-full bg-amber-400 text-slate-900 text-[10px] font-extrabold shrink-0">
                                &#9733; {{ $driverRating }}
                            </span>
                        @endif
                    </div>
                    <p class="text-[11px] text-emerald-100 truncate">
                        {{ $vehicleLabel }} &bull; {{ $conversation->departure?->originRegion?->name }} &rarr; {{ $conversation->departure?->destinationRegion?->name }}
                    </p>
                </div>
            </div>
            @if ($conversation->departure)
                <a href="{{ route('travel.show', $conversation->departure) }}" class="px-3 py-1.5 rounded-xl bg-white text-emerald-800 text-xs font-bold shrink-0">
                    Trip
                </a>
            @endif
        </div>

        <div x-ref="chatBox" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50">
            <template x-if="messages.length === 0">
                <p class="text-center text-xs text-slate-400 py-8">Belum ada pesan. Sapa {{ $counterpartName }} untuk menanyakan kursi atau titik jemput.</p>
            </template>

            <template x-for="msg in messages" :key="msg.id">
                <div class="flex items-end gap-2" :class="msg.sender_id === currentUserId ? 'justify-end' : 'justify-start'">
                    <template x-if="msg.sender_id !== currentUserId">
                        <div class="shrink-0">
                            @if ($isPassenger && $driverPhoto)
                                <img src="{{ $driverPhoto }}" alt="{{ $counterpartName }}" class="w-7 h-7 rounded-xl object-cover">
                            @else
                                <x-user-avatar :user="$isPassenger ? $conversation->driverProfile?->user : $conversation->passenger" size="sm" class="w-7 h-7" />
                            @endif
                        </div>
                    </template>
                    <div class="max-w-xs sm:max-w-md rounded-2xl px-4 py-2.5 text-sm shadow-sm"
                         :class="msg.sender_id === currentUserId ? 'bg-emerald-600 text-white' : 'bg-white text-slate-800'">
                        <p class="whitespace-pre-line" x-text="msg.body"></p>
                        <p class="text-[10px] mt-1 opacity-75 text-right" x-text="msg.time"></p>
                    </div>
                </div>
            </template>
        </div>

        <form @submit.prevent="sendMessage()" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
            <input type="text" x-model="newMessage" placeholder="Tulis pesan..." required maxlength="1000"
                   class="flex-1 rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <button type="submit" :disabled="sending" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold disabled:opacity-50">
                Kirim
            </button>
        </form>
    </div>
</div>
@endsection
