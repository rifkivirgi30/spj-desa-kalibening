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

    @include('kegiatan.jenis_belanja._manage')
</div>
@endsection
