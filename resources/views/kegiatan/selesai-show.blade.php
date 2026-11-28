@extends('layouts.app')

@section('title', 'Arsip - '.$kegiatan->nama_kegiatan)

@section('content')
<main class="mx-auto w-full max-w-7xl space-y-5">
    <header class="app-page-card relative flex flex-wrap items-start justify-between gap-4 overflow-hidden rounded-3xl border bg-gradient-to-br from-white via-white to-slate-50 p-5 sm:p-7">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-slate-700 via-slate-500 to-slate-300"></div>
        <div>
            <a href="{{ route('kegiatan.arsip.index') }}" class="app-back-link">&larr; Daftar Arsip</a>
            <p class="mt-3 text-sm text-slate-500">{{ $kegiatan->tahun }} · {{ $kegiatan->bidang->nama_bidang }}</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $kegiatan->nama_kegiatan }}</h1>
            <p class="mt-1 text-sm text-emerald-800">Kegiatan ini telah diverifikasi dan disetujui. Halaman ini hanya untuk melihat dan mengunduh berkas.</p>
        </div>
        @if(auth()->user()->hasRole('perangkat_desa'))
            <form method="POST" action="{{ route('kegiatan.arsip.reopen', $kegiatan) }}" onsubmit="return confirm('Buka kembali kegiatan ini? Kegiatan akan masuk ke daftar kerja, tetapi berkas dan persetujuan yang ada tetap tersimpan.')">
                @csrf
                <button class="rounded-lg border border-amber-300 px-4 py-2 text-sm font-semibold text-amber-800">Buka Kembali ke Daftar Kerja</button>
            </form>
        @endif
    </header>

    <section class="app-page-card space-y-4 rounded-3xl border bg-white p-5 sm:p-6">
        <h2 class="border-b border-slate-100 pb-3 text-lg font-extrabold">Rincian Informasi Kegiatan</h2>
        <dl class="grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bidang</dt><dd class="mt-1 font-bold">{{ $kegiatan->bidang->nama_bidang }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tahun Anggaran</dt><dd class="mt-1 font-bold">{{ $kegiatan->tahun }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pagu Anggaran</dt><dd class="mt-1 font-bold">Rp {{ number_format($kegiatan->pagu_anggaran, 0, ',', '.') }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Realisasi Disetujui Kades</dt><dd class="mt-1 font-bold">Rp {{ number_format($kegiatan->anggaran_realisasi ?? 0, 0, ',', '.') }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Mulai</dt><dd class="mt-1 font-bold">{{ $kegiatan->tanggal_mulai?->format('d/m/Y') ?? '—' }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Selesai</dt><dd class="mt-1 font-bold">{{ $kegiatan->tanggal_selesai?->format('d/m/Y') ?? '—' }}</dd></div>
        </dl>
        @if($kegiatan->deskripsi)<div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Deskripsi Kegiatan</h3><p class="mt-1 whitespace-pre-line text-sm">{{ $kegiatan->deskripsi }}</p></div>@endif
    </section>

    @foreach($kegiatan->tahapKegiatans as $tahap)
        <section class="app-page-card space-y-4 rounded-3xl border bg-white p-4 sm:p-6">
            <header class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div><h2 class="text-lg font-extrabold">Tahap {{ $tahap->nomor_tahapan }}</h2><p class="mt-1 text-sm text-slate-500">{{ $tahap->tanggal?->format('d/m/Y') ?? 'Tanggal belum diisi' }} · Progres fisik {{ $tahap->progres_fisik === null ? 'belum diisi' : $tahap->progres_fisik.'%' }}</p></div>
                <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-800">Disetujui Kades</span>
            </header>

            <div class="space-y-2">
                <h3 class="font-bold">Dokumen SPJ Tahap {{ $tahap->nomor_tahapan }}</h3>
                @foreach($tahap->spjDocuments()->filter(fn ($document) => $document->status_validasi === 'lolos_verifikasi')->sortBy(fn ($document) => $document instanceof \App\Models\DokumenUmum ? '0' : '1-'.($document->jenisBelanja?->kode ?? '')) as $dokumen)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <p class="break-all text-sm font-medium">{{ $dokumen instanceof \App\Models\DokumenUmum ? 'Dokumen Umum' : 'PDF '.$dokumen->jenisBelanja?->nama_jenis_belanja }} · {{ $dokumen->nama_file }}</p>
                        <div class="flex gap-3 text-sm"><a target="_blank" class="text-blue-700 hover:underline" href="{{ route('tahapan-spj.pdf.view', [$kegiatan, $tahap, $dokumen]) }}">Lihat</a><a class="text-emerald-700 hover:underline" href="{{ route('tahapan-spj.pdf.download', [$kegiatan, $tahap, $dokumen]) }}">Download</a></div>
                    </div>
                @endforeach
            </div>

            @if($tahap->foto->isNotEmpty())
                <div><h3 class="font-bold">Foto Dokumentasi Tahap {{ $tahap->nomor_tahapan }}</h3><div class="mt-2 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($tahap->foto as $foto)
                        <a href="{{ route('tahapan-spj.photo.view', [$kegiatan, $tahap, $foto]) }}" target="_blank" class="overflow-hidden rounded-xl border border-slate-200"><img src="{{ route('tahapan-spj.photo.view', [$kegiatan, $tahap, $foto]) }}" alt="Foto dokumentasi Tahap {{ $tahap->nomor_tahapan }}" class="h-48 w-full bg-slate-100 object-contain"><span class="block truncate px-3 py-2 text-xs text-slate-600">{{ $foto->nama_file }}</span></a>
                    @endforeach
                </div></div>
            @endif
        </section>
    @endforeach
</main>
@endsection
