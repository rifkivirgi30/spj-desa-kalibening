@extends('layouts.app')

@section('title', 'Alokasi Jenis Belanja & Snapshot Checklist')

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
                        Alokasi Jenis Belanja & Snapshot Checklist SPJ
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5 font-medium">Kelola alokasi jenis belanja dan otomatis buat checklist kelengkapan dokumen SPJ.</p>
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

    <!-- Form Alokasi Jenis Belanja Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs space-y-4">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#14532D] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Alokasi Jenis Belanja Baru
        </h3>

        @if ($availableJenisBelanjas->isNotEmpty())
            <form action="{{ route('kegiatan.jenis-belanja.store', $kegiatan) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                @csrf
                <div class="flex-grow">
                    <label for="jenis_belanja_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Jenis Belanja <span class="text-red-500">*</span></label>
                    <select name="jenis_belanja_id" id="jenis_belanja_id" required
                        class="w-full px-3.5 py-2.5 text-xs font-medium border rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none transition-all shadow-2xs text-slate-900 @error('jenis_belanja_id') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                        <option value="">-- Pilih Jenis Belanja Tersedia --</option>
                        @foreach ($availableJenisBelanjas as $jb)
                            <option value="{{ $jb->id }}">
                                {{ $jb->kode_jenis_belanja ? '[' . $jb->kode_jenis_belanja . '] ' : '' }}{{ $jb->nama_jenis_belanja }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition whitespace-nowrap">
                    + Tambah Jenis Belanja
                </button>
            </form>
        @else
            <p class="text-xs font-semibold text-[#14532D] bg-emerald-50/70 p-3.5 rounded-xl border border-emerald-200/80">
                Seluruh Jenis Belanja yang terdaftar pada sistem sudah dialokasikan ke kegiatan ini.
            </p>
        @endif
    </div>

    <!-- List of Allocated Jenis Belanja & Snapshot Checklists -->
    <div class="space-y-4">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1E3A5F] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Daftar Jenis Belanja Teralokasi & Snapshot Checklist ({{ $kegiatan->kegiatanJenisBelanjas->count() }})
        </h3>

        @forelse ($kegiatan->kegiatanJenisBelanjas as $allocation)
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <!-- Allocation Header -->
                <div class="bg-slate-50/90 px-6 py-4 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-[#1E3A5F] text-white uppercase tracking-wider">
                                {{ $allocation->jenisBelanja->kode_jenis_belanja ?? 'BELANJA' }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900">
                                {{ $allocation->jenisBelanja->nama_jenis_belanja ?? '-' }}
                            </h4>
                        </div>
                        <p class="text-xs text-slate-500 mt-1 font-medium">
                            Snapshot Checklist SPJ: <span class="font-bold text-slate-800">{{ $allocation->checklistKegiatans->count() }}</span> dokumen terdaftar
                        </p>
                    </div>

                    <form action="{{ route('kegiatan.jenis-belanja.destroy', [$kegiatan, $allocation]) }}" method="POST" class="inline"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus alokasi jenis belanja {{ $allocation->jenisBelanja->nama_jenis_belanja ?? '' }} beserta snapshot checklist-nya?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center h-7 px-3 border border-rose-200/80 text-[11px] font-bold rounded-lg text-rose-700 bg-rose-50 hover:bg-rose-100 transition shadow-2xs whitespace-nowrap">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Hapus Alokasi</span>
                        </button>
                    </form>
                </div>

                <!-- Snapshot Checklist Items List -->
                <div class="p-6">
                    @if ($allocation->checklistKegiatans->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[11px] bg-slate-50/50">
                                        <th class="py-2.5 px-3 w-10 text-center">No</th>
                                        <th class="py-2.5 px-3">Nama Dokumen Kelengkapan (Snapshot)</th>
                                        <th class="py-2.5 px-3 text-center">Sifat Dokumen</th>
                                        <th class="py-2.5 px-3 text-center">Status Kelengkapan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-800">
                                    @foreach ($allocation->checklistKegiatans as $chkIndex => $chk)
                                        <tr class="hover:bg-slate-50/80 transition-colors">
                                            <td class="py-3 px-3 text-center font-semibold text-slate-500">{{ $chkIndex + 1 }}</td>
                                            <td class="py-3 px-3 font-bold text-slate-900">{{ $chk->nama_dokumen }}</td>
                                            <td class="py-3 px-3 text-center">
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
                                            <td class="py-3 px-3 text-center">
                                                @if ($chk->is_lengkap)
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-[#14532D] border border-emerald-200/80">
                                                        Lengkap
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200/80">
                                                        Belum Lengkap
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-xs text-slate-500 font-medium text-center py-4 bg-slate-50/80 rounded-xl border border-slate-200/60">
                            Tidak ada template kelengkapan yang terdaftar untuk jenis belanja ini saat alokasi dibuat.
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white p-8 rounded-2xl border border-slate-200/90 shadow-xs text-center space-y-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <p class="text-xs font-extrabold text-slate-800 text-sm">Belum ada Jenis Belanja yang dialokasikan pada kegiatan desa ini.</p>
                <p class="text-xs text-slate-500 max-w-md mx-auto font-medium">Pilih Jenis Belanja pada form di atas untuk memulai alokasi dan membuat snapshot checklist SPJ secara otomatis.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
