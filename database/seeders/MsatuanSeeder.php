<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MsatuanSeeder extends Seeder
{
    use MasterSeederSupport;

    public function run(): void
    {
        $now = now();

        $this->upsertMaster('msatuan', [
            [
                'kode' => 'PCS',
                'nama' => 'Pieces',
                'ket' => 'Satuan buah/pcs',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BOX',
                'nama' => 'Box',
                'ket' => 'Kemasan dus/kotak',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'PACK',
                'nama' => 'Pack',
                'ket' => 'Kemasan pak',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KG',
                'nama' => 'Kilogram',
                'ket' => 'Berat kilogram',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GR',
                'nama' => 'Gram',
                'ket' => 'Berat gram',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'L',
                'nama' => 'Liter',
                'ket' => 'Volume liter',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'ML',
                'nama' => 'Mililiter',
                'ket' => 'Volume mililiter',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'POR',
                'nama' => 'Porsi',
                'ket' => 'Satuan porsi',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BTL',
                'nama' => 'Botol',
                'ket' => 'Kemasan botol',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KLG',
                'nama' => 'Kaleng',
                'ket' => 'Kemasan kaleng',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'SESI',
                'nama' => 'Sesi',
                'ket' => 'Satuan jasa per sesi',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'JAM',
                'nama' => 'Jam',
                'ket' => 'Durasi sewa per jam',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'HARI',
                'nama' => 'Hari',
                'ket' => 'Durasi sewa per hari',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'MINGGU',
                'nama' => 'Minggu',
                'ket' => 'Durasi sewa per minggu',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['kode']);
    }
}
