<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/* Master harga untuk setiap kombinasi agen, jenis customer, dan satuan barang. */
class MjenishargaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Nominal contoh per satuan barang (Rupiah), bukan transaksi.
        // Tarif ditentukan berdasarkan satuan: JAM/HARI/MINGGU untuk sewa;
        // PCS/BOX/PACK/BTL untuk pembelian dan POR untuk layanan.
        $hargaRetail = [
            'BRG001-PCS' => 350000,
            'BRG001-JAM' => 10000,
            'BRG001-HARI' => 50000,
            'BRG001-MINGGU' => 250000,
            'BRG002-PCS' => 4000,
            'BRG002-BOX' => 45000,
            'BRG003-PCS' => 12000,
            'BRG003-PACK' => 35000,
            'BRG004-PCS' => 450000,
            'BRG004-JAM' => 15000,
            'BRG004-HARI' => 75000,
            'BRG004-MINGGU' => 350000,
            'BRG005-PCS' => 120000,
            'BRG005-JAM' => 8000,
            'BRG005-HARI' => 40000,
            'BRG005-MINGGU' => 180000,
            'BRG006-PCS' => 1500,
            'BRG006-BOX' => 8000,
            'BRG007-PCS' => 175000,
            'BRG008-BTL' => 5000,
            'BRG008-BOX' => 100000,
            'BRG009-POR' => 150000,
            'BRG010-POR' => 75000,
            'BRG011-PCS' => 15000,
            'BRG011-PACK' => 40000,
            'BRG012-BTL' => 30000,
        ];

        $faktorAgen = ['GOR-001' => 1.0, 'GOR-002' => 0.95];
        $faktorCustomer = ['RTL' => 1.0, 'CRP' => 0.90];

        foreach ($faktorAgen as $agen => $faktor) {
            foreach ($faktorCustomer as $customer => $diskon) {
                foreach ($hargaRetail as $satuan => $harga) {
                    $barang = explode('-', $satuan, 2)[0];
                    $kode = 'HRG-' . substr($agen, -3) . '-' . $customer . '-' . $satuan;

                    // Migration tidak mempunyai UNIQUE pada kode atau kombinasi harga.
                    // updateOrInsert menggunakan kombinasi relasi agar tidak membuat harga ganda saat seed ulang.
                    $key = [
                        'ref_mbarang' => $barang,
                        'ref_msatbrg' => $satuan,
                        'ref_mjeniscustomer' => $customer,
                        'ref_magen' => $agen,
                    ];
                    $values = [
                        'kode' => $kode,
                        'harga' => round($harga * $faktor * $diskon / 100) * 100,
                        'ket' => in_array(explode('-', $satuan, 2)[1], ['JAM', 'HARI', 'MINGGU'], true)
                            ? 'Tarif sewa demo per satuan waktu'
                            : 'Harga referensi non-sewa demo',
                        'useru' => 'SEEDER',
                        'updated_at' => $now,
                    ];
                    if (! DB::table('m_mjenisharga')->where($key)->exists()) {
                        $values['useri'] = 'SEEDER';
                        $values['created_at'] = $now;
                    }

                    DB::table('m_mjenisharga')->updateOrInsert($key, $values);
                }
            }
        }
    }
}
