<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\ChecklistKegiatan;
use App\Models\Dokumen;
use App\Models\FotoDokumentasi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan Global Monitoring Dashboard.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // 1. Ambil pilihan filter GET
        $selectedStatus = $request->query('status');
        $selectedBidangId = $request->query('bidang_id');

        $allowedStatuses = ['Direncanakan', 'Berlangsung', 'Selesai'];
        if (!in_array($selectedStatus, $allowedStatuses, true)) {
            $selectedStatus = null;
        }

        if ($selectedBidangId && (!is_numeric($selectedBidangId) || !Bidang::where('id', $selectedBidangId)->exists())) {
            $selectedBidangId = null;
        }

        // Master data bidang untuk dropdown filter
        $bidangs = Bidang::orderBy('nama_bidang')->get();

        // 2. Statistik Global KPI Cards (berdasarkan database)
        $totalKegiatan = Kegiatan::count();
        $totalDirencanakan = Kegiatan::where('status_kegiatan', 'Direncanakan')->count();
        $totalBerlangsung = Kegiatan::where('status_kegiatan', 'Berlangsung')->count();
        $totalSelesai = Kegiatan::where('status_kegiatan', 'Selesai')->count();

        $totalAnggaran = Schema::hasColumn('kegiatans', 'anggaran')
            ? (float) Kegiatan::sum('anggaran')
            : 0;

        // 3. Statistik Global Progress SPJ
        $totalGlobalChecklist = ChecklistKegiatan::count();
        $completedGlobalChecklist = ChecklistKegiatan::where('is_lengkap', true)->count();
        $remainingGlobalChecklist = $totalGlobalChecklist - $completedGlobalChecklist;
        $globalProgressSpj = $totalGlobalChecklist > 0
            ? (int) round(($completedGlobalChecklist / $totalGlobalChecklist) * 100)
            : 0;

        // 4. Query Kegiatan dengan Filter & Eager Loading (Cegah N+1)
        $kegiatanQuery = Kegiatan::with([
            'bidang',
            'kegiatanJenisBelanjas.checklistKegiatans',
        ])->withCount([
            'dokumens',
            'fotoDokumentasis',
        ]);

        if ($selectedStatus) {
            $kegiatanQuery->where('status_kegiatan', $selectedStatus);
        }

        if ($selectedBidangId) {
            $kegiatanQuery->where('bidang_id', $selectedBidangId);
        }

        $kegiatans = $kegiatanQuery->latest()->get();

        // Kalkulasi per kegiatan untuk progress SPJ
        foreach ($kegiatans as $kegiatan) {
            $checklists = $kegiatan->kegiatanJenisBelanjas->flatMap->checklistKegiatans;
            $totalCount = $checklists->count();
            $completedCount = $checklists->where('is_lengkap', true)->count();
            $progress = $totalCount > 0
                ? (int) round(($completedCount / $totalCount) * 100)
                : 0;

            $kegiatan->total_checklist_count = $totalCount;
            $kegiatan->completed_checklist_count = $completedCount;
            $kegiatan->progress_spj = $progress;
        }

        // 5. Priority Monitoring (Kegiatan Membutuhkan Perhatian: progress < 100%)
        $priorityKegiatans = $kegiatans->filter(function ($kegiatan) {
            return $kegiatan->progress_spj < 100;
        })->sort(function ($a, $b) {
            $statusOrder = ['Berlangsung' => 1, 'Selesai' => 2, 'Direncanakan' => 3];
            $orderA = $statusOrder[$a->status_kegiatan] ?? 4;
            $orderB = $statusOrder[$b->status_kegiatan] ?? 4;

            if ($orderA !== $orderB) {
                return $orderA <=> $orderB;
            }

            if ($a->progress_spj !== $b->progress_spj) {
                return $a->progress_spj <=> $b->progress_spj;
            }

            return $b->created_at <=> $a->created_at;
        })->values();

        // 6. Ringkasan Dokumen SPJ
        $totalDokumens = Dokumen::count();
        $totalFileSizeBytes = Dokumen::sum('file_size');
        $totalFileSizeFormatted = $this->formatBytes($totalFileSizeBytes);
        $kegiatanWithDokumenCount = Kegiatan::has('dokumens')->count();
        $kegiatanWithoutDokumenCount = max(0, $totalKegiatan - $kegiatanWithDokumenCount);

        // 7. Ringkasan Foto Dokumentasi
        $totalFotos = FotoDokumentasi::count();
        $kegiatanWithFotoCount = Kegiatan::has('fotoDokumentasis')->count();
        $kegiatanWithoutFotoCount = max(0, $totalKegiatan - $kegiatanWithFotoCount);

        // 8. Kegiatan Terbaru (Maksimal 5)
        $recentKegiatans = Kegiatan::with('bidang')->latest()->take(5)->get();

        return view('dashboard', [
            'user' => $user,
            'bidangs' => $bidangs,
            'selectedStatus' => $selectedStatus,
            'selectedBidangId' => $selectedBidangId,

            // KPI Metrics
            'totalKegiatan' => $totalKegiatan,
            'totalDirencanakan' => $totalDirencanakan,
            'totalBerlangsung' => $totalBerlangsung,
            'totalSelesai' => $totalSelesai,
            'totalAnggaran' => $totalAnggaran,

            // SPJ Global
            'totalGlobalChecklist' => $totalGlobalChecklist,
            'completedGlobalChecklist' => $completedGlobalChecklist,
            'remainingGlobalChecklist' => $remainingGlobalChecklist,
            'globalProgressSpj' => $globalProgressSpj,

            // Lists
            'kegiatans' => $kegiatans,
            'priorityKegiatans' => $priorityKegiatans,
            'recentKegiatans' => $recentKegiatans,

            // Document Summary
            'totalDokumens' => $totalDokumens,
            'totalFileSizeFormatted' => $totalFileSizeFormatted,
            'kegiatanWithDokumenCount' => $kegiatanWithDokumenCount,
            'kegiatanWithoutDokumenCount' => $kegiatanWithoutDokumenCount,

            // Photo Summary
            'totalFotos' => $totalFotos,
            'kegiatanWithFotoCount' => $kegiatanWithFotoCount,
            'kegiatanWithoutFotoCount' => $kegiatanWithoutFotoCount,
        ]);
    }

    /**
     * Format byte ukuran file menjadi string yang manusiawi (B, KB, MB, GB).
     */
    private function formatBytes(?int $bytes, int $precision = 2): string
    {
        if (!$bytes || $bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}

