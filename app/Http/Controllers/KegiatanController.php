<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    /**
     * Tampilkan daftar kegiatan desa dengan pencarian global dan advanced filtering.
     */
    public function index(Request $request): View
    {
        $query = Kegiatan::with(['bidang', 'createdBy', 'kegiatanJenisBelanjas.checklistKegiatans'])
            ->withCount(['kegiatanJenisBelanjas', 'dokumens', 'tahapDokumentasis']);

        // 1. Global Search Keyword (nama_kegiatan, deskripsi, nama_bidang)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('bidang', function ($bq) use ($search) {
                      $bq->where('nama_bidang', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Filter Status Kegiatan
        if ($request->filled('status_kegiatan')) {
            if (in_array($request->status_kegiatan, ['Direncanakan', 'Berlangsung', 'Selesai'], true)) {
                $query->where('status_kegiatan', $request->status_kegiatan);
            }
        }

        // 3. Filter Bidang
        if ($request->filled('bidang_id')) {
            if (is_numeric($request->bidang_id) && Bidang::where('id', $request->bidang_id)->exists()) {
                $query->where('bidang_id', $request->bidang_id);
            }
        }

        // 4. Filter Jenis Belanja
        if ($request->filled('jenis_belanja_id')) {
            if (is_numeric($request->jenis_belanja_id) && JenisBelanja::where('id', $request->jenis_belanja_id)->exists()) {
                $query->whereHas('kegiatanJenisBelanjas', function ($q) use ($request) {
                    $q->where('jenis_belanja_id', $request->jenis_belanja_id);
                });
            }
        }

        // 5. Filter Tahun (Existing)
        if ($request->filled('tahun')) {
            if (is_numeric($request->tahun)) {
                $query->where('tahun', $request->tahun);
            }
        }

        // 6. Filter Archive (Existing)
        if ($request->filled('archive')) {
            if ($request->archive === 'archived') {
                $query->where('is_archived', true);
            } elseif ($request->archive === 'active') {
                $query->where('is_archived', false);
            }
        } else {
            $query->where('is_archived', false);
        }

        // 7. Filter Rentang Tanggal Mulai
        $minDate = $request->query('tanggal_mulai_min');
        $maxDate = $request->query('tanggal_mulai_max');
        $validMinDate = $minDate && strtotime($minDate) !== false ? $minDate : null;
        $validMaxDate = $maxDate && strtotime($maxDate) !== false ? $maxDate : null;

        if ($validMinDate && $validMaxDate) {
            if ($validMinDate <= $validMaxDate) {
                $query->whereBetween('tanggal_mulai', [$validMinDate, $validMaxDate]);
            } else {
                $query->where('tanggal_mulai', '>=', $validMinDate);
            }
        } elseif ($validMinDate) {
            $query->where('tanggal_mulai', '>=', $validMinDate);
        } elseif ($validMaxDate) {
            $query->where('tanggal_mulai', '<=', $validMaxDate);
        }

        // 8. Filter Rentang Anggaran
        $hasAnggaranColumn = Schema::hasColumn('kegiatans', 'anggaran');
        if ($hasAnggaranColumn) {
            $minAnggaran = is_numeric($request->min_anggaran) && $request->min_anggaran >= 0 ? (float) $request->min_anggaran : null;
            $maxAnggaran = is_numeric($request->max_anggaran) && $request->max_anggaran >= 0 ? (float) $request->max_anggaran : null;

            if ($minAnggaran !== null && $maxAnggaran !== null) {
                if ($minAnggaran <= $maxAnggaran) {
                    $query->whereBetween('anggaran', [$minAnggaran, $maxAnggaran]);
                } else {
                    $query->where('anggaran', '>=', $minAnggaran);
                }
            } elseif ($minAnggaran !== null) {
                $query->where('anggaran', '>=', $minAnggaran);
            } elseif ($maxAnggaran !== null) {
                $query->where('anggaran', '<=', $maxAnggaran);
            }
        }

        // 9. Filter Status SPJ (0_percent, belum_lengkap, lengkap_100)
        if ($request->filled('spj_status')) {
            match ($request->spj_status) {
                '0_percent' => $query->whereDoesntHave('kegiatanJenisBelanjas.checklistKegiatans', function ($q) {
                    $q->where('is_lengkap', true);
                }),
                'lengkap_100' => $query->whereHas('kegiatanJenisBelanjas.checklistKegiatans')
                    ->whereDoesntHave('kegiatanJenisBelanjas.checklistKegiatans', function ($q) {
                        $q->where('is_lengkap', false);
                    }),
                'belum_lengkap' => $query->whereHas('kegiatanJenisBelanjas.checklistKegiatans', function ($q) {
                    $q->where('is_lengkap', true);
                })->whereHas('kegiatanJenisBelanjas.checklistKegiatans', function ($q) {
                    $q->where('is_lengkap', false);
                }),
                default => null,
            };
        }

        // 10. Sorting (terbaru, terlama, anggaran_terbesar, anggaran_terkecil)
        $sort = $request->query('sort', 'terbaru');
        match ($sort) {
            'terlama' => $query->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'anggaran_terbesar' => $hasAnggaranColumn
                ? $query->orderBy('anggaran', 'desc')->orderBy('id', 'desc')
                : $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
            'anggaran_terkecil' => $hasAnggaranColumn
                ? $query->orderBy('anggaran', 'asc')->orderBy('id', 'asc')
                : $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
            default => $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
        };

        // Pagination 10 data per halaman dengan mempertahankan query string
        $kegiatans = $query->paginate(10)->withQueryString();

        // Hitung progress SPJ per kegiatan secara efisien dari eager loaded relationship
        foreach ($kegiatans as $kegiatan) {
            $checklists = $kegiatan->kegiatanJenisBelanjas->flatMap->checklistKegiatans;
            $totalCount = $checklists->count();
            $completedCount = $checklists->where('is_lengkap', true)->count();

            $kegiatan->total_checklist_count = $totalCount;
            $kegiatan->completed_checklist_count = $completedCount;
            $kegiatan->progress_spj = $totalCount > 0
                ? (int) round(($completedCount / $totalCount) * 100)
                : 0;
        }

        $bidangs = Bidang::orderBy('nama_bidang', 'asc')->get();
        $jenisBelanjas = JenisBelanja::orderBy('nama_jenis_belanja', 'asc')->get();

        $availableYears = Kegiatan::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) date('Y')]);
        }

        return view('kegiatan.index', compact('kegiatans', 'bidangs', 'jenisBelanjas', 'availableYears'));
    }


    /**
     * Tampilkan formulir untuk membuat kegiatan baru.
     */
    public function create(): View
    {
        $bidangs = Bidang::orderBy('nama_bidang', 'asc')->get();

        return view('kegiatan.create', compact('bidangs'));
    }

    /**
     * Simpan kegiatan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'bidang_id' => ['required', 'integer', 'exists:bidangs,id'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'anggaran_awal' => ['required', 'integer', 'min:0'],
            'anggaran' => ['nullable', 'integer', 'min:0'],
            'status_kegiatan' => ['required', Rule::in(['Direncanakan', 'Berlangsung', 'Selesai'])],
            'deskripsi' => ['nullable', 'string'],
        ]);

        // Forced security: created_by selalu diisi Auth::id()
        $validated['created_by'] = Auth::id();
        $validated['is_archived'] = false;

        $kegiatan = Kegiatan::create($validated);

        return redirect()->route('kegiatan.show', $kegiatan)
            ->with('status', 'Kegiatan desa berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail rincian kegiatan desa.
     */
    public function show(Kegiatan $kegiatan): View
    {
        $kegiatan->load([
            'bidang',
            'createdBy',
            'tahapDokumentasis.fotoDokumentasis.uploadedBy',
            'kegiatanJenisBelanjas.jenisBelanja',
            'kegiatanJenisBelanjas.checklistKegiatans.dokumens',
            'dokumens.checklistKegiatan',
        ])
        ->loadCount(['kegiatanJenisBelanjas', 'dokumens', 'tahapDokumentasis', 'fotoDokumentasis']);

        $allocatedJenisBelanjaIds = $kegiatan->kegiatanJenisBelanjas->pluck('jenis_belanja_id');
        $availableJenisBelanjas = JenisBelanja::whereNotIn('id', $allocatedJenisBelanjaIds)
            ->orderBy('nama_jenis_belanja', 'asc')
            ->get();

        return view('kegiatan.show', compact('kegiatan', 'availableJenisBelanjas'));
    }

    /**
     * Tampilkan formulir edit kegiatan.
     */
    public function edit(Kegiatan $kegiatan): View
    {
        $bidangs = Bidang::orderBy('nama_bidang', 'asc')->get();

        return view('kegiatan.edit', compact('kegiatan', 'bidangs'));
    }

    /**
     * Perbarui data kegiatan desa di database.
     */
    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'bidang_id' => ['required', 'integer', 'exists:bidangs,id'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'anggaran_awal' => ['required', 'integer', 'min:0'],
            'anggaran' => ['nullable', 'integer', 'min:0'],
            'status_kegiatan' => ['required', Rule::in(['Direncanakan', 'Berlangsung', 'Selesai'])],
            'deskripsi' => ['nullable', 'string'],
        ]);

        // Protection: created_by tidak boleh diubah
        unset($validated['created_by']);

        $kegiatan->update($validated);

        return redirect()->route('kegiatan.show', $kegiatan)
            ->with('status', 'Data kegiatan desa berhasil diperbarui.');
    }

    /**
     * Hapus kegiatan desa dari database.
     */
    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $kegiatan->delete();

        return redirect()->route('kegiatan.index')
            ->with('status', 'Kegiatan desa berhasil dihapus.');
    }

    /**
     * Toggle status arsip (is_archived) kegiatan desa.
     */
    public function toggleArchive(Kegiatan $kegiatan): RedirectResponse
    {
        $kegiatan->is_archived = !$kegiatan->is_archived;
        $kegiatan->save();

        $message = $kegiatan->is_archived
            ? 'Kegiatan berhasil diarsipkan.'
            : 'Kegiatan berhasil diaktifkan kembali dari arsip.';

        return redirect()->back()->with('status', $message);
    }
}
