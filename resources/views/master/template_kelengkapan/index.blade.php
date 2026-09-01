@extends('layouts.app')

@section('title', 'Master Template Kelengkapan Dokumen')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Template Kelengkapan Dokumen</h2>
            <p class="text-xs text-slate-500 mt-1">Master checklist kelengkapan dokumen SPJ yang dikelompokkan berdasarkan jenis belanja.</p>
        </div>
        <div>
            <a href="{{ route('master.template-kelengkapan.create') }}"
                class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Template Dokumen
            </a>
        </div>
    </div>

    <!-- Content Groups -->
    @forelse ($jenisBelanjas as $jenisBelanja)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h3 class="text-sm font-bold text-slate-900">{{ $jenisBelanja->nama_jenis_belanja }}</h3>
                    <span class="text-xs text-slate-500">({{ $jenisBelanja->templateKelengkapans->count() }} Dokumen)</span>
                </div>
                <a href="{{ route('master.template-kelengkapan.create', ['jenis_belanja_id' => $jenisBelanja->id]) }}"
                    class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 transition">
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
                            <th class="py-3 px-6 w-36 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($jenisBelanja->templateKelengkapans as $template)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-6 text-center font-bold text-slate-600 bg-slate-50/30">
                                    {{ $template->urutan }}
                                </td>
                                <td class="py-3 px-6 font-medium text-slate-900">
                                    {{ $template->nama_dokumen }}
                                    @if ($template->deskripsi)
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $template->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-center">
                                    @if ($template->is_wajib)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            Wajib
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-600">
                                            Opsional
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-center space-x-2">
                                    <a href="{{ route('master.template-kelengkapan.edit', $template) }}"
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('master.template-kelengkapan.destroy', $template) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus template dokumen {{ $template->nama_dokumen }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400 text-xs">
                                    Belum ada template kelengkapan dokumen untuk jenis belanja ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500 text-xs shadow-sm">
            Belum ada jenis belanja yang tersedia. Silakan tambahkan jenis belanja terlebih dahulu.
        </div>
    @endforelse
</div>
@endsection
