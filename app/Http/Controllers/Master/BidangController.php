<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BidangController extends Controller
{
    /**
     * Tampilkan daftar master data Bidang.
     */
    public function index(): View
    {
        $bidangs = Bidang::withCount('kegiatans')->orderBy('id', 'asc')->get();

        return view('master.bidang.index', compact('bidangs'));
    }

    /**
     * Tampilkan formulir untuk membuat Bidang baru.
     */
    public function create(): View
    {
        return view('master.bidang.create');
    }

    /**
     * Simpan Bidang baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bidang' => ['required', 'string', 'max:150', 'unique:bidangs,nama_bidang'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Bidang::create($validated);

        return redirect()->route('master.bidang.index')
            ->with('status', 'Bidang berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir untuk mengedit Bidang.
     */
    public function edit(Bidang $bidang): View
    {
        return view('master.bidang.edit', compact('bidang'));
    }

    /**
     * Perbarui data Bidang di database.
     */
    public function update(Request $request, Bidang $bidang): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bidang' => [
                'required',
                'string',
                'max:150',
                Rule::unique('bidangs', 'nama_bidang')->ignore($bidang->id),
            ],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $bidang->update($validated);

        return redirect()->route('master.bidang.index')
            ->with('status', 'Bidang berhasil diperbarui.');
    }

    /**
     * Hapus Bidang dari database jika belum digunakan oleh kegiatan.
     */
    public function destroy(Bidang $bidang): RedirectResponse
    {
        if ($bidang->kegiatans()->exists()) {
            return redirect()->route('master.bidang.index')
                ->with('error', 'Bidang tidak dapat dihapus karena sedang digunakan oleh kegiatan.');
        }

        $bidang->delete();

        return redirect()->route('master.bidang.index')
            ->with('status', 'Bidang berhasil dihapus.');
    }
}
