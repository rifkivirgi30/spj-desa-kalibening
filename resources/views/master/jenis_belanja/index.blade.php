@extends('layouts.app')

@section('title', 'Master Data Jenis Belanja')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
        <!-- Top Gov Accent Line -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Master Data Jenis Belanja</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 font-medium">Kelola jenis-jenis pengeluaran belanja untuk alokasi SPJ kegiatan desa.</p>
            </div>
            <div>
                <a href="{{ route('master.jenis-belanja.create') }}"
                    class="inline-flex items-center px-4 py-2.5 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition focus:outline-none focus:ring-2 focus:ring-[#166534]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Jenis Belanja
                </a>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/90 border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Nama Jenis Belanja</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4 text-center">Alokasi Kegiatan</th>
                        <th class="py-3.5 px-4 text-center w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-800">
                    @forelse ($jenisBelanjas as $index => $jenisBelanja)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center font-semibold text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                @if ($jenisBelanja->kode_jenis_belanja)
                                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-[#1E3A5F] text-white uppercase tracking-wider mr-1.5 inline-block">{{ $jenisBelanja->kode_jenis_belanja }}</span>
                                @endif
                                {{ $jenisBelanja->nama_jenis_belanja }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">{{ $jenisBelanja->deskripsi ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-[#1E3A5F] border border-slate-200">
                                    {{ $jenisBelanja->kegiatan_jenis_belanjas_count ?? 0 }} Alokasi
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap sm:flex-nowrap items-center justify-center gap-1.5">
                                    <a href="{{ route('master.jenis-belanja.edit', $jenisBelanja) }}"
                                        class="inline-flex items-center justify-center h-7 px-3 text-[11px] font-bold text-[#1E3A5F] bg-slate-50 hover:bg-slate-100 rounded-lg border border-slate-200 shadow-2xs transition whitespace-nowrap">
                                        Edit
                                    </a>
                                    <form action="{{ route('master.jenis-belanja.destroy', $jenisBelanja) }}" method="POST" class="contents"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis belanja {{ $jenisBelanja->nama_jenis_belanja }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center h-7 px-3 text-[11px] font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg border border-rose-200/80 shadow-2xs transition whitespace-nowrap">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-500 text-xs space-y-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                <p class="font-extrabold text-slate-800 text-sm">Belum ada data jenis belanja yang tersimpan.</p>
                                <p class="text-slate-500 font-medium">Silakan tekan tombol di bawah ini untuk menambahkan data jenis belanja baru.</p>
                                <div class="pt-2">
                                    <a href="{{ route('master.jenis-belanja.create') }}" class="inline-flex items-center px-4 py-2.5 bg-[#14532D] text-white text-xs font-bold rounded-xl shadow-xs hover:bg-[#166534] transition">
                                        + Tambah Jenis Belanja Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
