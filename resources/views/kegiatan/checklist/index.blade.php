@extends('layouts.app')

@section('title', 'Checklist SPJ & Monitoring Progress')

@section('content')
<div class="space-y-6">
    <!-- Header Page & Activity Context Card -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs space-y-4 relative overflow-hidden">
        <!-- Top Gov Accent Line -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
            <div class="flex items-center space-x-3.5">
                <a href="{{ route('kegiatan.show', $kegiatan) }}" class="p-2.5 text-slate-500 hover:text-slate-900 bg-slate-100 hover:bg-slate-200/80 rounded-xl transition flex-shrink-0" title="Kembali ke Detail Kegiatan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Checklist SPJ & Dokumen Terlampir
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5 font-medium">Kelola verifikasi kelengkapan dokumen SPJ, upload arsip file, dan pantau progress kegiatan.</p>
                </div>
            </div>
            <a href="{{ route('kegiatan.show', $kegiatan) }}" class="text-xs font-bold text-[#14532D] hover:text-[#166534] transition flex items-center space-x-1 self-start sm:self-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Detail</span>
            </a>
        </div>

        <!-- Activity Summary Badge Bar -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs bg-slate-50/90 p-4 rounded-xl border border-slate-200/80">
            <div>
                <span class="text-slate-500 font-semibold uppercase tracking-wider text-[11px] block">Nama Kegiatan:</span>
                <span class="font-extrabold text-slate-900 mt-0.5 block truncate" title="{{ $kegiatan->nama_kegiatan }}">{{ $kegiatan->nama_kegiatan }}</span>
            </div>
            <div>
                <span class="text-slate-500 font-semibold uppercase tracking-wider text-[11px] block">Bidang:</span>
                <span class="font-bold text-slate-900 mt-0.5 block">{{ $kegiatan->bidang->nama_bidang ?? '-' }}</span>
            </div>
            <div>
                <span class="text-slate-500 font-semibold uppercase tracking-wider text-[11px] block">Tahun Anggaran:</span>
                <span class="font-bold text-slate-900 mt-0.5 block">{{ $kegiatan->tahun }}</span>
            </div>
            <div>
                <span class="text-slate-500 font-semibold uppercase tracking-wider text-[11px] block">Status Pelaksanaan:</span>
                <span class="font-bold text-slate-900 mt-0.5 block">{{ $kegiatan->status_kegiatan }}</span>
            </div>
        </div>
    </div>

    <!-- Overall Progress Card -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3.5">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#166534] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Progress Keseluruhan Kegiatan
            </h3>
            <span class="text-xs font-bold text-[#14532D] bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200/80">
                {{ $overallProgress }}% Selesai
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div class="bg-slate-50/90 p-4 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <div>
                    <span class="text-slate-500 font-semibold uppercase tracking-wider text-[11px] block">Total Dokumen Checklist</span>
                    <span class="text-xl font-extrabold text-slate-900 mt-0.5 block">{{ $totalChecklists }}</span>
                </div>
                <div class="p-2.5 bg-slate-100 text-[#1E3A5F] rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>

            <div class="bg-emerald-50/70 p-4 rounded-xl border border-emerald-200/80 flex items-center justify-between">
                <div>
                    <span class="text-[#14532D] font-bold uppercase tracking-wider text-[11px] block">Dokumen Lengkap</span>
                    <span class="text-xl font-extrabold text-[#14532D] mt-0.5 block">{{ $completedChecklists }}</span>
                </div>
                <div class="p-2.5 bg-emerald-100 text-[#14532D] rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <div class="bg-amber-50/70 p-4 rounded-xl border border-amber-200/80 flex items-center justify-between">
                <div>
                    <span class="text-amber-800 font-bold uppercase tracking-wider text-[11px] block">Belum Lengkap</span>
                    <span class="text-xl font-extrabold text-amber-900 mt-0.5 block">{{ $remainingChecklists }}</span>
                </div>
                <div class="p-2.5 bg-amber-100 text-amber-800 rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Overall Visual Progress Bar -->
        <div class="space-y-1.5 pt-2">
            <div class="flex justify-between text-xs text-slate-600 font-medium">
                <span>Capaian Progress SPJ</span>
                <span class="font-extrabold text-slate-900">{{ $overallProgress }}% ({{ $completedChecklists }} / {{ $totalChecklists }})</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden border border-slate-200/60 p-0.5">
                @php
                    $overallBarColor = $overallProgress < 50 ? 'bg-amber-500' : ($overallProgress < 100 ? 'bg-[#1E3A5F]' : 'bg-[#166534]');
                @endphp
                <div class="{{ $overallBarColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $overallProgress }}%"></div>
            </div>
        </div>
    </div>

    <!-- Grouped Checklists by Jenis Belanja -->
    <div class="space-y-6">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1E3A5F] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Rincian Checklist Kelengkapan per Jenis Belanja ({{ $kegiatan->kegiatanJenisBelanjas->count() }})
        </h3>

        @forelse ($kegiatan->kegiatanJenisBelanjas as $allocation)
            @php
                $allocTotal = $allocation->checklistKegiatans->count();
                $allocCompleted = $allocation->checklistKegiatans->where('is_lengkap', true)->count();
                $allocProgress = $allocTotal > 0 ? round(($allocCompleted / $allocTotal) * 100, 2) : 0;
                $allocBarColor = $allocProgress < 50 ? 'bg-amber-500' : ($allocProgress < 100 ? 'bg-[#1E3A5F]' : 'bg-[#166534]');
            @endphp

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <!-- Allocation Progress Header -->
                <div class="bg-slate-50/90 px-6 py-4 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex-grow">
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-[#1E3A5F] text-white uppercase tracking-wider">
                                {{ $allocation->jenisBelanja->kode_jenis_belanja ?? 'BELANJA' }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900">
                                {{ $allocation->jenisBelanja->nama_jenis_belanja ?? '-' }}
                            </h4>
                        </div>
                        <p class="text-xs text-slate-500 mt-1 font-medium">
                            Status Kelengkapan: <span class="font-bold text-slate-800">{{ $allocCompleted }}</span> dari <span class="font-bold text-slate-800">{{ $allocTotal }}</span> dokumen terverifikasi lengkap ({{ $allocProgress }}%)
                        </p>
                    </div>

                    <!-- Mini Progress Bar per Jenis Belanja -->
                    <div class="w-full sm:w-48 flex items-center space-x-2">
                        <div class="w-full bg-slate-200/80 rounded-full h-2 overflow-hidden">
                            <div class="{{ $allocBarColor }} h-2 rounded-full transition-all duration-300" style="width: {{ $allocProgress }}%"></div>
                        </div>
                        <span class="text-xs font-extrabold text-slate-900 min-w-[40px] text-right">{{ $allocProgress }}%</span>
                    </div>
                </div>

                <!-- Checklist Table -->
                <div class="p-6">
                    @if ($allocation->checklistKegiatans->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[11px] bg-slate-50/50">
                                        <th class="py-3 px-3 w-10 text-center">No</th>
                                        <th class="py-3 px-3">Nama Dokumen Kelengkapan</th>
                                        <th class="py-3 px-3 text-center w-24">Sifat</th>
                                        <th class="py-3 px-3 text-center w-36">Status Verifikasi</th>
                                        <th class="py-3 px-3 w-64">File Berkas SPJ</th>
                                        <th class="py-3 px-3 text-center w-40">Aksi Verifikasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-800">
                                    @foreach ($allocation->checklistKegiatans as $chkIndex => $chk)
                                        @php
                                            $dokumen = $chk->dokumens->first();
                                        @endphp
                                        <tr class="hover:bg-slate-50/80 transition-colors">
                                            <td class="py-3.5 px-3 text-center font-semibold text-slate-500">{{ $chkIndex + 1 }}</td>
                                            <td class="py-3.5 px-3 font-bold text-slate-900">{{ $chk->nama_dokumen }}</td>
                                            <td class="py-3.5 px-3 text-center">
                                                @if ($chk->is_wajib)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80">
                                                        Wajib
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                                        Opsional
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-3 text-center">
                                                @if ($chk->is_lengkap)
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-[#14532D] border border-emerald-200/80">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        Lengkap
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200/80">
                                                        Belum Lengkap
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Column File Berkas SPJ -->
                                            <td class="py-3.5 px-3">
                                                @if ($dokumen)
                                                    <div class="space-y-1.5">
                                                        <div class="flex items-center space-x-1.5 text-slate-900 font-bold truncate max-w-[220px]" title="{{ $dokumen->nama_file_original }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#14532D] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                            </svg>
                                                            <span class="truncate">{{ $dokumen->nama_file_original }}</span>
                                                        </div>
                                                        <div class="text-[10px] text-slate-500 flex items-center space-x-2 font-medium">
                                                            <span>{{ number_format($dokumen->file_size / 1024, 1) }} KB</span>
                                                            <span>&bull;</span>
                                                            <span class="uppercase">{{ pathinfo($dokumen->nama_file_original, PATHINFO_EXTENSION) }}</span>
                                                        </div>
                                                        <div class="flex items-center space-x-2 pt-1">
                                                            <a href="{{ route('dokumen.view', [$kegiatan, $dokumen]) }}" target="_blank"
                                                                class="text-[11px] font-bold text-blue-700 hover:text-blue-900 underline">
                                                                Lihat
                                                            </a>
                                                            <span class="text-slate-300">|</span>
                                                            <a href="{{ route('dokumen.download', [$kegiatan, $dokumen]) }}"
                                                                class="text-[11px] font-bold text-[#14532D] hover:text-[#166534] underline">
                                                                Download
                                                            </a>
                                                            <span class="text-slate-300">|</span>
                                                            <!-- Trigger Toggle Replace Form -->
                                                            <button type="button" onclick="document.getElementById('replace-form-{{ $dokumen->id }}').classList.toggle('hidden')"
                                                                class="text-[11px] font-bold text-amber-700 hover:text-amber-900 underline">
                                                                Ganti
                                                            </button>
                                                            <span class="text-slate-300">|</span>
                                                            <form action="{{ route('dokumen.destroy', [$kegiatan, $dokumen]) }}" method="POST" class="inline"
                                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus file dokumen {{ $dokumen->nama_file_original }}?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 underline">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        </div>

                                                        <!-- Inline Form Replace File -->
                                                        <div id="replace-form-{{ $dokumen->id }}" class="hidden pt-2">
                                                            <form action="{{ route('dokumen.update', [$kegiatan, $dokumen]) }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-1.5">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="file" name="file_dokumen" required accept=".pdf,.jpg,.jpeg,.png"
                                                                    class="text-[10px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                                                                <button type="submit" class="px-2.5 py-1 bg-amber-700 text-white rounded text-[10px] font-bold hover:bg-amber-800 shadow-2xs">
                                                                    Upload Ganti
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @else
                                                    <!-- Form Upload File Baru -->
                                                    <form action="{{ route('dokumen.store', [$kegiatan, $chk]) }}" method="POST" enctype="multipart/form-data" class="space-y-1.5">
                                                        @csrf
                                                        <div class="flex items-center space-x-1.5">
                                                            <input type="file" name="file_dokumen" required accept=".pdf,.jpg,.jpeg,.png"
                                                                class="w-44 text-[10px] text-slate-500 file:mr-1.5 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                                                            <button type="submit" class="px-2.5 py-1 bg-[#1E3A5F] text-white rounded text-[10px] font-bold hover:bg-[#172E4D] whitespace-nowrap shadow-2xs">
                                                                + Upload
                                                            </button>
                                                        </div>
                                                        <p class="text-[9px] text-slate-400 font-medium">PDF, JPG, PNG (Maks 10MB)</p>
                                                    </form>
                                                @endif
                                            </td>

                                            <!-- Column Tindakan Verifikasi -->
                                            <td class="py-3.5 px-3 text-center">
                                                <form action="{{ route('checklist.update', [$kegiatan, $chk]) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="is_lengkap" value="{{ $chk->is_lengkap ? '0' : '1' }}">
                                                    <button type="submit"
                                                        class="inline-flex items-center justify-center h-7 px-3 text-[11px] font-bold rounded-lg transition whitespace-nowrap shadow-2xs {{ $chk->is_lengkap ? 'bg-slate-100 text-slate-700 hover:bg-slate-200/80 border border-slate-300' : 'bg-[#14532D] text-white hover:bg-[#166534]' }}">
                                                        {{ $chk->is_lengkap ? 'Batal Lengkap' : 'Tandai Lengkap' }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-xs text-slate-500 font-medium text-center py-4 bg-slate-50/80 rounded-xl border border-slate-200/60">
                            Tidak ada dokumen kelengkapan yang terdaftar pada alokasi ini.
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white p-8 rounded-2xl border border-slate-200/90 shadow-xs text-center space-y-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <p class="text-xs font-extrabold text-slate-800 text-sm">Belum ada Jenis Belanja yang dialokasikan pada kegiatan desa ini.</p>
                <div>
                    <a href="{{ route('kegiatan.jenis-belanja.index', $kegiatan) }}" class="inline-flex items-center px-4 py-2.5 bg-[#1E3A5F] hover:bg-[#172E4D] text-white text-xs font-bold rounded-xl shadow-xs transition">
                        + Kelola & Alokasikan Jenis Belanja
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
