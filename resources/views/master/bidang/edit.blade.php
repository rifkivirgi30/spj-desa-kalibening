@extends('layouts.app')

@section('title', 'Edit Bidang')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Page Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-2.5 py-1 bg-slate-100 border border-slate-200 rounded-lg text-xs font-semibold text-slate-600 mb-2">
                    <span>Bidang:</span>
                    <span class="font-bold text-slate-900">{{ $bidang->nama_bidang }}</span>
                </div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Bidang</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 font-medium">Perbarui rincian informasi data bidang kegiatan master data.</p>
            </div>
            <a href="{{ route('master.bidang.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3.5 py-2 rounded-xl transition-all self-start sm:self-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <form action="{{ route('master.bidang.update', $bidang) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 sm:p-8 space-y-5">
                <div>
                    <label for="nama_bidang" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Bidang <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nama_bidang" id="nama_bidang" value="{{ old('nama_bidang', $bidang->nama_bidang) }}" required
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('nama_bidang') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror"
                        placeholder="Contoh: Bidang Pemberdayaan Masyarakat">
                    @error('nama_bidang')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Deskripsi
                    </label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D] @error('deskripsi') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror"
                        placeholder="Penjelasan ringkas mengenai ruang lingkup bidang kegiatan...">{{ old('deskripsi', $bidang->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 px-6 sm:px-8 py-4 bg-slate-50/80 border-t border-slate-200">
                <a href="{{ route('master.bidang.index') }}" class="h-9 px-5 inline-flex items-center justify-center text-xs font-bold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition-all">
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
