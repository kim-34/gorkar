<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MbarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'kode' => 'BRG001',
                'Nama' => 'Raket Badminton',
                'ref_jenisbarang' => 'JB001',
                'ref_mkategori' => 'KT001',
                'ket' => 'Raket badminton untuk penyewaan dan operasional GOR',
                'foto' => 'barang/raket-badminton.jpg',
                'reguler' => true,
                'nonstok' => false,
            ],
            [
                'kode' => 'BRG002',
                'Nama' => 'Shuttlecock',
                'ref_jenisbarang' => 'JB001',
                'ref_mkategori' => 'KT001',
                'ket' => 'Shuttlecock untuk permainan badminton',
                'foto' => 'barang/shuttlecock.jpg',
                'reguler' => true,
                'nonstok' => false,
            ],
            [
                'kode' => 'BRG003',
                'Nama' => 'Bola Tenis',
                'ref_jenisbarang' => 'JB001',
                'ref_mkategori' => 'KT001',
                'ket' => 'Bola tenis untuk latihan dan pertandingan',
                'foto' => 'barang/bola-tenis.jpg',
                'reguler' => true,
                'nonstok' => false,
            ],
            [
                'kode' => 'BRG004',
                'Nama' => 'Raket Tenis',
                'ref_jenisbarang' => 'JB001',
                'ref_mkategori' => 'KT001',
                'ket' => 'Raket tenis lapangan',
                'foto' => 'barang/raket-tenis.jpg',
                'reguler' => true,
                'nonstok' => false,
            ],
            [
                'kode' => 'BRG005',
                'Nama' => 'Bet Tenis Meja',
                'ref_jenisbarang' => 'JB001',
                'ref_mkategori' => 'KT001',
                'ket' => 'Bet untuk permainan tenis meja',
                'foto' => 'barang/bet-tenis-meja.jpg',
                'reguler' => true,
                'nonstok' => false,
            ],
            [
                'kode' => 'BRG006',
                'Nama' => 'Bola Tenis Meja',
                'ref_jenisbarang' => 'JB001',
                'ref_mkategori' => 'KT001',
                'ket' => 'Bola pingpong untuk permainan tenis meja',
                'foto' => 'barang/bola-pingpong.jpg',
                'reguler' => true,
                'nonstok' => false,
            ],
            [
                'kode' => 'BRG007',
                'Nama' => 'Net Badminton',
                'ref_jenisbarang' => 'JB002',
                'ref_mkategori' => 'KT002',
                'ket' => 'Net lapangan badminton',
                'foto' => 'barang/net-badminton.jpg',
                'reguler' => false,
                'nonstok' => false,
            ],
            [
                'kode' => 'BRG008',
                'Nama' => 'Air Mineral',
                'ref_jenisbarang' => 'JB003',
                'ref_mkategori' => 'KT003',
                'ket' => 'Air mineral kemasan untuk kebutuhan GOR',
                'foto' => 'barang/air-mineral.jpg',
                'reguler' => true,
                'nonstok' => false,
            ],
            [
                'kode' => 'BRG009',
                'Nama' => 'Jasa Perawatan Lapangan',
                'ref_jenisbarang' => 'JB004',
                'ref_mkategori' => 'KT004',
                'ket' => 'Jasa perawatan dan pemeliharaan lapangan olahraga',
                'foto' => '',
                'reguler' => false,
                'nonstok' => true,
            ],
            [
                'kode' => 'BRG010',
                'Nama' => 'Jasa Kebersihan GOR',
                'ref_jenisbarang' => 'JB004',
                'ref_mkategori' => 'KT004',
                'ket' => 'Jasa kebersihan area lapangan dan fasilitas GOR',
                'foto' => '',
                'reguler' => false,
                'nonstok' => true,
            ],
        ];

        foreach ($data as $item) {
            DB::table('mbarang')->updateOrInsert(
                ['kode' => $item['kode']],
                array_merge($item, [
                    'useri' => 'ADMIN',
                    'useru' => 'ADMIN',
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
