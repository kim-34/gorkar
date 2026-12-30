<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MagenSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('magen')->insert([
            [
                'kode' => 'GOR-002',
                'nama' => 'Agen Utama Pusat',
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GOR-001',
                'nama' => 'Agen Cabang Barat',
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'AGN-03',
                'nama' => 'Agen Cabang Timur',
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'AGN-04',
                'nama' => 'Agen Cabang Utara',
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'AGN-05',
                'nama' => 'Agen Cabang Selatan',
                'aktif' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
