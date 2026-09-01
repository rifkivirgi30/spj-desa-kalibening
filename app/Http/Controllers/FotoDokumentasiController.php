<?php

namespace App\Http\Controllers;

use App\Models\FotoDokumentasi;
use App\Models\Kegiatan;
use App\Models\TahapDokumentasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FotoDokumentasiController extends Controller
{
    /**
     * Validasi ownership foto terhadap kegiatan (IDOR Protection).
     */
    private function validateFotoOwnership(FotoDokumentasi $foto, Kegiatan $kegiatan): bool
    {
        $foto->loadMissing('tahapDokumentasi');
        return $foto->tahapDokumentasi
            && $foto->tahapDokumentasi->kegiatan_id === $kegiatan->id;
    }

    /**
     * Upload foto dokumentasi kegiatan baru.
     */
    public function store(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $request->validate([
            'file_foto' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png',
                'max:10240', // 10 MB limit
            ],
            'nama_tahap' => ['nullable', 'string', 'max:150'],
            'tahap_id' => ['nullable', 'integer', 'exists:tahap_dokumentasis,id'],
        ]);

        // Resolusi Tahap Dokumentasi
        if ($request->filled('tahap_id')) {
            $tahap = TahapDokumentasi::find($request->tahap_id);
            if (!$tahap || $tahap->kegiatan_id !== $kegiatan->id) {
                return redirect()->back()->with('error', 'Tahap dokumentasi tidak valid.');
            }
        } elseif ($request->filled('nama_tahap')) {
            $tahap = $kegiatan->tahapDokumentasis()->firstOrCreate([
                'nama_tahap' => trim($request->nama_tahap),
            ]);
        } else {
            $tahap = $kegiatan->tahapDokumentasis()->firstOrCreate([
                'nama_tahap' => 'Dokumentasi Kegiatan',
            ]);
        }

        $file = $request->file('file_foto');

        // Generate safe filename berbasis UUID
        $extension = $file->getClientOriginalExtension();
        $safeFilename = Str::uuid() . '.' . $extension;
        $storagePath = $file->storeAs('foto-dokumentasi', $safeFilename, 'local');

        FotoDokumentasi::create([
            'tahap_id' => $tahap->id,
            'nama_file_original' => $file->getClientOriginalName(),
            'storage_path' => $storagePath,
            'file_size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->back()->with('status', 'Foto dokumentasi kegiatan berhasil diupload.');
    }

    /**
     * Preview/view foto dokumentasi secara secure (inline).
     */
    public function show(Kegiatan $kegiatan, FotoDokumentasi $foto): StreamedResponse
    {
        // IDOR Protection
        if (!$this->validateFotoOwnership($foto, $kegiatan)) {
            abort(403, 'Akses foto dokumentasi tidak diizinkan.');
        }

        if (!Storage::disk('local')->exists($foto->storage_path)) {
            abort(404, 'File foto tidak ditemukan.');
        }

        $ext = strtolower(pathinfo($foto->nama_file_original, PATHINFO_EXTENSION));
        $mimeType = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            default => 'application/octet-stream',
        };

        return Storage::disk('local')->response($foto->storage_path, $foto->nama_file_original, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $foto->nama_file_original . '"',
        ]);
    }

    /**
     * Download foto dokumentasi secara secure.
     */
    public function download(Kegiatan $kegiatan, FotoDokumentasi $foto): StreamedResponse
    {
        // IDOR Protection
        if (!$this->validateFotoOwnership($foto, $kegiatan)) {
            abort(403, 'Akses foto dokumentasi tidak diizinkan.');
        }

        if (!Storage::disk('local')->exists($foto->storage_path)) {
            abort(404, 'File foto tidak ditemukan.');
        }

        return Storage::disk('local')->download($foto->storage_path, $foto->nama_file_original);
    }

    /**
     * Hapus foto dokumentasi beserta berkas fisik.
     */
    public function destroy(Kegiatan $kegiatan, FotoDokumentasi $foto): RedirectResponse
    {
        // IDOR Protection
        if (!$this->validateFotoOwnership($foto, $kegiatan)) {
            return redirect()->back()->with('error', 'Permintaan penghapusan foto tidak valid.');
        }

        $storagePath = $foto->storage_path;

        // Hapus record database
        $foto->delete();

        // Hapus berkas fisik dari private storage
        if ($storagePath && Storage::disk('local')->exists($storagePath)) {
            Storage::disk('local')->delete($storagePath);
        }

        return redirect()->back()->with('status', 'Foto dokumentasi berhasil dihapus.');
    }
}
