<?php

namespace Database\Seeders;

use App\Models\JenisBelanja;
use App\Models\TemplateKelengkapan;
use Illuminate\Database\Seeder;

class JenisBelanjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_jenis_belanja' => 'Belanja ATK',
                'deskripsi' => 'Pengadaan Alat Tulis Kantor untuk kegiatan desa.',
                'templates' => [
                    ['nama_dokumen' => 'Nota/Kuitansi', 'is_wajib' => true, 'urutan' => 1],
                    ['nama_dokumen' => 'Tanda Terima', 'is_wajib' => true, 'urutan' => 2],
                    ['nama_dokumen' => 'Daftar Penerima', 'is_wajib' => true, 'urutan' => 3],
                    ['nama_dokumen' => 'Foto Barang', 'is_wajib' => true, 'urutan' => 4],
                ],
            ],
            [
                'nama_jenis_belanja' => 'Belanja Cetak',
                'deskripsi' => 'Penggandaan, pencetakan spanduk, penggandaan modul dan dokumen.',
                'templates' => [
                    ['nama_dokumen' => 'Nota/Kuitansi', 'is_wajib' => true, 'urutan' => 1],
                    ['nama_dokumen' => 'Contoh Hasil Cetak/Desain', 'is_wajib' => true, 'urutan' => 2],
                    ['nama_dokumen' => 'Bukti Penyerahan', 'is_wajib' => true, 'urutan' => 3],
                ],
            ],
            [
                'nama_jenis_belanja' => 'Belanja Makan Minum',
                'deskripsi' => 'Konsumsi snack dan makanan untuk rapat/kegiatan desa.',
                'templates' => [
                    ['nama_dokumen' => 'Kuitansi/Nota Konsumsi', 'is_wajib' => true, 'urutan' => 1],
                    ['nama_dokumen' => 'Daftar Hadir', 'is_wajib' => true, 'urutan' => 2],
                    ['nama_dokumen' => 'Foto Kegiatan Makan/Minum', 'is_wajib' => true, 'urutan' => 3],
                ],
            ],
            [
                'nama_jenis_belanja' => 'Belanja Material',
                'deskripsi' => 'Bahan material fisik untuk sarana dan prasarana desa.',
                'templates' => [
                    ['nama_dokumen' => 'Nota Toko/Material', 'is_wajib' => true, 'urutan' => 1],
                    ['nama_dokumen' => 'Kuitansi', 'is_wajib' => true, 'urutan' => 2],
                    ['nama_dokumen' => 'Berita Acara Serah Terima Barang', 'is_wajib' => true, 'urutan' => 3],
                    ['nama_dokumen' => 'Foto Material', 'is_wajib' => true, 'urutan' => 4],
                ],
            ],
            [
                'nama_jenis_belanja' => 'Belanja Transportasi',
                'deskripsi' => 'Biaya perjalanan dinas dan uang transport peserta/petugas.',
                'templates' => [
                    ['nama_dokumen' => 'Daftar Penerima Transport/SPPD', 'is_wajib' => true, 'urutan' => 1],
                    ['nama_dokumen' => 'Kuitansi Transportasi', 'is_wajib' => true, 'urutan' => 2],
                    ['nama_dokumen' => 'Undangan/Surat Tugas', 'is_wajib' => true, 'urutan' => 3],
                ],
            ],
        ];

        foreach ($data as $item) {
            $jenisBelanja = JenisBelanja::firstOrCreate(
                ['nama_jenis_belanja' => $item['nama_jenis_belanja']],
                ['deskripsi' => $item['deskripsi']]
            );

            foreach ($item['templates'] as $tpl) {
                TemplateKelengkapan::firstOrCreate(
                    [
                        'jenis_belanja_id' => $jenisBelanja->id,
                        'nama_dokumen' => $tpl['nama_dokumen'],
                    ],
                    [
                        'is_wajib' => $tpl['is_wajib'],
                        'urutan' => $tpl['urutan'],
                    ]
                );
            }
        }
    }
}
