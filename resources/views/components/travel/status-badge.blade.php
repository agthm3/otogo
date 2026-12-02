@props(['departure'])

@php
    $effective = $departure->effectiveStatus();
    $classes = match ($effective) {
        'ngetem' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'scheduled' => 'bg-sky-100 text-sky-800 border-sky-200',
        'full' => 'bg-amber-100 text-amber-800 border-amber-200',
        'departed' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
        'cancelled', 'expired', 'hidden' => 'bg-rose-100 text-rose-800 border-rose-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ $departure->publicStatusLabel() }}
</span>
