<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MjenisbarangKategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mjenisbarang')->insert([
            [
                'kode' => 'JB001',
                'nama' => 'Elektronik',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB002',
                'nama' => 'Komputer dan Aksesoris',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB003',
                'nama' => 'Peralatan Kantor',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB004',
                'nama' => 'Alat Tulis Kantor',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB005',
                'nama' => 'Furniture',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB006',
                'nama' => 'Peralatan Kebersihan',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB007',
                'nama' => 'Peralatan Listrik',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB008',
                'nama' => 'Peralatan Bangunan',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB009',
                'nama' => 'Kendaraan',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'JB010',
                'nama' => 'Peralatan Olahraga',
                'useri' => 'admin',
                'useru' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('mkategori')->insert([
            [
                'kode' => 'KT001',
                'nama' => 'Elektronik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT002',
                'nama' => 'Komputer dan Aksesoris',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT003',
                'nama' => 'Peralatan Kantor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT004',
                'nama' => 'Alat Tulis Kantor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT005',
                'nama' => 'Furniture',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT006',
                'nama' => 'Peralatan Kebersihan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT007',
                'nama' => 'Peralatan Listrik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT008',
                'nama' => 'Peralatan Bangunan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT009',
                'nama' => 'Kendaraan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KT010',
                'nama' => 'Peralatan Olahraga',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
