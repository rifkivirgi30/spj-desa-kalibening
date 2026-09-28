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
                <a href="{{ route('checklist.index', $kegiatan) }}"
                    class="inline-flex items-center px-3.5 py-2 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition space-x-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Checklist SPJ</span>
                </a>

                <a href="{{ route('kegiatan.jenis-belanja.index', $kegiatan) }}"
                    class="inline-flex items-center px-3.5 py-2 bg-[#1E3A5F] hover:bg-[#172E4D] text-white text-xs font-bold rounded-xl shadow-xs transition space-x-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Kelola Jenis Belanja</span>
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

    <!-- Overview Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 text-[#14532D] rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Bidang Kegiatan</p>
                <p class="text-sm font-extrabold text-slate-900 mt-0.5 truncate">{{ $kegiatan->bidang->nama_bidang ?? '-' }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center space-x-4">
            <div class="p-3 bg-slate-100 text-[#1E3A5F] rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Status Pelaksanaan</p>
                <p class="text-sm font-extrabold text-slate-900 mt-0.5">
                    @if ($kegiatan->status_kegiatan === 'Selesai')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-[#14532D] border border-emerald-200">
                            {{ $kegiatan->status_kegiatan }}
                        </span>
                    @elseif ($kegiatan->status_kegiatan === 'Berlangsung')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                            {{ $kegiatan->status_kegiatan }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                            {{ $kegiatan->status_kegiatan }}
                        </span>
                    @endif
                </p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center space-x-4">
            <div class="p-3 bg-slate-100 text-slate-700 rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v1a2 2 0 01-2 2M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Status Pengarsipan</p>
                <p class="text-sm font-bold text-slate-900 mt-0.5 truncate">
                    {{ $kegiatan->is_archived ? 'Diarsipkan' : 'Aktif Dalam Sistem' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Progress SPJ Card -->
    @php
        $checklists = $kegiatan->kegiatanJenisBelanjas->flatMap->checklistKegiatans;
        $totalChecklist = $checklists->count();
        $completedChecklist = $checklists->where('is_lengkap', true)->count();
        $remainingChecklist = $totalChecklist - $completedChecklist;
        $progressSpj = $totalChecklist > 0 ? (int) round(($completedChecklist / $totalChecklist) * 100) : 0;
        $barColor = $progressSpj < 50 ? 'bg-amber-500' : ($progressSpj < 100 ? 'bg-[#1E3A5F]' : 'bg-[#166534]');
    @endphp
    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/90 p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3.5">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#166534] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Progress Kelengkapan SPJ Kegiatan
                </h3>
                <p class="text-xs text-slate-500 mt-0.5 font-medium">Status pemenuhan seluruh berkas checklist SPJ pada kegiatan ini.</p>
            </div>
            <div class="text-right flex items-center sm:block justify-between">
                <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $progressSpj }}%</span>
                <span class="text-xs font-semibold text-slate-500 sm:block ml-2 sm:ml-0">Terpenuhi</span>
            </div>
        </div>

        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5 border border-slate-200/60">
            <div class="{{ $barColor }} h-2 rounded-full transition-all duration-300" style="width: {{ $progressSpj }}%"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs pt-1">
            <div class="bg-slate-50/90 p-3 rounded-xl border border-slate-200/80 flex justify-between items-center">
                <span class="text-slate-600 font-semibold">Total Checklist:</span>
                <span class="font-extrabold text-slate-900">{{ $totalChecklist }} Item</span>
            </div>
            <div class="bg-emerald-50/70 p-3 rounded-xl border border-emerald-200/80 flex justify-between items-center">
                <span class="text-[#14532D] font-bold">Lengkap:</span>
                <span class="font-extrabold text-[#14532D]">{{ $completedChecklist }} Item</span>
            </div>
            <div class="bg-amber-50/70 p-3 rounded-xl border border-amber-200/80 flex justify-between items-center">
                <span class="text-amber-800 font-bold">Belum Lengkap:</span>
                <span class="font-extrabold text-amber-900">{{ $remainingChecklist }} Item</span>
            </div>
        </div>
    </div>

    <!-- Detail Information Section -->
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
                <dt class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Periode Pelaksanaan:</dt>
                <dd class="font-bold text-slate-900 text-sm mt-0.5">
                    @if ($kegiatan->tanggal_mulai && $kegiatan->tanggal_selesai)
                        {{ $kegiatan->tanggal_mulai->format('d M Y') }} s/d {{ $kegiatan->tanggal_selesai->format('d M Y') }}
                    @else
                        -
                    @endif
                </dd>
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

            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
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

    <!-- Dokumentasi Foto Kegiatan Section -->
    @php
        $allFotos = $kegiatan->tahapDokumentasis->flatMap->fotoDokumentasis;
    @endphp

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1E3A5F] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Dokumentasi Foto Kegiatan ({{ $allFotos->count() }})
                </h3>
                <p class="text-xs text-slate-500 mt-0.5 font-medium">Galeri foto arsip pelaksanaan dan dokumentasi kegiatan desa.</p>
            </div>

            <button type="button" onclick="document.getElementById('upload-foto-card').classList.toggle('hidden')"
                class="inline-flex items-center px-3.5 py-2 bg-[#1E3A5F] hover:bg-[#172E4D] text-white text-xs font-bold rounded-xl shadow-xs transition self-start sm:self-auto space-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>+ Upload Foto</span>
            </button>
        </div>

        <!-- Form Upload Foto (Collapsible) -->
        <div id="upload-foto-card" class="bg-slate-50 p-5 rounded-xl border border-slate-200/90 space-y-3 hidden">
            <h4 class="text-xs font-bold text-[#1E3A5F] flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-[#1E3A5F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                Upload Foto Dokumentasi Baru
            </h4>
            <form action="{{ route('foto.store', $kegiatan) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">File Foto Dokumentasi <span class="text-red-500">*</span></label>
                        <input type="file" name="file_foto" required accept=".jpg,.jpeg,.png"
                            class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#1E3A5F] file:text-white hover:file:bg-[#172E4D] bg-white border border-slate-300 rounded-lg p-1 focus:outline-none">
                        <p class="text-[10px] text-slate-500 mt-1 font-medium">Format: JPG, JPEG, PNG (Maksimal 10 MB)</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Tahap Dokumentasi (Opsional)</label>
                        <input type="text" name="nama_tahap" placeholder="Contoh: Persiapan / Pelaksanaan / Penyelesaian"
                            class="w-full text-xs border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none bg-white text-slate-900 shadow-2xs">
                        <p class="text-[10px] text-slate-500 mt-1 font-medium">Biarkan kosong untuk default "Dokumentasi Kegiatan"</p>
                    </div>
                </div>

                <div class="flex justify-end space-x-2 pt-1">
                    <button type="button" onclick="document.getElementById('upload-foto-card').classList.add('hidden')"
                        class="px-3.5 py-1.5 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-1.5 bg-[#14532D] hover:bg-[#166534] text-white rounded-lg text-xs font-bold transition shadow-xs">
                        Upload Foto
                    </button>
                </div>
            </form>
        </div>

        <!-- Gallery Grid -->
        @if ($allFotos->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($allFotos as $foto)
                    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col group hover:border-slate-300 transition">
                        <!-- Image Preview -->
                        <div class="relative aspect-video bg-slate-100 overflow-hidden">
                            <img src="{{ route('foto.view', [$kegiatan, $foto]) }}" alt="{{ $foto->nama_file_original }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                loading="lazy">
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[10px] font-bold bg-slate-900/80 text-white backdrop-blur-sm truncate max-w-[150px]">
                                {{ $foto->tahapDokumentasi->nama_tahap ?? 'Dokumentasi' }}
                            </span>
                        </div>

                        <!-- Info Card Body -->
                        <div class="p-3 space-y-1 flex-grow text-xs">
                            <p class="font-bold text-slate-900 truncate" title="{{ $foto->nama_file_original }}">
                                {{ $foto->nama_file_original }}
                            </p>
                            <div class="text-[10px] text-slate-500 flex items-center justify-between font-medium">
                                <span>{{ number_format($foto->file_size / 1024, 1) }} KB</span>
                                <span>{{ $foto->created_at ? $foto->created_at->format('d M Y') : '-' }}</span>
                            </div>
                            <p class="text-[10px] text-slate-500 truncate">
                                Oleh: <span class="text-slate-700 font-semibold">{{ $foto->uploadedBy->name ?? 'Sistem' }}</span>
                            </p>
                        </div>

                        <!-- Card Action Footer -->
                        <div class="p-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('foto.view', [$kegiatan, $foto]) }}" target="_blank"
                                    class="text-[11px] font-bold text-blue-700 hover:text-blue-900 underline">
                                    Lihat
                                </a>
                                <span class="text-slate-300">|</span>
                                <a href="{{ route('foto.download', [$kegiatan, $foto]) }}"
                                    class="text-[11px] font-bold text-[#14532D] hover:text-[#166534] underline">
                                    Download
                                </a>
                            </div>

                            <form action="{{ route('foto.destroy', [$kegiatan, $foto]) }}" method="POST" class="inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto {{ $foto->nama_file_original }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 underline">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-slate-50/80 p-8 rounded-xl border border-slate-200/80 text-center space-y-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <p class="text-xs font-extrabold text-slate-800 text-sm">Belum ada dokumentasi foto untuk kegiatan ini.</p>
                <p class="text-xs text-slate-500 max-w-sm mx-auto font-medium">Silakan unggah foto dokumentasi pelaksanaan kegiatan untuk keperluan pelaporan dan arsip.</p>
            </div>
        @endif
    </div>

    <!-- Summary Count Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs space-y-3">
        <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Ringkasan Struktur Data Terkait</h4>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3.5 bg-slate-50/90 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <span class="text-slate-600 font-semibold">Alokasi Jenis Belanja:</span>
                <span class="font-extrabold text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $kegiatan->kegiatan_jenis_belanjas_count ?? 0 }}</span>
            </div>
            <div class="p-3.5 bg-slate-50/90 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <span class="text-slate-600 font-semibold">Dokumen Terunggah:</span>
                <span class="font-extrabold text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $kegiatan->dokumens_count ?? 0 }}</span>
            </div>
            <div class="p-3.5 bg-slate-50/90 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <span class="text-slate-600 font-semibold">Tahap Dokumentasi:</span>
                <span class="font-extrabold text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $kegiatan->tahap_dokumentasis_count ?? 0 }}</span>
            </div>
            <div class="p-3.5 bg-slate-50/90 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <span class="text-slate-600 font-semibold">Total Foto Dokumentasi:</span>
                <span class="font-extrabold text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $kegiatan->foto_dokumentasis_count ?? $allFotos->count() }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
