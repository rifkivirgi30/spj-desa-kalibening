@extends('layouts.app')
@section('title', 'Laporan Kegiatan')
@section('content')
@php
    $kegiatan = $report['kegiatan'];
@endphp
<div class="space-y-5">
    <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <header class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div><a href="{{ route('laporan.index') }}" class="app-back-link">&larr; Daftar laporan</a><p class="mt-3 text-sm text-slate-500">{{ $kegiatan->bidang->nama_bidang }} · {{ $kegiatan->tahun }}</p><h1 class="mt-1 text-2xl font-extrabold">{{ $kegiatan->nama_kegiatan }}</h1><p class="mt-1 text-sm text-slate-600">Laporan ringkasan kegiatan</p></div>
            <div class="flex flex-wrap gap-2"><a href="{{ route('laporan.kegiatan.pdf.view', ['kegiatan_id' => $kegiatan->id]) }}" target="_blank" rel="noopener" class="rounded-xl border border-emerald-800 px-4 py-2.5 text-sm font-bold text-emerald-900">Lihat Laporan</a><a href="{{ route('laporan.kegiatan.pdf', ['kegiatan_id' => $kegiatan->id]) }}" class="rounded-xl bg-[#14532D] px-4 py-2.5 text-sm font-bold text-white">Unduh PDF</a></div>
        </header>

        <div>
            <h2 class="text-base font-bold text-slate-900">Informasi Kegiatan</h2>
            <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-3"><dt class="text-slate-500">Periode Kegiatan</dt><dd class="mt-1 font-semibold">{{ $kegiatan->tanggal_mulai->format('d/m/Y') }} – {{ $kegiatan->tanggal_selesai->format('d/m/Y') }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-3"><dt class="text-slate-500">Deskripsi</dt><dd class="mt-1 whitespace-pre-line font-semibold">{{ $kegiatan->deskripsi ?: 'Tidak ada deskripsi.' }}</dd></div>
            </dl>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">Pagu Anggaran</p><p class="mt-1 font-bold">Rp {{ number_format($kegiatan->pagu_anggaran, 0, ',', '.') }}</p></article>
            <article class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">Realisasi Disetujui</p><p class="mt-1 font-bold">Rp {{ number_format($report['total_realization'], 0, ',', '.') }}</p></article>
            <article class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">Sisa Pagu</p><p class="mt-1 font-bold">Rp {{ number_format($report['remaining_budget'], 0, ',', '.') }}</p></article>
            <article class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">PDF · Foto</p><p class="mt-1 font-bold">{{ $report['document_count'] }} PDF · {{ $report['photo_count'] }} foto</p></article>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900">Status Verifikasi PDF SPJ</h2>
        <dl class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl bg-emerald-50 p-3.5"><dt class="text-sm text-emerald-800">Lolos validasi</dt><dd class="mt-1 text-2xl font-bold text-emerald-900">{{ $report['document_statuses']['lolos_verifikasi'] }} <span class="text-sm font-semibold">PDF</span></dd></div>
            <div class="rounded-xl bg-amber-50 p-3.5"><dt class="text-sm text-amber-800">Menunggu validasi</dt><dd class="mt-1 text-2xl font-bold text-amber-900">{{ $report['document_statuses']['menunggu_verifikasi'] }} <span class="text-sm font-semibold">PDF</span></dd></div>
            <div class="rounded-xl bg-rose-50 p-3.5"><dt class="text-sm text-rose-800">Perlu perbaikan</dt><dd class="mt-1 text-2xl font-bold text-rose-900">{{ $report['document_statuses']['perlu_perbaikan'] }} <span class="text-sm font-semibold">PDF</span></dd></div>
        </dl>
    </section>

    <section class="space-y-4">
        <header class="flex flex-wrap items-end justify-between gap-2">
            <div><h2 class="text-lg font-extrabold text-slate-900">Rincian per Tahap</h2><p class="mt-1 text-sm text-slate-500">Tanggal pelaksanaan, status persetujuan, realisasi, dan berkas setiap tahap.</p></div>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">{{ $report['stages']->count() }} tahap</span>
        </header>
        @forelse($report['stages'] as $item)
            @php
                $approvalBadgeClass = match($item['kades_approval_status']) {
                    'Disetujui Kades' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
                    'Perlu Perbaikan Kades' => 'border-rose-200 bg-rose-50 text-rose-800',
                    'Menunggu Foto Dokumentasi', 'Menunggu Verifikasi Kades' => 'border-amber-200 bg-amber-50 text-amber-800',
                    default => 'border-slate-200 bg-slate-100 text-slate-700',
                };
            @endphp
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 via-white to-white p-4 sm:p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-2">
                            <div class="flex flex-wrap items-center gap-2"><span class="rounded-lg bg-emerald-800 px-2.5 py-1 text-xs font-bold text-white">Tahap {{ $item['stage']->nomor_tahapan }}</span><span class="rounded-full border px-3 py-1 text-xs font-bold {{ $approvalBadgeClass }}">{{ $item['kades_approval_status'] }}</span></div>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-600"><span><span class="font-semibold text-slate-500">Tanggal:</span> {{ $item['stage']->tanggal->format('d/m/Y') }}</span><span><span class="font-semibold text-slate-500">Progres fisik:</span> {{ $item['stage']->progres_fisik === null ? 'Belum diisi' : $item['stage']->progres_fisik.'%' }}</span></div>
                        </div>
                        <div class="w-full rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 sm:w-auto sm:min-w-64 sm:text-right">
                            <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-800">Realisasi Disetujui</p>
                            <p class="mt-1 text-lg font-extrabold leading-tight text-emerald-950">Rp {{ number_format($item['realization'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-4 p-4 sm:p-5">
                    @if($item['stage']->catatan_kades)<div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-900"><strong class="block text-xs uppercase tracking-wide">Catatan Kades</strong><p class="mt-1">{{ $item['stage']->catatan_kades }}</p></div>@endif
                    @if(!$item['expense_documents_verified'] && $item['stage']->jenisBelanjas->isNotEmpty())<div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">Satu atau lebih PDF jenis belanja belum lolos validasi Sekdes. Nominal pada tahap ini belum dihitung sebagai realisasi.</div>@endif
                    @if($item['expense_documents_verified'] && $item['stage']->status_persetujuan_kades !== 'disetujui' && $item['stage']->jenisBelanjas->isNotEmpty())<div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">PDF jenis belanja sudah lolos validasi Sekdes, tetapi realisasi belum dihitung karena tahap belum disetujui Kades.</div>@endif

                    <section class="overflow-hidden rounded-xl border border-slate-200">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-4 py-3"><h3 class="text-sm font-bold text-slate-900">Realisasi Jenis Belanja</h3><span class="text-xs font-semibold text-slate-500">{{ $item['stage']->jenisBelanjas->count() }} jenis belanja</span></div>
                        <div class="divide-y divide-slate-100">
                            @forelse($item['stage']->jenisBelanjas as $allocation)
                                <div class="flex flex-col gap-1 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4"><div class="min-w-0"><p class="text-xs font-semibold text-slate-500">{{ $allocation->jenisBelanja->kode }}</p><p class="break-words text-sm font-medium text-slate-800">{{ $allocation->jenisBelanja->nama_jenis_belanja }}</p></div><p class="shrink-0 text-sm font-bold text-slate-900">Rp {{ number_format($allocation->nominal_realisasi, 0, ',', '.') }}</p></div>
                            @empty
                                <p class="px-4 py-4 text-sm text-slate-500">Belum ada nominal jenis belanja yang dicatat.</p>
                            @endforelse
                        </div>
                    </section>

                    <div class="grid gap-4 md:grid-cols-2">
                        <section class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                            <div class="flex items-center justify-between gap-2"><h3 class="text-sm font-bold text-slate-900">Status PDF SPJ</h3><span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">{{ $item['documents']->count() }} PDF</span></div>
                            <ul class="mt-3 space-y-2">
                                @forelse($item['documents'] as $document)
                                    @php
                                        $documentStatus = $document->status_validasi_label;
                                        $documentStatusClass = match($document->status_validasi) {
                                            'lolos_verifikasi' => 'bg-emerald-100 text-emerald-800',
                                            'perlu_perbaikan' => 'bg-rose-100 text-rose-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <li class="flex flex-col gap-2 rounded-lg border border-slate-200 bg-white p-3 sm:flex-row sm:items-center sm:justify-between"><span class="text-sm font-medium text-slate-700">{{ $document instanceof \App\Models\DokumenUmum ? 'Dokumen Umum' : 'PDF '.($document->jenisBelanja?->nama_jenis_belanja ?? 'Jenis Belanja') }}</span><span class="w-fit rounded-full px-2.5 py-1 text-xs font-bold capitalize {{ $documentStatusClass }}">{{ $documentStatus }}</span></li>
                                @empty
                                    <li class="rounded-lg border border-dashed border-slate-300 bg-white p-3 text-sm text-slate-500">Belum ada PDF SPJ.</li>
                                @endforelse
                            </ul>
                        </section>
                        <section class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                            <div class="flex items-center justify-between gap-2"><h3 class="text-sm font-bold text-slate-900">Dokumentasi Kegiatan</h3><span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">{{ $item['photo_count'] }} foto</span></div>
                            <p class="mt-3 rounded-lg border border-slate-200 bg-white p-3 text-sm text-slate-600">{{ $item['photo_count'] > 0 ? 'Foto dokumentasi tersimpan pada tahap ini.' : 'Belum ada foto dokumentasi pada tahap ini.' }}</p>
                        </section>
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-500">Belum ada tahap kegiatan.</p>
        @endforelse
    </section>
</div>
@endsection
