@use('App\Support\Rupiah')

@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-600">Ringkasan Hibah</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Dashboard Penerima Hibah</h1>
                <p class="mt-1 max-w-2xl text-sm text-slate-500">
                    Rekapitulasi penerima dana hibah Bagian Kesejahteraan Rakyat Kabupaten Kediri tahun
                    {{ $ringkasan['tahun_awal'] }} sampai {{ $ringkasan['tahun_akhir'] }}, beserta calon penerima tahun 2027 dan 2028.
                </p>
            </div>

            <span class="inline-flex flex-none items-center gap-1.5 self-start rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-semibold text-amber-700">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                Data contoh (placeholder)
            </span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card
                label="Total Penyaluran"
                :value="$ringkasan['total_penyaluran'].' penyaluran'"
                :hint="'Tahun '.$ringkasan['tahun_awal'].'–'.$ringkasan['tahun_akhir']"
            >
                <x-slot:icon>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card
                label="Dana Tersalurkan"
                :value="Rupiah::short($ringkasan['total_dana'])"
                :hint="Rupiah::format($ringkasan['total_dana'])"
                tone="sky"
            >
                <x-slot:icon>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card
                label="Lembaga Terdata"
                :value="$ringkasan['jumlah_lembaga'].' lembaga'"
                hint="Masjid, musholla, gereja, pura, dan lembaga sosial"
                tone="violet"
            >
                <x-slot:icon>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card
                label="Calon Penerima"
                :value="$ringkasan['jumlah_calon'].' lembaga'"
                :hint="'Estimasi '.Rupiah::short($ringkasan['estimasi_calon']).' untuk 2027–2028'"
                tone="amber"
            >
                <x-slot:icon>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.5fr_1fr]">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Dana Tersalurkan per Tahun</h2>
                        <p class="mt-0.5 text-xs text-slate-400">{{ $ringkasan['tahun_awal'] }}–{{ $ringkasan['tahun_akhir'] }}</p>
                    </div>
                    <span class="rounded-lg bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-500">
                        Total {{ Rupiah::short($ringkasan['total_dana']) }}
                    </span>
                </div>

                <div class="mt-6 flex h-56 items-end gap-2 sm:gap-3">
                    @foreach ($rekapTahunan as $rekap)
                        @php
                            $tinggi = max(8, (int) round($rekap['total'] / $nilaiTertinggi * 100));
                        @endphp

                        <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-medium text-slate-500 sm:text-[11px]">{{ Rupiah::short($rekap['total']) }}</span>
                            <div class="flex w-full flex-1 items-end">
                                <div
                                    class="w-full rounded-t-md bg-gradient-to-t from-emerald-600 to-emerald-400 transition group-hover:from-emerald-700 group-hover:to-emerald-500"
                                    style="height: {{ $tinggi }}%"
                                ></div>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-500">{{ $rekap['tahun'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-sm font-semibold text-slate-900">Rekap Tahunan</h2>
                <p class="mt-0.5 text-xs text-slate-400">Jumlah lembaga dan total dana per tahun</p>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[320px] text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                <th class="py-2 pr-3 font-semibold">Tahun</th>
                                <th class="py-2 pr-3 text-right font-semibold">Lembaga</th>
                                <th class="py-2 pr-3 text-right font-semibold">Dana</th>
                                <th class="py-2 text-right font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($rekapTahunan as $rekap)
                                <tr class="text-slate-600">
                                    <td class="py-2.5 pr-3 font-semibold text-slate-900">{{ $rekap['tahun'] }}</td>
                                    <td class="py-2.5 pr-3 text-right">{{ $rekap['jumlah'] }}</td>
                                    <td class="py-2.5 pr-3 text-right font-medium text-slate-700">{{ Rupiah::format($rekap['total']) }}</td>
                                    <td class="py-2.5 text-right">
                                        <x-status-badge :status="$rekap['status']" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 p-5 sm:p-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Rincian Penerima Hibah</h2>
                    <p class="mt-0.5 text-xs text-slate-400">
                        {{ $ringkasan['tahun_awal'] }}–{{ $ringkasan['tahun_akhir'] }} &middot; {{ $ringkasan['total_penyaluran'] }} penyaluran
                    </p>
                </div>

                <div class="flex flex-wrap gap-1.5" data-tahun-filter-group>
                    <button
                        type="button"
                        data-tahun-filter="semua"
                        class="rounded-lg border border-emerald-600 bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white shadow-sm shadow-emerald-600/20 transition"
                    >
                        Semua
                    </button>
                    @foreach ($tahunTersedia as $tahun)
                        <button
                            type="button"
                            data-tahun-filter="{{ $tahun }}"
                            class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:text-slate-900"
                        >
                            {{ $tahun }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto border-t border-slate-100">
                <table class="w-full min-w-[760px] text-sm">
                    <thead class="bg-slate-50/80">
                        <tr class="text-left text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                            <th class="px-5 py-3 font-semibold">Lembaga</th>
                            <th class="px-4 py-3 font-semibold">Jenis</th>
                            <th class="px-4 py-3 font-semibold">Kecamatan</th>
                            <th class="px-4 py-3 font-semibold">Tahun</th>
                            <th class="px-4 py-3 text-right font-semibold">Nominal</th>
                            <th class="px-5 py-3 text-right font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($penerima as $baris)
                            <tr class="transition hover:bg-slate-50/60" data-tahun="{{ $baris['tahun'] }}">
                                <td class="px-5 py-3">
                                    <p class="font-medium text-slate-900">{{ $baris['nama'] }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $baris['kategori'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $baris['jenis'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $baris['kecamatan'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $baris['tahun'] }}</td>
                                <td class="px-4 py-3 text-right font-medium text-slate-700">{{ Rupiah::format($baris['nominal']) }}</td>
                                <td class="px-5 py-3 text-right">
                                    <x-status-badge :status="$baris['status']" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Calon Penerima Hibah</h2>
                <p class="mt-0.5 text-xs text-slate-400">
                    Usulan tahun anggaran 2027 dan 2028 &middot; estimasi total {{ Rupiah::short($ringkasan['estimasi_calon']) }}
                </p>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                @foreach ($calonPenerima as $tahun => $daftar)
                    <article class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <header class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">Tahun Anggaran</p>
                                <p class="text-lg font-semibold tracking-tight text-slate-900">{{ $tahun }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] text-slate-400">{{ $daftar->count() }} lembaga</p>
                                <p class="text-sm font-semibold text-emerald-700">{{ Rupiah::short($daftar->sum('estimasi')) }}</p>
                            </div>
                        </header>

                        <ul class="divide-y divide-slate-100">
                            @foreach ($daftar as $calon)
                                <li class="flex items-start justify-between gap-4 px-5 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-slate-800">{{ $calon['nama'] }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-400">{{ $calon['jenis'] }} &middot; Kec. {{ $calon['kecamatan'] }}</p>
                                    </div>
                                    <div class="flex flex-none flex-col items-end gap-1">
                                        <span class="text-xs font-semibold text-slate-700">{{ Rupiah::short($calon['estimasi']) }}</span>
                                        <x-status-badge :status="$calon['status']" />
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const group = document.querySelector('[data-tahun-filter-group]');

            if (!group) {
                return;
            }

            const buttons = group.querySelectorAll('[data-tahun-filter]');
            const rows = document.querySelectorAll('[data-tahun]');
            const activeClasses = ['border-emerald-600', 'bg-emerald-600', 'text-white', 'shadow-sm', 'shadow-emerald-600/20'];
            const inactiveClasses = ['border-slate-200', 'bg-white', 'text-slate-600'];

            const highlight = (button, isActive) => {
                activeClasses.forEach((className) => button.classList.toggle(className, isActive));
                inactiveClasses.forEach((className) => button.classList.toggle(className, !isActive));
            };

            const applyFilter = (tahun) => {
                buttons.forEach((button) => highlight(button, button.dataset.tahunFilter === tahun));

                rows.forEach((row) => {
                    row.classList.toggle('hidden', tahun !== 'semua' && row.dataset.tahun !== tahun);
                });
            };

            buttons.forEach((button) => {
                button.addEventListener('click', () => applyFilter(button.dataset.tahunFilter));
            });
        });
    </script>
@endpush
