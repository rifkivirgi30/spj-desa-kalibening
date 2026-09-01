<?php

namespace App\Http\Controllers;

use App\Models\ChecklistKegiatan;
use App\Models\Dokumen;
use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenSpjController extends Controller
{
    /**
     * Validasi ownership checklist terhadap kegiatan (IDOR Protection).
     */
    private function validateChecklistOwnership(ChecklistKegiatan $checklist, Kegiatan $kegiatan): bool
    {
        $checklist->loadMissing('kegiatanJenisBelanja');
        return $checklist->kegiatanJenisBelanja
            && $checklist->kegiatanJenisBelanja->kegiatan_id === $kegiatan->id;
    }

    /**
     * Validasi ownership dokumen terhadap kegiatan (IDOR Protection).
     */
    private function validateDokumenOwnership(Dokumen $dokumen, Kegiatan $kegiatan): bool
    {
        return $dokumen->kegiatan_id === $kegiatan->id;
    }

    /**
     * Upload dokumen SPJ baru untuk item checklist.
     */
    public function store(Request $request, Kegiatan $kegiatan, ChecklistKegiatan $checklist): RedirectResponse
    {
        // IDOR Protection
        if (!$this->validateChecklistOwnership($checklist, $kegiatan)) {
            return redirect()->back()->with('error', 'Permintaan upload dokumen tidak valid.');
        }

        $request->validate([
            'file_dokumen' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240', // 10 MB
            ],
        ]);

        $file = $request->file('file_dokumen');

        // Generate safe filename menggunakan UUID
        $extension = $file->getClientOriginalExtension();
        $safeFilename = Str::uuid() . '.' . $extension;
        $storagePath = $file->storeAs('dokumen-spj', $safeFilename, 'local');

        Dokumen::create([
            'kegiatan_id' => $kegiatan->id,
            'checklist_kegiatan_id' => $checklist->id,
            'nama_file_original' => $file->getClientOriginalName(),
            'storage_path' => $storagePath,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->back()->with('status', 'Dokumen SPJ berhasil diupload.');
    }

    /**
     * Preview/view dokumen SPJ secara secure (inline).
     */
    public function show(Kegiatan $kegiatan, Dokumen $dokumen): StreamedResponse
    {
        // IDOR Protection
        if (!$this->validateDokumenOwnership($dokumen, $kegiatan)) {
            abort(403, 'Akses dokumen tidak diizinkan.');
        }

        if (!Storage::disk('local')->exists($dokumen->storage_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->response($dokumen->storage_path, $dokumen->nama_file_original, [
            'Content-Type' => $dokumen->mime_type,
            'Content-Disposition' => 'inline; filename="' . $dokumen->nama_file_original . '"',
        ]);
    }

    /**
     * Download dokumen SPJ secara secure.
     */
    public function download(Kegiatan $kegiatan, Dokumen $dokumen): StreamedResponse
    {
        // IDOR Protection
        if (!$this->validateDokumenOwnership($dokumen, $kegiatan)) {
            abort(403, 'Akses dokumen tidak diizinkan.');
        }

        if (!Storage::disk('local')->exists($dokumen->storage_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->download($dokumen->storage_path, $dokumen->nama_file_original);
    }

    /**
     * Replace/ganti dokumen SPJ yang sudah ada.
     */
    public function update(Request $request, Kegiatan $kegiatan, Dokumen $dokumen): RedirectResponse
    {
        // IDOR Protection
        if (!$this->validateDokumenOwnership($dokumen, $kegiatan)) {
            return redirect()->back()->with('error', 'Permintaan penggantian dokumen tidak valid.');
        }

        $request->validate([
            'file_dokumen' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        $file = $request->file('file_dokumen');
        $oldStoragePath = $dokumen->storage_path;

        // Upload file baru terlebih dahulu
        $extension = $file->getClientOriginalExtension();
        $safeFilename = Str::uuid() . '.' . $extension;
        $newStoragePath = $file->storeAs('dokumen-spj', $safeFilename, 'local');

        // Update metadata database
        $dokumen->update([
            'nama_file_original' => $file->getClientOriginalName(),
            'storage_path' => $newStoragePath,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        // Hapus file lama setelah file baru berhasil tersimpan
        if ($oldStoragePath && Storage::disk('local')->exists($oldStoragePath)) {
            Storage::disk('local')->delete($oldStoragePath);
        }

        return redirect()->back()->with('status', 'Dokumen SPJ berhasil diganti.');
    }

    /**
     * Hapus dokumen SPJ beserta file fisik.
     */
    public function destroy(Kegiatan $kegiatan, Dokumen $dokumen): RedirectResponse
    {
        // IDOR Protection
        if (!$this->validateDokumenOwnership($dokumen, $kegiatan)) {
            return redirect()->back()->with('error', 'Permintaan penghapusan dokumen tidak valid.');
        }

        $storagePath = $dokumen->storage_path;

        // Hapus record database
        $dokumen->delete();

        // Hapus file fisik (safe jika file sudah tidak ada)
        if ($storagePath && Storage::disk('local')->exists($storagePath)) {
            Storage::disk('local')->delete($storagePath);
        }

        return redirect()->back()->with('status', 'Dokumen SPJ berhasil dihapus.');
    }
}
