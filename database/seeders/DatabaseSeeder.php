<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
            $this->akunDemo();
            $this->transaksi();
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
                'nama',
                'slug',
                'slogan',
                'alamat',
                'jam_operasional',
                'whatsapp',
                'instagram',
                'url_peta',
                'gambar_utama',
                'aktif',
                'useru',
                'updated_at',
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
                'kode' => 'LAP-001',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'tennis',
                'nama' => 'Lapangan Tenis A',
                'jenis_lapangan' => 'Hard court – outdoor',
                'kapasitas' => '4 orang',
                'harga_per_jam' => 120000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-002',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'tennis',
                'nama' => 'Lapangan Tenis B',
                'jenis_lapangan' => 'Hard court – outdoor',
                'kapasitas' => '4 orang',
                'harga_per_jam' => 120000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-003',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'badminton',
                'nama' => 'Court 01',
                'jenis_lapangan' => 'Vinyl – indoor',
                'kapasitas' => '4 orang',
                'harga_per_jam' => 45000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-004',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'badminton',
                'nama' => 'Court 02',
                'jenis_lapangan' => 'Vinyl – indoor',
                'kapasitas' => '4 orang',
                'harga_per_jam' => 45000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-005',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'badminton',
                'nama' => 'Court 03',
                'jenis_lapangan' => 'Vinyl – indoor',
                'kapasitas' => '4 orang',
                'harga_per_jam' => 50000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-006',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'table_tennis',
                'nama' => 'Meja 01',
                'jenis_lapangan' => null,
                'kapasitas' => '4 orang',
                'harga_per_jam' => 20000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-007',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'table_tennis',
                'nama' => 'Meja 02',
                'jenis_lapangan' => null,
                'kapasitas' => '4 orang',
                'harga_per_jam' => 20000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-008',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'tennis',
                'nama' => 'Lapangan Tenis 1',
                'jenis_lapangan' => 'Clay court – outdoor',
                'kapasitas' => '4 orang',
                'harga_per_jam' => 100000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-009',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'badminton',
                'nama' => 'Court A',
                'jenis_lapangan' => 'Karpet – indoor',
                'kapasitas' => '4 orang',
                'harga_per_jam' => 40000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-010',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'badminton',
                'nama' => 'Court B',
                'jenis_lapangan' => 'Karpet – indoor',
                'kapasitas' => '4 orang',
                'harga_per_jam' => 40000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-011',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'table_tennis',
                'nama' => 'Meja 01',
                'jenis_lapangan' => null,
                'kapasitas' => '4 orang',
                'harga_per_jam' => 18000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-012',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'table_tennis',
                'nama' => 'Meja 02',
                'jenis_lapangan' => null,
                'kapasitas' => '4 orang',
                'harga_per_jam' => 18000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '23:00:00',
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('lapangan')->upsert(
            $lapanganData,
            ['kode'],
            [
                'kode_gor',
                'kode_olahraga',
                'nama',
                'jenis_lapangan',
                'kapasitas',
                'harga_per_jam',
                'jam_buka',
                'jam_tutup',
                'aktif',
                'useru',
                'updated_at',
            ]
        );

        $barangSewaData = [
            [
                'kode' => 'BRG-001',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'badminton',
                'nama' => 'Sewa Raket Badminton',
                'satuan' => null,
                'harga_sewa' => null,
                'harga_beli' => null,
                'stok' => 0,
                'punya_varian' => true,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-002',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'badminton',
                'nama' => 'Shuttlecock',
                'satuan' => 'tube isi 12',
                'harga_sewa' => 35000,
                'harga_beli' => 45000,
                'stok' => 50,
                'punya_varian' => false,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-003',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'tennis',
                'nama' => 'Sewa Raket Tenis',
                'satuan' => null,
                'harga_sewa' => null,
                'harga_beli' => null,
                'stok' => 0,
                'punya_varian' => true,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-004',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'tennis',
                'nama' => 'Bola Tenis',
                'satuan' => 'tube isi 3',
                'harga_sewa' => 25000,
                'harga_beli' => 35000,
                'stok' => 30,
                'punya_varian' => false,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-005',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'table_tennis',
                'nama' => 'Sewa Bet Tenis Meja',
                'satuan' => 'unit',
                'harga_sewa' => 8000,
                'harga_beli' => null,
                'stok' => 15,
                'punya_varian' => false,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-006',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'table_tennis',
                'nama' => 'Bola Pingpong',
                'satuan' => '3 pcs',
                'harga_sewa' => 5000,
                'harga_beli' => 8000,
                'stok' => 40,
                'punya_varian' => false,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-007',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'badminton',
                'nama' => 'Sewa Raket Badminton',
                'satuan' => null,
                'harga_sewa' => null,
                'harga_beli' => null,
                'stok' => 0,
                'punya_varian' => true,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-008',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'badminton',
                'nama' => 'Shuttlecock',
                'satuan' => 'tube isi 12',
                'harga_sewa' => 30000,
                'harga_beli' => 40000,
                'stok' => 35,
                'punya_varian' => false,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-009',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'tennis',
                'nama' => 'Sewa Raket Tenis',
                'satuan' => null,
                'harga_sewa' => null,
                'harga_beli' => null,
                'stok' => 0,
                'punya_varian' => true,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'BRG-010',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'table_tennis',
                'nama' => 'Sewa Bet Tenis Meja',
                'satuan' => 'unit',
                'harga_sewa' => 7000,
                'harga_beli' => null,
                'stok' => 10,
                'punya_varian' => false,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('barang_sewa')->upsert(
            $barangSewaData,
            ['kode'],
            [
                'kode_gor',
                'kode_olahraga',
                'nama',
                'satuan',
                'harga_sewa',
                'harga_beli',
                'stok',
                'punya_varian',
                'aktif',
                'useru',
                'updated_at',
            ]
        );
        DB::table('varian_barang_sewa')->insert([
            [
                'kode' => 'VAR-001', 'kode_barang_sewa' => 'BRG-001', 'nama_varian' => 'Dewasa',
                'harga_sewa' => 10000, 'stok' => 20, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'VAR-002', 'kode_barang_sewa' => 'BRG-001', 'nama_varian' => 'Anak-anak',
                'harga_sewa' => 7000, 'stok' => 10, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'VAR-003', 'kode_barang_sewa' => 'BRG-003', 'nama_varian' => 'Dewasa',
                'harga_sewa' => 15000, 'stok' => 12, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'VAR-004', 'kode_barang_sewa' => 'BRG-003', 'nama_varian' => 'Anak-anak',
                'harga_sewa' => 10000, 'stok' => 6, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'VAR-005', 'kode_barang_sewa' => 'BRG-007', 'nama_varian' => 'Dewasa', 'harga_sewa' => 8000,
                'stok' => 15, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'VAR-006', 'kode_barang_sewa' => 'BRG-007', 'nama_varian' => 'Anak-anak',
                'harga_sewa' => 6000, 'stok' => 8, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'VAR-007', 'kode_barang_sewa' => 'BRG-009', 'nama_varian' => 'Dewasa',
                'harga_sewa' => 12000, 'stok' => 10, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'VAR-008', 'kode_barang_sewa' => 'BRG-009', 'nama_varian' => 'Anak-anak',
                'harga_sewa' => 8000, 'stok' => 5, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('acara')->insert([
            [
                'kode' => 'ACR-001',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'badminton',
                'judul' => 'Badminton Open Tournament',
                'tanggal_acara' => now()->addDays(30)->toDateString(),
                'deskripsi' => 'Turnamen ganda campuran, terbuka untuk umum. Total hadiah Rp5.000.000.',
                'gambar_poster' => null,
                'total_hadiah' => 5000000,
                'biaya_pendaftaran' => null,
                'diterbitkan' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'ACR-002',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'tennis',
                'judul' => 'Tennis Friendly Match',
                'tanggal_acara' => now()->addDays(26)->toDateString(),
                'deskripsi' => 'Sesi tanding santai untuk pemain level pemula–menengah.',
                'gambar_poster' => null,
                'total_hadiah' => null,
                'biaya_pendaftaran' => null,
                'diterbitkan' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'ACR-003',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'table_tennis',
                'judul' => 'Komunitas Tenis Meja Weekend',
                'tanggal_acara' => now()->addDays(18)->toDateString(),
                'deskripsi' => 'Main bareng komunitas, gratis untuk anggota terdaftar.',
                'gambar_poster' => null,
                'total_hadiah' => null,
                'biaya_pendaftaran' => null,
                'diterbitkan' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
        DB::table('klub')->insert([
            [
                'kode' => 'KLB-001',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'badminton',
                'nama' => 'Akademi Badminton Solo Muda',
                'foto' => null,
                'tingkat' => 'Anak-anak & Remaja (8–17 tahun)',
                'jadwal' => 'Selasa & Kamis, 16.00–18.00',
                'deskripsi' => 'Latihan rutin untuk pemula hingga menengah.',
                'iuran_bulanan' => 250000,
                'kuota' => 30,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KLB-002',
                'kode_gor' => 'GOR-001',
                'kode_olahraga' => 'tennis',
                'nama' => 'Akademi Tenis Junior Solo',
                'foto' => null,
                'tingkat' => 'Anak-anak (6–14 tahun)',
                'jadwal' => 'Minggu, 07.00–09.00',
                'deskripsi' => 'Klub latihan rutin untuk anak-anak, fokus teknik dasar & footwork.',
                'iuran_bulanan' => 300000,
                'kuota' => 20,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KLB-003',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'badminton',
                'nama' => 'Klub Badminton Keluarga Prime',
                'foto' => null,
                'tingkat' => 'Umum & Keluarga (segala usia)',
                'jadwal' => 'Jumat, 19.00–21.00',
                'deskripsi' => 'Sesi latihan santai untuk keluarga, cocok untuk pemula.',
                'iuran_bulanan' => 150000,
                'kuota' => 25,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KLB-004',
                'kode_gor' => 'GOR-002',
                'kode_olahraga' => 'table_tennis',
                'nama' => 'Komunitas Tenis Meja Weekend',
                'foto' => null,
                'tingkat' => 'Umum (segala usia)',
                'jadwal' => 'Sabtu & Minggu, 09.00–11.00',
                'deskripsi' => 'Main bareng komunitas setiap akhir pekan, terbuka untuk semua level.',
                'iuran_bulanan' => null,
                'kuota' => null,
                'aktif' => true,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $menu = [
            // kode, kode_gor, nama, kategori, harga
            ['MNU-001', 'GOR-001', 'Kopi Susu Gula Aren', 'Minuman', 18000],
            ['MNU-002', 'GOR-001', 'Pisang Goreng Keju', 'Snack', 22000],
            ['MNU-003', 'GOR-001', 'Nasi Ayam Geprek', 'Makanan', 28000],
            ['MNU-004', 'GOR-002', 'Es Teh Tarik', 'Minuman', 12000],
            ['MNU-005', 'GOR-002', 'Kentang Goreng', 'Snack', 20000],
        ];

        DB::table('menu_kafe')->insert(array_map(fn (array $m) => [
            'kode' => $m[0],
            'kode_gor' => $m[1],
            'nama' => $m[2],
            'kategori' => $m[3],
            'harga' => $m[4],
            'foto' => null,
            'tersedia' => true,
            'useri' => 'SEEDER',
            'useru' => 'SEEDER',
        ], $menu));
    }

    private function akunDemo(): void
    {
        $now = now();
        $sandiAdmin = Hash::make('admin123');
        $sandiPengguna = Hash::make('demo123');

        // DB::table('admin')->insert([
        //     // Super admin — akses semua GOR
        //     [
        //         'kode' => 'ADM-001', 'kode_gor' => null, 'nama' => 'Super Admin', 'email' => 'admin@gor.test',
        //         'kata_sandi' => $sandiAdmin, 'peran' => 'super_admin', 'aktif' => true, 'token_ingat' => null,
        //         'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
        //     ],
        //     // Admin khusus GOR Prime Arena
        //     [
        //         'kode' => 'ADM-002', 'kode_gor' => 'GOR-002', 'nama' => 'Admin Prime Arena',
        //         'email' => 'admin.prime@gor.test', 'kata_sandi' => $sandiAdmin, 'peran' => 'venue_admin',
        //         'aktif' => true, 'token_ingat' => null, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
        //         'created_at' => $now, 'updated_at' => $now,
        //     ],
        // ]);

        DB::table('pengguna')->insert([
            [
                'kode' => 'PGN-001', 'nama' => 'Budi Santoso', 'email' => 'demo@gor.test',
                'telepon' => '081234567890', 'kata_sandi' => $sandiPengguna, 'email_terverifikasi_pada' => $now,
                'token_ingat' => null, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'PGN-002', 'nama' => 'Siti Rahayu', 'email' => 'siti@gor.test', 'telepon' => '081298765432',
                'kata_sandi' => $sandiPengguna, 'email_terverifikasi_pada' => $now, 'token_ingat' => null,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PGN-003', 'nama' => 'Andi Wijaya', 'email' => 'andi@gor.test', 'telepon' => '081211112222',
                'kata_sandi' => $sandiPengguna, 'email_terverifikasi_pada' => $now, 'token_ingat' => null,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PGN-004', 'nama' => 'Rina Kartika', 'email' => 'rina@gor.test',
                'telepon' => '081233334444', 'kata_sandi' => $sandiPengguna, 'email_terverifikasi_pada' => $now,
                'token_ingat' => null, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
    private function transaksi():void
    {
        $now = now();
        DB::table('pesanan_barang')->insert([
            // Budi — 2 raket badminton dewasa + 1 shuttlecock (sewa)
            [
                'kode' => 'PSB-0001', 'kode_pengguna' => 'PGN-001', 'kode_gor' => 'GOR-001', 'total_harga' => 55000,
                'status' => 'pending', 'dibatalkan_pada' => null, 'useri' => 'PGN-001', 'useru' => 'PGN-001',
                'created_at' => $now, 'updated_at' => $now,
            ],
            // Siti — beli 1 tube shuttlecock
            [
                'kode' => 'PSB-0002', 'kode_pengguna' => 'PGN-002', 'kode_gor' => 'GOR-001', 'total_harga' => 45000,
                'status' => 'completed', 'dibatalkan_pada' => null, 'useri' => 'PGN-002', 'useru' => 'PGN-002',
                'created_at' => $now, 'updated_at' => $now,
            ],
            // Andi — dibatalkan
            [
                'kode' => 'PSB-0003', 'kode_pengguna' => 'PGN-003', 'kode_gor' => 'GOR-002', 'total_harga' => 48000,
                'status' => 'cancelled', 'dibatalkan_pada' => $now, 'useri' => 'PGN-003', 'useru' => 'PGN-003',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('detail_pesanan_barang')->insert([
            [
                'kode' => 'DPB-0001', 'kode_pesanan_barang' => 'PSB-0001', 'kode_barang_sewa' => 'BRG-001',
                'kode_varian_barang_sewa' => 'VAR-001', 'jenis_transaksi' => 'rent',
                'nama_barang' => 'Sewa Raket Badminton (Dewasa)', 'harga_satuan' => 10000, 'jumlah' => 2,
                'subtotal' => 20000, 'useri' => 'PGN-001', 'useru' => 'PGN-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'DPB-0002', 'kode_pesanan_barang' => 'PSB-0001', 'kode_barang_sewa' => 'BRG-002',
                'kode_varian_barang_sewa' => null, 'jenis_transaksi' => 'rent',
                'nama_barang' => 'Shuttlecock (tube isi 12)', 'harga_satuan' => 35000, 'jumlah' => 1,
                'subtotal' => 35000, 'useri' => 'PGN-001', 'useru' => 'PGN-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'DPB-0003', 'kode_pesanan_barang' => 'PSB-0002', 'kode_barang_sewa' => 'BRG-002',
                'kode_varian_barang_sewa' => null, 'jenis_transaksi' => 'purchase',
                'nama_barang' => 'Shuttlecock (tube isi 12)', 'harga_satuan' => 45000, 'jumlah' => 1,
                'subtotal' => 45000, 'useri' => 'PGN-002', 'useru' => 'PGN-002', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'DPB-0004', 'kode_pesanan_barang' => 'PSB-0003', 'kode_barang_sewa' => 'BRG-007',
                'kode_varian_barang_sewa' => 'VAR-005', 'jenis_transaksi' => 'rent',
                'nama_barang' => 'Sewa Raket Badminton (Dewasa)', 'harga_satuan' => 8000, 'jumlah' => 1,
                'subtotal' => 8000, 'useri' => 'PGN-003', 'useru' => 'PGN-003', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'DPB-0005', 'kode_pesanan_barang' => 'PSB-0003', 'kode_barang_sewa' => 'BRG-008',
                'kode_varian_barang_sewa' => null, 'jenis_transaksi' => 'purchase',
                'nama_barang' => 'Shuttlecock (tube isi 12)', 'harga_satuan' => 40000, 'jumlah' => 1,
                'subtotal' => 40000, 'useri' => 'PGN-003', 'useru' => 'PGN-003', 'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('pesanan_kafe')->insert([
            // Budi — 2 kopi + 1 pisang goreng
            [
                'kode' => 'PSK-0001', 'kode_pengguna' => 'PGN-001', 'kode_gor' => 'GOR-001', 'total_harga' => 58000,
                'status' => 'completed', 'dibatalkan_pada' => null, 'useri' => 'PGN-001', 'useru' => 'PGN-001',
                'created_at' => $now, 'updated_at' => $now,
            ],
            // Siti — nasi ayam geprek
            [
                'kode' => 'PSK-0002', 'kode_pengguna' => 'PGN-002', 'kode_gor' => 'GOR-001', 'total_harga' => 28000,
                'status' => 'pending', 'dibatalkan_pada' => null, 'useri' => 'PGN-002', 'useru' => 'PGN-002',
                'created_at' => $now, 'updated_at' => $now,
            ],
            // Rina — dibatalkan
            [
                'kode' => 'PSK-0003', 'kode_pengguna' => 'PGN-004', 'kode_gor' => 'GOR-002', 'total_harga' => 44000,
                'status' => 'cancelled', 'dibatalkan_pada' => $now, 'useri' => 'PGN-004', 'useru' => 'PGN-004',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
        DB::table('detail_pesanan_kafe')->insert([
            [
                'kode' => 'DPK-0001', 'kode_pesanan_kafe' => 'PSK-0001', 'kode_menu_kafe' => 'MNU-001',
                'nama_menu' => 'Kopi Susu Gula Aren', 'harga_satuan' => 18000, 'jumlah' => 2, 'subtotal' => 36000,
                'useri' => 'PGN-001', 'useru' => 'PGN-001', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'DPK-0002', 'kode_pesanan_kafe' => 'PSK-0001', 'kode_menu_kafe' => 'MNU-002',
                'nama_menu' => 'Pisang Goreng Keju', 'harga_satuan' => 22000, 'jumlah' => 1, 'subtotal' => 22000,
                'useri' => 'PGN-001', 'useru' => 'PGN-001', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'DPK-0003', 'kode_pesanan_kafe' => 'PSK-0002', 'kode_menu_kafe' => 'MNU-003',
                'nama_menu' => 'Nasi Ayam Geprek', 'harga_satuan' => 28000, 'jumlah' => 1, 'subtotal' => 28000,
                'useri' => 'PGN-002', 'useru' => 'PGN-002', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'DPK-0004', 'kode_pesanan_kafe' => 'PSK-0003', 'kode_menu_kafe' => 'MNU-004',
                'nama_menu' => 'Es Teh Tarik', 'harga_satuan' => 12000, 'jumlah' => 2, 'subtotal' => 24000,
                'useri' => 'PGN-004', 'useru' => 'PGN-004', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'DPK-0005', 'kode_pesanan_kafe' => 'PSK-0003', 'kode_menu_kafe' => 'MNU-005',
                'nama_menu' => 'Kentang Goreng', 'harga_satuan' => 20000, 'jumlah' => 1, 'subtotal' => 20000,
                'useri' => 'PGN-004', 'useru' => 'PGN-004', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }
}
