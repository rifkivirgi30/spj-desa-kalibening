<?php

namespace App\Http\Controllers;

use App\Models\ChecklistKegiatan;
use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChecklistKegiatanController extends Controller
{
    /**
     * Tampilkan seluruh checklist SPJ kegiatan beserta kalkulasi progress otomatis.
     */
    public function index(Kegiatan $kegiatan): View
    {
        $kegiatan->load([
            'bidang',
            'createdBy',
            'kegiatanJenisBelanjas.jenisBelanja',
            'kegiatanJenisBelanjas.checklistKegiatans.dokumens',
        ]);

        $allChecklists = $kegiatan->kegiatanJenisBelanjas->flatMap->checklistKegiatans;
        $totalChecklists = $allChecklists->count();
        $completedChecklists = $allChecklists->where('is_lengkap', true)->count();
        $remainingChecklists = $totalChecklists - $completedChecklists;

        $overallProgress = $totalChecklists > 0
            ? round(($completedChecklists / $totalChecklists) * 100, 2)
            : 0;

        return view('kegiatan.checklist.index', compact(
            'kegiatan',
            'totalChecklists',
            'completedChecklists',
            'remainingChecklists',
            'overallProgress'
        ));
    }

    /**
     * Perbarui status kelengkapan (is_lengkap) item checklist SPJ dengan proteksi IDOR.
     */
    public function update(Request $request, Kegiatan $kegiatan, ChecklistKegiatan $checklist): RedirectResponse
    {
        // IDOR Protection: Pastikan checklist milik kegiatan yang sedang diakses
        $checklist->load('kegiatanJenisBelanja');
        if (!$checklist->kegiatanJenisBelanja || $checklist->kegiatanJenisBelanja->kegiatan_id !== $kegiatan->id) {
            return redirect()->back()
                ->with('error', 'Permintaan pembaruan checklist tidak valid.');
        }

        $request->validate([
            'is_lengkap' => ['required', 'boolean'],
        ]);

        // Immutable Protection: Hanya is_lengkap yang diizinkan untuk diubah
        $checklist->update([
            'is_lengkap' => $request->boolean('is_lengkap'),
        ]);

        return redirect()->back()
            ->with('status', 'Status checklist berhasil diperbarui.');
    }
}
