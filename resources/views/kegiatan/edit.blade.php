@extends('layouts.app')

@section('title', 'Edit Kegiatan Desa')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Page Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-2.5 py-1 bg-slate-100 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600 mb-2">
                    <span>Kegiatan:</span>
                    <span class="font-bold text-slate-900">{{ $kegiatan->nama_kegiatan }}</span>
                </div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Kegiatan Desa</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 font-medium">Perbarui rincian informasi data kegiatan desa.</p>
            </div>
            <a href="{{ route('kegiatan.show', $kegiatan) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3.5 py-2 rounded-xl transition-all self-start sm:self-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <form action="{{ route('kegiatan.update', $kegiatan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 sm:p-8 space-y-6">
                <!-- Section 1: Informasi Utama -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider pb-2 border-b border-slate-100">Informasi Utama Kegiatan</h3>

                    <!-- Nama Kegiatan -->
                    <div>
                        <label for="nama_kegiatan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Kegiatan <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama_kegiatan" id="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required
                            class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('nama_kegiatan') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                        @error('nama_kegiatan')
                            <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bidang & Tahun -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="bidang_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Bidang Kegiatan <span class="text-rose-500">*</span>
                            </label>
                            <select name="bidang_id" id="bidang_id" required
                                class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('bidang_id') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                                <option value="">-- Pilih Bidang --</option>
                                @foreach ($bidangs as $b)
                                    <option value="{{ $b->id }}" {{ old('bidang_id', $kegiatan->bidang_id) == $b->id ? 'selected' : '' }}>
                                        {{ $b->nama_bidang }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bidang_id')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tahun" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Tahun Anggaran <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $kegiatan->tahun) }}" min="2000" max="2100" required
                                class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('tahun') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                            @error('tahun')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label for="anggaran_awal" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Anggaran Awal (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="anggaran_awal" id="anggaran_awal" value="{{ old('anggaran_awal', $kegiatan->anggaran_awal) }}" min="0" step="1" required
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('anggaran_awal') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                    @error('anggaran_awal')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="anggaran" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Anggaran Tetap (Rp)
                    </label>
                    <input type="number" name="anggaran" id="anggaran" value="{{ old('anggaran', $kegiatan->anggaran) }}" min="0" step="1"
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('anggaran') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                    @error('anggaran')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section 2: Pelaksanaan & Status -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider pb-2 border-b border-slate-100">Pelaksanaan & Status</h3>

                    <!-- Tanggal Pelaksanaan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal_mulai" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Tanggal Mulai <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai ? $kegiatan->tanggal_mulai->format('Y-m-d') : '') }}" required
                                class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('tanggal_mulai') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                            @error('tanggal_mulai')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tanggal_selesai" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Tanggal Selesai <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai ? $kegiatan->tanggal_selesai->format('Y-m-d') : '') }}" required
                                class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('tanggal_selesai') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                            @error('tanggal_selesai')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Status Kegiatan -->
                    <div>
                        <label for="status_kegiatan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Status Kegiatan <span class="text-rose-500">*</span>
                        </label>
                        <select name="status_kegiatan" id="status_kegiatan" required
                            class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('status_kegiatan') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                            <option value="Direncanakan" {{ old('status_kegiatan', $kegiatan->status_kegiatan) == 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                            <option value="Berlangsung" {{ old('status_kegiatan', $kegiatan->status_kegiatan) == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                            <option value="Selesai" {{ old('status_kegiatan', $kegiatan->status_kegiatan) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status_kegiatan')
                            <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Section 3: Rincian & Deskripsi -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider pb-2 border-b border-slate-100">Rincian & Deskripsi</h3>

                    <!-- Deskripsi -->
                    <div>
                        <label for="deskripsi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Deskripsi & Rincian Kegiatan
                        </label>
                        <textarea name="deskripsi" id="deskripsi" rows="4"
                            class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('deskripsi') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Information Metadata Box -->
                <div class="p-4 bg-slate-50/80 rounded-xl border border-slate-200/80 text-xs text-slate-600 flex flex-col sm:flex-row justify-between gap-2">
                    <div>
                        <span class="font-medium text-slate-500">Pembuat Asli:</span>
                        <strong class="text-slate-900 font-bold ml-1">{{ $kegiatan->createdBy->name ?? '-' }}</strong>
                    </div>
                    <div>
                        <span class="font-medium text-slate-500">Status Arsip:</span>
                        <strong class="text-slate-900 font-bold ml-1">{{ $kegiatan->is_archived ? 'Diarsipkan' : 'Aktif' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 px-6 sm:px-8 py-4 bg-slate-50/80 border-t border-slate-200">
                <a href="{{ route('kegiatan.show', $kegiatan) }}" class="h-9 px-5 inline-flex items-center justify-center text-xs font-bold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit" class="h-9 px-5 inline-flex items-center gap-2 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition-all cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
