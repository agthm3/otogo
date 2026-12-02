@props(['user' => null, 'style' => null, 'size' => 'md'])

@php
    $palette = [
        'emerald' => 'bg-emerald-100 text-emerald-700',
        'sky' => 'bg-sky-100 text-sky-700',
        'amber' => 'bg-amber-100 text-amber-700',
        'indigo' => 'bg-indigo-100 text-indigo-700',
        'rose' => 'bg-rose-100 text-rose-700',
        'teal' => 'bg-teal-100 text-teal-700',
    ];
    $chosen = $style ?? $user?->avatar_style ?? 'emerald';
    $colors = $palette[$chosen] ?? $palette['emerald'];
    $sizeClass = match ($size) {
        'sm' => 'w-9 h-9',
        'lg' => 'w-16 h-16',
        default => 'w-11 h-11',
    };
@endphp

<div {{ $attributes->merge(['class' => "{$sizeClass} rounded-2xl {$colors} flex items-center justify-center shrink-0 shadow-xs"]) }} aria-hidden="true">
    <svg class="w-2/3 h-2/3" viewBox="0 0 24 24" fill="currentColor">
        <circle cx="12" cy="9" r="4"/>
        <path d="M4 20c0-3.866 3.582-6 8-6s8 2.134 8 6v1H4v-1z" opacity="0.85"/>
    </svg>
</div>
