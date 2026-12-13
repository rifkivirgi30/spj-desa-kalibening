@extends('layouts.app')

@section('title', 'Detail Kegiatan - '.$kegiatan->nama_kegiatan)

@section('content')
<main class="mx-auto w-full max-w-7xl space-y-6">
    <header class="app-page-card relative flex flex-wrap items-start justify-between gap-4 overflow-hidden rounded-3xl border bg-gradient-to-br from-white via-white to-emerald-50/70 p-5 sm:p-7">
        <div><a href="{{ auth()->user()->hasRole('sekretaris_desa') ? route('sekdes.review.index') : route('kegiatan.index') }}" class="app-back-link">&larr; {{ auth()->user()->hasRole('sekretaris_desa') ? 'Daftar validasi' : 'Daftar kegiatan' }}</a><p class="mt-3 text-sm text-slate-500">{{ $kegiatan->tahun }} · {{ $kegiatan->bidang->nama_bidang }}</p><h1 class="mt-1 text-2xl font-extrabold">{{ $kegiatan->nama_kegiatan }}</h1></div>
        @if(auth()->user()->hasRole('perangkat_desa'))<div class="flex flex-wrap gap-2"><a href="{{ route('kegiatan.edit', $kegiatan) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700">Edit Kegiatan</a><form method="POST" action="{{ route('kegiatan.destroy', $kegiatan) }}" onsubmit="return confirm('Hapus kegiatan dan seluruh berkas terkait?')">@csrf @method('DELETE')<button class="rounded-lg border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700">Hapus</button></form></div>@else<span class="rounded-full bg-blue-50 px-3 py-1.5 text-sm font-semibold text-blue-800">Mode Validasi Sekdes</span>@endif
    </header>

    @if($errors->has('status_arsip'))
        <p class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">{{ $errors->first('status_arsip') }}</p>
    @endif
    @if(auth()->user()->hasRole('perangkat_desa') && $canFinishSpj)
        <section id="archive-ready" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
            <div><h2 class="font-bold text-emerald-950">Semua tahap sudah disetujui Kades</h2></div>
            <form method="POST" action="{{ route('kegiatan.arsip.archive', $kegiatan) }}" onsubmit="return confirm('Pindahkan SPJ kegiatan ini ke halaman Arsip? Kegiatan akan keluar dari daftar kerja dan menjadi hanya-baca.')">
                @csrf
                <button class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white">Pindahkan ke Arsip</button>
            </form>
        </section>
    @endif

    <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="flex items-center gap-3 border-b border-slate-100 pb-4 text-lg font-extrabold text-slate-900"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></span>Rincian Informasi Kegiatan</h2>
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bidang</dt><dd class="mt-1 font-bold text-slate-900">{{ $kegiatan->bidang->nama_bidang }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tahun Anggaran</dt><dd class="mt-1 font-bold text-slate-900">{{ $kegiatan->tahun }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pagu Anggaran</dt><dd class="mt-1 font-bold text-slate-900">Rp {{ number_format($kegiatan->pagu_anggaran, 0, ',', '.') }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Realisasi Disetujui Kades</dt><dd class="mt-1 font-bold text-slate-900">Rp {{ number_format($kegiatan->anggaran_realisasi ?? 0, 0, ',', '.') }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Mulai</dt><dd class="mt-1 font-bold text-slate-900">{{ $kegiatan->tanggal_mulai->format('d M Y') }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Selesai</dt><dd class="mt-1 font-bold text-slate-900">{{ $kegiatan->tanggal_selesai->format('d M Y') }}</dd></div>
        </dl>
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Deskripsi Kegiatan</h3><p class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $kegiatan->deskripsi ?: 'Belum ada deskripsi kegiatan.' }}</p></div>
    </section>

    @php $isPembangunan = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan'); @endphp
    <div class="space-y-5">
    @forelse($kegiatan->tahapKegiatans as $tahap)
        @php
            $totalTahap = $tahap->jenisBelanjas->sum('nominal_realisasi');
            $realisasiTahapLain = $kegiatan->tahapKegiatans
                ->reject(fn ($item) => (int) $item->id === (int) $tahap->id)
                ->sum(fn ($item) => $item->jenisBelanjas->sum('nominal_realisasi'));
            $allocatedJenisIds = $tahap->jenisBelanjas->pluck('jenis_belanja_id')->map(fn ($id) => (string) $id)->all();
            $stageJenisBelanjaTree = $jenisBelanjaTree;
            $stageLockedByKades = $tahap->status_persetujuan_kades === 'disetujui';
            $sekdesLockedByKades = in_array($tahap->status_persetujuan_kades, ['disetujui', 'perlu_perbaikan'], true);
        @endphp
        <section id="tahap-{{ $tahap->id }}" data-stage-card class="app-page-card space-y-5 rounded-3xl border bg-white p-4 sm:p-6">
            <div class="flex flex-col gap-3 rounded-2xl border border-slate-100 bg-gradient-to-r from-slate-50 to-white p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2"><h2 class="whitespace-nowrap text-lg font-extrabold sm:text-xl">Tahap {{ $tahap->nomor_tahapan }}</h2><span class="whitespace-nowrap rounded-full bg-blue-50 px-3 py-1 text-xs font-bold leading-tight text-blue-800">{{ $tahap->status_tampilan }}</span></div>
                    <p class="mt-1 flex flex-wrap items-center gap-x-1 text-sm text-slate-500"><span>{{ $tahap->tanggal?->format('d/m/Y') ?? 'Tanggal belum diisi' }}</span><span aria-hidden="true">·</span><span>Kelengkapan SPJ <strong class="font-semibold">{{ $tahap->progress_spj_tahap }}%</strong></span></p>
                </div>
                <div class="w-full max-w-full rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-right shadow-sm sm:ml-auto sm:w-fit sm:shrink-0">
                    <p class="text-[9px] font-bold uppercase leading-snug tracking-wide text-emerald-700 sm:text-[10px] sm:tracking-wider">Total Realisasi Anggaran Tahap</p>
                    <p class="whitespace-nowrap text-sm font-extrabold text-emerald-950 sm:text-base">Rp {{ number_format($totalTahap, 0, ',', '.') }}</p>
                </div>
            </div>
            @if($tahap->catatan_kades)<div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-900"><p class="font-bold">Catatan Kades:</p><p class="mt-1 whitespace-pre-line">{{ $tahap->catatan_kades }}</p></div>@endif
            @if($stageLockedByKades)<p class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">Kades telah menyetujui tahap ini. Tanggal tahap, nominal, dan berkas terkunci kecuali tahap dibuka kembali untuk perbaikan.</p>@endif
            @if(auth()->user()->hasRole('perangkat_desa') && !$stageLockedByKades)<form method="POST" action="{{ route('tahapan-spj.stage.update', [$kegiatan, $tahap]) }}" class="flex flex-wrap items-end gap-2 rounded-lg bg-slate-50 p-3">@csrf @method('PUT')<div><label class="mb-1 block text-xs font-semibold text-slate-600">Tanggal tahap</label><input type="date" name="tanggal" value="{{ $tahap->tanggal?->format('Y-m-d') }}" min="{{ $kegiatan->tanggal_mulai->format('Y-m-d') }}" max="{{ $kegiatan->tanggal_selesai->format('Y-m-d') }}" required class="rounded-lg border-slate-300">@error('tanggal')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror</div><button class="rounded-lg border border-slate-300 px-3 py-2 text-sm">Simpan Tanggal Tahap</button></form>@endif
<div class="grid grid-cols-1 gap-5">
                <article class="space-y-4 rounded-2xl border-2 border-emerald-200 bg-white p-4 shadow-sm sm:p-5">
                    <div><h3 class="font-bold">Dokumen Umum Tahap {{ $tahap->nomor_tahapan }}</h3></div>
                    @php $general = $tahap->dokumenSpj->first(); @endphp
                    @if(auth()->user()->hasRole('perangkat_desa') && !$stageLockedByKades)
                        <form method="POST" action="{{ route('tahapan-spj.pdf.store', [$kegiatan, $tahap]) }}" enctype="multipart/form-data" class="space-y-2 rounded-xl border border-slate-200 bg-slate-50 p-3">@csrf
                            <label class="block text-xs font-bold uppercase text-slate-600">{{ $general ? 'Ganti PDF Dokumen Umum' : 'Unggah PDF Dokumen Umum' }} (maks. 20 MB)</label><input type="file" name="file_pdf" accept="application/pdf,.pdf" required class="block w-full text-sm">@error('file_pdf')<p class="text-xs text-rose-700">{{ $message }}</p>@enderror<button class="rounded-lg bg-emerald-800 px-3 py-2 text-sm font-semibold text-white">{{ $general ? 'Unggah Pengganti' : 'Unggah PDF' }}</button>
                        </form>
                    @endif
                    @if($general)
                        @php($generalStatusClass = match($general->status_validasi) {
                            'menunggu_verifikasi' => 'border-amber-300 bg-amber-100 text-amber-950',
                            'lolos_verifikasi' => 'border-emerald-300 bg-emerald-100 text-emerald-950',
                            'perlu_perbaikan' => 'border-rose-300 bg-rose-100 text-rose-950',
                            default => 'border-slate-300 bg-slate-100 text-slate-800',
                        })
                        <div class="flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-white p-3">
                            <p class="min-w-0 break-all text-sm font-semibold text-slate-900">{{ $general->nama_file }}</p>
                            <span class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-extrabold shadow-sm {{ $generalStatusClass }}"><span class="h-2 w-2 rounded-full bg-current"></span>{{ $general->status_validasi_label }}</span>
                        </div>
                        @if($general->divalidasi_pada)<p class="text-sm text-slate-600">Divalidasi terakhir: {{ $general->divalidasi_pada->format('d/m/Y H:i') }}</p>@endif
                        <div class="flex flex-wrap gap-2">
                            <a class="rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-50" href="{{ route('tahapan-spj.pdf.view', [$kegiatan, $tahap, $general]) }}" target="_blank">Lihat PDF</a>
                            @if(auth()->user()->hasRole('perangkat_desa') && !$stageLockedByKades)
                                <form method="POST" action="{{ route('tahapan-spj.pdf.destroy', [$kegiatan, $tahap]) }}" onsubmit="return confirm('Hapus PDF dokumen umum ini? Tahap akan kembali belum lengkap dan perlu diajukan ulang.')">
                                    @csrf @method('DELETE')
                                    <button class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm font-semibold text-rose-800 transition hover:bg-rose-50">Hapus PDF</button>
                                </form>
                            @endif
                        </div>
                        @if($general->catatan_validasi)<p class="rounded-lg bg-rose-50 p-2 text-sm text-rose-800">Catatan validasi Sekdes: {{ $general->catatan_validasi }}</p>@endif
                        @if(auth()->user()->hasRole('sekretaris_desa') && !$sekdesLockedByKades && in_array($general->status_validasi, ['menunggu_verifikasi', 'perlu_perbaikan'], true))@include('kegiatan.partials.verifikasi-dokumen', ['dokumen' => $general, 'kegiatan' => $kegiatan, 'tahap' => $tahap])@endif
                        @if(auth()->user()->hasRole('sekretaris_desa') && !$sekdesLockedByKades && $general->status_validasi === 'lolos_verifikasi')@include('kegiatan.partials.batalkan-verifikasi', ['dokumen' => $general, 'kegiatan' => $kegiatan, 'tahap' => $tahap])@endif
                    @endif
                </article>

                <article class="space-y-4 rounded-2xl border-2 border-blue-200 bg-white p-4 shadow-sm sm:p-5">
                    <div><h3 class="font-bold">SPJ per Jenis Belanja — Tahap {{ $tahap->nomor_tahapan }}</h3></div>

                    @if(auth()->user()->hasRole('perangkat_desa') && !$stageLockedByKades && ($stageJenisBelanjaTree->isNotEmpty() || $tahap->jenisBelanjas->isNotEmpty()))
                        <form method="POST" action="{{ route('tahapan-spj.allocation.store', [$kegiatan, $tahap]) }}" enctype="multipart/form-data" class="space-y-4 rounded-2xl border border-slate-200 bg-slate-50/80 p-3 sm:p-4" id="jenis-belanja-form-{{ $tahap->id }}" data-pagu-anggaran="{{ (int) $kegiatan->pagu_anggaran }}" data-realisasi-tahap-lain="{{ (int) $realisasiTahapLain }}">
                            @csrf
                            @if($stageJenisBelanjaTree->isNotEmpty())
                                <div class="space-y-2 rounded-xl border border-slate-200 bg-white p-4">
                                    <label for="jenis-belanja-select-{{ $tahap->id }}" class="block text-sm font-semibold text-slate-700">Pilih jenis belanja</label>
                                    <select id="jenis-belanja-select-{{ $tahap->id }}" aria-describedby="jenis-belanja-help-{{ $tahap->id }} jenis-belanja-selection-{{ $tahap->id }}" class="w-full rounded-lg border-slate-300 bg-white text-sm"><option value="" selected>Pilih tingkat pertama</option>@foreach($stageJenisBelanjaTree as $root)<option value="root:{{ $root['id'] }}">{{ $root['code'] }} — {{ $root['name'] }}</option>@endforeach</select>
                                    <span id="jenis-belanja-help-{{ $tahap->id }}" class="sr-only">Pilih tingkat pertama, tingkat kedua, lalu rincian jenis belanja.</span>
                                    <p id="jenis-belanja-selection-{{ $tahap->id }}" class="text-sm font-medium text-emerald-900" aria-live="polite"></p>
                                    <button type="button" id="jenis-belanja-add-{{ $tahap->id }}" class="hidden rounded-lg border border-emerald-700 bg-white px-4 py-2.5 text-sm font-bold text-emerald-800 transition hover:bg-emerald-50">Tambahkan Jenis Belanja</button>
                                </div>
                            @endif
                            <button id="jenis-belanja-submit-{{ $tahap->id }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white">Simpan Jenis Belanja, Nominal, dan PDF</button>
                            <div>
                                <h4 class="mb-2 font-bold text-slate-900">Jenis Belanja dan Nominal Tahap</h4>
                                <div id="jenis-belanja-selected-{{ $tahap->id }}" class="space-y-2">
                                    @foreach($tahap->jenisBelanjas as $alokasi)
                                        <div data-allocation-row data-jenis-id="{{ $alokasi->jenis_belanja_id }}" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-3 sm:grid-cols-[minmax(0,1fr)_14rem]">
                                            <div class="min-w-0"><span class="block break-words text-sm font-semibold leading-snug text-slate-900">{{ $alokasi->jenisBelanja->kode }} — {{ $alokasi->jenisBelanja->nama_jenis_belanja }}</span><input type="hidden" name="jenis_belanja_ids[]" value="{{ $alokasi->jenis_belanja_id }}"></div>
                                            <label class="text-xs font-semibold text-slate-600">Nominal realisasi (Rp)<input type="text" name="nominal_realisasis[]" inputmode="numeric" data-thousand-separator value="{{ $alokasi->nominal_realisasi }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm"></label>
                                            <div class="min-w-0 sm:col-span-2"><label for="jenis-pdf-{{ $tahap->id }}-{{ $alokasi->jenis_belanja_id }}" class="mb-1 block text-xs font-bold uppercase text-slate-600">{{ $alokasi->nama_file ? 'Ganti PDF jenis belanja' : 'Unggah PDF jenis belanja' }} (maks. 20 MB)</label><input id="jenis-pdf-{{ $tahap->id }}-{{ $alokasi->jenis_belanja_id }}" type="file" name="jenis_belanja_files[{{ $alokasi->jenis_belanja_id }}]" accept="application/pdf,.pdf" {{ !$alokasi->nama_file ? 'required' : '' }} class="block w-full rounded-lg border border-slate-300 bg-white p-2 text-sm">@error('jenis_belanja_files.'.$alokasi->jenis_belanja_id)<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
                                                @if($alokasi->nama_file)
                                                    @php($expenseStatusClass = match($alokasi->status_validasi) {
                                                        'menunggu_verifikasi' => 'border-amber-300 bg-amber-100 text-amber-950',
                                                        'lolos_verifikasi' => 'border-emerald-300 bg-emerald-100 text-emerald-950',
                                                        'perlu_perbaikan' => 'border-rose-300 bg-rose-100 text-rose-950',
                                                        default => 'border-slate-300 bg-slate-100 text-slate-800',
                                                    })
                                                    <div class="mt-2 space-y-2 rounded-lg border border-slate-200 bg-white p-3 text-xs text-slate-700">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <span class="font-semibold text-slate-500">PDF saat ini:</span>
                                                            <span class="min-w-0 break-all font-semibold text-slate-900">{{ $alokasi->nama_file }}</span>
                                                            <span class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-extrabold shadow-sm {{ $expenseStatusClass }}"><span class="h-2 w-2 rounded-full bg-current"></span>{{ $alokasi->status_validasi_label }}</span>
                                                        </div>
                                                        <div class="flex flex-wrap items-center gap-3">
                                                            <a class="inline-flex items-center justify-center rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm font-semibold text-blue-800 transition hover:bg-blue-50" target="_blank" href="{{ route('tahapan-spj.realisasi.pdf.view', [$kegiatan, $tahap, $alokasi]) }}">Lihat PDF</a>
                                                            <button type="submit" form="hapus-pdf-jenis-{{ $tahap->id }}-{{ $alokasi->id }}" class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm font-semibold text-rose-800 transition hover:bg-rose-50" onclick="return confirm('Hapus PDF jenis belanja ini? Jenis belanja dan nominalnya tetap tersimpan.')">Hapus PDF</button>
                                                        </div>
                                                        @if($alokasi->catatan_validasi)<p class="rounded bg-rose-50 p-2 text-rose-800">Catatan validasi Sekdes: {{ $alokasi->catatan_validasi }}</p>@endif
                                                    </div>
                                                @endif
                                            </div>
                                            <button type="button" data-remove-allocation class="inline-flex w-fit items-center justify-center whitespace-nowrap rounded-lg border border-rose-200 bg-white px-3 py-2 text-sm font-semibold text-rose-800 transition hover:bg-rose-50 sm:col-span-2">Hapus dari tahap</button>
                                        </div>
                                    @endforeach
                                </div>
                                <p id="jenis-belanja-budget-error-{{ $tahap->id }}" class="hidden rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm font-medium text-rose-800" role="alert" aria-live="polite"></p>
                                <p id="jenis-belanja-empty-{{ $tahap->id }}" class="{{ $tahap->jenisBelanjas->isNotEmpty() ? 'hidden' : '' }} rounded-lg border border-dashed border-slate-300 bg-white p-3 text-sm text-slate-600">Belum ada jenis belanja yang dipilih.</p>
                                @foreach($errors->getMessages() as $field => $messages)@if($field === 'jenis_belanja_ids' || str_starts_with($field, 'jenis_belanja_ids.') || $field === 'nominal_realisasis' || str_starts_with($field, 'nominal_realisasis.'))<p class="mt-1 text-xs text-rose-700">{{ $messages[0] }}</p>@endif @endforeach
                            </div>

                            @error('jenis_belanja_files')<p class="text-xs text-rose-700">{{ $message }}</p>@enderror
                            <p class="text-sm text-slate-600">PDF wajib untuk jenis belanja baru. Unggah PDF revisi jika nominal diubah. Maksimal 20 MB per file.</p>
                        </form>
                        @foreach($tahap->jenisBelanjas->whereNotNull('nama_file') as $alokasiFile)
                            <form id="hapus-pdf-jenis-{{ $tahap->id }}-{{ $alokasiFile->id }}" method="POST" action="{{ route('tahapan-spj.realisasi.pdf.destroy', [$kegiatan, $tahap, $alokasiFile]) }}" class="hidden">
                                @csrf @method('DELETE')
                            </form>
                        @endforeach
                        <script>
                            (() => {
                                const select = document.getElementById('jenis-belanja-select-{{ $tahap->id }}');
                                const selectedList = document.getElementById('jenis-belanja-selected-{{ $tahap->id }}');
                                const emptyState = document.getElementById('jenis-belanja-empty-{{ $tahap->id }}');
                                const budgetError = document.getElementById('jenis-belanja-budget-error-{{ $tahap->id }}');
                                const form = document.getElementById('jenis-belanja-form-{{ $tahap->id }}');
                                const selection = document.getElementById('jenis-belanja-selection-{{ $tahap->id }}');
                                const addButton = document.getElementById('jenis-belanja-add-{{ $tahap->id }}');
                                const hierarchy = @js($stageJenisBelanjaTree);
                                if (!selectedList || !emptyState || !form || !budgetError) return;

                                const paguAnggaran = Number(form.dataset.paguAnggaran || 0);
                                const realisasiTahapLain = Number(form.dataset.realisasiTahapLain || 0);
                                const parseNominal = (value) => Number(String(value).replace(/\D/g, '') || 0);
                                const formatNominal = (value) => new Intl.NumberFormat('id-ID').format(value);
                                const validatePagu = () => {
                                    const nominalInputs = Array.from(selectedList.querySelectorAll('input[name="nominal_realisasis[]"]'));
                                    const totalRencana = realisasiTahapLain + nominalInputs.reduce((sum, input) => sum + parseNominal(input.value), 0);
                                    const melebihiPagu = totalRencana > paguAnggaran;

                                    budgetError.textContent = melebihiPagu
                                        ? `Total realisasi menjadi Rp ${formatNominal(totalRencana)} dan melebihi pagu anggaran Rp ${formatNominal(paguAnggaran)}. Kurangi nominal sebelum menyimpan.`
                                        : '';
                                    budgetError.classList.toggle('hidden', !melebihiPagu);
                                    nominalInputs.forEach((input) => {
                                        input.setAttribute('aria-invalid', melebihiPagu ? 'true' : 'false');
                                        input.classList.toggle('border-rose-500', melebihiPagu);
                                        input.classList.toggle('bg-rose-50', melebihiPagu);
                                    });

                                    return !melebihiPagu;
                                };

                                selectedList.addEventListener('input', (event) => {
                                    if (event.target.matches('input[name="nominal_realisasis[]"]')) validatePagu();
                                });
                                selectedList.addEventListener('focusout', (event) => {
                                    if (event.target.matches('input[name="nominal_realisasis[]"]')) validatePagu();
                                });
                                form.addEventListener('submit', (event) => {
                                    if (validatePagu()) return;
                                    event.preventDefault();
                                    const digitsOnly = (value) => String(value).replace(/\D/g, '');
                                    selectedList.querySelectorAll('input[name="nominal_realisasis[]"]').forEach((input) => {
                                        const digits = digitsOnly(input.value);
                                        input.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                                    });
                                    selectedList.querySelector('input[name="nominal_realisasis[]"]:invalid')?.focus();
                                    if (!selectedList.querySelector('input[name="nominal_realisasis[]"]:invalid')) {
                                        selectedList.querySelector('input[name="nominal_realisasis[]"]')?.focus();
                                    }
                                });

                                const selectedIds = new Set(Array.from(selectedList.querySelectorAll('[data-allocation-row]')).map((row) => String(row.dataset.jenisId)));
                                let currentRoot = null;
                                let currentGroup = null;
                                let candidate = null;
                                const setOptions = (placeholder, options) => {
                                    select.replaceChildren(new Option(placeholder, ''), ...options);
                                    select.value = '';
                                };
                                const showRoots = () => {
                                    currentRoot = null;
                                    currentGroup = null;
                                    candidate = null;
                                    addButton?.classList.add('hidden');
                                    setOptions('Pilih tingkat pertama', hierarchy.map((root) => new Option(`${root.code} — ${root.name}`, `root:${root.id}`)));
                                    selection.textContent = '';
                                };
                                const showGroups = (root) => {
                                    currentRoot = root;
                                    currentGroup = null;
                                    candidate = null;
                                    addButton?.classList.add('hidden');
                                    const options = [new Option('← Kembali ke tingkat pertama', 'back:root')];
                                    root.groups.forEach((group) => options.push(new Option(`${group.code} — ${group.name}`, `group:${group.id}`)));
                                    setOptions(`Pilih tingkat kedua · ${root.code}`, options);
                                    selection.textContent = `${root.code} — ${root.name} · pilih tingkat kedua.`;
                                };
                                const showLeaves = (group) => {
                                    currentGroup = group;
                                    candidate = null;
                                    addButton?.classList.add('hidden');
                                    const options = [new Option('← Kembali ke tingkat kedua', 'back:group')];
                                    group.leaves.forEach((leaf) => options.push(new Option(`${leaf.code} — ${leaf.name}`, `leaf:${leaf.id}`)));
                                    setOptions(`Pilih rincian · ${group.code}`, options);
                                    selection.textContent = `${currentRoot.code} — ${currentRoot.name} → ${group.code} — ${group.name} · pilih rincian.`;
                                };
                                const findLeaf = (id) => {
                                    for (const root of hierarchy) for (const group of root.groups) {
                                        const leaf = group.leaves.find((item) => String(item.id) === String(id));
                                        if (leaf) return { root, group, leaf };
                                    }
                                    return null;
                                };
                                const addRow = (id, code, name, amount = '') => {
                                    const row = document.createElement('div');
                                    row.dataset.allocationRow = '';
                                    row.dataset.jenisId = String(id);
                                    row.className = 'grid gap-3 rounded-xl border border-slate-200 bg-white p-3 sm:grid-cols-[minmax(0,1fr)_14rem]';
                                    const titleWrap = document.createElement('div');
                                    const title = document.createElement('span');
                                    title.className = 'block break-words text-sm font-semibold leading-snug text-slate-900';
                                    title.textContent = `${code} — ${name}`;
                                    const hidden = document.createElement('input');
                                    hidden.type = 'hidden';
                                    hidden.name = 'jenis_belanja_ids[]';
                                    hidden.value = id;
                                    titleWrap.className = 'min-w-0';
                                    titleWrap.append(title, hidden);
                                    const label = document.createElement('label');
                                    label.className = 'text-xs font-semibold text-slate-600';
                                    label.append(document.createTextNode('Nominal realisasi (Rp)'));
                                    const amountInput = document.createElement('input');
                                    amountInput.type = 'text';
                                    amountInput.name = 'nominal_realisasis[]';
                                    amountInput.inputMode = 'numeric';
                                    amountInput.dataset.thousandSeparator = '';
                                    amountInput.required = true;
                                    amountInput.value = amount;
                                    amountInput.className = 'mt-1 w-full rounded-lg border-slate-300 text-sm';
                                    label.append(amountInput);
                                    const fileWrap = document.createElement('div');
                                    fileWrap.className = 'min-w-0 sm:col-span-2';
                                    const fileLabel = document.createElement('label');
                                    fileLabel.className = 'mb-1 block text-xs font-bold uppercase text-slate-600';
                                    fileLabel.textContent = 'Unggah PDF jenis belanja (maks. 20 MB)';
                                    const fileInput = document.createElement('input');
                                    fileInput.type = 'file';
                                    fileInput.name = `jenis_belanja_files[${id}]`;
                                    fileInput.accept = 'application/pdf,.pdf';
                                    fileInput.required = true;
                                    fileInput.className = 'block w-full rounded-lg border border-slate-300 bg-white p-2 text-sm';
                                    fileWrap.append(fileLabel, fileInput);
                                    const remove = document.createElement('button');
                                    remove.type = 'button';
                                    remove.dataset.removeAllocation = '';
                                    remove.className = 'w-fit whitespace-nowrap text-left text-xs font-semibold text-rose-700 hover:underline sm:text-sm';
                                    remove.textContent = 'Hapus dari tahap';
                                    row.append(titleWrap, label, fileWrap, remove);
                                    selectedList.append(row);
                                    emptyState.classList.add('hidden');
                                    validatePagu();
                                };

                                selectedList.addEventListener('click', (event) => {
                                    const remove = event.target.closest('[data-remove-allocation]');
                                    if (!remove) return;
                                    const row = remove.closest('[data-allocation-row]');
                                    selectedIds.delete(String(row.dataset.jenisId));
                                    row.remove();
                                    emptyState.classList.toggle('hidden', selectedList.querySelectorAll('[data-allocation-row]').length > 0);
                                    validatePagu();
                                });
                                if (select) select.addEventListener('change', () => {
                                    const value = select.value;
                                    if (value === 'back:root') return showRoots();
                                    if (value === 'back:group' && currentRoot) return showGroups(currentRoot);
                                    if (value.startsWith('root:')) {
                                        const root = hierarchy.find((item) => String(item.id) === value.slice(5));
                                        if (root) showGroups(root);
                                        return;
                                    }
                                    if (value.startsWith('group:') && currentRoot) {
                                        const group = currentRoot.groups.find((item) => String(item.id) === value.slice(6));
                                        if (group) showLeaves(group);
                                        return;
                                    }
                                    if (value.startsWith('leaf:') && currentRoot && currentGroup) {
                                        const leaf = currentGroup.leaves.find((item) => String(item.id) === value.slice(5));
                                        if (!leaf) return;
                                        if (selectedIds.has(String(leaf.id))) {
                                            selection.textContent = 'Jenis belanja ini sudah ditambahkan pada tahap.';
                                            addButton?.classList.add('hidden');
                                            return;
                                        }
                                        candidate = leaf;
                                        selection.textContent = `Dipilih: ${leaf.code} — ${leaf.name}. Tekan “Tambahkan Jenis Belanja” untuk memasukkannya ke daftar.`;
                                        addButton?.classList.remove('hidden');
                                    }
                                });
                                addButton?.addEventListener('click', () => {
                                    if (!candidate || selectedIds.has(String(candidate.id))) return;
                                    addRow(candidate.id, candidate.code, candidate.name);
                                    selectedIds.add(String(candidate.id));
                                    const addedName = `${candidate.code} — ${candidate.name}`;
                                    showRoots();
                                    selection.textContent = `${addedName} ditambahkan. Isi nominal dan unggah PDF pada baris yang muncul.`;
                                });
                            })();
                        </script>
                    @elseif(auth()->user()->hasRole('perangkat_desa') && !$stageLockedByKades)
                        <p class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">Pilihan jenis belanja belum tersedia. Hubungi pengelola sistem.</p>
                    @endif
                    @if(auth()->user()->hasRole('perangkat_desa') && $stageLockedByKades)<p class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-900">Jenis belanja, nominal, dan PDF terkunci setelah Kades memberikan keputusan.</p>@endif

                    @if(auth()->user()->hasRole('sekretaris_desa'))
                        <div class="space-y-3">
                            @forelse($tahap->jenisBelanjas as $alokasi)
                                <div class="space-y-3 rounded-xl border border-slate-200 bg-white p-3">
                                    <div class="flex flex-wrap justify-between gap-2 rounded-lg bg-slate-50 p-3 text-sm"><span>{{ $alokasi->jenisBelanja->kode }} — {{ $alokasi->jenisBelanja->nama_jenis_belanja }}</span><strong>Rp {{ number_format($alokasi->nominal_realisasi, 0, ',', '.') }}</strong></div>
                                    @if($alokasi->nama_file)
                                        @php($expenseDocument = $alokasi)
                                        @php($expenseStatusClass = match($expenseDocument->status_validasi) {
                                            'menunggu_verifikasi' => 'border-amber-300 bg-amber-100 text-amber-950',
                                            'lolos_verifikasi' => 'border-emerald-300 bg-emerald-100 text-emerald-950',
                                            'perlu_perbaikan' => 'border-rose-300 bg-rose-100 text-rose-950',
                                            default => 'border-slate-300 bg-slate-100 text-slate-800',
                                        })
                                        <div class="flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-white p-3">
                                            <span class="min-w-0 break-all text-sm font-semibold text-slate-900">{{ $expenseDocument->nama_file }}</span>
                                            <span class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-extrabold shadow-sm {{ $expenseStatusClass }}"><span class="h-2 w-2 rounded-full bg-current"></span>{{ $expenseDocument->status_validasi_label }}</span>
                                        </div>
                                        <div class="flex flex-wrap gap-2"><a class="rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-50" href="{{ route('tahapan-spj.realisasi.pdf.view', [$kegiatan, $tahap, $expenseDocument]) }}" target="_blank">Lihat PDF</a></div>
                                        @if($expenseDocument->catatan_validasi)<p class="rounded-lg bg-rose-50 p-2 text-sm text-rose-800">Catatan validasi Sekdes: {{ $expenseDocument->catatan_validasi }}</p>@endif
                                        @if(!$sekdesLockedByKades && in_array($expenseDocument->status_validasi, ['menunggu_verifikasi', 'perlu_perbaikan'], true))@include('kegiatan.partials.verifikasi-dokumen', ['dokumen' => $expenseDocument, 'kegiatan' => $kegiatan, 'tahap' => $tahap, 'isRealisasi' => true])@endif
                                        @if(!$sekdesLockedByKades && $expenseDocument->status_validasi === 'lolos_verifikasi')@include('kegiatan.partials.batalkan-verifikasi', ['dokumen' => $expenseDocument, 'kegiatan' => $kegiatan, 'tahap' => $tahap, 'isRealisasi' => true])@endif
                                    @else
                                        <p class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">PDF jenis belanja ini belum diunggah.</p>
                                    @endif
                                </div>
                            @empty<p class="text-sm text-slate-500">Belum ada jenis belanja pada tahap ini.</p>@endforelse
                        </div>
                    @endif

                    @if($tahap->jenisBelanjas->isEmpty())
                        @if(auth()->user()->hasRole('sekretaris_desa'))<p class="text-sm text-slate-500">Belum ada jenis belanja yang dapat divalidasi pada tahap ini.</p>@endif
                    @endif
                </article>
            </div>

            @if($isPembangunan && auth()->user()->hasRole('perangkat_desa'))
                <article class="space-y-4 rounded-2xl border-2 border-violet-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="min-w-0 pt-1 text-sm font-bold leading-snug sm:text-base">Dokumentasi Kegiatan Tahap {{ $tahap->nomor_tahapan }}</h3>
                        <div class="shrink-0 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-right sm:px-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Progress Fisik</p>
                        <p class="text-base font-extrabold leading-tight text-emerald-900">{{ $tahap->progres_fisik === null ? '—' : $tahap->progres_fisik.'%' }}</p>
                        @if($tahap->progres_fisik === null)<p class="text-[10px] text-emerald-700">Belum diisi</p>@endif
                        </div>
                    </div>
                    @if(auth()->user()->hasRole('perangkat_desa') && !$stageLockedByKades)
                        <form method="POST" action="{{ route('tahapan-spj.photo.store', [$kegiatan, $tahap]) }}" enctype="multipart/form-data" class="space-y-3 rounded-lg bg-slate-50 p-3">@csrf
                            <div>
                                <label for="stage-photo-files-{{ $tahap->id }}" class="mb-1 block text-xs font-semibold text-slate-700">Pilih foto dokumentasi landscape (maks. 3 MB per foto, 9 foto per kiriman)</label>
                                <input id="stage-photo-files-{{ $tahap->id }}" type="file" name="foto_files[]" accept="image/jpeg,image/png,.jpg,.jpeg,.png" multiple class="block w-full rounded-lg border border-slate-300 bg-white p-2 text-sm">
                                <p id="stage-photo-names-{{ $tahap->id }}" class="mt-1 break-words text-xs text-slate-500">Belum ada foto dipilih.</p>
                                @error('foto_files')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
                                @foreach($errors->getMessages() as $field => $messages)@if(str_starts_with($field, 'foto_files.'))<p class="mt-1 text-xs text-rose-700">{{ $messages[0] }}</p>@endif @endforeach
                                @error('foto')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
                            </div>
                            <div class="flex flex-wrap items-end gap-2">
                                <div><label for="stage-progress-{{ $tahap->id }}" class="mb-1 block text-xs font-semibold text-slate-600">Progres fisik (%) opsional</label><input id="stage-progress-{{ $tahap->id }}" type="number" name="progres_fisik" min="0" max="100" value="{{ $tahap->progres_fisik }}" class="w-36 rounded-lg border-slate-300">@error('progres_fisik')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror</div>
                                <button class="rounded-lg bg-emerald-800 px-3 py-2 text-sm font-semibold text-white">Simpan Progress dan Foto</button>
                            </div>
                        </form>
                        <script>
                            (() => {
                                const input = document.getElementById('stage-photo-files-{{ $tahap->id }}');
                                const names = document.getElementById('stage-photo-names-{{ $tahap->id }}');
                                if (!input || !names) return;
                                input.addEventListener('change', () => {
                                    const selected = Array.from(input.files || []).map((file) => file.name);
                                    names.textContent = selected.length ? selected.join(', ') : 'Belum ada foto dipilih.';
                                });
                            })();
                        </script>
                    @endif
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">@forelse($tahap->foto as $foto)<figure class="overflow-hidden rounded-xl border border-slate-200"><a href="{{ route('tahapan-spj.photo.view', [$kegiatan, $tahap, $foto]) }}" target="_blank"><img src="{{ route('tahapan-spj.photo.view', [$kegiatan, $tahap, $foto]) }}" alt="Dokumentasi tahap {{ $tahap->nomor_tahapan }}" class="aspect-[4/3] w-full bg-slate-100 object-contain"></a><div class="flex flex-wrap items-center gap-x-3 gap-y-1 p-2 text-xs sm:gap-3 sm:text-sm">@if(auth()->user()->hasRole('perangkat_desa') && !$stageLockedByKades)<details><summary class="cursor-pointer whitespace-nowrap text-amber-700 hover:underline">Ganti Foto</summary><form id="ganti-foto-{{ $foto->id }}" method="POST" action="{{ route('tahapan-spj.photo.replace', [$kegiatan, $tahap, $foto]) }}" enctype="multipart/form-data" class="mt-2 space-y-2">@csrf @method('PUT')<label class="block text-xs font-semibold">Pilih foto pengganti<input type="file" name="file_foto" accept="image/jpeg,image/png,.jpg,.jpeg,.png" required class="mt-1 block w-full text-xs">@error('file_foto')<span class="text-rose-700">{{ $message }}</span>@enderror</label><button class="text-xs font-semibold">Simpan Foto Pengganti</button></form></details><form id="hapus-foto-{{ $foto->id }}" method="POST" action="{{ route('tahapan-spj.photo.destroy', [$kegiatan, $tahap, $foto]) }}" class="shrink-0">@csrf @method('DELETE')<button class="whitespace-nowrap text-rose-700 hover:underline">Hapus</button></form>@endif</div></figure>@empty<p class="text-sm text-slate-500 sm:col-span-2 lg:col-span-3">Belum ada foto pada tahap ini.</p>@endforelse</div>
                </article>
            @endif
        </section>
    @empty<p class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">Belum ada tahap.</p>@endforelse
    </div>

    @if(auth()->user()->hasRole('perangkat_desa') && $isPembangunan && $kegiatan->tahapKegiatans->count() < 4)
        <form method="POST" action="{{ route('tahapan-spj.stage.store', $kegiatan) }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4">@csrf
            <div><label class="mb-1 block text-xs font-bold uppercase text-slate-600">Tanggal tahap berikutnya</label><input type="date" name="tanggal" min="{{ $kegiatan->tanggal_mulai->format('Y-m-d') }}" max="{{ $kegiatan->tanggal_selesai->format('Y-m-d') }}" required value="{{ old('tanggal') }}" class="rounded-lg border-slate-300">@error('tanggal')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror</div>
            <button class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white">Tambah Tahap {{ $kegiatan->tahapKegiatans->count() + 1 }}</button>
            <p class="basis-full text-xs text-slate-600">Tahap dapat ditambah sesuai kebutuhan, maksimal 4 tahap untuk bidang Pembangunan.</p>
        </form>
    @endif

</main>
@endsection
