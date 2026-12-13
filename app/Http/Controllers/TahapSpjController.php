<?php

namespace App\Http\Controllers;

use App\Models\DokumenUmum;
use App\Models\FotoTahapKegiatan;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\DokumenJenisBelanja;
use App\Models\TahapKegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class TahapSpjController extends Controller
{
    private const MAX_PDF_KB = 20 * 1024;
    private const MAX_PHOTO_KB = 3 * 1024;
    private const MAX_PHOTOS_PER_REQUEST = 9;

    public function show(Kegiatan $kegiatan): View|RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('perangkat_desa', 'sekretaris_desa'), 403);
        if ($kegiatan->status_arsip) {
            return redirect()->route('kegiatan.arsip.show', $kegiatan);
        }
        $kegiatan->load([
            'bidang',
            'tahapKegiatans.jenisBelanjas.jenisBelanja',
            'tahapKegiatans.dokumenSpj',
            'tahapKegiatans.foto',
        ]);
        $jenisBelanja = JenisBelanja::query()->orderBy('kode')->get();
        $jenisBelanjaTree = $jenisBelanja
            ->filter(fn (JenisBelanja $item) => $item->level() === 1)
            ->map(fn (JenisBelanja $root) => [
                'id' => (string) $root->id,
                'code' => $root->kode,
                'name' => $root->nama_jenis_belanja,
                'groups' => $jenisBelanja
                    ->filter(fn (JenisBelanja $group) => $group->level() === 2 && $group->parentCode() === $root->kode)
                    ->map(fn (JenisBelanja $group) => [
                        'id' => (string) $group->id,
                        'code' => $group->kode,
                        'name' => $group->nama_jenis_belanja,
                        'leaves' => $jenisBelanja
                            ->filter(fn (JenisBelanja $leaf) => $leaf->level() === 3 && $leaf->parentCode() === $group->kode)
                            ->map(fn (JenisBelanja $leaf) => [
                                'id' => (string) $leaf->id,
                                'code' => $leaf->kode,
                                'name' => $leaf->nama_jenis_belanja,
                            ])->values()->all(),
                    ])->filter(fn (array $group) => $group['leaves'] !== [])->values()->all(),
            ])
            ->filter(fn (array $root) => $root['groups'] !== [])->values();
        if (auth()->user()->hasRole('sekretaris_desa')) {
            $reviewStages = $kegiatan->tahapKegiatans
                ->filter(fn (TahapKegiatan $stage) => $stage->shouldAppearInSekdesReview())
                ->values();

            if ($reviewStages->isEmpty()) {
                return redirect()->route('sekdes.review.index')
                    ->with('status', 'Belum ada tahap lengkap yang menunggu validasi Sekdes.');
            }

            $kegiatan->setRelation('tahapKegiatans', $reviewStages);
        }

        foreach ($kegiatan->tahapKegiatans as $stage) {
            $construction = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
            $required = $stage->requiredSpjUnits($construction);
            $completed = $stage->completedSpjUnits($construction);
            $stage->progress_spj_tahap = $required > 0 ? (int) round($completed / $required * 100) : 0;
            $stage->status_tampilan = $this->stageStatusLabel($stage, $construction);
        }

        $canFinishSpj = $this->allStagesApproved($kegiatan);

        return view('kegiatan.tahapan', compact('kegiatan', 'jenisBelanjaTree', 'canFinishSpj'));
    }

    public function kadesIndex(): View
    {
        $kegiatans = Kegiatan::with(['bidang', 'tahapKegiatans.jenisBelanjas.jenisBelanja', 'tahapKegiatans.dokumenSpj', 'tahapKegiatans.foto'])
            ->where('status_arsip', false)
            ->orderByDesc('tahun')->orderBy('nama_kegiatan')->get()
            ->map(function (Kegiatan $kegiatan) {
                $readyStages = $this->readyStages($kegiatan);
                $kegiatan->pending_kades_count = $readyStages->reject(fn ($stage) => $stage->status_persetujuan_kades === 'disetujui')->count();
                $kegiatan->approved_kades_count = $readyStages->where('status_persetujuan_kades', 'disetujui')->count();
                $kegiatan->setRelation('tahapKegiatans', $readyStages);
                return $kegiatan;
            })->filter(fn (Kegiatan $kegiatan) => $kegiatan->tahapKegiatans->isNotEmpty())->values();

        return view('kades.paket-index', compact('kegiatans'));
    }

    public function reviewIndex(): View
    {
        abort_unless(auth()->user()->hasRole('sekretaris_desa'), 403);
        $kegiatans = Kegiatan::with(['bidang', 'tahapKegiatans.dokumenSpj', 'tahapKegiatans.jenisBelanjas'])
            ->where('status_arsip', false)
            ->orderByDesc('tahun')->orderBy('nama_kegiatan')->get();

        $kegiatans = $kegiatans->map(function (Kegiatan $kegiatan): Kegiatan {
            $reviewStages = $kegiatan->tahapKegiatans
                ->filter(fn (TahapKegiatan $stage) => $stage->shouldAppearInSekdesReview())
                ->values();
            $kegiatan->setRelation('tahapKegiatans', $reviewStages);

            return $kegiatan;
        })->filter(fn (Kegiatan $kegiatan) => $kegiatan->tahapKegiatans->isNotEmpty())->values();

        return view('sekdes.review-index', compact('kegiatans'));
    }

    public function kadesShow(Kegiatan $kegiatan): View|RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('kepala_desa'), 403);
        if ($kegiatan->status_arsip) {
            return redirect()->route('kegiatan.arsip.show', $kegiatan);
        }
        $kegiatan->load(['bidang', 'tahapKegiatans.jenisBelanjas.jenisBelanja', 'tahapKegiatans.dokumenSpj', 'tahapKegiatans.foto']);
        $tahapanSiap = $this->readyStages($kegiatan);

        return view('kades.paket-show', compact('kegiatan', 'tahapanSiap'));
    }

    public function viewPdf(Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenUmum $dokumen)
    {
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $dokumen->tahapan_kegiatan_id === $tahap->id, 404);
        $this->authorizeStageFile($kegiatan, $tahap, $dokumen);
        abort_unless(Storage::disk('local')->exists($dokumen->lokasi_penyimpanan), 404);

        return Storage::disk('local')->response($dokumen->lokasi_penyimpanan, $dokumen->nama_file, [
            'Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadPdf(Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenUmum $dokumen)
    {
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $dokumen->tahapan_kegiatan_id === $tahap->id, 404);
        $this->authorizeStageFile($kegiatan, $tahap, $dokumen);
        abort_unless(Storage::disk('local')->exists($dokumen->lokasi_penyimpanan), 404);

        return Storage::disk('local')->download($dokumen->lokasi_penyimpanan, $dokumen->nama_file);
    }

    public function viewRealisasiPdf(Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenJenisBelanja $realisasi)
    {
        $this->authorizeStageRealisasi($kegiatan, $tahap, $realisasi);
        abort_unless($realisasi->nama_file && $realisasi->lokasi_penyimpanan
            && Storage::disk('local')->exists($realisasi->lokasi_penyimpanan), 404);

        return Storage::disk('local')->response($realisasi->lokasi_penyimpanan, $realisasi->nama_file, [
            'Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadRealisasiPdf(Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenJenisBelanja $realisasi)
    {
        $this->authorizeStageRealisasi($kegiatan, $tahap, $realisasi);
        abort_unless($realisasi->nama_file && $realisasi->lokasi_penyimpanan
            && Storage::disk('local')->exists($realisasi->lokasi_penyimpanan), 404);

        return Storage::disk('local')->download($realisasi->lokasi_penyimpanan, $realisasi->nama_file);
    }

    public function viewPhoto(Kegiatan $kegiatan, TahapKegiatan $tahap, FotoTahapKegiatan $foto)
    {
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $foto->tahapan_kegiatan_id === $tahap->id, 404);
        $this->authorizeStagePhoto($kegiatan, $tahap);
        abort_unless(Storage::disk('local')->exists($foto->lokasi_penyimpanan), 404);

        return Storage::disk('local')->response($foto->lokasi_penyimpanan, $foto->nama_file, [
            'Content-Type' => Storage::disk('local')->mimeType($foto->lokasi_penyimpanan), 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadPhoto(Kegiatan $kegiatan, TahapKegiatan $tahap, FotoTahapKegiatan $foto)
    {
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $foto->tahapan_kegiatan_id === $tahap->id, 404);
        $this->authorizeStagePhoto($kegiatan, $tahap);
        abort_unless(Storage::disk('local')->exists($foto->lokasi_penyimpanan), 404);

        return Storage::disk('local')->download($foto->lokasi_penyimpanan, $foto->nama_file);
    }

    public function storeStage(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        $stages = $kegiatan->tahapKegiatans()->count();
        $isConstruction = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
        abort_if($stages >= ($isConstruction ? 4 : 1), 422, 'Batas jumlah tahap kegiatan telah tercapai.');

        $data = $request->validate([
            'tanggal' => ['required', 'date'],
        ]);
        if ($message = $this->stageDateOrderError($kegiatan, $stages + 1, $data['tanggal'])) {
            return back()->withErrors(['tanggal' => $message])->withInput();
        }

        $kegiatan->tahapKegiatans()->create([
            'nomor_tahapan' => $stages + 1,
            'tanggal' => $data['tanggal'],
            'progres_fisik' => null,
        ]);

        return back()->with('status', 'Tahap baru berhasil ditambahkan.');
    }

    public function updateStage(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id, 404);
        $this->ensureStageCanBeEdited($tahap);
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'progres_fisik' => ['nullable', 'integer', 'between:0,100'],
        ]);
        if ($message = $this->stageDateOrderError($kegiatan, $tahap->nomor_tahapan, $data['tanggal'])) {
            return back()->withErrors(['tanggal' => $message])->withInput();
        }
        $newProgress = array_key_exists('progres_fisik', $data)
            ? ($data['progres_fisik'] === null ? null : (int) $data['progres_fisik'])
            : $tahap->progres_fisik;
        $changed = $tahap->tanggal?->toDateString() !== $data['tanggal']
            || $tahap->progres_fisik !== $newProgress;
        if ($changed) {
            $data['status_persetujuan_kades'] = 'belum_diajukan';
        }
        $tahap->update($data);

        return back()->with('status', 'Informasi tahap berhasil diperbarui.');
    }

    public function saveAllocation(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id, 404);
        $this->ensureStageCanBeEdited($tahap);
        $data = $request->validate([
            'jenis_belanja_ids' => ['required', 'array', 'min:1'],
            'jenis_belanja_ids.*' => ['required', 'integer', 'distinct', Rule::exists('jenis_belanja', 'jenis_belanja_id')],
            'nominal_realisasis' => ['required', 'array', 'min:1'],
            'nominal_realisasis.*' => ['required', 'integer', 'min:1'],
            'jenis_belanja_files' => ['sometimes', 'array'],
            'jenis_belanja_files.*' => ['sometimes', 'file', 'mimes:pdf', 'max:'.self::MAX_PDF_KB],
        ]);

        $jenisIds = array_map('intval', $data['jenis_belanja_ids']);
        $amounts = array_map('intval', $data['nominal_realisasis']);
        if (count($jenisIds) !== count($amounts)) {
            throw ValidationException::withMessages(['nominal_realisasis' => 'Isi nominal untuk setiap jenis belanja yang dipilih.']);
        }

        $jenisBelanjas = JenisBelanja::whereIn('jenis_belanja_id', $jenisIds)->get()->keyBy(fn (JenisBelanja $jenis) => (int) $jenis->jenis_belanja_id);
        if ($jenisBelanjas->count() !== count($jenisIds) || $jenisBelanjas->contains(fn (JenisBelanja $jenis) => !$jenis->isAllocatable())) {
            throw ValidationException::withMessages(['jenis_belanja_ids' => 'Pilih rincian jenis belanja yang valid pada tingkat terakhir.']);
        }

        $allocations = collect($jenisIds)->values()->mapWithKeys(fn (int $id, int $index) => [$id => $amounts[$index]]);
        $uploadedFiles = $request->file('jenis_belanja_files', []);
        $unknownFileIds = collect(array_keys($uploadedFiles))->map(fn ($id) => (int) $id)->diff($allocations->keys());
        if ($unknownFileIds->isNotEmpty()) {
            throw ValidationException::withMessages(['jenis_belanja_files' => 'PDF hanya dapat diunggah untuk jenis belanja yang tercantum pada tahap ini.']);
        }

        $existingAllocations = DokumenJenisBelanja::where('tahapan_kegiatan_id', $tahap->id)->get()->keyBy('jenis_belanja_id');
        foreach ($allocations as $jenisId => $amount) {
            $existing = $existingAllocations->get($jenisId);
            if (! isset($uploadedFiles[$jenisId]) && (! $existing || ! $existing->nama_file || ! $existing->lokasi_penyimpanan || (int) $existing->nominal_realisasi !== $amount)) {
                throw ValidationException::withMessages([
                    'jenis_belanja_files.'.$jenisId => 'Unggah PDF untuk jenis belanja ini. Jika nominal diubah, unggah PDF revisi yang sesuai.',
                ]);
            }
        }
        $submittedIds = $allocations->keys()->map(fn ($id) => (int) $id)->sort()->values()->all();
        $existingIds = $existingAllocations->keys()->map(fn ($id) => (int) $id)->sort()->values()->all();
        $allocationChanged = $submittedIds !== $existingIds;
        if (! $allocationChanged) {
            foreach ($allocations as $jenisId => $amount) {
                if ((int) $existingAllocations->get($jenisId)->nominal_realisasi !== $amount) {
                    $allocationChanged = true;
                    break;
                }
            }
        }
        $hasNewPdf = $uploadedFiles !== [];

        $obsoletePaths = collect();
        $storedPaths = [];

        try {
            DB::transaction(function () use ($uploadedFiles, $kegiatan, $tahap, $allocations, $allocationChanged, $hasNewPdf, &$obsoletePaths, &$storedPaths) {
                $lockedKegiatan = Kegiatan::whereKey($kegiatan->id)->lockForUpdate()->firstOrFail();
                $lockedStage = TahapKegiatan::whereKey($tahap->id)->lockForUpdate()->firstOrFail();
                $this->ensureStageCanBeEdited($lockedStage);
                $oldStageTotal = (int) DokumenJenisBelanja::where('tahapan_kegiatan_id', $tahap->id)->sum('nominal_realisasi');
                $newStageTotal = (int) $allocations->sum();
                $total = (int) DokumenJenisBelanja::whereHas('tahap', fn ($query) => $query->where('kegiatan_id', $kegiatan->id))
                    ->sum('nominal_realisasi') - $oldStageTotal + $newStageTotal;

                if ($total > (int) $lockedKegiatan->pagu_anggaran) {
                    throw ValidationException::withMessages([
                        'nominal_realisasis' => 'Total realisasi seluruh tahap tidak boleh melebihi anggaran awal.',
                    ]);
                }

                $existingAllocations = DokumenJenisBelanja::where('tahapan_kegiatan_id', $tahap->id)->get()->keyBy('jenis_belanja_id');
                $removedIds = $existingAllocations->pluck('jenis_belanja_id')->diff($allocations->keys());
                if ($removedIds->isNotEmpty()) {
                    $obsoletePaths = $obsoletePaths->merge($existingAllocations->only($removedIds->all())
                        ->pluck('lokasi_penyimpanan')->filter());
                    DokumenJenisBelanja::where('tahapan_kegiatan_id', $tahap->id)->whereIn('jenis_belanja_id', $removedIds)->delete();
                }

                foreach ($allocations as $jenisId => $amount) {
                    $existing = $existingAllocations->get($jenisId);
                    $values = ['nominal_realisasi' => $amount];

                    if (isset($uploadedFiles[$jenisId])) {
                        $file = $uploadedFiles[$jenisId];
                        $path = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/'.Str::uuid().'.pdf';
                        $stored = Storage::disk('local')->putFileAs(dirname($path), $file, basename($path));
                        if (! $stored) {
                            throw ValidationException::withMessages(['jenis_belanja_files.'.$jenisId => 'PDF gagal disimpan. Silakan coba kembali.']);
                        }
                        $storedPaths[] = $path;
                        if ($existing?->lokasi_penyimpanan) $obsoletePaths->push($existing->lokasi_penyimpanan);
                        $values = array_merge($values, [
                            'nama_file' => $file->getClientOriginalName(),
                            'lokasi_penyimpanan' => $path,
                            'ukuran_file' => Storage::disk('local')->size($path),
                            'status_validasi' => 'menunggu_verifikasi',
                            'catatan_validasi' => null,
                            'divalidasi_pada' => null,
                        ]);
                    } elseif ($allocationChanged && $existing?->nama_file) {
                        $values = array_merge($values, [
                            'status_validasi' => 'menunggu_verifikasi',
                            'divalidasi_pada' => null,
                        ]);
                    }

                    DokumenJenisBelanja::updateOrCreate(
                        ['tahapan_kegiatan_id' => $tahap->id, 'jenis_belanja_id' => $jenisId],
                        $values
                    );
                }

                if ($allocationChanged || $hasNewPdf) {
                    $tahap->update([
                        'status_persetujuan_kades' => 'belum_diajukan',
                    ]);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPaths($storedPaths, 'rollback unggah PDF jenis belanja');
            throw $exception;
        }

        $obsoletePathsRemoved = $this->deleteStoredPaths(
            $obsoletePaths->filter(fn ($path) => $path && ! in_array($path, $storedPaths, true))->unique(),
            'penggantian PDF jenis belanja'
        );

        return back()->with(
            $obsoletePathsRemoved ? 'status' : 'error',
            $obsoletePathsRemoved
                ? ($allocationChanged || $hasNewPdf
                    ? 'Rincian dan PDF tiap jenis belanja berhasil disimpan. PDF yang diunggah menunggu validasi Sekdes.'
                    : 'Tidak ada perubahan pada jenis belanja dan PDF tahap.')
                : 'PDF jenis belanja berhasil disimpan, tetapi file lama gagal dibersihkan. Hubungi pengelola.'
        );
    }

    public function destroyAllocation(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenJenisBelanja $alokasi): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $alokasi->tahapan_kegiatan_id === $tahap->id, 404);
        $this->ensureStageCanBeEdited($tahap);

        $documentPath = $alokasi->lokasi_penyimpanan;
        DB::transaction(function () use ($tahap, $alokasi): void {
            $alokasi->delete();
            DokumenJenisBelanja::where('tahapan_kegiatan_id', $tahap->id)
                ->whereNotNull('nama_file')
                ->get()
                ->each(fn (DokumenJenisBelanja $allocation) => $allocation->update([
                    'status_validasi' => 'menunggu_verifikasi',
                    'divalidasi_pada' => null,
                ]));
            $tahap->update(['status_persetujuan_kades' => 'belum_diajukan']);
        });

        $fileRemoved = ! $documentPath || $this->deleteStoredPaths([$documentPath], 'penghapusan PDF jenis belanja');

        return back()->with($fileRemoved ? 'status' : 'error', $fileRemoved
            ? 'Jenis belanja dan PDF terkait berhasil dihapus dari tahap.'
            : 'Jenis belanja berhasil dihapus, tetapi PDF lama gagal dibersihkan. Hubungi pengelola.');
    }

    public function storePdf(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id, 404);
        $this->ensureStageCanBeEdited($tahap);
        $data = $request->validate([
            'file_pdf' => ['required', 'file', 'mimes:pdf', 'max:'.self::MAX_PDF_KB],
        ]);
        $old = DokumenUmum::where('tahapan_kegiatan_id', $tahap->id)->first();
        $path = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/'.Str::uuid().'.pdf';
        $stored = Storage::disk('local')->putFileAs(dirname($path), $data['file_pdf'], basename($path));
        if (!$stored) {
            return back()->withErrors(['file_pdf' => 'File gagal disimpan. Silakan coba kembali.']);
        }

        try {
            DB::transaction(function () use ($old, $data, $tahap, $path) {
                $document = DokumenUmum::updateOrCreate(
                    ['tahapan_kegiatan_id' => $tahap->id],
                    [
                        'nama_file' => $data['file_pdf']->getClientOriginalName(),
                        'lokasi_penyimpanan' => $path,
                        'ukuran_file' => Storage::disk('local')->size($path),
                        'status_validasi' => 'menunggu_verifikasi',
                        'divalidasi_pada' => null,
                    ]
                );
                $tahap->update([
                    'status_persetujuan_kades' => 'belum_diajukan',
                ]);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPaths([$path], 'rollback unggah dokumen umum');
            throw $exception;
        }
        $oldFileRemoved = !$old || $old->lokasi_penyimpanan === $path
            || $this->deleteStoredPaths([$old->lokasi_penyimpanan], 'penggantian dokumen umum');

        return back()->with(
            $oldFileRemoved ? 'status' : 'error',
            $oldFileRemoved
                ? 'PDF berhasil diunggah dan menunggu validasi Sekdes.'
                : 'PDF baru tersimpan dan menunggu validasi Sekdes, tetapi file lama gagal dibersihkan. Hubungi pengelola.'
        );
    }

    public function destroyGeneralPdf(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id, 404);
        $this->ensureStageCanBeEdited($tahap);

        $document = DokumenUmum::where('tahapan_kegiatan_id', $tahap->id)->firstOrFail();
        $path = $document->lokasi_penyimpanan;

        DB::transaction(function () use ($document, $tahap): void {
            $document->delete();
            $tahap->update([
                'status_persetujuan_kades' => 'belum_diajukan',
            ]);
        });

        $fileRemoved = ! $path || $this->deleteStoredPaths([$path], 'penghapusan PDF dokumen umum');

        return back()->with(
            $fileRemoved ? 'status' : 'error',
            $fileRemoved
                ? 'PDF dokumen umum berhasil dihapus. Unggah kembali berkas untuk melengkapi tahap.'
                : 'Data PDF dokumen umum sudah dihapus, tetapi file fisiknya gagal dibersihkan. Hubungi pengelola.'
        );
    }

    public function destroyExpensePdf(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenJenisBelanja $dokumen): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id
            && $dokumen->tahapan_kegiatan_id === $tahap->id, 404);
        $this->ensureStageCanBeEdited($tahap);
        abort_unless($dokumen->nama_file || $dokumen->lokasi_penyimpanan, 404);

        $path = $dokumen->lokasi_penyimpanan;
        DB::transaction(function () use ($dokumen, $tahap): void {
            $dokumen->update([
                'nama_file' => null,
                'lokasi_penyimpanan' => null,
                'ukuran_file' => null,
                'status_validasi' => 'menunggu_verifikasi',
                'catatan_validasi' => null,
                'divalidasi_pada' => null,
            ]);
            $tahap->update([
                'status_persetujuan_kades' => 'belum_diajukan',
            ]);
        });

        $fileRemoved = ! $path || $this->deleteStoredPaths([$path], 'penghapusan PDF jenis belanja');

        return back()->with(
            $fileRemoved ? 'status' : 'error',
            $fileRemoved
                ? 'PDF jenis belanja berhasil dihapus. Jenis belanja dan nominalnya tetap tersimpan.'
                : 'Data PDF jenis belanja sudah dihapus, tetapi file fisiknya gagal dibersihkan. Hubungi pengelola.'
        );
    }

    public function verify(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenUmum $dokumen): RedirectResponse
    {
        return $this->verifySpjFile($request, $kegiatan, $tahap, $dokumen, 'dokumen');
    }

    public function verifyRealisasi(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenJenisBelanja $realisasi): RedirectResponse
    {
        return $this->verifySpjFile($request, $kegiatan, $tahap, $realisasi, 'realisasi');
    }

    private function verifySpjFile(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenUmum|DokumenJenisBelanja $file, string $kind): RedirectResponse
    {
        abort_unless($request->user()->hasRole('sekretaris_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $file->tahapan_kegiatan_id === $tahap->id, 404);
        abort_if(in_array($tahap->status_persetujuan_kades, ['disetujui', 'perlu_perbaikan'], true), 409, 'Validasi Sekdes terkunci setelah Kades memberikan keputusan. Tahap harus diperbaiki dan diajukan ulang terlebih dahulu.');
        abort_unless($file instanceof DokumenUmum || ($file->nama_file && $file->lokasi_penyimpanan), 404);
        $statusField = 'status_validasi_'.$kind.'_'.$file->id;
        $noteField = 'catatan_validasi_'.$kind.'_'.$file->id;
        $data = $request->validateWithBag('verifikasi_'.$kind.'_'.$file->id, [
            $statusField => ['required', Rule::in(['lolos_verifikasi', 'perlu_perbaikan'])],
            $noteField => ['required_if:'.$statusField.',perlu_perbaikan', 'nullable', 'string', 'max:5000'],
        ]);
        $checkedAt = now();
        $readyForKades = false;
        DB::transaction(function () use ($data, $statusField, $noteField, $file, $tahap, $kegiatan, $checkedAt, &$readyForKades) {
            $file->update([
                'status_validasi' => $data[$statusField],
                'catatan_validasi' => $data[$noteField] ?? null,
                'divalidasi_pada' => $checkedAt,
            ]);

            $tahap->unsetRelation('dokumenSpj');
            $tahap->unsetRelation('jenisBelanjas');
            $tahap->unsetRelation('foto');
            $tahap->load(['dokumenSpj', 'jenisBelanjas', 'foto']);
            $construction = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
            $readyForKades = $tahap->hasVerifiedSpjDocuments() && (!$construction || $tahap->foto->isNotEmpty());

            // A new Sekdes decision invalidates any earlier Kades decision.
            $tahap->update([
                'status_persetujuan_kades' => $readyForKades ? 'menunggu_persetujuan' : 'belum_diajukan',
            ]);
        });

        return back()->with('status', 'Hasil validasi berhasil dicatat.');
    }

    public function cancelVerification(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenUmum $dokumen): RedirectResponse
    {
        return $this->cancelSpjVerification($request, $kegiatan, $tahap, $dokumen);
    }

    public function cancelRealisasiVerification(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenJenisBelanja $realisasi): RedirectResponse
    {
        return $this->cancelSpjVerification($request, $kegiatan, $tahap, $realisasi);
    }

    private function cancelSpjVerification(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenUmum|DokumenJenisBelanja $file): RedirectResponse
    {
        abort_unless($request->user()->hasRole('sekretaris_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $file->tahapan_kegiatan_id === $tahap->id, 404);
        abort_unless($file->status_validasi === 'lolos_verifikasi', 409, 'Hanya validasi yang berstatus lolos yang dapat dibatalkan.');
        abort_unless(in_array($tahap->status_persetujuan_kades, ['belum_diajukan', 'menunggu_persetujuan'], true), 409, 'Validasi Sekdes tidak dapat dibatalkan setelah Kades memberikan keputusan.');

        DB::transaction(function () use ($file, $tahap): void {
            // Keep the last review note and timestamp as context for the renewed check.
            $file->update(['status_validasi' => 'menunggu_verifikasi']);
            $tahap->update(['status_persetujuan_kades' => 'belum_diajukan']);
        });

        return back()->with('status', 'Validasi PDF dibatalkan. PDF kembali menunggu validasi Sekdes.');
    }

    public function decideByKades(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap): RedirectResponse
    {
        abort_unless($request->user()->hasRole('kepala_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id, 404);

        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['disetujui', 'perlu_perbaikan', 'batalkan_persetujuan'])],
            'catatan' => ['required_if:keputusan,perlu_perbaikan', 'nullable', 'string', 'max:5000'],
        ]);

        if ($data['keputusan'] === 'batalkan_persetujuan') {
            abort_unless($tahap->status_persetujuan_kades === 'disetujui', 409, 'Hanya tahap yang sudah disetujui yang dapat dibatalkan persetujuannya.');
            $tahap->update([
                'status_persetujuan_kades' => 'menunggu_persetujuan',
                'catatan_kades' => null,
            ]);

            return back()->with('status', 'Persetujuan Kades dibatalkan. Tahap kembali menunggu persetujuan Kades.');
        }

        $kegiatan->loadMissing('bidang');
        $tahap->load(['dokumenSpj', 'jenisBelanjas', 'foto']);
        if ($tahap->status_persetujuan_kades === 'perlu_perbaikan') {
            return back()->with('error', 'Tahap sudah dikembalikan. Perangkat Desa perlu memperbaiki berkas dan mengajukannya kembali untuk divalidasi Sekdes.');
        }
        if ($tahap->status_persetujuan_kades !== 'menunggu_persetujuan') {
            return back()->with('error', 'Status tahap sudah berubah dan belum menunggu keputusan Kades. Muat ulang halaman sebelum melanjutkan.');
        }
        $construction = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
        abort_unless($tahap->hasVerifiedSpjDocuments() && (!$construction || $tahap->foto->isNotEmpty()), 422, 'Tahap belum siap untuk keputusan Kades. Pastikan semua PDF lolos validasi Sekdes dan foto wajib sudah tersedia.');

        $approved = $data['keputusan'] === 'disetujui';
        $tahap->update([
            'status_persetujuan_kades' => $approved ? 'disetujui' : 'perlu_perbaikan',
            'catatan_kades' => $approved ? null : $data['catatan'],
        ]);

        return back()->with('status', $approved
            ? 'Tahap SPJ berhasil disetujui Kades.'
            : 'Tahap SPJ dikembalikan kepada Perangkat Desa untuk diperbaiki.');
    }

    public function storePhotos(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id, 404);
        $this->ensureStageCanBeEdited($tahap);
        abort_unless(str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan'), 404);
        $data = $request->validate([
            'foto_files' => ['nullable', 'array', 'max:'.self::MAX_PHOTOS_PER_REQUEST],
            'foto_files.*' => ['image', 'mimes:jpg,jpeg,png', 'max:'.self::MAX_PHOTO_KB],
            'foto_camera' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:'.self::MAX_PHOTO_KB],
            'foto_gallery' => ['nullable', 'array', 'min:1', 'max:'.self::MAX_PHOTOS_PER_REQUEST],
            'foto_gallery.*' => ['image', 'mimes:jpg,jpeg,png', 'max:'.self::MAX_PHOTO_KB],
            'progres_fisik' => ['nullable', 'integer', 'between:0,100'],
        ]);
        if (array_key_exists('progres_fisik', $data)) {
            $progress = $data['progres_fisik'] === null ? null : (int) $data['progres_fisik'];
            if ($message = $this->stageProgressOrderError($kegiatan, $tahap, $progress)) {
                return back()->withErrors(['progres_fisik' => $message])->withInput();
            }
        }
        $files = collect($data['foto_files'] ?? [])
            ->merge(collect([$data['foto_camera'] ?? null])->filter())
            ->merge($data['foto_gallery'] ?? []);
        if ($files->count() > self::MAX_PHOTOS_PER_REQUEST) {
            return back()->withErrors([
                'foto_files' => 'Maksimal 9 foto dapat diunggah dalam satu kali simpan. Foto lainnya dapat diunggah pada kiriman berikutnya.',
            ])->withInput();
        }
        $hasProgressInput = array_key_exists('progres_fisik', $data);
        $statusAfterPhotoChange = $this->statusAfterPhotoChange($tahap);
        $progressChanged = $hasProgressInput
            && $tahap->progres_fisik !== ($data['progres_fisik'] === null ? null : (int) $data['progres_fisik']);
        $stageContentChanged = $files->isNotEmpty() || $progressChanged;
        if ($files->isEmpty() && !$hasProgressInput) {
            return back()->withErrors(['foto_files' => 'Pilih foto atau isi progress untuk menyimpan dokumentasi tahap.']);
        }
        if ($files->isEmpty() && !$tahap->foto()->exists()) {
            return back()->withErrors(['foto_files' => 'Tambahkan minimal satu foto pada setiap tahap dokumentasi.']);
        }
        $storedPaths = [];
        try {
            DB::transaction(function () use ($files, $kegiatan, $tahap, $hasProgressInput, $stageContentChanged, $statusAfterPhotoChange, $data, &$storedPaths): void {
                foreach ($files as $file) {
                    $mime = $file->getMimeType();
                    $extension = match ($mime) {
                        'image/png' => 'png',
                        'image/jpeg' => strtolower($file->getClientOriginalExtension()) === 'jpeg' ? 'jpeg' : 'jpg',
                        default => throw ValidationException::withMessages([
                            'foto_files' => 'Gunakan foto JPG, JPEG, atau PNG yang valid.',
                        ]),
                    };
                    $path = 'foto-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/'.Str::uuid().'.'.$extension;
                    $storedPaths[] = $path;
                    $storedPath = Storage::disk('local')->putFileAs(dirname($path), $file, basename($path));
                    if (!$storedPath) {
                        throw ValidationException::withMessages(['foto_files' => 'Salah satu foto gagal disimpan. Tidak ada foto dari kiriman ini yang disimpan.']);
                    }

                    FotoTahapKegiatan::create([
                        'tahapan_kegiatan_id' => $tahap->id,
                        'nama_file' => $file->getClientOriginalName(),
                        'lokasi_penyimpanan' => $storedPath,
                        'ukuran_file' => Storage::disk('local')->size($storedPath),
                    ]);
                }

                if ($hasProgressInput) {
                    $tahap->update(['progres_fisik' => $data['progres_fisik'] ?? null]);
                }
                if ($stageContentChanged) {
                    $tahap->update(['status_persetujuan_kades' => $statusAfterPhotoChange]);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPaths($storedPaths, 'rollback unggah foto tahap');
            if ($exception instanceof ValidationException) {
                return back()->withErrors($exception->errors())->withInput();
            }
            throw $exception;
        }

        return back()->with('status', $files->isEmpty()
            ? 'Progres fisik tahap berhasil diperbarui.'
            : 'Dokumentasi tahap berhasil disimpan.');
    }

    public function destroyPhoto(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, FotoTahapKegiatan $foto): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $foto->tahapan_kegiatan_id === $tahap->id, 404);
        $this->ensureStageCanBeEdited($tahap);
        $path = $foto->lokasi_penyimpanan;
        $statusAfterPhotoChange = $this->statusAfterPhotoChange($tahap);
        DB::transaction(function () use ($foto, $tahap, $statusAfterPhotoChange): void {
            $foto->delete();
            $tahap->update(['status_persetujuan_kades' => $statusAfterPhotoChange]);
        });
        $fileRemoved = $this->deleteStoredPaths([$path], 'penghapusan foto dokumentasi');

        return back()->with(
            $fileRemoved ? 'status' : 'error',
            $fileRemoved ? 'Foto berhasil dihapus.' : 'Data foto sudah dihapus, tetapi file fisiknya gagal dibersihkan. Hubungi pengelola.'
        );
    }

    public function replacePhoto(Request $request, Kegiatan $kegiatan, TahapKegiatan $tahap, FotoTahapKegiatan $foto): RedirectResponse
    {
        abort_unless($request->user()->hasRole('perangkat_desa'), 403);
        $this->ensureSpjIsActive($kegiatan);
        abort_unless($tahap->kegiatan_id === $kegiatan->id && $foto->tahapan_kegiatan_id === $tahap->id, 404);
        $this->ensureStageCanBeEdited($tahap);
        $data = $request->validate([
            'file_foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:'.self::MAX_PHOTO_KB],
        ]);
        $file = $data['file_foto'];
        $mime = $file->getMimeType();
        $extension = match ($mime) {
            'image/png' => 'png',
            'image/jpeg' => strtolower($file->getClientOriginalExtension()) === 'jpeg' ? 'jpeg' : 'jpg',
            default => null,
        };
        if ($extension === null) {
            return back()->withErrors(['file_foto' => 'Gunakan foto JPG, JPEG, atau PNG yang valid.']);
        }
        $newPath = 'foto-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/'.Str::uuid().'.'.$extension;
        if (!Storage::disk('local')->putFileAs(dirname($newPath), $file, basename($newPath))) {
            return back()->withErrors(['foto' => 'Foto pengganti gagal disimpan.']);
        }
        $oldPath = $foto->lokasi_penyimpanan;
        $statusAfterPhotoChange = $this->statusAfterPhotoChange($tahap);
        try {
            DB::transaction(function () use ($foto, $tahap, $file, $newPath, $statusAfterPhotoChange): void {
                $foto->update([
                    'nama_file' => $file->getClientOriginalName(),
                    'lokasi_penyimpanan' => $newPath,
                    'ukuran_file' => Storage::disk('local')->size($newPath),
                ]);
                $tahap->update(['status_persetujuan_kades' => $statusAfterPhotoChange]);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPaths([$newPath], 'rollback penggantian foto');
            throw $exception;
        }
        $oldFileRemoved = $this->deleteStoredPaths([$oldPath], 'penggantian foto dokumentasi');
        return back()->with(
            $oldFileRemoved ? 'status' : 'error',
            $oldFileRemoved ? 'Foto berhasil diganti.' : 'Foto baru tersimpan, tetapi file lama gagal dibersihkan. Hubungi pengelola.'
        );
    }

    private function readyStages(Kegiatan $kegiatan): Collection
    {
        return $kegiatan->tahapKegiatans->filter(function (TahapKegiatan $tahap) use ($kegiatan) {
            if (!in_array($tahap->status_persetujuan_kades, ['menunggu_persetujuan', 'disetujui'], true)) return false;

            $documents = $tahap->dokumenSpj;
            $general = $documents->first();
            if (!$general || $general->status_validasi !== 'lolos_verifikasi') return false;
            if ($tahap->jenisBelanjas->isNotEmpty() && !$tahap->hasVerifiedSpjDocuments()) return false;

            return !str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan') || $tahap->foto->isNotEmpty();
        })->values();
    }

    private function statusAfterPhotoChange(TahapKegiatan $tahap): string
    {
        return $tahap->status_persetujuan_kades === 'perlu_perbaikan'
            && $tahap->hasVerifiedSpjDocuments()
                ? 'menunggu_persetujuan'
                : 'belum_diajukan';
    }

    private function allStagesApproved(Kegiatan $kegiatan): bool
    {
        return $kegiatan->canBeArchived();
    }

    private function ensureSpjIsActive(Kegiatan $kegiatan): void
    {
        abort_if($kegiatan->status_arsip, 409, 'SPJ kegiatan sudah selesai. Buka kembali kegiatan untuk mengubah datanya.');
    }

    private function ensureStageCanBeEdited(TahapKegiatan $tahap): void
    {
        abort_if(
            $tahap->status_persetujuan_kades === 'disetujui',
            409,
            'Tahap terkunci setelah disetujui Kades. Tanggal tahap, nominal, dan berkas hanya dapat diubah jika tahap dikembalikan untuk perbaikan.'
        );
    }

    private function stageStatusLabel(TahapKegiatan $tahap, bool $requiresPhoto): string
    {
        $documents = $tahap->spjDocuments();
        if (! $tahap->hasCompleteSpjDocuments()) {
            return 'Belum Lengkap';
        }

        if ($documents->contains(fn ($document) => $document->status_validasi === 'perlu_perbaikan')) {
            return 'Perlu Perbaikan Sekdes';
        }

        if (!$tahap->hasVerifiedSpjDocuments()) {
            return 'Menunggu Validasi Sekdes';
        }

        if ($requiresPhoto && $tahap->foto->isEmpty()) {
            return 'Menunggu Foto Dokumentasi';
        }

        return match ($tahap->status_persetujuan_kades) {
            'disetujui' => 'Disetujui Kades',
            'perlu_perbaikan' => 'Perlu Perbaikan Kades',
            default => 'Validasi Sekdes lolos · Menunggu verifikasi Kades',
        };
    }

    private function stageDateOrderError(Kegiatan $kegiatan, int $stageNumber, string $date): ?string
    {
        $proposedDate = Carbon::parse($date)->startOfDay();
        $activityStart = Carbon::parse($kegiatan->tanggal_mulai)->startOfDay();
        $activityEnd = Carbon::parse($kegiatan->tanggal_selesai)->startOfDay();

        if ($proposedDate->lessThan($activityStart) || $proposedDate->greaterThan($activityEnd)) {
            return 'Tanggal tahapan kegiatan harus berada di antara tanggal mulai dan tanggal selesai kegiatan.';
        }

        $previousDate = $kegiatan->tahapKegiatans()
            ->where('nomor_tahapan', '<', $stageNumber)
            ->orderByDesc('nomor_tahapan')
            ->value('tanggal');
        $nextDate = $kegiatan->tahapKegiatans()
            ->where('nomor_tahapan', '>', $stageNumber)
            ->orderBy('nomor_tahapan')
            ->value('tanggal');

        if ($previousDate && !$proposedDate->greaterThan(Carbon::parse($previousDate)->startOfDay())) {
            return 'Tanggal tahap harus setelah tahap sebelumnya dan sebelum tahap berikutnya.';
        }

        if ($nextDate && !$proposedDate->lessThan(Carbon::parse($nextDate)->startOfDay())) {
            return 'Tanggal tahap harus lebih awal daripada tanggal tahap berikutnya.';
        }

        return null;
    }

    private function stageProgressOrderError(Kegiatan $kegiatan, TahapKegiatan $tahap, ?int $progress): ?string
    {
        if ($progress === null) {
            return null;
        }

        $previousProgress = $kegiatan->tahapKegiatans()
            ->where('nomor_tahapan', '<', $tahap->nomor_tahapan)
            ->whereNotNull('progres_fisik')
            ->orderByDesc('nomor_tahapan')
            ->value('progres_fisik');
        $nextProgress = $kegiatan->tahapKegiatans()
            ->where('nomor_tahapan', '>', $tahap->nomor_tahapan)
            ->whereNotNull('progres_fisik')
            ->orderBy('nomor_tahapan')
            ->value('progres_fisik');

        if ($previousProgress !== null && $progress < (int) $previousProgress) {
            return 'Progres fisik tahap ini tidak boleh lebih rendah daripada tahap sebelumnya.';
        }

        if ($nextProgress !== null && $progress > (int) $nextProgress) {
            return 'Progres fisik tahap ini tidak boleh lebih tinggi daripada tahap berikutnya.';
        }

        return null;
    }

    private function authorizeStageFile(Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenUmum $dokumen): void
    {
        $user = auth()->user();
        abort_unless($user && $user->hasRole('perangkat_desa', 'sekretaris_desa', 'kepala_desa'), 403);
        abort_unless($user->hasRole('perangkat_desa', 'sekretaris_desa') || $this->readyStages($kegiatan)->contains('tahapan_kegiatan_id', $tahap->tahapan_kegiatan_id), 404);
    }

    private function authorizeStageRealisasi(Kegiatan $kegiatan, TahapKegiatan $tahap, DokumenJenisBelanja $realisasi): void
    {
        abort_unless($tahap->kegiatan_id === $kegiatan->id
            && $realisasi->tahapan_kegiatan_id === $tahap->id
            && $realisasi->nama_file
            && $realisasi->lokasi_penyimpanan, 404);
        $user = auth()->user();
        abort_unless($user && $user->hasRole('perangkat_desa', 'sekretaris_desa', 'kepala_desa'), 403);
        abort_unless($user->hasRole('perangkat_desa', 'sekretaris_desa') || $this->readyStages($kegiatan)->contains('tahapan_kegiatan_id', $tahap->tahapan_kegiatan_id), 404);
    }

    private function authorizeStagePhoto(Kegiatan $kegiatan, TahapKegiatan $tahap): void
    {
        $user = auth()->user();
        abort_unless($user && $user->hasRole('perangkat_desa', 'sekretaris_desa', 'kepala_desa'), 403);
        abort_unless($user->hasRole('perangkat_desa', 'sekretaris_desa') || $this->readyStages($kegiatan)->contains('tahapan_kegiatan_id', $tahap->tahapan_kegiatan_id), 404);
    }

    private function deleteStoredPaths(iterable $paths, string $context): bool
    {
        $disk = Storage::disk('local');
        $removed = true;

        foreach ($paths as $path) {
            if (!$path) {
                continue;
            }

            try {
                if ($disk->exists($path) && !$disk->delete($path)) {
                    $removed = false;
                    Log::warning('Berkas lama gagal dibersihkan setelah perubahan data.', [
                        'context' => $context,
                        'path' => $path,
                    ]);
                }
            } catch (Throwable $exception) {
                $removed = false;
                Log::warning('Berkas lama gagal dibersihkan setelah perubahan data.', [
                    'context' => $context,
                    'path' => $path,
                    'exception' => $exception,
                ]);
            }
        }

        return $removed;
    }
}
