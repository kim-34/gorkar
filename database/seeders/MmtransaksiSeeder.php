<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/* Hanya master jenis transaksi. Kode contoh; cocokkan dengan kode yang dipakai aplikasi. */
class MmtransaksiSeeder extends Seeder
{
    use MasterSeederSupport;

    public function run(): void
    {
        $now = now();

        $this->upsertMaster('m_mtransaksi', [
            [
                'kode' => 'GIN',
                'nama' => 'Barang Masuk',
                'ket' => 'Jenis transaksi penerimaan stok',
                'namatabel' => 'm_xgudangin',
                'kodedev' => null,
                'namaform' => null,
                'hxclose' => null,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'GOUT',
                'nama' => 'Barang Keluar',
                'ket' => 'Jenis transaksi pengeluaran stok',
                'namatabel' => 'm_xgudangout',
                'kodedev' => null,
                'namaform' => null,
                'hxclose' => null,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'PBRG',
                'nama' => 'Pesanan Barang',
                'ket' => 'Jenis transaksi pesanan produk',
                'namatabel' => 'pesanan_barang',
                'kodedev' => null,
                'namaform' => null,
                'hxclose' => null,
                'useri' => 'SEEDER',
                'useru' => 'SEEDER',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['kode']);
    }
}
