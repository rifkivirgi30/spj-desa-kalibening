<?php

namespace Database\Seeders;

use App\Models\Bidang;
use Illuminate\Database\Seeder;

class BidangSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Penyelenggaraan Pemerintah Desa',
            'Pelaksanaan Pembangunan',
            'Pembinaan Kemasyarakatan',
            'Bidang Pemberdayaan Masyarakat Desa',
            'Penanggulangan Bencana, Keadaan Darurat, dan Mendesak',
        ] as $namaBidang) {
            Bidang::firstOrCreate(['nama_bidang' => $namaBidang]);
        }
    }
}
