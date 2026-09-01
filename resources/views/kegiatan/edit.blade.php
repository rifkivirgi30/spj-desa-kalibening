@extends('layouts.app')

@section('title', 'Edit Kegiatan Desa')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Edit Kegiatan Desa</h2>
            <p class="text-xs text-slate-500 mt-1">Ubah rincian informasi data kegiatan desa.</p>
        </div>
        <a href="{{ route('kegiatan.show', $kegiatan) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            &larr; Batal & Kembali
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('kegiatan.update', $kegiatan) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama Kegiatan -->
            <div>
                <label for="nama_kegiatan" class="block text-xs font-semibold text-slate-700 mb-1">Nama Kegiatan <span class="text-red-500">*</span></label>
                <input type="text" name="nama_kegiatan" id="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('nama_kegiatan') border-red-500 bg-red-50 @else border-slate-300 @enderror">
                @error('nama_kegiatan')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bidang & Tahun -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="bidang_id" class="block text-xs font-semibold text-slate-700 mb-1">Bidang Kegiatan <span class="text-red-500">*</span></label>
                    <select name="bidang_id" id="bidang_id" required
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('bidang_id') border-red-500 bg-red-50 @else border-slate-300 @enderror">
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
                    <label for="tahun" class="block text-xs font-semibold text-slate-700 mb-1">Tahun Anggaran <span class="text-red-500">*</span></label>
                    <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $kegiatan->tahun) }}" min="2000" max="2100" required
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('tahun') border-red-500 bg-red-50 @else border-slate-300 @enderror">
                    @error('tahun')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tanggal Pelaksanaan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai ? $kegiatan->tanggal_mulai->format('Y-m-d') : '') }}" required
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('tanggal_mulai') border-red-500 bg-red-50 @else border-slate-300 @enderror">
                    @error('tanggal_mulai')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai ? $kegiatan->tanggal_selesai->format('Y-m-d') : '') }}" required
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('tanggal_selesai') border-red-500 bg-red-50 @else border-slate-300 @enderror">
                    @error('tanggal_selesai')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status Kegiatan -->
            <div>
                <label for="status_kegiatan" class="block text-xs font-semibold text-slate-700 mb-1">Status Kegiatan <span class="text-red-500">*</span></label>
                <select name="status_kegiatan" id="status_kegiatan" required
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('status_kegiatan') border-red-500 bg-red-50 @else border-slate-300 @enderror">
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
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi & Rincian Kegiatan</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('deskripsi') border-red-500 bg-red-50 @else border-slate-300 @enderror">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Readonly info section -->
            <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500 flex justify-between">
                <span>Pembuat Asli: <strong>{{ $kegiatan->createdBy->name ?? '-' }}</strong></span>
                <span>Status Arsip: <strong>{{ $kegiatan->is_archived ? 'Diarsipkan' : 'Aktif' }}</strong></span>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('kegiatan.show', $kegiatan) }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Perbarui Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
