<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BranchUsersSeeder extends Seeder
{
    /**
     * Seed users per cabang PT TASPEN (Persero).
     *
     * Roles:
     *  - kepala_cabang : Branch Manager / Kepala Cabang
     *  - admin         : HC & GA (Humas / Human Communication)
     *  - karyawan      : Staff umum
     *
     * Email format non-Kediri:
     *  Humas   : {kode}@taspen.co.id      e.g. 100@taspen.co.id
     *  Karyawan: {kode}.kar@taspen.co.id  e.g. 100.kar@taspen.co.id
     */
    public function run(): void
    {
        // ── Non-Kediri branches ─────────────────────────────────────────
        // 1 humas (admin) + 1 karyawan each, password "123"
        $branches = [
            ['kode' => '100', 'nama' => 'Jakarta I',          'wilayah' => 'DKI Jakarta'],
            ['kode' => '101', 'nama' => 'Bandar Lampung',     'wilayah' => 'Lampung'],
            ['kode' => '102', 'nama' => 'Bengkulu',           'wilayah' => 'Bengkulu'],
            ['kode' => '103', 'nama' => 'Palembang',          'wilayah' => 'Sumatera Selatan'],
            ['kode' => '104', 'nama' => 'Palangkaraya',       'wilayah' => 'Kalimantan Tengah'],
            ['kode' => '105', 'nama' => 'Pontianak',          'wilayah' => 'Kalimantan Barat'],
            ['kode' => '106', 'nama' => 'Pangkal Pinang',     'wilayah' => 'Bangka Belitung'],
            ['kode' => '107', 'nama' => 'Tangerang',          'wilayah' => 'Banten'],
            ['kode' => '108', 'nama' => 'Tarakan',            'wilayah' => 'Kalimantan Utara'],
            ['kode' => '109', 'nama' => 'Jakarta II',         'wilayah' => 'DKI Jakarta'],
            ['kode' => '110', 'nama' => 'Lubuk Linggau',      'wilayah' => 'Sumatera Selatan'],
            ['kode' => '200', 'nama' => 'Medan',              'wilayah' => 'Sumatera Utara'],
            ['kode' => '201', 'nama' => 'Banda Aceh',         'wilayah' => 'Aceh'],
            ['kode' => '202', 'nama' => 'Pematang Siantar',   'wilayah' => 'Sumatera Utara'],
            ['kode' => '203', 'nama' => 'Bukit Tinggi',       'wilayah' => 'Sumatera Barat'],
            ['kode' => '204', 'nama' => 'Padang',             'wilayah' => 'Sumatera Barat'],
            ['kode' => '205', 'nama' => 'Pekanbaru',          'wilayah' => 'Riau'],
            ['kode' => '206', 'nama' => 'Batam',              'wilayah' => 'Kepulauan Riau'],
            ['kode' => '207', 'nama' => 'Jambi',              'wilayah' => 'Jambi'],
            ['kode' => '208', 'nama' => 'Tanjung Pinang',     'wilayah' => 'Kepulauan Riau'],
            ['kode' => '300', 'nama' => 'Banjarmasin',        'wilayah' => 'Kalimantan Selatan'],
            ['kode' => '301', 'nama' => 'Balikpapan',         'wilayah' => 'Kalimantan Timur'],
            ['kode' => '302', 'nama' => 'Samarinda',          'wilayah' => 'Kalimantan Timur'],
            ['kode' => '303', 'nama' => 'Banjarbaru',         'wilayah' => 'Kalimantan Selatan'],
            ['kode' => '400', 'nama' => 'Semarang',           'wilayah' => 'Jawa Tengah'],
            ['kode' => '401', 'nama' => 'Surakarta',          'wilayah' => 'Jawa Tengah'],
            ['kode' => '402', 'nama' => 'Yogyakarta',         'wilayah' => 'DI Yogyakarta'],
            ['kode' => '403', 'nama' => 'Purwokerto',         'wilayah' => 'Jawa Tengah'],
            ['kode' => '404', 'nama' => 'Pati',               'wilayah' => 'Jawa Tengah'],
            ['kode' => '500', 'nama' => 'Surabaya',           'wilayah' => 'Jawa Timur'],
            ['kode' => '501', 'nama' => 'Malang',             'wilayah' => 'Jawa Timur'],
            ['kode' => '502', 'nama' => 'Jember',             'wilayah' => 'Jawa Timur'],
            ['kode' => '503', 'nama' => 'Madiun',             'wilayah' => 'Jawa Timur'],
            // 504 = Kediri → seeded separately below
            ['kode' => '505', 'nama' => 'Bojonegoro',         'wilayah' => 'Jawa Timur'],
            ['kode' => '600', 'nama' => 'Mataram',            'wilayah' => 'NTB'],
            ['kode' => '601', 'nama' => 'Kupang',             'wilayah' => 'NTT'],
            ['kode' => '602', 'nama' => 'Denpasar',           'wilayah' => 'Bali'],
            ['kode' => '603', 'nama' => 'Makassar',           'wilayah' => 'Sulawesi Selatan'],
            ['kode' => '604', 'nama' => 'Kendari',            'wilayah' => 'Sulawesi Tenggara'],
            ['kode' => '605', 'nama' => 'Palu',               'wilayah' => 'Sulawesi Tengah'],
            ['kode' => '606', 'nama' => 'Manado',             'wilayah' => 'Sulawesi Utara'],
            ['kode' => '607', 'nama' => 'Ternate',            'wilayah' => 'Maluku Utara'],
            ['kode' => '608', 'nama' => 'Ambon',              'wilayah' => 'Maluku'],
            ['kode' => '609', 'nama' => 'Jayapura',           'wilayah' => 'Papua'],
            ['kode' => '610', 'nama' => 'Sorong',             'wilayah' => 'Papua Barat'],
            ['kode' => '700', 'nama' => 'Bandung',            'wilayah' => 'Jawa Barat'],
            ['kode' => '701', 'nama' => 'Cirebon',            'wilayah' => 'Jawa Barat'],
            ['kode' => '702', 'nama' => 'Serang',             'wilayah' => 'Banten'],
            ['kode' => '703', 'nama' => 'Bogor',              'wilayah' => 'Jawa Barat'],
        ];

        $now = now();

        foreach ($branches as $branch) {
            $kode   = $branch['kode'];
            $cabang = "Cabang {$branch['nama']}";

            // 1 humas (admin / HC & GA)
            DB::table('users')->insertOrIgnore([
                'name'              => "Humas Cabang {$branch['nama']}",
                'nip'               => "HC{$kode}",
                'jabatan'           => 'HC and GA Staff',
                'cabang'            => $cabang,
                'email'             => "{$kode}@taspen.co.id",
                'role'              => 'admin',
                'email_verified_at' => $now,
                'password'          => Hash::make('123'),
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            // 1 karyawan
            DB::table('users')->insertOrIgnore([
                'name'              => "Karyawan Cabang {$branch['nama']}",
                'nip'               => "KAR{$kode}",
                'jabatan'           => 'Staff',
                'cabang'            => $cabang,
                'email'             => "{$kode}.kar@taspen.co.id",
                'role'              => 'karyawan',
                'email_verified_at' => $now,
                'password'          => Hash::make('123'),
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);
        }

        // ── Cabang Kediri (Kode 504) — Sesuai Struktur Organisasi ──────
        // Sumber: Foto struktur organisasi PT TASPEN Kantor Cabang Kediri
        $kediriUsers = [
            // ── Kepala Cabang ──
            [
                'name'    => 'Muhammad Syakhirial Yuda',
                'nip'     => '1077',
                'jabatan' => 'Branch Manager',
                'role'    => 'kepala_cabang',
                'email'   => 'syakhirial.yuda@taspen.co.id',
            ],

            // ── HC & GA (Humas) → role: admin ──
            [
                'name'    => 'Prayogo Danu Putra',
                'nip'     => '3772',
                'jabatan' => 'HC and GA Section Head',
                'role'    => 'admin',
                'email'   => 'prayogo.danu@taspen.co.id',
            ],
            [
                'name'    => 'M. Iqbal Zuhdi',
                'nip'     => '4008',
                'jabatan' => 'HC and GA Staff',
                'role'    => 'admin',
                'email'   => 'iqbal.zuhdi@taspen.co.id',
            ],
            [
                'name'    => 'Melati Kusuma Asih',
                'nip'     => '4299',
                'jabatan' => 'HC and GA Staff',
                'role'    => 'admin',
                'email'   => 'melati.kusuma@taspen.co.id',
            ],

            // ── Service Section → role: karyawan ──
            [
                'name'    => 'Sandy Pramudhita',
                'nip'     => '3200',
                'jabatan' => 'Service Section Head',
                'role'    => 'karyawan',
                'email'   => 'sandy.pramudhita@taspen.co.id',
            ],
            [
                'name'    => 'Aditya Suhardi',
                'nip'     => '3332',
                'jabatan' => 'Service Staff',
                'role'    => 'karyawan',
                'email'   => 'aditya.suhardi@taspen.co.id',
            ],
            [
                'name'    => 'Farida Sindayati',
                'nip'     => '4224',
                'jabatan' => 'Service Staff',
                'role'    => 'karyawan',
                'email'   => 'farida.sindayati@taspen.co.id',
            ],
            [
                'name'    => 'Ganisha Puspitasari',
                'nip'     => '4296',
                'jabatan' => 'Service Staff',
                'role'    => 'karyawan',
                'email'   => 'ganisha.puspitasari@taspen.co.id',
            ],
            [
                'name'    => 'Very Dwi Vasianti',
                'nip'     => '3649',
                'jabatan' => 'Service Staff',
                'role'    => 'karyawan',
                'email'   => 'very.vasianti@taspen.co.id',
            ],
            [
                'name'    => 'Oktaviany Setyowati',
                'nip'     => '3769',
                'jabatan' => 'Verification Staff',
                'role'    => 'karyawan',
                'email'   => 'oktaviany.setyowati@taspen.co.id',
            ],
            [
                'name'    => 'Kadek Saftaria Wagisuwari',
                'nip'     => '4295',
                'jabatan' => 'Service Staff',
                'role'    => 'karyawan',
                'email'   => 'kadek.wagisuwari@taspen.co.id',
            ],

            // ── Membership Section → role: karyawan ──
            [
                'name'    => 'Bachrudin Dai',
                'nip'     => '3695',
                'jabatan' => 'Membership Section Head',
                'role'    => 'karyawan',
                'email'   => 'bachrudin.dai@taspen.co.id',
            ],
            [
                'name'    => 'Kharisma Mahendra Aji S.',
                'nip'     => '5319',
                'jabatan' => 'Membership Staff',
                'role'    => 'karyawan',
                'email'   => 'kharisma.mahendra@taspen.co.id',
            ],
            [
                'name'    => 'Fakhrul Hafi Ramadhan',
                'nip'     => '4120',
                'jabatan' => 'Membership Staff',
                'role'    => 'karyawan',
                'email'   => 'fakhrul.ramadhan@taspen.co.id',
            ],
            [
                'name'    => 'Failuna Zunrotun Napsi',
                'nip'     => '3748',
                'jabatan' => 'Membership Staff',
                'role'    => 'karyawan',
                'email'   => 'failuna.napsi@taspen.co.id',
            ],

            // ── Finance Section → role: karyawan ──
            [
                'name'    => 'Eny Purwanti',
                'nip'     => '3025',
                'jabatan' => 'Finance Section Head',
                'role'    => 'karyawan',
                'email'   => 'eny.purwanti@taspen.co.id',
            ],
            [
                'name'    => 'Tutik Kalis Wiarti',
                'nip'     => '3227',
                'jabatan' => 'Finance Adm. Staff',
                'role'    => 'karyawan',
                'email'   => 'tutik.wiarti@taspen.co.id',
            ],
            [
                'name'    => 'Hajar Umi Abdillah',
                'nip'     => '4297',
                'jabatan' => 'Cash & Pension Report Verification Staff',
                'role'    => 'karyawan',
                'email'   => 'hajar.abdillah@taspen.co.id',
            ],
        ];

        foreach ($kediriUsers as $user) {
            DB::table('users')->insertOrIgnore(array_merge($user, [
                'cabang'            => 'Cabang Kediri',
                'email_verified_at' => $now,
                'password'          => Hash::make('123'),
                'created_at'        => $now,
                'updated_at'        => $now,
            ]));
        }

        $this->command->info('✅  Branch users seeded: ' . count($branches) . ' branches × 2 + 18 Kediri users');
    }
}
