@extends('layouts.app')

@section('title', 'Master Template Kelengkapan Dokumen')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
        <!-- Top Gov Accent Line -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Master Data Template Kelengkapan</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 font-medium">Master checklist kelengkapan dokumen SPJ yang dikelompokkan berdasarkan jenis belanja.</p>
            </div>
            <div>
                <a href="{{ route('master.template-kelengkapan.create') }}"
                    class="inline-flex items-center px-4 py-2.5 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition focus:outline-none focus:ring-2 focus:ring-[#166534]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Template Dokumen
                </a>
            </div>
        </div>
    </div>

    <!-- Content: Grouped by Jenis Belanja -->
    @forelse ($jenisBelanjas as $jenisBelanja)
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
            <!-- Group Header -->
            <div class="px-5 sm:px-6 py-4 bg-slate-50/90 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <!-- Accent dot -->
                    <span class="flex-shrink-0 w-2.5 h-2.5 rounded-full bg-[#14532D]"></span>
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ $jenisBelanja->nama_jenis_belanja }}</h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-[#1E3A5F] border border-slate-200">
                        {{ $jenisBelanja->templateKelengkapans->count() }} Dokumen
                    </span>
                </div>
                <a href="{{ route('master.template-kelengkapan.create', ['jenis_belanja_id' => $jenisBelanja->id]) }}"
                    class="inline-flex items-center gap-1 text-[11px] font-bold text-[#14532D] hover:text-[#166534] transition whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah untuk Kategori Ini
                </a>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-white border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[11px]">
                            <th class="py-3.5 px-5 w-20 text-center">Urutan</th>
                            <th class="py-3.5 px-5">Nama Dokumen</th>
                            <th class="py-3.5 px-5 text-center w-36">Status</th>
                            <th class="py-3.5 px-4 text-center w-48">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @forelse ($jenisBelanja->templateKelengkapans as $template)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- Urutan -->
                                <td class="py-3.5 px-5 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 text-[#1E3A5F] font-extrabold text-[11px] border border-slate-200">
                                        {{ $template->urutan }}
                                    </span>
                                </td>
                                <!-- Nama Dokumen -->
                                <td class="py-3.5 px-5 font-bold text-slate-900">
                                    {{ $template->nama_dokumen }}
                                    @if ($template->deskripsi)
                                        <p class="text-[11px] text-slate-500 mt-0.5 font-normal">{{ $template->deskripsi }}</p>
                                    @endif
                                </td>
                                <!-- Status Wajib -->
                                <td class="py-3.5 px-5 text-center">
                                    @if ($template->is_wajib)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Wajib
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            Opsional
                                        </span>
                                    @endif
                                </td>
                                <!-- Aksi -->
                                <td class="py-3 px-3">
                                    <div class="flex flex-wrap sm:flex-nowrap items-center justify-center gap-1.5">
                                        <a href="{{ route('master.template-kelengkapan.edit', $template) }}"
                                            class="inline-flex items-center justify-center h-7 px-3 text-[11px] font-bold text-[#1E3A5F] bg-slate-50 hover:bg-slate-100 rounded-lg border border-slate-200 shadow-2xs transition whitespace-nowrap">
                                            Edit
                                        </a>
                                        <form action="{{ route('master.template-kelengkapan.destroy', $template) }}" method="POST" class="contents"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus template dokumen {{ $template->nama_dokumen }}?');">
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
                                <td colspan="4" class="py-8 text-center">
                                    <p class="text-slate-400 text-[11px] font-medium italic">Belum ada template kelengkapan dokumen untuk jenis belanja ini.</p>
                                    <div class="pt-2">
                                        <a href="{{ route('master.template-kelengkapan.create', ['jenis_belanja_id' => $jenisBelanja->id]) }}"
                                            class="inline-flex items-center gap-1 text-[11px] font-bold text-[#14532D] hover:underline transition">
                                            + Tambah template untuk kategori ini
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <!-- Empty State: No Jenis Belanja -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>
            <div class="py-16 text-center space-y-3 px-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="font-extrabold text-slate-800 text-sm">Belum ada jenis belanja yang tersedia.</p>
                <p class="text-slate-500 text-xs font-medium">Silakan tambahkan jenis belanja terlebih dahulu sebelum mengelola template kelengkapan.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
