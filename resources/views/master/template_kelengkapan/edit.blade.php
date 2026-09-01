@extends('layouts.app')

@section('title', 'Edit Template Kelengkapan')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Edit Template Kelengkapan</h2>
            <p class="text-xs text-slate-500 mt-1">Ubah spesifikasi dokumen atau urutan kelengkapan standar.</p>
        </div>
        <a href="{{ route('master.template-kelengkapan.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('master.template-kelengkapan.update', $templateKelengkapan) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="jenis_belanja_id" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Belanja <span class="text-red-500">*</span></label>
                <select name="jenis_belanja_id" id="jenis_belanja_id" required
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('jenis_belanja_id') border-red-500 bg-red-50 @else border-slate-300 @enderror">
                    <option value="">-- Pilih Jenis Belanja --</option>
                    @foreach ($jenisBelanjas as $jb)
                        <option value="{{ $jb->id }}" {{ old('jenis_belanja_id', $templateKelengkapan->jenis_belanja_id) == $jb->id ? 'selected' : '' }}>
                            {{ $jb->nama_jenis_belanja }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_belanja_id')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama_dokumen" class="block text-xs font-semibold text-slate-700 mb-1">Nama Dokumen Standar <span class="text-red-500">*</span></label>
                <input type="text" name="nama_dokumen" id="nama_dokumen" value="{{ old('nama_dokumen', $templateKelengkapan->nama_dokumen) }}" required
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('nama_dokumen') border-red-500 bg-red-50 @else border-slate-300 @enderror">
                @error('nama_dokumen')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="urutan" class="block text-xs font-semibold text-slate-700 mb-1">Nomor Urutan Tampilan <span class="text-red-500">*</span></label>
                <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $templateKelengkapan->urutan) }}" min="1" required
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('urutan') border-red-500 bg-red-50 @else border-slate-300 @enderror">
                @error('urutan')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Dokumen</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('deskripsi') border-red-500 bg-red-50 @else border-slate-300 @enderror">{{ old('deskripsi', $templateKelengkapan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <label class="flex items-center space-x-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_wajib" value="1" {{ old('is_wajib', $templateKelengkapan->is_wajib) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 h-4 w-4">
                    <span>Dokumen ini bersifat WAJIB disertakan pada SPJ</span>
                </label>
                @error('is_wajib')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.template-kelengkapan.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Perbarui Template Dokumen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
