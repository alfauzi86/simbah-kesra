@use('App\Support\Rupiah')

@extends('layouts.admin')

@section('title', 'Data Lembaga')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-600">Pengajuan Hibah</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Data Lembaga Pengaju Hibah</h1>
                <p class="mt-1 max-w-2xl text-sm text-slate-500">
                    Daftar lembaga yang mengajukan proposal dana hibah Bagian Kesejahteraan Rakyat Kabupaten Kediri.
                </p>
            </div>

            <span class="inline-flex flex-none items-center gap-1.5 self-start rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-semibold text-amber-700">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                Data contoh (placeholder)
            </span>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card
                label="Total Lembaga"
                :value="$ringkasan['jumlah_lembaga'].' lembaga'"
                hint="Lembaga pengaju proposal hibah"
            >
                <x-slot:icon>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card
                label="Total Nilai RAB"
                :value="Rupiah::short($ringkasan['total_rab'])"
                :hint="Rupiah::format($ringkasan['total_rab'])"
                tone="sky"
            >
                <x-slot:icon>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card
                label="Sebaran Wilayah"
                :value="$ringkasan['jumlah_kecamatan'].' kecamatan'"
                :hint="'Tersebar di '.$ringkasan['jumlah_desa'].' desa'"
                tone="violet"
            >
                <x-slot:icon>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 p-5 sm:p-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Daftar Pengaju</h2>
                    <p class="mt-0.5 text-xs text-slate-400" data-hasil>
                        Menampilkan {{ count($lembaga) }} dari {{ count($lembaga) }} lembaga
                    </p>
                </div>

                <div class="relative w-full lg:max-w-xs">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input
                        type="search"
                        data-search-input
                        placeholder="Cari lembaga, desa, SKT/IJOP..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-2 pl-9 pr-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                        aria-label="Cari lembaga pengaju hibah"
                    >
                </div>
            </div>

            <div class="overflow-x-auto border-t border-slate-100">
                <table class="w-full min-w-[1080px] text-sm">
                    <thead class="bg-slate-50/80">
                        <tr class="text-left text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                            <th class="px-5 py-3 font-semibold">Lembaga</th>
                            <th class="px-4 py-3 font-semibold">Desa</th>
                            <th class="px-4 py-3 font-semibold">Kecamatan</th>
                            <th class="px-4 py-3 font-semibold">Ketua</th>
                            <th class="px-4 py-3 font-semibold">No. HP</th>
                            <th class="px-4 py-3 font-semibold">SKT/IJOP</th>
                            <th class="px-4 py-3 text-right font-semibold">Nilai RAB</th>
                            <th class="px-4 py-3 font-semibold">Peruntukan</th>
                            <th class="px-5 py-3 font-semibold">Progres</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($lembaga as $item)
                            <tr class="transition hover:bg-slate-50/60" data-lembaga-row>
                                <td class="px-5 py-3">
                                    <p class="font-medium text-slate-900">{{ $item['nama'] }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $item['alamat'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item['desa'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item['kecamatan'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item['ketua'] }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $item['nomor_hp'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex whitespace-nowrap rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 font-mono text-[11px] text-slate-600">
                                        {{ $item['nomor_skt_ijop'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-medium whitespace-nowrap text-slate-700">{{ Rupiah::format($item['nilai_rab']) }}</td>
                                <td class="max-w-[16rem] px-4 py-3 text-slate-600">{{ $item['peruntukan'] }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $item['progres'] }}%"></div>
                                        </div>
                                        <span class="whitespace-nowrap text-[11px] text-slate-400">Belum ada data</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        <tr class="hidden" data-empty>
                            <td colspan="9" class="px-5 py-10 text-center text-sm text-slate-400">
                                Tidak ada lembaga yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.querySelector('[data-search-input]');

            if (!input) {
                return;
            }

            const rows = document.querySelectorAll('[data-lembaga-row]');
            const hasil = document.querySelector('[data-hasil]');
            const empty = document.querySelector('[data-empty]');
            const total = rows.length;

            const applySearch = () => {
                const keyword = input.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach((row) => {
                    const cocok = row.textContent.toLowerCase().includes(keyword);

                    row.classList.toggle('hidden', !cocok);

                    if (cocok) {
                        visible++;
                    }
                });

                if (hasil) {
                    hasil.textContent = `Menampilkan ${visible} dari ${total} lembaga`;
                }

                empty?.classList.toggle('hidden', visible !== 0);
            };

            input.addEventListener('input', applySearch);
        });
    </script>
@endpush
