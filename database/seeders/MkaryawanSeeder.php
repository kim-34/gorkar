<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/* Data fiktif tetap; NIK diawali 0000, bukan NIK KTP asli. */
class MkaryawanSeeder extends Seeder
{
    use MasterSeederSupport;

    public function run(): void
    {
        $now = now();

        $this->upsertMaster('mkaryawan', [
            [
                'nik' => '0000000000000001',
                'nama' => 'Karyawan Demo Pusat',
                'tempatlahir' => 'Surakarta',
                'tgllahir' => '1990-05-10',
                'kelamin' => 'Laki-laki',
                'ref_magama' => 'Islam',
                'phone' => '080000000001',
                'tglmasuk' => '2019-01-02',
                'tglangkat' => '2020-01-02',
                'void' => false,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nik' => '0000000000000002',
                'nama' => 'Karyawan Demo Prime',
                'tempatlahir' => 'Surakarta',
                'tgllahir' => '1995-08-12',
                'kelamin' => 'Perempuan',
                'ref_magama' => 'Kristen',
                'phone' => '080000000002',
                'tglmasuk' => '2021-02-01',
                'tglangkat' => '2022-02-01',
                'void' => false,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nik' => '0000000000000003',
                'nama' => 'Karyawan Demo Kartini',
                'tempatlahir' => 'Sukoharjo',
                'tgllahir' => '1993-06-20',
                'kelamin' => 'Laki-laki',
                'ref_magama' => 'Islam',
                'phone' => '080000000003',
                'tglmasuk' => '2021-03-01',
                'tglangkat' => '2022-03-01',
                'void' => false,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nik' => '0000000000000004',
                'nama' => 'Kasir Demo Kartini',
                'tempatlahir' => 'Karanganyar',
                'tgllahir' => '1999-11-01',
                'kelamin' => 'Perempuan',
                'ref_magama' => 'Kristen',
                'phone' => '080000000004',
                'tglmasuk' => '2024-01-01',
                'tglangkat' => null,
                'void' => false,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nik' => '0000000000000005',
                'nama' => 'Kasir Demo Prime',
                'tempatlahir' => 'Surakarta',
                'tgllahir' => '1998-10-11',
                'kelamin' => 'Laki-laki',
                'ref_magama' => 'Islam',
                'phone' => '080000000005',
                'tglmasuk' => '2024-02-01',
                'tglangkat' => null,
                'void' => false,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nik' => '0000000000000006',
                'nama' => 'Petugas Gudang Demo',
                'tempatlahir' => 'Surakarta',
                'tgllahir' => '1997-09-21',
                'kelamin' => 'Laki-laki',
                'ref_magama' => 'Kristen',
                'phone' => '080000000006',
                'tglmasuk' => '2023-01-01',
                'tglangkat' => '2024-01-01',
                'void' => false,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['nik']);
    }
}
