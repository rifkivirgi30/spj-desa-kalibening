@extends('layouts.app')

@section('title', 'Tambah Jenis Belanja')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Tambah Jenis Belanja Baru</h2>
            <p class="text-xs text-slate-500 mt-1">Isi formulir di bawah ini untuk menambahkan kategori jenis belanja baru.</p>
        </div>
        <a href="{{ route('master.jenis-belanja.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition flex items-center space-x-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('master.jenis-belanja.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_jenis_belanja" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Jenis Belanja <span class="text-red-500">*</span></label>
                <input type="text" name="nama_jenis_belanja" id="nama_jenis_belanja" value="{{ old('nama_jenis_belanja') }}" required
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('nama_jenis_belanja') border-red-500 bg-red-50/50 @else border-slate-300 @enderror"
                    placeholder="Contoh: Belanja Transportasi">
                @error('nama_jenis_belanja')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-gov-deep focus:border-gov-deep outline-none transition-all @error('deskripsi') border-red-500 bg-red-50/50 @else border-slate-300 @enderror"
                    placeholder="Keterangan pendukung mengenai jenis pengeluaran ini...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.jenis-belanja.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-gov-deep hover:bg-gov-primary text-white text-xs font-semibold rounded-xl shadow-sm transition-all">
                    Simpan Jenis Belanja
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
