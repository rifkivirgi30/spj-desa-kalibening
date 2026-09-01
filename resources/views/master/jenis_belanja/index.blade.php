@extends('layouts.app')

@section('title', 'Master Data Jenis Belanja')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Master Data Jenis Belanja</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola jenis-jenis pengeluaran belanja untuk alokasi SPJ kegiatan desa.</p>
        </div>
        <div>
            <a href="{{ route('master.jenis-belanja.create') }}"
                class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Jenis Belanja
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Nama Jenis Belanja</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4 text-center">Alokasi Kegiatan</th>
                        <th class="py-3.5 px-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($jenisBelanjas as $index => $jenisBelanja)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 text-center font-medium text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $jenisBelanja->nama_jenis_belanja }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $jenisBelanja->deskripsi ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ $jenisBelanja->kegiatan_jenis_belanjas_count ?? 0 }} Alokasi
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center space-x-2">
                                <a href="{{ route('master.jenis-belanja.edit', $jenisBelanja) }}"
                                    class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded transition">
                                    Edit
                                </a>
                                <form action="{{ route('master.jenis-belanja.destroy', $jenisBelanja) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis belanja {{ $jenisBelanja->nama_jenis_belanja }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500 text-xs">
                                Belum ada data jenis belanja yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
