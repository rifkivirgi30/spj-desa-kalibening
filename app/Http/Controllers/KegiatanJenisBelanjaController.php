<?php

namespace App\Http\Controllers;

use App\Models\ChecklistKegiatan;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\KegiatanJenisBelanja;
use App\Models\TemplateKelengkapan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KegiatanJenisBelanjaController extends Controller
{
    /**
     * Tampilkan halaman kelola alokasi Jenis Belanja & Snapshot Checklist pada suatu Kegiatan.
     */
    public function index(Kegiatan $kegiatan): View
    {
        $kegiatan->load([
            'bidang',
            'createdBy',
            'kegiatanJenisBelanjas.jenisBelanja',
            'kegiatanJenisBelanjas.checklistKegiatans',
        ]);

        $allocatedJenisBelanjaIds = $kegiatan->kegiatanJenisBelanjas->pluck('jenis_belanja_id');

        $availableJenisBelanjas = JenisBelanja::whereNotIn('id', $allocatedJenisBelanjaIds)
            ->orderBy('nama_jenis_belanja', 'asc')
            ->get();

        return view('kegiatan.jenis_belanja.index', compact('kegiatan', 'availableJenisBelanjas'));
    }

    /**
     * Alokasikan Jenis Belanja baru ke Kegiatan dan buat Snapshot Checklist secara atomik.
     */
    public function store(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $request->validate([
            'jenis_belanja_id' => ['required', 'integer', 'exists:jenis_belanjas,id'],
        ]);

        $jenisBelanjaId = (int) $request->jenis_belanja_id;

        // Duplicate Allocation Protection
        $exists = $kegiatan->kegiatanJenisBelanjas()
            ->where('jenis_belanja_id', $jenisBelanjaId)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Jenis belanja tersebut sudah dialokasikan pada kegiatan ini.');
        }

        // Transaction Safety: Pivot creation + Snapshot Generation
        DB::transaction(function () use ($kegiatan, $jenisBelanjaId) {
            $allocation = KegiatanJenisBelanja::create([
                'kegiatan_id' => $kegiatan->id,
                'jenis_belanja_id' => $jenisBelanjaId,
            ]);

            $templates = TemplateKelengkapan::where('jenis_belanja_id', $jenisBelanjaId)
                ->orderBy('urutan', 'asc')
                ->get();

            foreach ($templates as $template) {
                ChecklistKegiatan::create([
                    'kegiatan_jenis_belanja_id' => $allocation->id,
                    'nama_dokumen' => $template->nama_dokumen,
                    'is_wajib' => $template->is_wajib,
                    'is_lengkap' => false,
                ]);
            }
        });

        return redirect()->back()
            ->with('status', 'Jenis belanja dan snapshot checklist kelengkapan SPJ berhasil dialokasikan.');
    }

    /**
     * Hapus alokasi Jenis Belanja dari Kegiatan dengan proteksi IDOR.
     */
    public function destroy(Kegiatan $kegiatan, KegiatanJenisBelanja $kegiatanJenisBelanja): RedirectResponse
    {
        // IDOR Protection: Pastikan allocation milik kegiatan yang sedang diakses
        if ($kegiatanJenisBelanja->kegiatan_id !== $kegiatan->id) {
            return redirect()->back()
                ->with('error', 'Permintaan alokasi jenis belanja tidak valid.');
        }

        $kegiatanJenisBelanja->delete();

        return redirect()->back()
            ->with('status', 'Alokasi jenis belanja berhasil dihapus dari kegiatan.');
    }
}
