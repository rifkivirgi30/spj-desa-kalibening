<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\TahapKegiatan;
use App\Models\DokumenJenisBelanja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class KegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Kegiatan::with(['bidang', 'tahapKegiatans.jenisBelanjas', 'tahapKegiatans.dokumenSpj', 'tahapKegiatans.foto'])
            ->where('status_arsip', false);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhereHas('bidang', fn ($bidang) => $bidang->where('nama_bidang', 'like', "%{$search}%"));
            });
        }

        if (is_numeric($request->query('bidang_id'))) {
            $query->where('bidang_id', $request->query('bidang_id'));
        }

        if (is_numeric($request->query('tahun'))) {
            $query->where('tahun', $request->query('tahun'));
        }

        $minDate = $this->validDate($request->query('tanggal_mulai_min'));
        $maxDate = $this->validDate($request->query('tanggal_mulai_max'));
        if ($minDate && $maxDate && $minDate <= $maxDate) {
            $query->whereBetween('tanggal_mulai', [$minDate, $maxDate]);
        } elseif ($minDate) {
            $query->where('tanggal_mulai', '>=', $minDate);
        } elseif ($maxDate) {
            $query->where('tanggal_mulai', '<=', $maxDate);
        }

        match ($request->query('sort', 'terbaru')) {
            'terlama' => $query->orderBy('tanggal_mulai')->orderBy('id'),
            default => $query->orderByDesc('tanggal_mulai')->orderByDesc('id'),
        };

        $kegiatans = $query->paginate(10)->withQueryString();
        foreach ($kegiatans as $kegiatan) {
            $construction = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
            $required = 0;
            $completed = 0;
            foreach ($kegiatan->tahapKegiatans as $stage) {
                $required += $stage->requiredSpjUnits($construction);
                $completed += $stage->completedSpjUnits($construction);
            }
            $kegiatan->progress_spj = $required > 0 ? (int) round($completed / $required * 100) : 0;
            $kegiatan->realisasi_disetujui = $kegiatan->tahapKegiatans->sum(
                fn ($stage) => $stage->nominalRealisasiDisetujui()
            );
        }

        $bidangs = Bidang::orderBy('id')->get();
        $availableYears = Kegiatan::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) date('Y')]);
        }

        return view('kegiatan.index', compact('kegiatans', 'bidangs', 'availableYears'));
    }

    public function create(): View
    {
        return view('kegiatan.create', ['bidangs' => Bidang::orderBy('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedKegiatan($request);
        $kegiatan = DB::transaction(function () use ($validated) {
            $kegiatan = Kegiatan::create($validated);
            TahapKegiatan::create([
                'kegiatan_id' => $kegiatan->id,
                'nomor_tahapan' => 1,
                'tanggal' => $kegiatan->tanggal_mulai,
            ]);

            return $kegiatan;
        });

        return redirect()->route('kegiatan.show', $kegiatan)->with('status', 'Kegiatan desa berhasil ditambahkan.');
    }

    public function show(Kegiatan $kegiatan): RedirectResponse
    {
        if ($kegiatan->status_arsip) {
            return redirect()->route('kegiatan.arsip.show', $kegiatan);
        }

        return redirect()->route('tahapan-spj.show', $kegiatan);
    }

    public function completedIndex(Request $request): View
    {
        $query = Kegiatan::with(['bidang', 'tahapKegiatans.jenisBelanjas', 'tahapKegiatans.dokumenSpj'])
            ->where('status_arsip', true);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhereHas('bidang', fn ($bidang) => $bidang->where('nama_bidang', 'like', "%{$search}%"));
            });
        }
        if (is_numeric($request->query('bidang_id'))) {
            $query->where('bidang_id', $request->query('bidang_id'));
        }
        if (is_numeric($request->query('tahun'))) {
            $query->where('tahun', $request->query('tahun'));
        }

        $kegiatans = $query->orderByDesc('tahun')->orderBy('nama_kegiatan')->paginate(10)->withQueryString();
        foreach ($kegiatans as $kegiatan) {
            $kegiatan->realisasi_disetujui = $kegiatan->tahapKegiatans->sum(
                fn ($stage) => $stage->nominalRealisasiDisetujui()
            );
        }
        $bidangs = Bidang::orderBy('id')->get();
        $availableYears = Kegiatan::where('status_arsip', true)->select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('kegiatan.selesai-index', compact('kegiatans', 'bidangs', 'availableYears'));
    }

    public function completedShow(Kegiatan $kegiatan): View
    {
        abort_unless($kegiatan->status_arsip, 404);
        $kegiatan->load(['bidang', 'tahapKegiatans.jenisBelanjas.jenisBelanja', 'tahapKegiatans.dokumenSpj', 'tahapKegiatans.foto']);

        return view('kegiatan.selesai-show', compact('kegiatan'));
    }

    public function finishSpj(Kegiatan $kegiatan): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('perangkat_desa'), 403);
        abort_if($kegiatan->status_arsip, 409, 'SPJ kegiatan ini sudah ditandai selesai.');

        $kegiatan->load(['bidang', 'tahapKegiatans.dokumenSpj', 'tahapKegiatans.jenisBelanjas.jenisBelanja', 'tahapKegiatans.foto']);
        $stages = $kegiatan->tahapKegiatans;
        abort_if($stages->isEmpty(), 422, 'Kegiatan belum memiliki tahap SPJ.');

        $requiresPhoto = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
        foreach ($stages as $stage) {
            if (!$stage->hasVerifiedSpjDocuments()) {
                return back()->withErrors(['status_arsip' => 'Semua PDF wajib pada setiap tahap harus lolos validasi Sekdes terlebih dahulu.']);
            }
            if ($requiresPhoto && $stage->foto->isEmpty()) {
                return back()->withErrors(['status_arsip' => 'Setiap tahap bidang Pembangunan harus memiliki minimal satu foto dokumentasi.']);
            }
            if ($stage->status_persetujuan_kades !== 'disetujui') {
                return back()->withErrors(['status_arsip' => 'Semua tahap harus disetujui Kades sebelum SPJ kegiatan ditandai selesai.']);
            }
        }

        $kegiatan->update(['status_arsip' => true]);

        return redirect()->route('kegiatan.arsip.show', $kegiatan)->with('status', 'Kegiatan dipindahkan ke halaman Arsip.');
    }

    public function reopenSpj(Kegiatan $kegiatan): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('perangkat_desa'), 403);
        abort_unless($kegiatan->status_arsip, 409);

        $kegiatan->update(['status_arsip' => false]);

        return redirect()->route('kegiatan.show', $kegiatan)->with('status', 'Kegiatan dibuka kembali dan masuk ke daftar kerja. Persetujuan serta berkas yang ada tetap tersimpan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        abort_unless(!$kegiatan->status_arsip, 409, 'Buka kembali kegiatan sebelum mengubah data.');
        return view('kegiatan.edit', ['kegiatan' => $kegiatan, 'bidangs' => Bidang::orderBy('id')->get()]);
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        abort_unless(!$kegiatan->status_arsip, 409, 'Buka kembali kegiatan sebelum mengubah data.');
        $validated = $this->validatedKegiatan($request, $kegiatan);
        $allocated = (int) DokumenJenisBelanja::whereHas('tahap', fn ($query) => $query->where('kegiatan_id', $kegiatan->id))->sum('nominal_realisasi');
        if ($allocated > (int) $validated['pagu_anggaran']) {
            return back()->withErrors(['pagu_anggaran' => 'Pagu anggaran tidak boleh lebih kecil daripada total realisasi yang sudah dicatat.'])->withInput();
        }
        $kegiatan->update($validated);
        return redirect()->route('kegiatan.show', $kegiatan)->with('status', 'Data kegiatan desa berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        abort_unless(!$kegiatan->status_arsip, 409, 'Buka kembali kegiatan sebelum menghapusnya.');
        $kegiatan->load(['tahapKegiatans.dokumenSpj', 'tahapKegiatans.jenisBelanjas', 'tahapKegiatans.foto']);
        $storagePaths = $kegiatan->tahapKegiatans->flatMap(fn ($stage) => $stage->dokumenSpj->pluck('lokasi_penyimpanan'))
            ->merge($kegiatan->tahapKegiatans->flatMap(fn ($stage) => $stage->jenisBelanjas->pluck('lokasi_penyimpanan')))
            ->merge($kegiatan->tahapKegiatans->flatMap(fn ($stage) => $stage->foto->pluck('lokasi_penyimpanan')))
            ->all();

        try {
            DB::transaction(fn () => $kegiatan->delete());
        } catch (Throwable $exception) {
            Log::error('Gagal menghapus record kegiatan.', ['activity_id' => $kegiatan->id, 'exception' => $exception]);
            return redirect()->back()->with('error', 'Kegiatan gagal dihapus. Data dan berkas tetap tersedia.');
        }

        $filesRemoved = $this->removeStoredFiles($storagePaths);

        return redirect()->route('kegiatan.index')->with(
            $filesRemoved ? 'status' : 'error',
            $filesRemoved
                ? 'Kegiatan desa berhasil dihapus.'
                : 'Data kegiatan telah dihapus, tetapi ada berkas yang gagal dibersihkan. Hubungi pengelola.'
        );
    }

    private function validatedKegiatan(Request $request, ?Kegiatan $kegiatan = null): array
    {
        if (is_string($request->input('nama_kegiatan'))) {
            $request->merge([
                'nama_kegiatan' => preg_replace('/\s+/u', ' ', trim($request->input('nama_kegiatan'))),
            ]);
        }

        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'bidang_id' => ['required', 'integer', 'exists:bidang,id'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'pagu_anggaran' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $sameIdentity = $kegiatan
            && $this->normalizeName($kegiatan->nama_kegiatan) === $this->normalizeName($validated['nama_kegiatan'])
            && (int) $kegiatan->tahun === (int) $validated['tahun'];

        if (!$sameIdentity) {
            $duplicateExists = Kegiatan::query()
                ->where('tahun', $validated['tahun'])
                ->whereRaw('LOWER(TRIM(nama_kegiatan)) = ?', [$this->normalizeName($validated['nama_kegiatan'])])
                ->when($kegiatan, fn ($query) => $query->whereKeyNot($kegiatan->id))
                ->exists();

            if ($duplicateExists) {
                throw ValidationException::withMessages([
                    'nama_kegiatan' => 'Nama kegiatan tersebut sudah digunakan pada tahun anggaran ini. Gunakan nama berbeda atau periksa tahun anggaran.',
                ]);
            }
        }

        return $validated;
    }

    private function validDate(mixed $value): ?string
    {
        return is_string($value) && strtotime($value) !== false ? $value : null;
    }

    private function normalizeName(string $name): string
    {
        return preg_replace('/\s+/u', ' ', mb_strtolower(trim($name))) ?? '';
    }

    private function removeStoredFiles(array $paths): bool
    {
        $removed = true;
        $disk = Storage::disk('local');

        foreach ($paths as $path) {
            try {
                if ($disk->exists($path) && !$disk->delete($path)) {
                    $removed = false;
                    Log::warning('Gagal membersihkan berkas kegiatan.', ['path' => $path]);
                }
            } catch (Throwable $exception) {
                $removed = false;
                Log::warning('Gagal membersihkan berkas kegiatan.', ['path' => $path, 'exception' => $exception]);
            }
        }

        return $removed;
    }
}
