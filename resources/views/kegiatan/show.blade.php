@extends('layouts.app')

@section('title', 'Detail Kegiatan Desa - ' . $kegiatan->nama_kegiatan)

@section('content')
<div class="space-y-6">

    <!-- Action Header Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
        <!-- Top Gov Accent Line -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-start space-x-3.5">
                <a href="{{ route('kegiatan.index') }}" class="p-2.5 text-slate-500 hover:text-slate-900 bg-slate-100 hover:bg-slate-200/80 rounded-xl transition flex-shrink-0" title="Kembali ke Daftar Kegiatan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-[#14532D] border border-emerald-200/80">
                            Tahun Anggaran {{ $kegiatan->tahun }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $kegiatan->is_archived ? 'bg-slate-100 text-slate-700 border border-slate-200' : 'bg-blue-50 text-blue-800 border border-blue-200' }}">
                            {{ $kegiatan->is_archived ? 'Arsip' : 'Aktif Dalam Sistem' }}
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight tracking-tight">
                        {{ $kegiatan->nama_kegiatan }}
                    </h2>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('kegiatan.pdf-keseluruhan.view', $kegiatan) }}" target="_blank" rel="noopener"
                    class="inline-flex items-center px-3 py-2 border border-blue-200 text-xs font-semibold rounded-xl text-blue-800 bg-blue-50 hover:bg-blue-100 transition shadow-2xs">
                    Lihat Keseluruhan
                </a>
                <a href="{{ route('kegiatan.pdf-keseluruhan.download', $kegiatan) }}"
                    class="inline-flex items-center px-3 py-2 border border-emerald-200 text-xs font-semibold rounded-xl text-[#14532D] bg-emerald-50 hover:bg-emerald-100 transition shadow-2xs">
                    Download Keseluruhan
                </a>
                <a href="{{ route('kegiatan.edit', $kegiatan) }}"
                    class="inline-flex items-center px-3 py-2 border border-slate-300 text-xs font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 transition shadow-2xs space-x-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Edit</span>
                </a>

                <form action="{{ route('kegiatan.archive', $kegiatan) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center px-3 py-2 border border-slate-300 text-xs font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 transition shadow-2xs">
                        @if ($kegiatan->is_archived)
                            Buka Arsip
                        @else
                            Arsipkan
                        @endif
                    </button>
                </form>

                <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST" class="inline"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan {{ $kegiatan->nama_kegiatan }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-rose-200 text-xs font-bold rounded-xl text-rose-700 bg-rose-50 hover:bg-rose-100 transition shadow-2xs">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    @php
        $checklists = $kegiatan->kegiatanJenisBelanjas->flatMap->checklistKegiatans;
        $totalChecklist = $checklists->count();
        $completedChecklist = $checklists->where('is_lengkap', true)->count();
        $remainingChecklist = $totalChecklist - $completedChecklist;
        $progressSpj = $totalChecklist > 0 ? (int) round(($completedChecklist / $totalChecklist) * 100) : 0;
        $barColor = $progressSpj < 50 ? 'bg-amber-500' : ($progressSpj < 100 ? 'bg-[#1E3A5F]' : 'bg-[#166534]');
        $totalChecklists = $totalChecklist;
        $completedChecklists = $completedChecklist;
        $remainingChecklists = $remainingChecklist;
        $overallProgress = $totalChecklist > 0 ? round(($completedChecklist / $totalChecklist) * 100, 2) : 0;
    @endphp

    <!-- Ringkasan Kegiatan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Status Kegiatan</p>
            <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $kegiatan->status_kegiatan }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Tahun Anggaran</p>
            <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $kegiatan->tahun }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Anggaran Tetap</p>
            <p class="text-sm font-extrabold text-slate-900 mt-1">
                {{ $kegiatan->anggaran !== null ? 'Rp ' . number_format($kegiatan->anggaran, 0, ',', '.') : 'Belum ditetapkan' }}
            </p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Progress SPJ</p>
            <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $progressSpj }}% terpenuhi</p>
        </div>
    </div>

    <!-- Rincian Informasi Kegiatan -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 space-y-6">
        <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3.5 flex items-center tracking-tight">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#14532D] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Rincian Informasi Kegiatan
        </h3>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 text-xs">
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Nama Kegiatan:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">{{ $kegiatan->nama_kegiatan }}</dd>
            </div>
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Bidang Kegiatan:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">{{ $kegiatan->bidang->nama_bidang ?? '-' }}</dd>
            </div>
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Tahun Anggaran:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">{{ $kegiatan->tahun }}</dd>
            </div>
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Anggaran Awal:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">{{ $kegiatan->anggaran_awal !== null ? 'Rp ' . number_format($kegiatan->anggaran_awal, 0, ',', '.') : '-' }}</dd>
            </div>
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Anggaran Tetap:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">{{ $kegiatan->anggaran !== null ? 'Rp ' . number_format($kegiatan->anggaran, 0, ',', '.') : '-' }}</dd>
            </div>
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Tanggal Mulai:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">{{ $kegiatan->tanggal_mulai ? $kegiatan->tanggal_mulai->format('d M Y') : '-' }}</dd>
            </div>
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Tanggal Selesai:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">{{ $kegiatan->tanggal_selesai ? $kegiatan->tanggal_selesai->format('d M Y') : '-' }}</dd>
            </div>
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Dibuat Oleh:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">
                    {{ $kegiatan->createdBy->name ?? '-' }}
                    @if ($kegiatan->createdBy && $kegiatan->createdBy->jabatan)
                        <span class="text-slate-500 font-normal text-xs">({{ $kegiatan->createdBy->jabatan }})</span>
                    @endif
                </dd>
            </div>
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80 md:col-span-2">
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Waktu Terdaftar / Diperbarui:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">
                    {{ $kegiatan->created_at ? $kegiatan->created_at->format('d M Y H:i') : '-' }} /
                    {{ $kegiatan->updated_at ? $kegiatan->updated_at->format('d M Y H:i') : '-' }}
                </dd>
            </div>
        </dl>

        @if ($kegiatan->deskripsi)
            <div class="pt-2">
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">Deskripsi Kegiatan</h4>
                <p class="text-xs text-slate-700 bg-slate-50/90 p-4 rounded-xl border border-slate-200/80 leading-relaxed whitespace-pre-line font-medium">
                    {{ $kegiatan->deskripsi }}
                </p>
            </div>
        @endif
    </div>

    <!-- Jenis Belanja Section -->
    <section class="space-y-4" id="jenis-belanja">
        <div>
            <h3 class="text-base font-extrabold text-slate-900">Jenis Belanja</h3>
            <p class="text-xs text-slate-500 mt-1">{{ $kegiatan->kegiatan_jenis_belanjas_count ?? $kegiatan->kegiatanJenisBelanjas->count() }} jenis belanja teralokasi. Kelola alokasi dan checklist SPJ terkait di sini.</p>
        </div>
        @include('kegiatan.jenis_belanja._manage')
    </section>

    @php
        $normalizeNamaTahap = fn ($value) => preg_replace('/\s+/u', ' ', mb_strtolower(trim($value)));
        $namaKegiatan = $normalizeNamaTahap($kegiatan->nama_kegiatan);
        $storedStages = $kegiatan->tahapDokumentasis
            ->reject(fn ($stage) => $namaKegiatan !== '' && str_contains($normalizeNamaTahap($stage->nama_tahap), $namaKegiatan))
            ->values();
        $defaultStageDefinitions = [
            ['label' => 'Tahap Awal', 'aliases' => ['Tahap Awal', 'Tahap 1']],
            ['label' => 'Pelaksanaan', 'aliases' => ['Pelaksanaan', 'Tahap 2']],
            ['label' => 'Tahap Akhir', 'aliases' => ['Tahap Akhir', 'Tahap 3']],
        ];
        $displayStages = collect();
        $usedStageIds = [];

        foreach ($defaultStageDefinitions as $definition) {
            $matchedStages = $storedStages->filter(fn ($stage) => in_array($stage->nama_tahap, $definition['aliases'], true))->values();
            foreach ($matchedStages as $matchedStage) {
                $usedStageIds[] = $matchedStage->id;
            }
            $uploadStage = $matchedStages->first(fn ($stage) => $stage->nama_tahap === $definition['label']) ?? $matchedStages->first();
            $displayStages->push([
                'label' => $definition['label'],
                'value' => $uploadStage?->nama_tahap ?? $definition['label'],
                'photos' => $matchedStages->flatMap->fotoDokumentasis->values(),
            ]);
        }

        foreach ($storedStages->whereNotIn('id', $usedStageIds) as $stage) {
            $displayStages->push([
                'label' => $stage->nama_tahap,
                'value' => $stage->nama_tahap,
                'photos' => $stage->fotoDokumentasis,
            ]);
        }
        $stagesWithPhotos = $displayStages->filter(fn ($stage) => $stage['photos']->isNotEmpty());
        $totalFotosDokumentasi = $storedStages->sum(fn ($stage) => $stage->fotoDokumentasis->count());
    @endphp

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Dokumentasi Kegiatan</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $totalFotosDokumentasi }} foto dokumentasi &middot; {{ $storedStages->count() }} tahap tersimpan</p>
            </div>
            <form action="{{ route('tahap-dokumentasi.store', $kegiatan) }}" method="POST" class="flex gap-2 w-full lg:w-auto">
                @csrf
                <input type="text" name="nama_tahap" required maxlength="150" placeholder="Nama tahap tambahan"
                    class="min-w-0 flex-1 lg:w-52 text-xs border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-[#166534] outline-none">
                <button type="submit" class="shrink-0 px-3 py-2 bg-[#1E3A5F] text-white text-xs font-bold rounded-lg">+ Tambah Tahap</button>
            </form>
        </div>

        @if ($stagesWithPhotos->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 items-start">
            @foreach ($stagesWithPhotos as $displayStage)
                @foreach ($displayStage['photos'] as $foto)
                <section class="min-w-0 rounded-xl border border-slate-200 bg-slate-50/60 overflow-hidden">
                    <div class="bg-[#1E3A5F] px-4 py-3">
                        <h4 class="font-extrabold text-white tracking-wide">{{ $displayStage['label'] }}</h4>
                    </div>
                    <div class="p-4 space-y-4">
                                    <article class="min-w-0 rounded-lg border border-slate-200 bg-white overflow-hidden">
                                        <a href="{{ route('foto.view', [$kegiatan, $foto]) }}" target="_blank" class="block aspect-video bg-slate-100">
                                            <img src="{{ route('foto.view', [$kegiatan, $foto]) }}" alt="Foto dokumentasi" class="w-full h-full object-cover" loading="lazy">
                                        </a>
                                        <div class="p-3 space-y-2 text-xs">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-1 font-extrabold text-emerald-800">{{ $foto->progress_percentage }}%</span>
                                            </div>
                                            <p class="break-words text-slate-700">{{ filled($foto->keterangan) ? $foto->keterangan : 'Tidak ada keterangan.' }}</p>
                                            <p class="flex flex-wrap items-center gap-x-2 text-[10px] font-medium text-slate-500">
                                                <span>{{ $foto->file_size !== null ? number_format($foto->file_size / 1024, 1) . ' KB' : 'Ukuran tidak tersedia' }}</span>
                                                <span aria-hidden="true">&middot;</span>
                                                <time datetime="{{ $foto->created_at?->toIso8601String() }}">{{ $foto->created_at?->format('d M Y') ?? '-' }}</time>
                                            </p>
                                            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-2">
                                                <a href="{{ route('foto.view', [$kegiatan, $foto]) }}" target="_blank" class="font-bold text-blue-700 hover:underline">Lihat</a>
                                                <a href="{{ route('foto.download', [$kegiatan, $foto]) }}" class="font-bold text-emerald-700 hover:underline">Download</a>
                                                <form action="{{ route('foto.destroy', [$kegiatan, $foto]) }}" method="POST" onsubmit="return confirm('Hapus foto {{ $foto->nama_file_original }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="font-bold text-rose-700 hover:underline">Hapus</button>
                                                </form>
                                            </div>
                                            <details class="border-t border-slate-100 pt-2">
                                                <summary class="cursor-pointer font-semibold text-slate-700">Edit</summary>
                                                <form action="{{ route('foto.update', [$kegiatan, $foto]) }}" method="POST" class="mt-2 space-y-2">
                                                    @csrf @method('PUT')
                                                    <label class="block">Tahap
                                                        <select name="tahap_id" required class="w-full text-xs border border-slate-300 rounded-lg p-2.5 bg-white">
                                                            @foreach ($storedStages as $stage)
                                                                @php
                                                                    $labelTahapEdit = match ($stage->nama_tahap) {
                                                                        'Tahap 1' => 'Tahap Awal',
                                                                        'Tahap 2' => 'Pelaksanaan',
                                                                        'Tahap 3' => 'Tahap Akhir',
                                                                        default => $stage->nama_tahap,
                                                                    };
                                                                @endphp
                                                                <option value="{{ $stage->id }}" @selected($stage->id === $foto->tahap_id)>{{ $labelTahapEdit }}</option>
                                                            @endforeach
                                                        </select>
                                                    </label>
                                                    <label class="block">Progress (%)
                                                        <input type="number" name="progress_percentage" min="0" max="100" value="{{ $foto->progress_percentage }}" required class="mt-1 w-full border border-slate-300 rounded-lg p-2">
                                                    </label>
                                                    <label class="block">Keterangan
                                                        <textarea name="keterangan" maxlength="1000" rows="2" class="mt-1 w-full border border-slate-300 rounded-lg p-2">{{ $foto->keterangan }}</textarea>
                                                    </label>
                                                    <button type="submit" class="px-3 py-2 bg-slate-800 text-white rounded-lg font-bold">Simpan</button>
                                                </form>
                                            </details>
                                        </div>
                                    </article>
                    </div>
                </section>
                @endforeach
            @endforeach
            </div>
        @endif

        <section class="rounded-xl border border-slate-200 p-4 sm:p-5 space-y-4">
            <div>
                <h4 class="font-bold text-slate-900">Tambah Dokumentasi</h4>
                <p class="text-xs text-slate-500 mt-1">Pilih satu foto untuk satu kali upload. Foto berikutnya diunggah melalui proses terpisah.</p>
            </div>
            <form action="{{ route('foto.store', $kegiatan) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">
                @csrf
                <div class="md:col-span-2 xl:col-span-1">
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Foto Dokumentasi <span class="text-rose-600">*</span></label>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="ambil-foto-dokumentasi" class="inline-flex items-center gap-2 rounded-lg bg-[#1E3A5F] px-3 py-2 text-xs font-bold text-white hover:bg-[#172E4D]">
                            <span aria-hidden="true">&#128247;</span> Ambil Foto
                        </button>
                        <button type="button" id="pilih-foto-dokumentasi" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                            <span aria-hidden="true">&#128444;</span> Pilih Foto
                        </button>
                    </div>
                    <input type="file" name="file_foto" id="foto-dokumentasi-input" required accept="image/jpeg,image/png,.jpg,.jpeg,.png" class="sr-only">
                    <p class="mt-2 text-[10px] text-slate-500">Pilih satu foto JPG/JPEG/PNG (maks. 10 MB).</p>
                    <p id="foto-dokumentasi-error" class="mt-1 hidden text-xs font-medium text-rose-600" role="alert">Pilih satu foto sebelum menyimpan dokumentasi.</p>
                    <div id="foto-dokumentasi-preview" class="mt-3 hidden overflow-hidden rounded-lg border border-slate-200 bg-white p-2">
                        <img id="foto-dokumentasi-preview-image" src="" alt="Preview foto dokumentasi" class="max-h-56 w-full rounded-md object-contain">
                        <p id="foto-dokumentasi-file-name" class="mt-2 break-all text-xs text-slate-600"></p>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tahap</label>
                    <select name="nama_tahap" required class="w-full text-xs border border-slate-300 rounded-lg p-2.5 bg-white">
                        @foreach ($displayStages as $displayStage)
                            <option value="{{ $displayStage['value'] }}">{{ $displayStage['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Progress (%)</label>
                    <input type="number" name="progress_percentage" min="0" max="100" value="0" required class="w-full text-xs border border-slate-300 rounded-lg p-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                    <input type="text" name="keterangan" maxlength="1000" class="w-full text-xs border border-slate-300 rounded-lg p-2">
                </div>
                <div class="md:col-span-2 xl:col-span-5 flex justify-end">
                    <button id="simpan-dokumentasi" type="submit" disabled class="cursor-not-allowed rounded-lg bg-[#14532D] px-4 py-2 text-xs font-bold text-white opacity-50 disabled:opacity-50">Simpan Dokumentasi</button>
                </div>
            </form>
        </section>
    </div>
</div>
<script>
    (() => {
        const input = document.getElementById('foto-dokumentasi-input');
        const ambilFoto = document.getElementById('ambil-foto-dokumentasi');
        const pilihFoto = document.getElementById('pilih-foto-dokumentasi');
        const preview = document.getElementById('foto-dokumentasi-preview');
        const previewImage = document.getElementById('foto-dokumentasi-preview-image');
        const fileName = document.getElementById('foto-dokumentasi-file-name');
        const error = document.getElementById('foto-dokumentasi-error');
        const saveButton = document.getElementById('simpan-dokumentasi');
        const form = input?.closest('form');
        let previewUrl = null;

        if (!input || !ambilFoto || !pilihFoto || !form) return;

        ambilFoto.addEventListener('click', () => {
            input.setAttribute('capture', 'environment');
            input.click();
        });

        pilihFoto.addEventListener('click', () => {
            input.removeAttribute('capture');
            input.click();
        });

        input.addEventListener('change', () => {
            const foto = input.files?.[0];
            error.classList.add('hidden');

            if (!foto) {
                saveButton.disabled = true;
                saveButton.classList.add('cursor-not-allowed', 'opacity-50');
                preview.classList.add('hidden');
                return;
            }

            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(foto);
            previewImage.src = previewUrl;
            fileName.textContent = foto.name;
            preview.classList.remove('hidden');
            saveButton.disabled = false;
            saveButton.classList.remove('cursor-not-allowed', 'opacity-50');
        });

        form.addEventListener('submit', (event) => {
            if (!input.files?.length) {
                event.preventDefault();
                error.classList.remove('hidden');
                pilihFoto.focus();
            }
        });
    })();
</script>
@endsection
