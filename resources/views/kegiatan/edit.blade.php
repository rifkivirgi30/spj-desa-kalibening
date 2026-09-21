@extends('layouts.app')

@section('title', 'Edit Kegiatan Desa')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Edit Kegiatan Desa</h2>
            <p class="text-xs text-slate-500 mt-1">Ubah rincian informasi data kegiatan desa.</p>
        </div>
        <a href="{{ route('kegiatan.show', $kegiatan) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition flex items-center space-x-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Batal & Kembali</span>
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('kegiatan.update', $kegiatan) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama Kegiatan -->
            <div>
                <label for="nama_kegiatan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Kegiatan <span class="text-red-500">*</span></label>
                <input type="text" name="nama_kegiatan" id="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('nama_kegiatan') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                @error('nama_kegiatan')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bidang & Tahun -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="bidang_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Bidang Kegiatan <span class="text-red-500">*</span></label>
                    <select name="bidang_id" id="bidang_id" required
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('bidang_id') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                        <option value="">-- Pilih Bidang --</option>
                        @foreach ($bidangs as $b)
                            <option value="{{ $b->id }}" {{ old('bidang_id', $kegiatan->bidang_id) == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_bidang }}
                            </option>
                        @endforeach
                    </select>
                    @error('bidang_id')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tahun" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tahun Anggaran <span class="text-red-500">*</span></label>
                    <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $kegiatan->tahun) }}" min="2000" max="2100" required
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('tahun') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                    @error('tahun')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tanggal Pelaksanaan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai ? $kegiatan->tanggal_mulai->format('Y-m-d') : '') }}" required
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('tanggal_mulai') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                    @error('tanggal_mulai')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai ? $kegiatan->tanggal_selesai->format('Y-m-d') : '') }}" required
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('tanggal_selesai') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                    @error('tanggal_selesai')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status Kegiatan -->
            <div>
                <label for="status_kegiatan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Status Kegiatan <span class="text-red-500">*</span></label>
                <select name="status_kegiatan" id="status_kegiatan" required
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('status_kegiatan') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                    <option value="Direncanakan" {{ old('status_kegiatan', $kegiatan->status_kegiatan) == 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                    <option value="Berlangsung" {{ old('status_kegiatan', $kegiatan->status_kegiatan) == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                    <option value="Selesai" {{ old('status_kegiatan', $kegiatan->status_kegiatan) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status_kegiatan')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi & Rincian Kegiatan</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('deskripsi') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Readonly info section -->
            <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-200/80 text-xs text-slate-600 flex justify-between">
                <span>Pembuat Asli: <strong class="text-slate-900">{{ $kegiatan->createdBy->name ?? '-' }}</strong></span>
                <span>Status Arsip: <strong class="text-slate-900">{{ $kegiatan->is_archived ? 'Diarsipkan' : 'Aktif' }}</strong></span>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('kegiatan.show', $kegiatan) }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200/80 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-gov-deep hover:bg-gov-primary text-white text-xs font-semibold rounded-xl shadow-sm transition-all">
                    Perbarui Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
