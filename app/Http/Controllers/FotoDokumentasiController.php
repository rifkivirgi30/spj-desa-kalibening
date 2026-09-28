<?php

namespace App\Http\Controllers;

use App\Models\FotoDokumentasi;
use App\Models\Kegiatan;
use App\Models\TahapDokumentasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FotoDokumentasiController extends Controller
{
    private function tahapMengandungNamaKegiatan(string $namaTahap, Kegiatan $kegiatan): bool
    {
        $normalize = static fn (string $value): string => preg_replace('/\s+/u', ' ', mb_strtolower(trim($value)));
        $namaKegiatan = $normalize($kegiatan->nama_kegiatan);

        return $namaKegiatan !== '' && str_contains($normalize($namaTahap), $namaKegiatan);
    }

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
            'progress_percentage' => ['required', 'integer', 'between:0,100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($request->filled('nama_tahap') && $this->tahapMengandungNamaKegiatan($request->input('nama_tahap'), $kegiatan)) {
            throw ValidationException::withMessages([
                'nama_tahap' => 'Nama tahap tidak boleh menggunakan judul kegiatan.',
            ]);
        }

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
            'progress_percentage' => $request->integer('progress_percentage'),
            'keterangan' => $request->input('keterangan'),
        ]);

        return redirect()->back()->with('status', 'Foto dokumentasi kegiatan berhasil diupload.');
    }

    public function storeTahap(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tahap' => ['required', 'string', 'max:150'],
        ]);

        $namaTahap = trim($validated['nama_tahap']);
        if ($this->tahapMengandungNamaKegiatan($namaTahap, $kegiatan)) {
            throw ValidationException::withMessages([
                'nama_tahap' => 'Nama tahap tidak boleh menggunakan judul kegiatan.',
            ]);
        }
        if ($kegiatan->tahapDokumentasis()->where('nama_tahap', $namaTahap)->exists()) {
            throw ValidationException::withMessages(['nama_tahap' => 'Nama tahap sudah digunakan pada kegiatan ini.']);
        }

        $jumlahTahap = $kegiatan->tahapDokumentasis()->count();
        if ($jumlahTahap < 3) {
            foreach (['Tahap 1', 'Tahap 2', 'Tahap 3'] as $namaTahapDefault) {
                $kegiatan->tahapDokumentasis()->firstOrCreate(['nama_tahap' => $namaTahapDefault]);
            }
        }

        if ($kegiatan->tahapDokumentasis()->where('nama_tahap', $namaTahap)->exists()) {
            return redirect()->back()->with('status', 'Tahap dokumentasi berhasil ditambahkan.');
        }

        $kegiatan->tahapDokumentasis()->create(['nama_tahap' => $namaTahap]);

        return redirect()->back()->with('status', 'Tahap dokumentasi berhasil ditambahkan.');
    }

    public function update(Request $request, Kegiatan $kegiatan, FotoDokumentasi $foto): RedirectResponse
    {
        if (!$this->validateFotoOwnership($foto, $kegiatan)) {
            return redirect()->back()->with('error', 'Permintaan perubahan foto tidak valid.');
        }

        $validated = $request->validate([
            'tahap_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('tahap_dokumentasis', 'id')->where('kegiatan_id', $kegiatan->id),
            ],
            'progress_percentage' => ['required', 'integer', 'between:0,100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        if (isset($validated['tahap_id'])) {
            $tahap = $kegiatan->tahapDokumentasis()->findOrFail($validated['tahap_id']);
            if ($this->tahapMengandungNamaKegiatan($tahap->nama_tahap, $kegiatan)) {
                throw ValidationException::withMessages([
                    'tahap_id' => 'Nama tahap tidak boleh menggunakan judul kegiatan.',
                ]);
            }
        }

        $foto->update($validated);

        return redirect()->back()->with('status', 'Informasi foto dokumentasi berhasil diperbarui.');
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
