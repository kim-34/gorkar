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

            // === Untuk PRODUCTION: hapus dua baris di bawah ini ===
            $this->akunDemo();
            $this->transaksiDemo();
        });

        $this->call(SettlementSchemeSeeder::class);
    }

    /* ============================================================
       DATA MASTER — aman untuk production (tidak berisi akun/transaksi palsu)
       ============================================================ */
    private function master(): void
    {
        $now = now();

        DB::table('gor')->insert([
            [
                'kode' => 'GOR-001', 'nama' => 'GOR RA Kartini', 'slug' => 'gor-ra-kartini',
                'slogan' => 'Lapangan indoor premium di jantung kota Solo',
                'alamat' => 'Jl. Slamet Riyadi No. 88, Surakarta, Jawa Tengah',
                'jam_operasional' => '06.00 – 23.00 setiap hari', 'whatsapp' => '6281234567890',
                'instagram' => '@gorrakartini', 'url_peta' => 'https://maps.google.com/?q=Surakarta',
                'gambar_utama' => 'images/venues/gor-ra-kartini-hero.jpg', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'GOR-002', 'nama' => 'GOR Prime Arena', 'slug' => 'gor-prime-arena',
                'slogan' => 'Venue keluarga dengan café dan area komunitas',
                'alamat' => 'Jl. Ahmad Yani No. 15, Surakarta, Jawa Tengah',
                'jam_operasional' => '07.00 – 22.00 setiap hari', 'whatsapp' => '6281298765432',
                'instagram' => '@primearena.gor', 'url_peta' => 'https://maps.google.com/?q=Surakarta',
                'gambar_utama' => 'images/venues/gor-prime-arena-hero.jpg', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('olahraga')->insert([
            [
                'kode' => 'tennis', 'nama' => 'Tennis', 'ikon' => '🎾', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'badminton', 'nama' => 'Badminton', 'ikon' => '🏸', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'table_tennis', 'nama' => 'Tenis Meja', 'ikon' => '🏓', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('lapangan')->insert([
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
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-004', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton', 'nama' => 'Court 02',
                'jenis_lapangan' => 'Vinyl – indoor', 'kapasitas' => '4 orang', 'harga_per_jam' => 45000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-005', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton', 'nama' => 'Court 03',
                'jenis_lapangan' => 'Vinyl – indoor', 'kapasitas' => '4 orang', 'harga_per_jam' => 50000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-006', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'table_tennis', 'nama' => 'Meja 01',
                'jenis_lapangan' => null, 'kapasitas' => '4 orang', 'harga_per_jam' => 20000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-007', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'table_tennis', 'nama' => 'Meja 02',
                'jenis_lapangan' => null, 'kapasitas' => '4 orang', 'harga_per_jam' => 20000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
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
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-010', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'badminton', 'nama' => 'Court B',
                'jenis_lapangan' => 'Karpet – indoor', 'kapasitas' => '4 orang', 'harga_per_jam' => 40000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-011', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'table_tennis', 'nama' => 'Meja 01',
                'jenis_lapangan' => null, 'kapasitas' => '4 orang', 'harga_per_jam' => 18000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'LAP-012', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'table_tennis', 'nama' => 'Meja 02',
                'jenis_lapangan' => null, 'kapasitas' => '4 orang', 'harga_per_jam' => 18000,
                'jam_buka' => '06:00:00', 'jam_tutup' => '23:00:00', 'aktif' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('jadwal_harga_lapangan')->insert([
            [
                'kode' => 'JHL-001', 'kode_lapangan' => 'LAP-003', 'jenis_hari' => 'weekend',
                'jam_mulai' => '18:00:00', 'jam_selesai' => '21:00:00', 'harga_per_jam' => 60000, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'JHL-002', 'kode_lapangan' => 'LAP-001', 'jenis_hari' => 'weekend',
                'jam_mulai' => '06:00:00', 'jam_selesai' => '23:00:00', 'harga_per_jam' => 150000,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'JHL-003', 'kode_lapangan' => 'LAP-009', 'jenis_hari' => 'weekend',
                'jam_mulai' => '18:00:00', 'jam_selesai' => '21:00:00', 'harga_per_jam' => 50000, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('barang_sewa')->insert([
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
        ]);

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

        DB::table('menu_kafe')->insert([
            [
                'kode' => 'MNU-001', 'kode_gor' => 'GOR-001', 'nama' => 'Kopi Susu Gula Aren',
                'kategori' => 'Minuman', 'harga' => 18000, 'foto' => null, 'tersedia' => true, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'MNU-002', 'kode_gor' => 'GOR-001', 'nama' => 'Pisang Goreng Keju', 'kategori' => 'Snack',
                'harga' => 22000, 'foto' => null, 'tersedia' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'MNU-003', 'kode_gor' => 'GOR-001', 'nama' => 'Nasi Ayam Geprek', 'kategori' => 'Makanan',
                'harga' => 28000, 'foto' => null, 'tersedia' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'MNU-004', 'kode_gor' => 'GOR-002', 'nama' => 'Es Teh Tarik', 'kategori' => 'Minuman',
                'harga' => 12000, 'foto' => null, 'tersedia' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'MNU-005', 'kode_gor' => 'GOR-002', 'nama' => 'Kentang Goreng', 'kategori' => 'Snack',
                'harga' => 20000, 'foto' => null, 'tersedia' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('klub')->insert([
            [
                'kode' => 'KLB-001', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'badminton',
                'nama' => 'Akademi Badminton Solo Muda', 'foto' => null,
                'tingkat' => 'Anak-anak & Remaja (8–17 tahun)', 'jadwal' => 'Selasa & Kamis, 16.00–18.00',
                'deskripsi' => 'Latihan rutin untuk pemula hingga menengah.', 'iuran_bulanan' => 250000,
                'kuota' => 30, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KLB-002', 'kode_gor' => 'GOR-001', 'kode_olahraga' => 'tennis',
                'nama' => 'Akademi Tenis Junior Solo', 'foto' => null, 'tingkat' => 'Anak-anak (6–14 tahun)',
                'jadwal' => 'Minggu, 07.00–09.00',
                'deskripsi' => 'Klub latihan rutin untuk anak-anak, fokus teknik dasar & footwork.',
                'iuran_bulanan' => 300000, 'kuota' => 20, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'KLB-003', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'badminton',
                'nama' => 'Klub Badminton Keluarga Prime', 'foto' => null,
                'tingkat' => 'Umum & Keluarga (segala usia)', 'jadwal' => 'Jumat, 19.00–21.00',
                'deskripsi' => 'Sesi latihan santai untuk keluarga, cocok untuk pemula.', 'iuran_bulanan' => 150000,
                'kuota' => 25, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'KLB-004', 'kode_gor' => 'GOR-002', 'kode_olahraga' => 'table_tennis',
                'nama' => 'Komunitas Tenis Meja Weekend', 'foto' => null, 'tingkat' => 'Umum (segala usia)',
                'jadwal' => 'Sabtu & Minggu, 09.00–11.00',
                'deskripsi' => 'Main bareng komunitas setiap akhir pekan, terbuka untuk semua level.',
                'iuran_bulanan' => null, 'kuota' => null, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('pelatih')->insert([
            [
                'kode' => 'PLT-001', 'kode_gor' => 'GOR-001', 'nama' => 'Coach Andi Saputra', 'foto' => null,
                'pengalaman' => '8 tahun melatih, mantan atlet PON',
                'profil_singkat' => 'Spesialis teknik dasar dan strategi permainan ganda.',
                'harga_per_sesi' => 150000, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PLT-002', 'kode_gor' => 'GOR-001', 'nama' => 'Coach Rina Wulandari', 'foto' => null,
                'pengalaman' => '5 tahun melatih junior',
                'profil_singkat' => 'Fokus pembinaan anak-anak dan remaja dari nol hingga siap turnamen.',
                'harga_per_sesi' => 175000, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PLT-003', 'kode_gor' => 'GOR-001', 'nama' => 'Coach Budi Prasetyo', 'foto' => null,
                'pengalaman' => '10 tahun, sertifikasi pelatih nasional',
                'profil_singkat' => 'Melatih dari level pemula hingga persiapan kompetisi daerah.',
                'harga_per_sesi' => 130000, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PLT-004', 'kode_gor' => 'GOR-002', 'nama' => 'Coach Dewi Anggraini', 'foto' => null,
                'pengalaman' => '6 tahun melatih klub keluarga & anak',
                'profil_singkat' => 'Berpengalaman melatih pemula dari berbagai usia dengan pendekatan santai.',
                'harga_per_sesi' => 120000, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PLT-005', 'kode_gor' => 'GOR-002', 'nama' => 'Coach Fajar Nugroho', 'foto' => null,
                'pengalaman' => '7 tahun melatih komunitas tenis meja',
                'profil_singkat' => 'Fokus perbaikan teknik pukulan dan strategi permainan tunggal.',
                'harga_per_sesi' => 100000, 'aktif' => true, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('pelatih_olahraga')->insert([
            [
                'kode' => 'PLO-001', 'kode_pelatih' => 'PLT-001', 'kode_olahraga' => 'badminton', 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PLO-002', 'kode_pelatih' => 'PLT-002', 'kode_olahraga' => 'tennis', 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PLO-003', 'kode_pelatih' => 'PLT-003', 'kode_olahraga' => 'table_tennis',
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PLO-004', 'kode_pelatih' => 'PLT-004', 'kode_olahraga' => 'badminton', 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'PLO-005', 'kode_pelatih' => 'PLT-005', 'kode_olahraga' => 'table_tennis',
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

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

        DB::table('foto_galeri')->insert([
            [
                'kode' => 'FTO-001', 'kode_gor' => 'GOR-001', 'path_gambar' => 'images/gallery/ra-kartini-1.jpg',
                'keterangan' => 'Lapangan tenis outdoor', 'urutan' => 1, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'FTO-002', 'kode_gor' => 'GOR-001', 'path_gambar' => 'images/gallery/ra-kartini-2.jpg',
                'keterangan' => 'Suasana latihan badminton', 'urutan' => 2, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'FTO-003', 'kode_gor' => 'GOR-001', 'path_gambar' => 'images/gallery/ra-kartini-3.jpg',
                'keterangan' => 'Area tenis meja indoor', 'urutan' => 3, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'FTO-004', 'kode_gor' => 'GOR-001', 'path_gambar' => 'images/gallery/ra-kartini-4.jpg',
                'keterangan' => 'Café GOR RA Kartini', 'urutan' => 4, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'FTO-005', 'kode_gor' => 'GOR-002', 'path_gambar' => 'images/gallery/prime-arena-1.jpg',
                'keterangan' => 'Lapangan badminton keluarga', 'urutan' => 1, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'FTO-006', 'kode_gor' => 'GOR-002', 'path_gambar' => 'images/gallery/prime-arena-2.jpg',
                'keterangan' => 'Komunitas tenis meja weekend', 'urutan' => 2, 'useri' => 'SEEDER',
                'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'FTO-007', 'kode_gor' => 'GOR-002', 'path_gambar' => 'images/gallery/prime-arena-3.jpg',
                'keterangan' => 'Suasana café Prime Arena', 'urutan' => 3, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }

    /* ============================================================
       AKUN DEMO — HAPUS sebelum production (password tertulis di sini)
       ============================================================ */
    private function akunDemo(): void
    {
        $now = now();
        $sandiAdmin = Hash::make('admin123');
        $sandiPengguna = Hash::make('demo123');

        DB::table('admin')->insert([
            // Super admin — akses semua GOR
            [
                'kode' => 'ADM-001', 'kode_gor' => null, 'nama' => 'Super Admin', 'email' => 'admin@gor.test',
                'kata_sandi' => $sandiAdmin, 'peran' => 'super_admin', 'aktif' => true, 'token_ingat' => null,
                'useri' => 'SEEDER', 'useru' => 'SEEDER', 'created_at' => $now, 'updated_at' => $now,
            ],
            // Admin khusus GOR Prime Arena
            [
                'kode' => 'ADM-002', 'kode_gor' => 'GOR-002', 'nama' => 'Admin Prime Arena',
                'email' => 'admin.prime@gor.test', 'kata_sandi' => $sandiAdmin, 'peran' => 'venue_admin',
                'aktif' => true, 'token_ingat' => null, 'useri' => 'SEEDER', 'useru' => 'SEEDER',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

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

    /* ============================================================
       TRANSAKSI DEMO — HAPUS sebelum production; statusnya sengaja bervariasi
       ============================================================ */
    private function transaksiDemo(): void
    {
        $now = now();

        DB::table('pemesanan_lapangan')->insert([
            // Budi — Court 01 — menunggu pembayaran (tombol Batalkan masih tampil)
            [
                'kode' => 'PML-0001', 'kode_pengguna' => 'PGN-001', 'kode_gor' => 'GOR-001',
                'kode_lapangan' => 'LAP-003', 'tanggal_pemesanan' => now()->addDays(2)->toDateString(),
                'nama_pemesan' => 'Budi Santoso', 'harga_per_jam' => 45000, 'total_jam' => 1, 'total_harga' => 45000,
                'status' => 'pending_payment', 'divalidasi_oleh' => null, 'divalidasi_pada' => null,
                'dibatalkan_pada' => null, 'useri' => 'PGN-001', 'useru' => 'PGN-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            // Siti — Lapangan Tenis A — 2 jam sekaligus, masih pending
            [
                'kode' => 'PML-0002', 'kode_pengguna' => 'PGN-002', 'kode_gor' => 'GOR-001',
                'kode_lapangan' => 'LAP-001', 'tanggal_pemesanan' => now()->addDays(3)->toDateString(),
                'nama_pemesan' => 'Siti Rahayu', 'harga_per_jam' => 120000, 'total_jam' => 2, 'total_harga' => 240000,
                'status' => 'pending_payment', 'divalidasi_oleh' => null, 'divalidasi_pada' => null,
                'dibatalkan_pada' => null, 'useri' => 'PGN-002', 'useru' => 'PGN-002', 'created_at' => $now,
                'updated_at' => $now,
            ],
            // Andi — Court 02 — sudah divalidasi admin (TERKUNCI, tidak bisa dibatalkan)
            [
                'kode' => 'PML-0003', 'kode_pengguna' => 'PGN-003', 'kode_gor' => 'GOR-001',
                'kode_lapangan' => 'LAP-004', 'tanggal_pemesanan' => now()->addDays(1)->toDateString(),
                'nama_pemesan' => 'Andi Wijaya', 'harga_per_jam' => 45000, 'total_jam' => 1, 'total_harga' => 45000,
                'status' => 'confirmed', 'divalidasi_oleh' => 'ADM-001', 'divalidasi_pada' => $now,
                'dibatalkan_pada' => null, 'useri' => 'PGN-003', 'useru' => 'ADM-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            // Rina — Court A — selesai (syarat boleh memberi ulasan)
            [
                'kode' => 'PML-0004', 'kode_pengguna' => 'PGN-004', 'kode_gor' => 'GOR-002',
                'kode_lapangan' => 'LAP-009', 'tanggal_pemesanan' => now()->subDays(5)->toDateString(),
                'nama_pemesan' => 'Rina Kartika', 'harga_per_jam' => 40000, 'total_jam' => 1, 'total_harga' => 40000,
                'status' => 'completed', 'divalidasi_oleh' => 'ADM-002', 'divalidasi_pada' => now()->subDays(5),
                'dibatalkan_pada' => null, 'useri' => 'PGN-004', 'useru' => 'ADM-002', 'created_at' => $now,
                'updated_at' => $now,
            ],
            // Budi — Meja 01 — selesai
            [
                'kode' => 'PML-0005', 'kode_pengguna' => 'PGN-001', 'kode_gor' => 'GOR-001',
                'kode_lapangan' => 'LAP-006', 'tanggal_pemesanan' => now()->subDays(10)->toDateString(),
                'nama_pemesan' => 'Budi Santoso', 'harga_per_jam' => 20000, 'total_jam' => 1, 'total_harga' => 20000,
                'status' => 'completed', 'divalidasi_oleh' => 'ADM-001', 'divalidasi_pada' => now()->subDays(10),
                'dibatalkan_pada' => null, 'useri' => 'PGN-001', 'useru' => 'ADM-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            // Andi — Court 01 — selesai
            [
                'kode' => 'PML-0006', 'kode_pengguna' => 'PGN-003', 'kode_gor' => 'GOR-001',
                'kode_lapangan' => 'LAP-003', 'tanggal_pemesanan' => now()->subDays(15)->toDateString(),
                'nama_pemesan' => 'Andi Wijaya', 'harga_per_jam' => 45000, 'total_jam' => 1, 'total_harga' => 45000,
                'status' => 'completed', 'divalidasi_oleh' => 'ADM-001', 'divalidasi_pada' => now()->subDays(15),
                'dibatalkan_pada' => null, 'useri' => 'PGN-003', 'useru' => 'ADM-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            // Siti — Lapangan Tenis 1 — dibatalkan (slot sengaja tidak dibuat: dilepas saat batal)
            [
                'kode' => 'PML-0007', 'kode_pengguna' => 'PGN-002', 'kode_gor' => 'GOR-002',
                'kode_lapangan' => 'LAP-008', 'tanggal_pemesanan' => now()->addDays(5)->toDateString(),
                'nama_pemesan' => 'Siti Rahayu', 'harga_per_jam' => 100000, 'total_jam' => 1, 'total_harga' => 100000,
                'status' => 'cancelled', 'divalidasi_oleh' => null, 'divalidasi_pada' => null,
                'dibatalkan_pada' => $now, 'useri' => 'PGN-002', 'useru' => 'PGN-002', 'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('slot_pemesanan')->insert([
            [
                'kode' => 'SLT-0001', 'kode_pemesanan' => 'PML-0001', 'kode_lapangan' => 'LAP-003',
                'tanggal_pemesanan' => now()->addDays(2)->toDateString(), 'jam_mulai' => '09:00:00',
                'jam_selesai' => '10:00:00', 'useri' => 'PGN-001', 'useru' => 'PGN-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'SLT-0002', 'kode_pemesanan' => 'PML-0002', 'kode_lapangan' => 'LAP-001',
                'tanggal_pemesanan' => now()->addDays(3)->toDateString(), 'jam_mulai' => '10:00:00',
                'jam_selesai' => '11:00:00', 'useri' => 'PGN-002', 'useru' => 'PGN-002', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'SLT-0003', 'kode_pemesanan' => 'PML-0002', 'kode_lapangan' => 'LAP-001',
                'tanggal_pemesanan' => now()->addDays(3)->toDateString(), 'jam_mulai' => '11:00:00',
                'jam_selesai' => '12:00:00', 'useri' => 'PGN-002', 'useru' => 'PGN-002', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'SLT-0004', 'kode_pemesanan' => 'PML-0003', 'kode_lapangan' => 'LAP-004',
                'tanggal_pemesanan' => now()->addDays(1)->toDateString(), 'jam_mulai' => '16:00:00',
                'jam_selesai' => '17:00:00', 'useri' => 'PGN-003', 'useru' => 'PGN-003', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'SLT-0005', 'kode_pemesanan' => 'PML-0004', 'kode_lapangan' => 'LAP-009',
                'tanggal_pemesanan' => now()->subDays(5)->toDateString(), 'jam_mulai' => '09:00:00',
                'jam_selesai' => '10:00:00', 'useri' => 'PGN-004', 'useru' => 'PGN-004', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'SLT-0006', 'kode_pemesanan' => 'PML-0005', 'kode_lapangan' => 'LAP-006',
                'tanggal_pemesanan' => now()->subDays(10)->toDateString(), 'jam_mulai' => '13:00:00',
                'jam_selesai' => '14:00:00', 'useri' => 'PGN-001', 'useru' => 'PGN-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'SLT-0007', 'kode_pemesanan' => 'PML-0006', 'kode_lapangan' => 'LAP-003',
                'tanggal_pemesanan' => now()->subDays(15)->toDateString(), 'jam_mulai' => '10:00:00',
                'jam_selesai' => '11:00:00', 'useri' => 'PGN-003', 'useru' => 'PGN-003', 'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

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

        DB::table('keanggotaan_klub')->insert([
            // Budi — aktif
            [
                'kode' => 'KAG-001', 'kode_klub' => 'KLB-001', 'kode_pengguna' => 'PGN-001', 'status' => 'active',
                'diajukan_pada' => now()->subDays(12), 'disetujui_oleh' => 'ADM-001',
                'disetujui_pada' => now()->subDays(10), 'tanggal_bergabung' => now()->subDays(10)->toDateString(),
                'catatan' => null, 'useri' => 'ADM-001', 'useru' => 'ADM-001', 'created_at' => $now,
                'updated_at' => $now,
            ],
            // Andi — aktif
            [
                'kode' => 'KAG-002', 'kode_klub' => 'KLB-003', 'kode_pengguna' => 'PGN-003', 'status' => 'active',
                'diajukan_pada' => now()->subDays(6), 'disetujui_oleh' => 'ADM-002',
                'disetujui_pada' => now()->subDays(5), 'tanggal_bergabung' => now()->subDays(5)->toDateString(),
                'catatan' => null, 'useri' => 'ADM-002', 'useru' => 'ADM-002', 'created_at' => $now,
                'updated_at' => $now,
            ],
            // Siti — sudah tidak aktif
            [
                'kode' => 'KAG-003', 'kode_klub' => 'KLB-002', 'kode_pengguna' => 'PGN-002', 'status' => 'inactive',
                'diajukan_pada' => now()->subDays(120), 'disetujui_oleh' => 'ADM-001',
                'disetujui_pada' => now()->subDays(120), 'tanggal_bergabung' => now()->subDays(120)->toDateString(),
                'catatan' => 'Berhenti sementara — pindah kota.', 'useri' => 'ADM-001', 'useru' => 'ADM-001',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('pemesanan_pelatih')->insert([
            // Budi — Coach Andi — menunggu konfirmasi
            [
                'kode' => 'PMP-0001', 'kode_pengguna' => 'PGN-001', 'kode_pelatih' => 'PLT-001',
                'kode_gor' => 'GOR-001', 'tanggal_sesi' => now()->addDays(2)->toDateString(),
                'jam_sesi' => '16:00:00', 'harga' => 150000, 'catatan' => null, 'status' => 'pending',
                'divalidasi_oleh' => null, 'divalidasi_pada' => null, 'dibatalkan_pada' => null, 'useri' => 'PGN-001',
                'useru' => 'PGN-001', 'created_at' => $now, 'updated_at' => $now,
            ],
            // Siti — Coach Rina — sudah divalidasi (TERKUNCI)
            [
                'kode' => 'PMP-0002', 'kode_pengguna' => 'PGN-002', 'kode_pelatih' => 'PLT-002',
                'kode_gor' => 'GOR-001', 'tanggal_sesi' => now()->addDays(1)->toDateString(),
                'jam_sesi' => '08:00:00', 'harga' => 175000, 'catatan' => null, 'status' => 'confirmed',
                'divalidasi_oleh' => 'ADM-001', 'divalidasi_pada' => $now, 'dibatalkan_pada' => null,
                'useri' => 'PGN-002', 'useru' => 'ADM-001', 'created_at' => $now, 'updated_at' => $now,
            ],
            // Andi — Coach Dewi — selesai
            [
                'kode' => 'PMP-0003', 'kode_pengguna' => 'PGN-003', 'kode_pelatih' => 'PLT-004',
                'kode_gor' => 'GOR-002', 'tanggal_sesi' => now()->subDays(3)->toDateString(),
                'jam_sesi' => '19:00:00', 'harga' => 120000, 'catatan' => null, 'status' => 'completed',
                'divalidasi_oleh' => 'ADM-002', 'divalidasi_pada' => now()->subDays(3), 'dibatalkan_pada' => null,
                'useri' => 'PGN-003', 'useru' => 'ADM-002', 'created_at' => $now, 'updated_at' => $now,
            ],
            // Rina — Coach Fajar — dibatalkan
            [
                'kode' => 'PMP-0004', 'kode_pengguna' => 'PGN-004', 'kode_pelatih' => 'PLT-005',
                'kode_gor' => 'GOR-002', 'tanggal_sesi' => now()->addDays(4)->toDateString(),
                'jam_sesi' => '10:00:00', 'harga' => 100000, 'catatan' => 'Berhalangan hadir.',
                'status' => 'cancelled', 'divalidasi_oleh' => null, 'divalidasi_pada' => null,
                'dibatalkan_pada' => $now, 'useri' => 'PGN-004', 'useru' => 'PGN-004', 'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('ulasan_lapangan')->insert([
            [
                'kode' => 'ULS-001', 'kode_lapangan' => 'LAP-009', 'kode_pengguna' => 'PGN-004',
                'kode_pemesanan' => 'PML-0004', 'nilai' => 5,
                'komentar' => 'Lapangan bagus dan bersih, lantainya nyaman!', 'useri' => 'PGN-004',
                'useru' => 'PGN-004', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'ULS-002', 'kode_lapangan' => 'LAP-006', 'kode_pengguna' => 'PGN-001',
                'kode_pemesanan' => 'PML-0005', 'nilai' => 4, 'komentar' => 'Mejanya oke, agak ramai kalau weekend.',
                'useri' => 'PGN-001', 'useru' => 'PGN-001', 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kode' => 'ULS-003', 'kode_lapangan' => 'LAP-003', 'kode_pengguna' => 'PGN-003',
                'kode_pemesanan' => 'PML-0006', 'nilai' => 5,
                'komentar' => 'Court favorit, sewa raket di tempat juga gampang.', 'useri' => 'PGN-003',
                'useru' => 'PGN-003', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }
}