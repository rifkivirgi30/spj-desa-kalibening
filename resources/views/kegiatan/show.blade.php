@extends('layouts.app')

@section('title', 'Detail Kegiatan Desa - ' . $kegiatan->nama_kegiatan)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Action Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-start space-x-3.5">
            <a href="{{ route('kegiatan.index') }}" class="p-2.5 text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200/80 rounded-xl transition-all" title="Kembali ke Daftar Kegiatan">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        Tahun Anggaran {{ $kegiatan->tahun }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium {{ $kegiatan->is_archived ? 'bg-slate-100 text-slate-700 border border-slate-200' : 'bg-gov-primary/10 text-gov-deep border border-emerald-200/60' }}">
                        {{ $kegiatan->is_archived ? 'Arsip' : 'Aktif' }}
                    </span>
                </div>
                <h2 class="text-xl font-bold text-slate-900 leading-tight">
                    {{ $kegiatan->nama_kegiatan }}
                </h2>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('checklist.index', $kegiatan) }}"
                class="inline-flex items-center px-3.5 py-2 bg-gov-deep hover:bg-gov-primary text-white text-xs font-semibold rounded-xl shadow-sm transition-all space-x-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Checklist SPJ</span>
            </a>

            <a href="{{ route('kegiatan.jenis-belanja.index', $kegiatan) }}"
                class="inline-flex items-center px-3.5 py-2 bg-gov-navy hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-sm transition-all space-x-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Kelola Jenis Belanja</span>
            </a>

            <a href="{{ route('kegiatan.edit', $kegiatan) }}"
                class="inline-flex items-center px-3 py-2 border border-slate-300 text-xs font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 transition-all space-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit</span>
            </a>

            <form action="{{ route('kegiatan.archive', $kegiatan) }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="inline-flex items-center px-3 py-2 border border-slate-300 text-xs font-medium rounded-xl text-slate-700 bg-white hover:bg-slate-50 transition-all">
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
                <button type="submit" class="inline-flex items-center px-3 py-2 border border-red-200 text-xs font-semibold rounded-xl text-red-700 bg-red-50 hover:bg-red-100 transition-all">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Overview Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 text-gov-deep rounded-xl border border-emerald-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Bidang Kegiatan</p>
                <p class="text-sm font-bold text-slate-900 mt-0.5">{{ $kegiatan->bidang->nama_bidang ?? '-' }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-slate-100 text-gov-navy rounded-xl border border-slate-200/60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Status Pelaksanaan</p>
                <p class="text-sm font-bold text-slate-900 mt-0.5">
                    @if ($kegiatan->status_kegiatan === 'Selesai')
                        <span class="text-emerald-700 font-semibold">{{ $kegiatan->status_kegiatan }}</span>
                    @elseif ($kegiatan->status_kegiatan === 'Berlangsung')
                        <span class="text-amber-700 font-semibold">{{ $kegiatan->status_kegiatan }}</span>
                    @else
                        <span class="text-blue-700 font-semibold">{{ $kegiatan->status_kegiatan }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-slate-100 text-slate-700 rounded-xl border border-slate-200/60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v1a2 2 0 01-2 2M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Status Pengarsipan</p>
                <p class="text-sm font-bold text-slate-900 mt-0.5">
                    {{ $kegiatan->is_archived ? 'Diarsipkan' : 'Aktif Dalam Sistem' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Detail Information Section -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3.5 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gov-deep mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Rincian Informasi Kegiatan
        </h3>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 text-xs">
            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/60">
                <dt class="text-slate-500 font-medium uppercase tracking-wider text-[11px]">Nama Kegiatan:</dt>
                <dd class="font-semibold text-slate-900 text-sm mt-0.5">{{ $kegiatan->nama_kegiatan }}</dd>
            </div>

            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/60">
                <dt class="text-slate-500 font-medium uppercase tracking-wider text-[11px]">Bidang Kegiatan:</dt>
                <dd class="font-semibold text-slate-900 text-sm mt-0.5">{{ $kegiatan->bidang->nama_bidang ?? '-' }}</dd>
            </div>

            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/60">
                <dt class="text-slate-500 font-medium uppercase tracking-wider text-[11px]">Tahun Anggaran:</dt>
                <dd class="font-semibold text-slate-900 text-sm mt-0.5">{{ $kegiatan->tahun }}</dd>
            </div>

            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/60">
                <dt class="text-slate-500 font-medium uppercase tracking-wider text-[11px]">Periode Pelaksanaan:</dt>
                <dd class="font-semibold text-slate-900 text-sm mt-0.5">
                    @if ($kegiatan->tanggal_mulai && $kegiatan->tanggal_selesai)
                        {{ $kegiatan->tanggal_mulai->format('d M Y') }} s/d {{ $kegiatan->tanggal_selesai->format('d M Y') }}
                    @else
                        -
                    @endif
                </dd>
            </div>

            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/60">
                <dt class="text-slate-500 font-medium uppercase tracking-wider text-[11px]">Dibuat Oleh:</dt>
                <dd class="font-semibold text-slate-900 text-sm mt-0.5">
                    {{ $kegiatan->createdBy->name ?? '-' }}
                    @if ($kegiatan->createdBy && $kegiatan->createdBy->jabatan)
                        <span class="text-slate-500 font-normal text-xs">({{ $kegiatan->createdBy->jabatan }})</span>
                    @endif
                </dd>
            </div>

            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/60">
                <dt class="text-slate-500 font-medium uppercase tracking-wider text-[11px]">Waktu Terdaftar / Diperbarui:</dt>
                <dd class="font-semibold text-slate-900 text-sm mt-0.5">
                    {{ $kegiatan->created_at ? $kegiatan->created_at->format('d M Y H:i') : '-' }} /
                    {{ $kegiatan->updated_at ? $kegiatan->updated_at->format('d M Y H:i') : '-' }}
                </dd>
            </div>
        </dl>

        @if ($kegiatan->deskripsi)
            <div class="pt-2">
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">Deskripsi Kegiatan</h4>
                <p class="text-xs text-slate-700 bg-slate-50/80 p-4 rounded-xl border border-slate-200/60 leading-relaxed whitespace-pre-line">
                    {{ $kegiatan->deskripsi }}
                </p>
            </div>
        @endif
    </div>

    <!-- Dokumentasi Foto Kegiatan Section -->
    @php
        $allFotos = $kegiatan->tahapDokumentasis->flatMap->fotoDokumentasis;
    @endphp

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gov-navy mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Dokumentasi Foto Kegiatan ({{ $allFotos->count() }})
                </h3>
                <p class="text-xs text-slate-500 mt-1">Galeri foto arsip pelaksanaan dan dokumentasi kegiatan desa.</p>
            </div>

            <button type="button" onclick="document.getElementById('upload-foto-card').classList.toggle('hidden')"
                class="inline-flex items-center px-3.5 py-2 bg-gov-navy hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-sm transition-all self-start sm:self-auto space-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>+ Upload Foto</span>
            </button>
        </div>

        <!-- Form Upload Foto (Collapsible) -->
        <div id="upload-foto-card" class="bg-slate-50 p-5 rounded-xl border border-slate-200/80 space-y-3">
            <h4 class="text-xs font-bold text-gov-navy flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-gov-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                            class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gov-navy file:text-white hover:file:bg-slate-800 bg-white border border-slate-300 rounded-lg p-1 focus:outline-none">
                        <p class="text-[10px] text-slate-500 mt-1">Format: JPG, JPEG, PNG (Maksimal 10 MB)</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Tahap Dokumentasi (Opsional)</label>
                        <input type="text" name="nama_tahap" placeholder="Contoh: Persiapan / Pelaksanaan / Penyelesaian"
                            class="w-full text-xs border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none bg-white">
                        <p class="text-[10px] text-slate-500 mt-1">Biarkan kosong untuk default "Dokumentasi Kegiatan"</p>
                    </div>
                </div>

                <div class="flex justify-end space-x-2 pt-1">
                    <button type="button" onclick="document.getElementById('upload-foto-card').classList.add('hidden')"
                        class="px-3.5 py-1.5 border border-slate-300 rounded-lg text-xs font-medium text-slate-700 bg-white hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-1.5 bg-gov-deep text-white rounded-lg text-xs font-semibold hover:bg-gov-primary shadow-sm">
                        Upload Foto
                    </button>
                </div>
            </form>
        </div>

        <!-- Gallery Grid -->
        @if ($allFotos->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($allFotos as $foto)
                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col group hover:shadow-md transition duration-200">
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
                            <div class="text-[10px] text-slate-500 flex items-center justify-between">
                                <span>{{ number_format($foto->file_size / 1024, 1) }} KB</span>
                                <span>{{ $foto->created_at ? $foto->created_at->format('d M Y') : '-' }}</span>
                            </div>
                            <p class="text-[10px] text-slate-500 truncate">
                                Oleh: <span class="text-slate-700 font-medium">{{ $foto->uploadedBy->name ?? 'Sistem' }}</span>
                            </p>
                        </div>

                        <!-- Card Action Footer -->
                        <div class="p-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('foto.view', [$kegiatan, $foto]) }}" target="_blank"
                                    class="text-[11px] font-semibold text-blue-700 hover:text-blue-900 underline">
                                    Lihat
                                </a>
                                <span class="text-slate-300">|</span>
                                <a href="{{ route('foto.download', [$kegiatan, $foto]) }}"
                                    class="text-[11px] font-semibold text-gov-deep hover:text-gov-primary underline">
                                    Download
                                </a>
                            </div>

                            <form action="{{ route('foto.destroy', [$kegiatan, $foto]) }}" method="POST" class="inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto {{ $foto->nama_file_original }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-semibold text-red-600 hover:text-red-800 underline">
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
                <p class="text-xs font-semibold text-slate-700">Belum ada dokumentasi foto untuk kegiatan ini.</p>
                <p class="text-[11px] text-slate-500 max-w-sm mx-auto">Silakan unggah foto dokumentasi pelaksanaan kegiatan untuk keperluan pelaporan dan arsip.</p>
            </div>
        @endif
    </div>

    <!-- Summary Count Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Ringkasan Struktur Data Terkait</h4>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-200/60 flex items-center justify-between">
                <span class="text-slate-600 font-medium">Alokasi Jenis Belanja:</span>
                <span class="font-bold text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $kegiatan->kegiatan_jenis_belanjas_count ?? 0 }}</span>
            </div>
            <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-200/60 flex items-center justify-between">
                <span class="text-slate-600 font-medium">Dokumen Terunggah:</span>
                <span class="font-bold text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $kegiatan->dokumens_count ?? 0 }}</span>
            </div>
            <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-200/60 flex items-center justify-between">
                <span class="text-slate-600 font-medium">Tahap Dokumentasi:</span>
                <span class="font-bold text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $kegiatan->tahap_dokumentasis_count ?? 0 }}</span>
            </div>
            <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-200/60 flex items-center justify-between">
                <span class="text-slate-600 font-medium">Total Foto Dokumentasi:</span>
                <span class="font-bold text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $kegiatan->foto_dokumentasis_count ?? $allFotos->count() }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
