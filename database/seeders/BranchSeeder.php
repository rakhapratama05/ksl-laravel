<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama agar bersih dan terganti dengan nama baru
        Branch::truncate();

        // 1. Cabang Marpoyan Damai
        Branch::create([
            'nama_cabang' => 'Ketupat Sayur Lintau - Marpoyan Damai',
            'alamat'      => 'JALAN KARTAMA UJUNG, MARPOYAN DAMAI',
            'jam_buka'    => '06:00 - 12:00',
            'link_maps'   => 'https://maps.google.com/?q=Jalan+Kartama+Ujung',
        ]);

        // 2. Cabang Payung Sekaki
        Branch::create([
            'nama_cabang' => 'Ketupat Sayur Lintau - Payung Sekaki',
            'alamat'      => 'JALAN DHARMA BAKTI, PAYUNG SEKAKI',
            'jam_buka'    => '06:00 - 12:00',
            'link_maps'   => 'https://maps.google.com/?q=Jalan+Dharma+Bakti',
        ]);

        // 3. Cabang Panam
        Branch::create([
            'nama_cabang' => 'Ketupat Sayur Lintau - Panam',
            'alamat'      => 'JALAN TAMAN KARYA, PANAM',
            'jam_buka'    => '06:00 - 12:00',
            'link_maps'   => 'https://maps.google.com/?q=Jalan+Taman+Karya',
        ]);

        // 4. Cabang Pandau
        Branch::create([
            'nama_cabang' => 'Ketupat Sayur Lintau - Pandau',
            'alamat'      => 'JALAN PASIR PUTIH, PANDAU',
            'jam_buka'    => '06:00 - 12:00',
            'link_maps'   => 'https://maps.google.com/?q=Jalan+Pasir+Putih',
        ]);

        // 5. Cabang Sidomulyo
        Branch::create([
            'nama_cabang' => 'Ketupat Sayur Lintau - Sidomulyo',
            'alamat'      => 'JALAN ADI SUCIPTO, SIDOMULYO TIMUR',
            'jam_buka'    => '06:00 - 12:00',
            'link_maps'   => 'https://maps.google.com/?q=Jalan+Adi+Sucipto',
        ]);
    }
}