@extends('layouts.app')

@section('title', 'Tambah Bidang')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Tambah Bidang Baru</h2>
            <p class="text-xs text-slate-500 mt-1">Isi formulir di bawah ini untuk menambahkan bidang kegiatan baru.</p>
        </div>
        <a href="{{ route('master.bidang.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('master.bidang.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_bidang" class="block text-xs font-semibold text-slate-700 mb-1">Nama Bidang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_bidang" id="nama_bidang" value="{{ old('nama_bidang') }}" required
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('nama_bidang') border-red-500 bg-red-50 @else border-slate-300 @enderror"
                    placeholder="Contoh: Pemberdayaan Masyarakat — Fokus Masyarakat">
                @error('nama_bidang')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition @error('deskripsi') border-red-500 bg-red-50 @else border-slate-300 @enderror"
                    placeholder="Penjelasan ringkas mengenai ruang lingkup bidang kegiatan...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.bidang.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Simpan Bidang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
