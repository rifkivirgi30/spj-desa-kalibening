@extends('layouts.app')

@section('title', 'Tambah Jenis Belanja')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Tambah Jenis Belanja Baru</h2>
            <p class="text-xs text-slate-500 mt-1">Isi formulir di bawah ini untuk menambahkan kategori jenis belanja baru.</p>
        </div>
        <a href="{{ route('master.jenis-belanja.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('master.jenis-belanja.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_jenis_belanja" class="block text-xs font-semibold text-slate-700 mb-1">Nama Jenis Belanja <span class="text-red-500">*</span></label>
                <input type="text" name="nama_jenis_belanja" id="nama_jenis_belanja" value="{{ old('nama_jenis_belanja') }}" required
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('nama_jenis_belanja') border-red-500 bg-red-50 @else border-slate-300 @enderror"
                    placeholder="Contoh: Belanja Transportasi">
                @error('nama_jenis_belanja')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('deskripsi') border-red-500 bg-red-50 @else border-slate-300 @enderror"
                    placeholder="Keterangan pendukung mengenai jenis pengeluaran ini...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.jenis-belanja.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Simpan Jenis Belanja
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
