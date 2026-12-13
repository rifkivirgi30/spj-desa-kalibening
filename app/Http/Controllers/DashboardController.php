<?php

namespace App\Http\Controllers;

use App\Models\DokumenUmum;
use App\Models\FotoTahapKegiatan;
use App\Models\Kegiatan;
use App\Models\DokumenJenisBelanja;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kegiatans = Kegiatan::with(['bidang', 'tahapKegiatans.jenisBelanjas', 'tahapKegiatans.dokumenSpj', 'tahapKegiatans.foto'])
            ->orderByDesc('tahun')->orderByDesc('kegiatan_id')->get();
        $totalRequirements = 0;
        $completedRequirements = 0;
        foreach ($kegiatans as $kegiatan) {
            $construction = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
            $required = 0;
            $completed = 0;
            foreach ($kegiatan->tahapKegiatans as $stage) {
                $required += $stage->requiredSpjUnits($construction);
                $completed += $stage->completedSpjUnits($construction);
            }
            $kegiatan->progress_spj = $required ? (int) round($completed / $required * 100) : 0;
            $kegiatan->requirements_count = $required;
            $kegiatan->completed_count = $completed;
            $kegiatan->realisasi_disetujui = $kegiatan->tahapKegiatans->sum(
                fn ($stage) => $stage->nominalRealisasiDisetujui()
            );

            $kegiatan->status_spj = $kegiatan->status_arsip ? 'Arsip' : 'Aktif';
            $kegiatan->status_spj_class = $kegiatan->status_arsip
                ? 'bg-slate-100 text-slate-700 ring-slate-200'
                : 'bg-emerald-50 text-emerald-800 ring-emerald-200';

            $totalRequirements += $required;
            $completedRequirements += $completed;
        }
        $globalProgressSpj = $totalRequirements ? (int) round($completedRequirements / $totalRequirements * 100) : 0;
        $totalAnggaranRealisasi = (int) $kegiatans->sum(fn (Kegiatan $kegiatan) => $kegiatan->realisasi_disetujui);

        $pdfRecords = DokumenUmum::query()->pluck('lokasi_penyimpanan')
            ->merge(DokumenJenisBelanja::whereNotNull('nama_file')->pluck('lokasi_penyimpanan'));
        $photoRecords = FotoTahapKegiatan::query()->pluck('lokasi_penyimpanan');
        $disk = Storage::disk('local');
        $pdfBytes = $pdfRecords->sum(fn ($path) => $disk->exists($path) ? $disk->size($path) : 0);
        $photoBytes = $photoRecords->sum(fn ($path) => $disk->exists($path) ? $disk->size($path) : 0);
        $storage = [
            'pdf_count' => $pdfRecords->count(),
            'pdf_bytes' => $pdfBytes,
            'photo_count' => $photoRecords->count(),
            'photo_bytes' => $photoBytes,
            'total_bytes' => $pdfBytes + $photoBytes,
        ];

        return view('dashboard', [
            'kegiatans' => $kegiatans,
            'totalKegiatan' => $kegiatans->count(),
            'totalAnggaranRealisasi' => $totalAnggaranRealisasi,
            'globalProgressSpj' => $globalProgressSpj,
            'storage' => $storage,
        ]);
    }
}
