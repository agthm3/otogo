@props([
    'name',
    'label',
    'regions',
    'selected' => '',
    'placeholder' => 'Pilih daerah...',
    'allLabel' => 'Semua daerah',
])

@php
    $items = $regions->map(fn ($r) => ['slug' => $r->slug, 'name' => $r->name])->values();
@endphp

<div x-data="{
        open: false,
        search: '',
        selected: @js((string) $selected),
        items: @js($items),
        get selectedLabel() {
            const found = this.items.find(i => i.slug === this.selected);
            return found ? found.name : @js($allLabel);
        },
        get filtered() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.items;
            return this.items.filter(i => i.name.toLowerCase().includes(q));
        },
        choose(slug) {
            this.selected = slug;
            this.open = false;
            this.search = '';
        }
     }"
     @keydown.escape.window="open = false"
     class="relative">
    <label class="block text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">{{ $label }}</label>
    <input type="hidden" name="{{ $name }}" :value="selected">

    <button type="button"
            @click="open = !open; if (open) { $nextTick(() => $refs.searchInput.focus()); }"
            class="w-full flex items-center justify-between gap-2 rounded-2xl bg-slate-100 hover:bg-slate-200/70 px-3.5 py-2.5 text-left text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
        <span class="truncate" x-text="selectedLabel"></span>
        <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open"
         x-cloak
         @click.outside="open = false"
         class="absolute left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-xl border border-slate-100 z-50 overflow-hidden">
        <div class="p-2 border-b border-slate-100 bg-slate-50">
            <input type="text"
                   x-ref="searchInput"
                   x-model="search"
                   placeholder="Ketik nama daerah..."
                   class="w-full rounded-xl border-0 bg-white px-3 py-2 text-sm font-medium text-slate-800 shadow-xs focus:ring-2 focus:ring-emerald-500">
        </div>
        <div class="max-h-60 overflow-y-auto divide-y divide-slate-50">
            <button type="button"
                    @click="choose('')"
                    class="w-full px-3.5 py-2.5 text-left text-sm font-semibold hover:bg-emerald-50 flex items-center justify-between"
                    :class="selected === '' ? 'text-emerald-700 bg-emerald-50/70' : 'text-slate-600'">
                <span>{{ $allLabel }}</span>
                <span x-show="selected === ''" class="text-xs font-bold text-emerald-600">&#10003;</span>
            </button>

            <template x-for="item in filtered" :key="item.slug">
                <button type="button"
                        @click="choose(item.slug)"
                        class="w-full px-3.5 py-2.5 text-left text-sm font-semibold hover:bg-emerald-50 flex items-center justify-between"
                        :class="selected === item.slug ? 'text-emerald-700 bg-emerald-50/70' : 'text-slate-800'">
                    <span x-text="item.name"></span>
                    <span x-show="selected === item.slug" class="text-xs font-bold text-emerald-600">&#10003;</span>
                </button>
            </template>

            <div x-show="filtered.length === 0" class="px-3.5 py-4 text-center text-xs text-slate-400">
                Daerah tidak ditemukan.
            </div>
        </div>
    </div>
</div>
