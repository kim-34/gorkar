<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MjenisbarangKategoriSeeder extends Seeder
{
    use MasterSeederSupport;

    public function run(): void
    {
        $now = now();

        $this->upsertMaster('mjenisbarang', [
            [
                'kode' => 'JB001',
                'nama' => 'Perlengkapan Olahraga',
                'ket' => 'Raket, bet, bola dan shuttlecock',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'JB002',
                'nama' => 'Peralatan GOR',
                'ket' => 'Net, fasilitas dan peralatan lapangan',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'JB003',
                'nama' => 'Makanan dan Minuman',
                'ket' => 'Produk konsumsi dan kafe',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'JB004',
                'nama' => 'Jasa',
                'ket' => 'Layanan nonstok',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'JB005',
                'nama' => 'Perlengkapan Kebersihan',
                'ket' => 'Perawatan dan kebersihan fasilitas',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'JB006',
                'nama' => 'Aksesoris Olahraga',
                'ket' => 'Grip, kaos kaki, dan aksesori',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['kode']);

        $this->upsertMaster('mkategori', [
            [
                'kode' => 'KT001',
                'nama' => 'Alat dan Bola Olahraga',
                'ket' => 'Raket, bet, bola, dan shuttlecock',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KT002',
                'nama' => 'Fasilitas Lapangan',
                'ket' => 'Net dan perlengkapan lapangan',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KT003',
                'nama' => 'Minuman',
                'ket' => 'Air mineral dan minuman kemasan',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KT004',
                'nama' => 'Jasa Operasional',
                'ket' => 'Perawatan dan kebersihan GOR',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KT005',
                'nama' => 'Perlengkapan Kebersihan',
                'ket' => 'Bahan kebersihan',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KT006',
                'nama' => 'Aksesoris',
                'ket' => 'Grip dan aksesori olahraga',
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['kode']);
    }
}
