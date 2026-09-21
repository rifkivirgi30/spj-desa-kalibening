@extends('layouts.app')

@section('title', 'Master Template Kelengkapan Dokumen')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Template Kelengkapan Dokumen</h2>
            <p class="text-xs text-slate-500 mt-1">Master checklist kelengkapan dokumen SPJ yang dikelompokkan berdasarkan jenis belanja.</p>
        </div>
        <a href="{{ route('master.template-kelengkapan.create') }}"
            class="inline-flex items-center px-4 py-2.5 bg-gov-deep hover:bg-gov-primary text-white text-xs font-semibold rounded-xl shadow-sm transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Template Dokumen
        </a>
    </div>

    <!-- Content Groups -->
    @forelse ($jenisBelanjas as $jenisBelanja)
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-slate-50/80 px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
                <div class="flex items-center space-x-2.5">
                    <span class="w-2 h-2 rounded-full bg-gov-deep"></span>
                    <h3 class="text-sm font-bold text-slate-900">{{ $jenisBelanja->nama_jenis_belanja }}</h3>
                    <span class="text-xs text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200 font-medium">{{ $jenisBelanja->templateKelengkapans->count() }} Dokumen</span>
                </div>
                <a href="{{ route('master.template-kelengkapan.create', ['jenis_belanja_id' => $jenisBelanja->id]) }}"
                    class="text-xs font-semibold text-gov-deep hover:text-gov-primary transition">
                    + Tambah untuk Kategori Ini
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 uppercase tracking-wider bg-white">
                            <th class="py-3 px-6 w-20 text-center font-semibold">Urutan</th>
                            <th class="py-3 px-6 font-semibold">Nama Dokumen</th>
                            <th class="py-3 px-6 w-36 text-center font-semibold">Status Wajib</th>
                            <th class="py-3 px-6 w-44 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($jenisBelanja->templateKelengkapans as $template)
                            <tr class="hover:bg-slate-50/60 transition-all">
                                <td class="py-3.5 px-6 text-center font-bold text-gov-navy">
                                    {{ $template->urutan }}
                                </td>
                                <td class="py-3.5 px-6 font-semibold text-slate-900">
                                    {{ $template->nama_dokumen }}
                                    @if ($template->deskripsi)
                                        <p class="text-[11px] text-slate-500 mt-0.5 font-normal">{{ $template->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-6 text-center">
                                    @if ($template->is_wajib)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-red-50 text-red-700 border border-red-200">
                                            Wajib
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            Opsional
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex flex-wrap items-center justify-center gap-1.5">
                                        <a href="{{ route('master.template-kelengkapan.edit', $template) }}"
                                            class="inline-flex items-center justify-center h-7 px-3 text-[11px] font-semibold text-gov-navy bg-slate-50 hover:bg-slate-100 rounded-lg border border-slate-200 transition-all whitespace-nowrap">
                                            Edit
                                        </a>
                                        <form action="{{ route('master.template-kelengkapan.destroy', $template) }}" method="POST" class="contents"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus template dokumen {{ $template->nama_dokumen }}?');">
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
                                <td colspan="4" class="py-6 text-center text-slate-400 text-xs italic">
                                    Belum ada template kelengkapan dokumen untuk jenis belanja ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="bg-white p-10 rounded-2xl border border-slate-200/80 text-center shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <p class="text-xs text-slate-600 font-semibold">Belum ada jenis belanja yang tersedia.</p>
            <p class="text-[11px] text-slate-400 mt-1">Silakan tambahkan jenis belanja terlebih dahulu sebelum mengelola template kelengkapan.</p>
        </div>
    @endforelse
</div>
@endsection
