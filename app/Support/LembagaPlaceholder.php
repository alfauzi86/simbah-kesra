<?php

namespace App\Support;

/**
 * In-memory placeholder dataset for institutions applying for grants.
 *
 * These values stand in for the real records until the application form and
 * persistence layer exist. The SKT/IJOP numbers are kept unique here; the
 * database-level unique constraint will be added together with the input
 * feature, since a read-only page cannot enforce it.
 */
final class LembagaPlaceholder
{
    /**
     * Institutions that submitted a grant proposal.
     *
     * @return array<int, array{nama: string, alamat: string, desa: string, kecamatan: string, ketua: string, nomor_hp: string, nomor_skt_ijop: string, nilai_rab: int, peruntukan: string, progres: int}>
     */
    public static function daftar(): array
    {
        return [
            self::baris(
                "Masjid Jami' Baiturrahman",
                'Jl. Raya Ngasem No. 12',
                'Ngasem',
                'Ngasem',
                'H. Ahmad Fauzi',
                '0812-3456-7890',
                'SKT-503/001/HIBAH/2024',
                150_000_000,
                'Renovasi ruang utama dan perluasan serambi',
            ),
            self::baris(
                'Musholla Al-Ikhlas',
                'Jl. Desa Sukomoro No. 5',
                'Sukomoro',
                'Sukomoro',
                'H. Sholehudin',
                '0813-2233-4455',
                'IJOP-503/002/HIBAH/2023',
                35_000_000,
                'Pembangunan tempat wudhu dan kamar mandi',
            ),
            self::baris(
                'Gereja Kristen Jawi Wetan Pare',
                'Jl. Diponegoro No. 8',
                'Pare',
                'Pare',
                'Pdt. Yohanes Santoso',
                '0815-6677-8899',
                'SKT-503/003/HIBAH/2022',
                75_000_000,
                'Renovasi atap dan pengecatan ruang ibadah',
            ),
            self::baris(
                'Pura Wira Bhuana',
                'Jl. Raya Kandangan No. 3',
                'Kandangan',
                'Kandangan',
                'I Wayan Sudira',
                '0812-9988-7766',
                'IJOP-503/004/HIBAH/2024',
                60_000_000,
                'Pembangunan balai pertemuan umat',
            ),
            self::baris(
                'PMI Kabupaten Kediri',
                'Jl. Soekarno-Hatta No. 45',
                'Ngadiluwih',
                'Ngadiluwih',
                'dr. Sri Wahyuni',
                '0811-4455-6677',
                'SKT-503/005/HIBAH/2021',
                250_000_000,
                'Pengadaan kendaraan operasional ambulans',
            ),
            self::baris(
                'BAZNAS Kabupaten Kediri',
                'Jl. A. Yani No. 22',
                'Ngadiluwih',
                'Ngadiluwih',
                'H. M. Ridwan',
                '0812-1234-5678',
                'SKT-503/006/HIBAH/2021',
                200_000_000,
                'Program santunan dan bantuan sosial',
            ),
            self::baris(
                'NPCI Kabupaten Kediri',
                'Jl. Ahmad Yani No. 100',
                'Pare',
                'Pare',
                'Sumarno',
                '0813-5566-7788',
                'IJOP-503/007/HIBAH/2022',
                120_000_000,
                'Pengadaan peralatan olahraga prestasi',
            ),
            self::baris(
                'Masjid Agung An-Nur',
                'Jl. Raya Ngadiluwih No. 1',
                'Ngadiluwih',
                'Ngadiluwih',
                'KH. Abdul Ghofur',
                '0812-7777-8888',
                'SKT-503/008/HIBAH/2025',
                300_000_000,
                'Renovasi menara dan penambahan ruang kelas',
            ),
            self::baris(
                'Musholla Nurul Huda',
                'Jl. Desa Gurah No. 9',
                'Gurah',
                'Gurah',
                'H. Ahmad Dahlan',
                '0813-1111-2222',
                'IJOP-503/009/HIBAH/2025',
                25_000_000,
                'Renovasi lantai dan penggantian kusen',
            ),
            self::baris(
                'Masjid Baitul Muttaqin',
                'Jl. Raya Kandangan No. 17',
                'Kandangan',
                'Kandangan',
                'H. Zainal Abidin',
                '0812-3333-4444',
                'SKT-503/010/HIBAH/2026',
                180_000_000,
                'Pembangunan aula serbaguna',
            ),
            self::baris(
                'Gereja GKJW Wates',
                'Jl. Desa Wates No. 4',
                'Wates',
                'Wates',
                'Pdt. Maria Lestari',
                '0815-9090-1010',
                'SKT-503/011/HIBAH/2026',
                90_000_000,
                'Renovasi ruang ibadah dan pastori',
            ),
            self::baris(
                'Masjid Al-Mubarok',
                'Jl. Raya Kayen Kidul No. 6',
                'Kayen Kidul',
                'Kayen Kidul',
                'H. Mudjiono',
                '0812-5656-3434',
                'IJOP-503/012/HIBAH/2026',
                110_000_000,
                'Renovasi pagar dan tempat wudhu',
            ),
            self::baris(
                'Musholla Al-Amin',
                'Jl. Desa Kepung No. 2',
                'Kepung',
                'Kepung',
                'H. Samsul Hadi',
                '0813-7878-9090',
                'SKT-503/013/HIBAH/2026',
                30_000_000,
                'Pengadaan sound system dan karpet',
            ),
            self::baris(
                'Pura Agung Dharma',
                'Jl. Raya Mojo No. 11',
                'Mojo',
                'Mojo',
                'I Made Sujana',
                '0812-4545-6767',
                'IJOP-503/014/HIBAH/2025',
                55_000_000,
                'Renovasi pintu masuk dan halaman',
            ),
        ];
    }

    /**
     * Headline numbers shown above the applicant table.
     *
     * @return array{jumlah_lembaga: int, total_rab: int, jumlah_kecamatan: int, jumlah_desa: int}
     */
    public static function ringkasan(): array
    {
        $lembaga = self::daftar();

        return [
            'jumlah_lembaga' => count($lembaga),
            'total_rab' => array_sum(array_column($lembaga, 'nilai_rab')),
            'jumlah_kecamatan' => count(array_unique(array_column($lembaga, 'kecamatan'))),
            'jumlah_desa' => count(array_unique(array_column($lembaga, 'desa'))),
        ];
    }

    /**
     * @return array{nama: string, alamat: string, desa: string, kecamatan: string, ketua: string, nomor_hp: string, nomor_skt_ijop: string, nilai_rab: int, peruntukan: string, progres: int}
     */
    private static function baris(
        string $nama,
        string $alamat,
        string $desa,
        string $kecamatan,
        string $ketua,
        string $nomorHp,
        string $nomorSktIjop,
        int $nilaiRab,
        string $peruntukan,
        int $progres = 0,
    ): array {
        return [
            'nama' => $nama,
            'alamat' => $alamat,
            'desa' => $desa,
            'kecamatan' => $kecamatan,
            'ketua' => $ketua,
            'nomor_hp' => $nomorHp,
            'nomor_skt_ijop' => $nomorSktIjop,
            'nilai_rab' => $nilaiRab,
            'peruntukan' => $peruntukan,
            'progres' => $progres,
        ];
    }
}
