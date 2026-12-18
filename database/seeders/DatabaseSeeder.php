<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data awal untuk skema berbahasa Indonesia (relasi antar tabel memakai kolom `kode`).
 *
 * Ditulis dengan DB::table() — BUKAN model Eloquent — jadi tetap jalan walaupun
 * model belum disesuaikan dengan nama tabel/kolom baru. Konsekuensinya, hal yang
 * biasanya dikerjakan model harus dilakukan manual di sini: password di-hash dengan
 * Hash::make(), dan semua nilai kode ditulis eksplisit.
 *
 * Kolom `useri`/`useru` berisi "SEEDER" untuk data yang dibuat seeder ini, atau kode
 * pengguna/admin untuk transaksi yang ceritanya dibuat oleh orang tersebut.
 *
 * Seluruh seeder dibungkus satu transaksi: kalau satu baris gagal, tidak ada data
 * yang tersimpan setengah-setengah.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->master();

           
        });
    }

    /* ============================================================
       DATA MASTER — aman untuk production (tidak berisi akun/transaksi palsu)
       ============================================================ */
    private function master(): void
    {
        $now = now();

        $gorData = [
            [
                'kode' => 'GOR-001',
                'nama' => 'GOR RA Kartini',
                'slug' => 'gor-ra-kartini',
                'slogan' => 'Lapangan indoor premium di jantung kota Solo',
                'alamat' => 'Jl. Slamet Riyadi No. 88, Surakarta, Jawa Tengah',
                'jam_operasional' => '06.00 – 23.00 setiap hari',
                'whatsapp' => '6281234567890',
                'instagram' => '@gorrakartini',
                'url_peta' => 'https://maps.google.com/?q=Surakarta',
                'gambar_utama' => 'images/venues/gor-ra-kartini-hero.jpg',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GOR-002',
                'nama' => 'GOR Prime Arena',
                'slug' => 'gor-prime-arena',
                'slogan' => 'Venue keluarga dengan café dan area komunitas',
                'alamat' => 'Jl. Ahmad Yani No. 15, Surakarta, Jawa Tengah',
                'jam_operasional' => '07.00 – 22.00 setiap hari',
                'whatsapp' => '6281298765432',
                'instagram' => '@primearena.gor',
                'url_peta' => 'https://maps.google.com/?q=Surakarta',
                'gambar_utama' => 'images/venues/gor-prime-arena-hero.jpg',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('gor')->upsert(
            $gorData,
            ['kode'],
            [
                'nama', 'slug', 'slogan', 'alamat', 'jam_operasional',
                'whatsapp', 'instagram', 'url_peta', 'gambar_utama',
                'aktif', 'useru', 'updated_at',
            ]
        );

        $olahragaData = [
            [
                'kode' => 'tennis',
                'nama' => 'Tennis',
                'ikon' => '🎾',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'badminton',
                'nama' => 'Badminton',
                'ikon' => '🏸',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'table_tennis',
                'nama' => 'Tenis Meja',
                'ikon' => '🏓',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('olahraga')->upsert(
            $olahragaData,
            ['kode'],
            ['nama', 'ikon', 'aktif', 'useru', 'updated_at']
        );

        $lapanganData = [
            [
                'kode' => 'LAP-001', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'tennis',
                'nama' => 'Lapangan Tenis A', 'jenis_lapangan' => 'Hard court – outdoor', 'kapasitas' => '4 orang',
                'harga_per_jam' => 120000, 'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-002', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'tennis',
                'nama' => 'Lapangan Tenis B', 'jenis_lapangan' => 'Hard court – outdoor', 'kapasitas' => '4 orang',
                'harga_per_jam' => 120000, 'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-003', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton', 'nama' => 'Court 01',
                'jenis_lapangan' => 'Vinyl – indoor', 'kapasitas' => '4 orang', 'harga_per_jam' => 45000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-004', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton', 'nama' => 'Court 02',
                'jenis_lapangan' => 'Vinyl – indoor', 'kapasitas' => '4 orang', 'harga_per_jam' => 45000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-005', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton', 'nama' => 'Court 03',
                'jenis_lapangan' => 'Vinyl – indoor', 'kapasitas' => '4 orang', 'harga_per_jam' => 50000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-006', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'table_tennis', 'nama' => 'Meja 01',
                'jenis_lapangan' => null, 'kapasitas' => '4 orang', 'harga_per_jam' => 20000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-007', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'table_tennis', 'nama' => 'Meja 02',
                'jenis_lapangan' => null, 'kapasitas' => '4 orang', 'harga_per_jam' => 20000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-008', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'tennis',
                'nama' => 'Lapangan Tenis 1', 'jenis_lapangan' => 'Clay court – outdoor', 'kapasitas' => '4 orang',
                'harga_per_jam' => 100000, 'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-009', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'badminton', 'nama' => 'Court A',
                'jenis_lapangan' => 'Karpet – indoor', 'kapasitas' => '4 orang', 'harga_per_jam' => 40000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-010', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'badminton', 'nama' => 'Court B',
                'jenis_lapangan' => 'Karpet – indoor', 'kapasitas' => '4 orang', 'harga_per_jam' => 40000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-011', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'table_tennis', 'nama' => 'Meja 01',
                'jenis_lapangan' => null, 'kapasitas' => '4 orang', 'harga_per_jam' => 18000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-012', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'table_tennis', 'nama' => 'Meja 02',
                'jenis_lapangan' => null, 'kapasitas' => '4 orang', 'harga_per_jam' => 18000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
        ];

        DB::table('lapangan')->upsert(
            $lapanganData,
            ['kode'],
            [
                'kode_gor', 'kode_olahraga', 'nama', 'jenis_lapangan', 'kapasitas',
                'harga_per_jam', 'jam_buka', 'jam_tutup', 'aktif', 'useru', 'updated_at',
            ]
        );

        $barangSewaData = [
            [
                'kode' => 'BRG-001', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton',
                'nama' => 'Sewa Raket Badminton', 'satuan' => null, 'harga_sewa' => null, 'harga_beli' => null,
                'stok' => 0, 'punya_varian' => true, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-002', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton', 'nama' => 'Shuttlecock',
                'satuan' => 'tube isi 12', 'harga_sewa' => 35000, 'harga_beli' => 45000, 'stok' => 50,
                'punya_varian' => false, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-003', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'tennis',
                'nama' => 'Sewa Raket Tenis', 'satuan' => null, 'harga_sewa' => null, 'harga_beli' => null,
                'stok' => 0, 'punya_varian' => true, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-004', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'tennis', 'nama' => 'Bola Tenis',
                'satuan' => 'tube isi 3', 'harga_sewa' => 25000, 'harga_beli' => 35000, 'stok' => 30,
                'punya_varian' => false, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-005', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'table_tennis',
                'nama' => 'Sewa Bet Tenis Meja', 'satuan' => 'unit', 'harga_sewa' => 8000, 'harga_beli' => null,
                'stok' => 15, 'punya_varian' => false, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-006', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'table_tennis',
                'nama' => 'Bola Pingpong', 'satuan' => '3 pcs', 'harga_sewa' => 5000, 'harga_beli' => 8000,
                'stok' => 40, 'punya_varian' => false, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-007', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'badminton',
                'nama' => 'Sewa Raket Badminton', 'satuan' => null, 'harga_sewa' => null, 'harga_beli' => null,
                'stok' => 0, 'punya_varian' => true, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-008', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'badminton', 'nama' => 'Shuttlecock',
                'satuan' => 'tube isi 12', 'harga_sewa' => 30000, 'harga_beli' => 40000, 'stok' => 35,
                'punya_varian' => false, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-009', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'tennis',
                'nama' => 'Sewa Raket Tenis', 'satuan' => null, 'harga_sewa' => null, 'harga_beli' => null,
                'stok' => 0, 'punya_varian' => true, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-010', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'table_tennis',
                'nama' => 'Sewa Bet Tenis Meja', 'satuan' => 'unit', 'harga_sewa' => 7000, 'harga_beli' => null,
                'stok' => 10, 'punya_varian' => false, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ];

        DB::table('barang_sewa')->upsert(
            $barangSewaData,
            ['kode'],
            [
                'kode_gor', 'kode_olahraga', 'nama', 'satuan', 'harga_sewa',
                'harga_beli', 'stok', 'punya_varian', 'aktif', 'useru', 'updated_at',
            ]
        );
         DB::table('acara')->insert([
            [
                'kode' => 'ACR-001', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton',
                'judul' => 'Badminton Open Tournament', 'tanggal_acara' => now()->addDays(30)->toDateString(),
                'deskripsi' => 'Turnamen ganda campuran, terbuka untuk umum. Total hadiah Rp5.000.000.',
                'gambar_poster' => null, 'total_hadiah' => 5000000, 'biaya_pendaftaran' => null,
                'diterbitkan' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'ACR-002', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'tennis',
                'judul' => 'Tennis Friendly Match', 'tanggal_acara' => now()->addDays(26)->toDateString(),
                'deskripsi' => 'Sesi tanding santai untuk pemain level pemula–menengah.', 'gambar_poster' => null,
                'total_hadiah' => null, 'biaya_pendaftaran' => null, 'diterbitkan' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'ACR-003', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'table_tennis',
                'judul' => 'Komunitas Tenis Meja Weekend', 'tanggal_acara' => now()->addDays(18)->toDateString(),
                'deskripsi' => 'Main bareng komunitas, gratis untuk anggota terdaftar.', 'gambar_poster' => null,
                'total_hadiah' => null, 'biaya_pendaftaran' => null, 'diterbitkan' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }
}