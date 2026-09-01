<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\JenisBelanja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JenisBelanjaController extends Controller
{
    /**
     * Tampilkan daftar master data Jenis Belanja.
     */
    public function index(): View
    {
        $jenisBelanjas = JenisBelanja::withCount('kegiatanJenisBelanjas')
            ->orderBy('id', 'asc')
            ->get();

        return view('master.jenis_belanja.index', compact('jenisBelanjas'));
    }

    /**
     * Tampilkan formulir untuk membuat Jenis Belanja baru.
     */
    public function create(): View
    {
        return view('master.jenis_belanja.create');
    }

    /**
     * Simpan Jenis Belanja baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenis_belanja' => ['required', 'string', 'max:150', 'unique:jenis_belanjas,nama_jenis_belanja'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        JenisBelanja::create($validated);

        return redirect()->route('master.jenis-belanja.index')
            ->with('status', 'Jenis belanja berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir untuk mengedit Jenis Belanja.
     */
    public function edit(JenisBelanja $jenisBelanja): View
    {
        return view('master.jenis_belanja.edit', compact('jenisBelanja'));
    }

    /**
     * Perbarui data Jenis Belanja di database.
     */
    public function update(Request $request, JenisBelanja $jenisBelanja): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenis_belanja' => [
                'required',
                'string',
                'max:150',
                Rule::unique('jenis_belanjas', 'nama_jenis_belanja')->ignore($jenisBelanja->id),
            ],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $jenisBelanja->update($validated);

        return redirect()->route('master.jenis-belanja.index')
            ->with('status', 'Jenis belanja berhasil diperbarui.');
    }

    /**
     * Hapus Jenis Belanja dari database jika tidak digunakan oleh alokasi kegiatan.
     */
    public function destroy(JenisBelanja $jenisBelanja): RedirectResponse
    {
        if ($jenisBelanja->kegiatanJenisBelanjas()->exists()) {
            return redirect()->route('master.jenis-belanja.index')
                ->with('error', 'Jenis belanja tidak dapat dihapus karena sedang digunakan pada alokasi kegiatan.');
        }

        $jenisBelanja->delete();

        return redirect()->route('master.jenis-belanja.index')
            ->with('status', 'Jenis belanja berhasil dihapus.');
    }
}
