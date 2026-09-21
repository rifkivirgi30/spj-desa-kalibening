@extends('layouts.app')

@section('title', 'Master Data Jenis Belanja')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Master Data Jenis Belanja</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola jenis-jenis pengeluaran belanja untuk alokasi SPJ kegiatan desa.</p>
        </div>
        <a href="{{ route('master.jenis-belanja.create') }}"
            class="inline-flex items-center px-4 py-2.5 bg-gov-deep hover:bg-gov-primary text-white text-xs font-semibold rounded-xl shadow-sm transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Jenis Belanja
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Nama Jenis Belanja</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4 text-center">Alokasi Kegiatan</th>
                        <th class="py-3.5 px-4 text-center w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($jenisBelanjas as $index => $jenisBelanja)
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-3.5 px-4 text-center font-medium text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                @if ($jenisBelanja->kode_jenis_belanja)
                                    <span class="text-[10px] font-bold text-gov-navy bg-slate-100 px-1.5 py-0.5 rounded mr-1.5 uppercase tracking-wider">{{ $jenisBelanja->kode_jenis_belanja }}</span>
                                @endif
                                {{ $jenisBelanja->nama_jenis_belanja }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $jenisBelanja->deskripsi ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-gov-navy border border-slate-200/60">
                                    {{ $jenisBelanja->kegiatan_jenis_belanjas_count ?? 0 }} Alokasi
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap items-center justify-center gap-1.5">
                                    <a href="{{ route('master.jenis-belanja.edit', $jenisBelanja) }}"
                                        class="inline-flex items-center justify-center h-7 px-3 text-[11px] font-semibold text-gov-navy bg-slate-50 hover:bg-slate-100 rounded-lg border border-slate-200 transition-all whitespace-nowrap">
                                        Edit
                                    </a>
                                    <form action="{{ route('master.jenis-belanja.destroy', $jenisBelanja) }}" method="POST" class="contents"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis belanja {{ $jenisBelanja->nama_jenis_belanja }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center h-7 px-3 text-[11px] font-semibold text-red-700 bg-red-50 hover:bg-red-100 rounded-lg border border-red-200 transition-all whitespace-nowrap">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400 text-xs">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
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
