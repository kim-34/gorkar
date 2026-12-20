<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class MkaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menggunakan locale Indonesia agar nama, kota, dan nomor telepon realistis
        $faker = Faker::create('id_ID');

        $data = [];
        $agamaList = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        $kelaminList = ['Laki-laki', 'Perempuan'];

        // Generate 50 data dummy karyawan
        for ($i = 0; $i < 50; $i++) {
            $kelamin = $faker->randomElement($kelaminList);

            // Sesuaikan nama dengan jenis kelamin
            $nama = $kelamin === 'Laki-laki'
                ? $faker->firstNameMale() . ' ' . $faker->lastName()
                : $faker->firstNameFemale() . ' ' . $faker->lastName();

            // Logika tanggal agar masuk akal (lahir -> masuk kerja -> diangkat tetap)
            $tglLahir = $faker->dateTimeBetween('-45 years', '-20 years');
            $tglMasuk = $faker->dateTimeBetween('-10 years', '-6 months');

            // 80% karyawan sudah diangkat (3-12 bulan setelah tglmasuk), 20% masih kontrak (null)
            $tglAngkat = $faker->boolean(80)
                ? Carbon::instance($tglMasuk)->addMonths(rand(3, 12))->format('Y-m-d')
                : null;

            $data[] = [
                'useri'       => 'admin',
                'useru'       => null,
                // NIK 16 digit unik sesuai standar KTP Indonesia (batas kolom 17)
                'nik'         => $faker->unique()->numerify('33##############'),
                'nama'        => substr($nama, 0, 200),
                'tempatlahir' => $faker->city(),
                'tgllahir'    => $tglLahir->format('Y-m-d'),
                'kelamin'     => $kelamin,
                'ref_magama'  => $faker->randomElement($agamaList),
                // Batasi maksimal 20 karakter untuk nomor telepon
                'phone'       => substr($faker->numerify('08##########'), 0, 20),
                'tglmasuk'    => $tglMasuk->format('Y-m-d'),
                'tglangkat'   => $tglAngkat,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        // Insert batch agar proses seeding jauh lebih cepat
        DB::table('mkaryawan')->insert($data);
    }
}
