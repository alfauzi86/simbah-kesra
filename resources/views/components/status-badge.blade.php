@props(['status'])

@php
    $gaya = match ($status) {
        'Tersalurkan', 'Selesai', 'Terverifikasi' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'Proses', 'Berjalan', 'Menunggu Verifikasi' => 'border-amber-200 bg-amber-50 text-amber-700',
        default => 'border-slate-200 bg-slate-50 text-slate-600',
    };
@endphp

<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $gaya }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-60"></span>
    {{ $status }}
</span>
