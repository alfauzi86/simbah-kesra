<?php

namespace App\Support;

/**
 * In-memory placeholder dataset for the grant recipient dashboard.
 *
 * These values stand in for the real records until the recipient tables and
 * their management screens are implemented. Replace the query methods with
 * Eloquent queries at that point; the flat array shape is kept on purpose so
 * the dashboard view does not need to change.
 */
final class HibahPlaceholder
{
    /**
     * Grant recipients recorded between 2021 and the latest reported year.
     *
     * @return array<int, array{nama: string, jenis: string, kategori: string, kecamatan: string, tahun: int, nominal: int, status: string}>
     */
    public static function penerima(): array
    {
        return [
            // 2021
            self::baris("Masjid Jami' Baiturrahman", 'Masjid', 'Ngasem', 2021, 25_000_000),
            self::baris('Musholla Al-Ikhlas', 'Musholla', 'Sukomoro', 2021, 10_000_000),
            self::baris('Gereja Kristen Jawi Wetan Pare', 'Gereja', 'Pare', 2021, 15_000_000),
            self::baris('Pura Wira Bhuana', 'Pura', 'Kandangan', 2021, 15_000_000),
            self::baris('PMI Kabupaten Kediri', 'PMI', 'Pare', 2021, 50_000_000),
            self::baris('BAZNAS Kabupaten Kediri', 'BAZNAS', 'Pare', 2021, 40_000_000),

            // 2022
            self::baris('Masjid Agung An-Nur', 'Masjid', 'Ngadiluwih', 2022, 30_000_000),
            self::baris('Masjid Al-Hidayah', 'Masjid', 'Ngasem', 2022, 20_000_000),
            self::baris('Musholla Nurul Huda', 'Musholla', 'Gurah', 2022, 10_000_000),
            self::baris('Gereja GKJW Wates', 'Gereja', 'Wates', 2022, 15_000_000),
            self::baris('PMI Kabupaten Kediri', 'PMI', 'Pare', 2022, 50_000_000),
            self::baris('BAZNAS Kabupaten Kediri', 'BAZNAS', 'Pare', 2022, 45_000_000),
            self::baris('NPCI Kabupaten Kediri', 'NPCI', 'Pare', 2022, 30_000_000),

            // 2023
            self::baris('Masjid Raudlatul Jannah', 'Masjid', 'Plosoklaten', 2023, 25_000_000),
            self::baris('Musholla Al-Barokah', 'Musholla', 'Papar', 2023, 10_000_000),
            self::baris('Musholla Baitul Makmur', 'Musholla', 'Purwoasri', 2023, 10_000_000),
            self::baris('Gereja Pantekosta Kras', 'Gereja', 'Kras', 2023, 15_000_000),
            self::baris('PMI Kabupaten Kediri', 'PMI', 'Pare', 2023, 50_000_000),
            self::baris('BAZNAS Kabupaten Kediri', 'BAZNAS', 'Pare', 2023, 40_000_000),

            // 2024
            self::baris('Masjid Baitul Muttaqin', 'Masjid', 'Kandangan', 2024, 30_000_000),
            self::baris('Masjid Al-Falah', 'Masjid', 'Banyakan', 2024, 20_000_000),
            self::baris('Musholla Ar-Rahmah', 'Musholla', 'Tarokan', 2024, 10_000_000),
            self::baris('Pura Agung Dharma', 'Pura', 'Mojo', 2024, 15_000_000),
            self::baris('PMI Kabupaten Kediri', 'PMI', 'Pare', 2024, 50_000_000),
            self::baris('BAZNAS Kabupaten Kediri', 'BAZNAS', 'Pare', 2024, 45_000_000),
            self::baris('NPCI Kabupaten Kediri', 'NPCI', 'Pare', 2024, 25_000_000),

            // 2025
            self::baris('Masjid Al-Mubarok', 'Masjid', 'Kayen Kidul', 2025, 25_000_000),
            self::baris("Masjid Jami' Nurul Huda", 'Masjid', 'Puncu', 2025, 20_000_000),
            self::baris('Musholla Al-Amin', 'Musholla', 'Kepung', 2025, 10_000_000),
            self::baris('Musholla Darussalam', 'Musholla', 'Plemahan', 2025, 10_000_000),
            self::baris('Gereja Kristen Jawi Wetan Pare', 'Gereja', 'Pare', 2025, 15_000_000),
            self::baris('PMI Kabupaten Kediri', 'PMI', 'Pare', 2025, 55_000_000),
            self::baris('BAZNAS Kabupaten Kediri', 'BAZNAS', 'Pare', 2025, 50_000_000),
            self::baris('NPCI Kabupaten Kediri', 'NPCI', 'Pare', 2025, 30_000_000),

            // 2026
            self::baris('Masjid Agung An-Nur', 'Masjid', 'Ngadiluwih', 2026, 30_000_000),
            self::baris('Masjid Baitul Izzah', 'Masjid', 'Sukomoro', 2026, 25_000_000),
            self::baris('Musholla Nurul Iman', 'Musholla', 'Bagor', 2026, 10_000_000, 'Proses'),
            self::baris('Gereja GKJW Wates', 'Gereja', 'Wates', 2026, 15_000_000),
            self::baris('PMI Kabupaten Kediri', 'PMI', 'Pare', 2026, 55_000_000),
            self::baris('BAZNAS Kabupaten Kediri', 'BAZNAS', 'Pare', 2026, 50_000_000, 'Proses'),
            self::baris('NPCI Kabupaten Kediri', 'NPCI', 'Pare', 2026, 30_000_000, 'Proses'),
        ];
    }

