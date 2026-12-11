@props(['label', 'value', 'hint' => null, 'tone' => 'emerald'])

@php
    $toneClasses = match ($tone) {
        'sky' => 'bg-sky-50 text-sky-600 ring-sky-100',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'violet' => 'bg-violet-50 text-violet-600 ring-violet-100',
        default => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
    };
@endphp

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between gap-3">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400">{{ $label }}</p>
        <span class="flex h-9 w-9 flex-none items-center justify-center rounded-xl ring-1 {{ $toneClasses }}">
            {{ $icon }}
        </span>
    </div>

    <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ $value }}</p>

    @if ($hint)
        <p class="mt-1 text-xs text-slate-400">{{ $hint }}</p>
    @endif
</div>
