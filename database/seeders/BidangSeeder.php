<?php

namespace Database\Seeders;

use App\Models\Bidang;
use Illuminate\Database\Seeder;

class BidangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidangs = [
            [
                'nama_bidang' => 'Pemerintahan',
                'deskripsi' => 'Bidang penyelenggaraan pemerintahan desa.',
            ],
            [
                'nama_bidang' => 'Pembangunan',
                'deskripsi' => 'Bidang pelaksanaan pembangunan desa.',
            ],
            [
                'nama_bidang' => 'Pemberdayaan Masyarakat — Fokus Lembaga Masyarakat Desa',
                'deskripsi' => 'Bidang pembinaan dan pemberdayaan lembaga masyarakat desa.',
            ],
            [
                'nama_bidang' => 'Pemberdayaan Masyarakat — Fokus Masyarakat',
                'deskripsi' => 'Bidang pemberdayaan kapasitas masyarakat desa.',
            ],
            [
                'nama_bidang' => 'Insidental',
                'deskripsi' => 'Bidang penanggulangan bencana, keadaan darurat dan mendesak desa.',
            ],
        ];

        foreach ($bidangs as $bidang) {
            Bidang::firstOrCreate(
                ['nama_bidang' => $bidang['nama_bidang']],
                ['deskripsi' => $bidang['deskripsi']]
            );
        }
    }
}