    /**
     * Prospective recipients proposed for the upcoming grant years.
     *
     * @return array<int, array{nama: string, jenis: string, kategori: string, kecamatan: string, tahun: int, estimasi: int, status: string}>
     */
    public static function calonPenerima(): array
    {
        return [
            // 2027
            self::calon('Masjid Al-Hikmah', 'Masjid', 'Ngancar', 2027, 30_000_000, 'Terverifikasi'),
            self::calon('Musholla Al-Huda', 'Musholla', 'Kunjang', 2027, 10_000_000, 'Menunggu Verifikasi'),
            self::calon('Gereja Bethel Kandat', 'Gereja', 'Kandat', 2027, 15_000_000, 'Terverifikasi'),
            self::calon('Pura Wira Bhuana', 'Pura', 'Kandangan', 2027, 15_000_000, 'Draft'),
            self::calon('PMI Kabupaten Kediri', 'PMI', 'Pare', 2027, 60_000_000, 'Terverifikasi'),
            self::calon('BAZNAS Kabupaten Kediri', 'BAZNAS', 'Pare', 2027, 55_000_000, 'Menunggu Verifikasi'),
            self::calon('NPCI Kabupaten Kediri', 'NPCI', 'Pare', 2027, 35_000_000, 'Terverifikasi'),

            // 2028
            self::calon('Masjid Baiturrahim', 'Masjid', 'Ringinrejo', 2028, 30_000_000, 'Draft'),
            self::calon('Musholla Al-Fattah', 'Musholla', 'Semen', 2028, 12_000_000, 'Menunggu Verifikasi'),
            self::calon('Gereja GKJW Wates', 'Gereja', 'Wates', 2028, 15_000_000, 'Draft'),
            self::calon('PMI Kabupaten Kediri', 'PMI', 'Pare', 2028, 60_000_000, 'Menunggu Verifikasi'),
            self::calon('BAZNAS Kabupaten Kediri', 'BAZNAS', 'Pare', 2028, 55_000_000, 'Draft'),
            self::calon('NPCI Kabupaten Kediri', 'NPCI', 'Pare', 2028, 35_000_000, 'Menunggu Verifikasi'),
        ];
    }

    /**
     * Recipient count and grant total for every year in the dataset.
     *
     * @return array<int, array{tahun: int, jumlah: int, total: int, status: string}>
     */
    public static function rekapTahunan(): array
    {
        $rekap = [];

        foreach (self::penerima() as $baris) {
            $rekap[$baris['tahun']] ??= [
                'tahun' => $baris['tahun'],
                'jumlah' => 0,
                'total' => 0,
                'selesai' => true,
            ];

            $rekap[$baris['tahun']]['jumlah']++;
            $rekap[$baris['tahun']]['total'] += $baris['nominal'];
            $rekap[$baris['tahun']]['selesai'] = $rekap[$baris['tahun']]['selesai'] && $baris['status'] === 'Tersalurkan';
        }

        ksort($rekap);

        return array_values(array_map(
            static fn (array $item): array => [
                'tahun' => $item['tahun'],
                'jumlah' => $item['jumlah'],
                'total' => $item['total'],
                'status' => $item['selesai'] ? 'Selesai' : 'Berjalan',
            ],
            $rekap,
        ));
    }

    /**
     * Headline numbers shown on the dashboard cards.
     *
     * @return array{total_penyaluran: int, total_dana: int, jumlah_lembaga: int, jumlah_calon: int, estimasi_calon: int, tahun_awal: int, tahun_akhir: int}
     */
    public static function ringkasan(): array
    {
        $penerima = self::penerima();
        $calon = self::calonPenerima();

        return [
            'total_penyaluran' => count($penerima),
            'total_dana' => array_sum(array_column($penerima, 'nominal')),
            'jumlah_lembaga' => count(array_unique(array_column($penerima, 'nama'))),
            'jumlah_calon' => count($calon),
            'estimasi_calon' => array_sum(array_column($calon, 'estimasi')),
            'tahun_awal' => min(array_column($penerima, 'tahun')),
            'tahun_akhir' => max(array_column($penerima, 'tahun')),
        ];
    }

    /**
     * @return array{nama: string, jenis: string, kategori: string, kecamatan: string, tahun: int, nominal: int, status: string}
     */
    private static function baris(
        string $nama,
        string $jenis,
        string $kecamatan,
        int $tahun,
        int $nominal,
        string $status = 'Tersalurkan',
    ): array {
        return [
            'nama' => $nama,
            'jenis' => $jenis,
            'kategori' => self::kategori($jenis),
            'kecamatan' => $kecamatan,
            'tahun' => $tahun,
            'nominal' => $nominal,
            'status' => $status,
        ];
    }

    /**
     * @return array{nama: string, jenis: string, kategori: string, kecamatan: string, tahun: int, estimasi: int, status: string}
     */
    private static function calon(
        string $nama,
        string $jenis,
        string $kecamatan,
        int $tahun,
        int $estimasi,
        string $status,
    ): array {
        return [
            'nama' => $nama,
            'jenis' => $jenis,
            'kategori' => self::kategori($jenis),
            'kecamatan' => $kecamatan,
            'tahun' => $tahun,
            'estimasi' => $estimasi,
            'status' => $status,
        ];
    }

    private static function kategori(string $jenis): string
    {
        return in_array($jenis, ['Masjid', 'Musholla', 'Gereja', 'Pura'], true)
            ? 'Rumah Ibadah'
            : 'Lembaga Sosial';
    }
}
