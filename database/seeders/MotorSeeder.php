<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $motors = [
            ['nama_motor' => 'Honda Vario 160', 'merk' => 'Honda', 'tahun' => 2023, 'plat_nomor' => 'B 1234 ABC', 'harga_sewa_per_hari' => 100000],
            ['nama_motor' => 'Yamaha NMAX', 'merk' => 'Yamaha', 'tahun' => 2022, 'plat_nomor' => 'B 5678 DEF', 'harga_sewa_per_hari' => 120000],
            ['nama_motor' => 'Honda PCX 160', 'merk' => 'Honda', 'tahun' => 2023, 'plat_nomor' => 'B 9012 GHI', 'harga_sewa_per_hari' => 130000],
            ['nama_motor' => 'Yamaha Aerox', 'merk' => 'Yamaha', 'tahun' => 2021, 'plat_nomor' => 'B 3456 JKL', 'harga_sewa_per_hari' => 90000],
            ['nama_motor' => 'Kawasaki Ninja 250', 'merk' => 'Kawasaki', 'tahun' => 2022, 'plat_nomor' => 'B 7890 MNO', 'harga_sewa_per_hari' => 250000],
            ['nama_motor' => 'Honda Beat', 'merk' => 'Honda', 'tahun' => 2023, 'plat_nomor' => 'B 2345 PQR', 'harga_sewa_per_hari' => 70000],
            ['nama_motor' => 'Yamaha Fazzio', 'merk' => 'Yamaha', 'tahun' => 2023, 'plat_nomor' => 'B 6789 STU', 'harga_sewa_per_hari' => 80000],
            ['nama_motor' => 'Honda Scoopy', 'merk' => 'Honda', 'tahun' => 2022, 'plat_nomor' => 'B 0123 VWX', 'harga_sewa_per_hari' => 75000],
            ['nama_motor' => 'Suzuki GSX-R150', 'merk' => 'Suzuki', 'tahun' => 2021, 'plat_nomor' => 'B 4567 YZA', 'harga_sewa_per_hari' => 150000],
            ['nama_motor' => 'Yamaha XSR 155', 'merk' => 'Yamaha', 'tahun' => 2022, 'plat_nomor' => 'B 8901 BCD', 'harga_sewa_per_hari' => 140000],
        ];

        foreach ($motors as $motor) {
            \App\Models\Motor::create(array_merge($motor, [
                'status' => 'available',
                'deskripsi' => 'Motor terawat dan siap pakai.',
            ]));
        }
    }
}
