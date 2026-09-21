@extends('layouts.app')

@section('title', 'Tambah Template Kelengkapan')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Tambah Template Kelengkapan</h2>
            <p class="text-xs text-slate-500 mt-1">Tambahkan item kelengkapan dokumen standar untuk jenis belanja tertentu.</p>
        </div>
        <a href="{{ route('master.template-kelengkapan.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition flex items-center space-x-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('master.template-kelengkapan.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="jenis_belanja_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Jenis Belanja <span class="text-red-500">*</span></label>
                <select name="jenis_belanja_id" id="jenis_belanja_id" required
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('jenis_belanja_id') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                    <option value="">-- Pilih Jenis Belanja --</option>
                    @foreach ($jenisBelanjas as $jb)
                        <option value="{{ $jb->id }}" {{ old('jenis_belanja_id', $selectedJenisBelanjaId) == $jb->id ? 'selected' : '' }}>
                            {{ $jb->nama_jenis_belanja }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_belanja_id')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama_dokumen" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Dokumen Standar <span class="text-red-500">*</span></label>
                <input type="text" name="nama_dokumen" id="nama_dokumen" value="{{ old('nama_dokumen') }}" required
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('nama_dokumen') border-red-500 bg-red-50/50 @else border-slate-300 @enderror"
                    placeholder="Contoh: Nota Pembelian / Kuitansi Kios">
                @error('nama_dokumen')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="urutan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Urutan Tampilan <span class="text-red-500">*</span></label>
                <input type="number" name="urutan" id="urutan" value="{{ old('urutan', 1) }}" min="1" required
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('urutan') border-red-500 bg-red-50/50 @else border-slate-300 @enderror">
                @error('urutan')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Keterangan Dokumen</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('deskripsi') border-red-500 bg-red-50/50 @else border-slate-300 @enderror"
                    placeholder="Petunjuk spesifik mengenai jenis dokumen ini...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-1 pb-1">
                <label class="flex items-center space-x-2.5 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_wajib" value="1" {{ old('is_wajib', 1) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-gov-deep focus:ring-gov-deep h-4 w-4">
                    <span>Dokumen ini bersifat <span class="text-red-600">WAJIB</span> disertakan pada SPJ</span>
                </label>
                @error('is_wajib')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.template-kelengkapan.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-gov-deep hover:bg-gov-primary text-white text-xs font-semibold rounded-xl shadow-sm transition-all">
                    Simpan Template Dokumen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
