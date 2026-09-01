<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\JenisBelanja;
use App\Models\TemplateKelengkapan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateKelengkapanController extends Controller
{
    /**
     * Tampilkan daftar master Template Kelengkapan terkelompok berdasarkan Jenis Belanja.
     */
    public function index(): View
    {
        $jenisBelanjas = JenisBelanja::with(['templateKelengkapans' => function ($query) {
            $query->orderBy('urutan', 'asc');
        }])->orderBy('id', 'asc')->get();

        return view('master.template_kelengkapan.index', compact('jenisBelanjas'));
    }

    /**
     * Tampilkan formulir untuk membuat Template Kelengkapan baru.
     */
    public function create(Request $request): View
    {
        $jenisBelanjas = JenisBelanja::orderBy('nama_jenis_belanja', 'asc')->get();
        $selectedJenisBelanjaId = $request->query('jenis_belanja_id');

        return view('master.template_kelengkapan.create', compact('jenisBelanjas', 'selectedJenisBelanjaId'));
    }

    /**
     * Simpan Template Kelengkapan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_belanja_id' => ['required', 'integer', 'exists:jenis_belanjas,id'],
            'nama_dokumen' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string'],
            'is_wajib' => ['nullable', 'boolean'],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);

        $validated['is_wajib'] = $request->boolean('is_wajib');

        TemplateKelengkapan::create($validated);

        return redirect()->route('master.template-kelengkapan.index')
            ->with('status', 'Template kelengkapan dokumen berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir untuk mengedit Template Kelengkapan.
     */
    public function edit(TemplateKelengkapan $templateKelengkapan): View
    {
        $jenisBelanjas = JenisBelanja::orderBy('nama_jenis_belanja', 'asc')->get();

        return view('master.template_kelengkapan.edit', compact('templateKelengkapan', 'jenisBelanjas'));
    }

    /**
     * Perbarui data Template Kelengkapan di database.
     */
    public function update(Request $request, TemplateKelengkapan $templateKelengkapan): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_belanja_id' => ['required', 'integer', 'exists:jenis_belanjas,id'],
            'nama_dokumen' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string'],
            'is_wajib' => ['nullable', 'boolean'],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);

        $validated['is_wajib'] = $request->boolean('is_wajib');

        $templateKelengkapan->update($validated);

        return redirect()->route('master.template-kelengkapan.index')
            ->with('status', 'Template kelengkapan dokumen berhasil diperbarui.');
    }

    /**
     * Hapus Template Kelengkapan dari database.
     */
    public function destroy(TemplateKelengkapan $templateKelengkapan): RedirectResponse
    {
        $templateKelengkapan->delete();

        return redirect()->route('master.template-kelengkapan.index')
            ->with('status', 'Template kelengkapan dokumen berhasil dihapus.');
    }
}
