@if (app()->environment('local'))
<div class="bg-slate-900 text-white text-[11px] py-1.5 px-3 flex flex-wrap items-center justify-center gap-2 z-50 relative">
    <span class="text-slate-400 font-semibold">Mode Uji RBAC:</span>
    <span class="px-2 py-0.5 rounded-full bg-slate-800 text-emerald-300 font-bold">
        {{ auth()->check() ? auth()->user()->name . ' (' . auth()->user()->getRoleNames()->implode(', ') . ')' : 'Tamu' }}
    </span>
    <div class="flex items-center gap-1.5">
        <form action="{{ route('dev.switch-role') }}" method="POST" class="inline">
            @csrf
            <input type="hidden" name="role" value="admin">
            <button type="submit" class="px-2.5 py-0.5 rounded-full font-bold transition {{ auth()->check() && auth()->user()->hasRole('admin') ? 'bg-emerald-500 text-slate-900' : 'bg-slate-700 hover:bg-slate-600 text-white' }}">
                Admin
            </button>
        </form>
        <form action="{{ route('dev.switch-role') }}" method="POST" class="inline">
            @csrf
            <input type="hidden" name="role" value="driver">
            <button type="submit" class="px-2.5 py-0.5 rounded-full font-bold transition {{ auth()->check() && auth()->user()->isActiveDriver() && !auth()->user()->hasRole('admin') ? 'bg-emerald-500 text-slate-900' : 'bg-slate-700 hover:bg-slate-600 text-white' }}">
                Sopir
            </button>
        </form>
        <form action="{{ route('dev.switch-role') }}" method="POST" class="inline">
            @csrf
            <input type="hidden" name="role" value="passenger">
            <button type="submit" class="px-2.5 py-0.5 rounded-full font-bold transition {{ auth()->check() && !auth()->user()->hasRole('admin') && !auth()->user()->isActiveDriver() ? 'bg-emerald-500 text-slate-900' : 'bg-slate-700 hover:bg-slate-600 text-white' }}">
                User / Penumpang
            </button>
        </form>
        @auth
            <form action="{{ route('dev.switch-role') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="role" value="guest">
                <button type="submit" class="px-2.5 py-0.5 rounded-full bg-rose-600 hover:bg-rose-500 text-white font-bold transition">
                    Tamu
                </button>
            </form>
        @endauth
    </div>
</div>
@endif
