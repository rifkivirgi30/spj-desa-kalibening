@extends('layouts.app')
@section('title', $report['type'] === 'bulanan' ? 'Laporan Bulanan' : 'Laporan Tahunan')
@section('content')
<div class="space-y-5">
    @php
        $downloadRoute = $report['type'] === 'bulanan' ? 'laporan.bulanan.pdf' : 'laporan.tahunan.pdf';
        $viewRoute = $report['type'] === 'bulanan' ? 'laporan.bulanan.pdf.view' : 'laporan.tahunan.pdf.view';
        $reportParameters = $report['type'] === 'bulanan'
            ? ['bulan' => $report['start']->month, 'tahun' => $report['start']->year]
            : ['tahun' => $report['start']->year];
    @endphp

    <header class="flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div>
            <a href="{{ route('laporan.index') }}" class="app-back-link">&larr; Daftar laporan</a>
            <h1 class="mt-3 text-2xl font-extrabold text-slate-900">Laporan {{ ucfirst($report['type']) }} · {{ $report['period_label'] }}</h1>
            <p class="mt-1 text-sm text-slate-600">Realisasi menghitung nominal dari PDF jenis belanja yang lolos validasi Sekdes dan tahap yang disetujui Kades. Periode ditentukan dari tanggal tahap, sedangkan kegiatan selesai dihitung dari tanggal selesai kegiatan.</p>
        </div>
        <div class="flex flex-wrap gap-2"><a href="{{ route($viewRoute, $reportParameters) }}" target="_blank" rel="noopener" class="rounded-xl border border-emerald-800 px-4 py-2.5 text-sm font-bold text-emerald-900">Lihat Laporan</a><a href="{{ route($downloadRoute, $reportParameters) }}" class="rounded-xl bg-[#14532D] px-4 py-2.5 text-sm font-bold text-white">Unduh PDF</a></div>
    </header>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">Kegiatan Selesai</p><p class="mt-1 text-xl font-extrabold">{{ $report['completed_activities']->count() }}</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">Kegiatan dengan Realisasi</p><p class="mt-1 text-xl font-extrabold">{{ $report['activities_with_realization'] }}</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">Total Realisasi Disetujui</p><p class="mt-1 text-lg font-extrabold">Rp {{ number_format($report['total_realization'], 0, ',', '.') }}</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">Berkas Tersimpan</p><p class="mt-1 font-extrabold">{{ $report['document_count'] }} PDF · {{ $report['photo_count'] }} foto</p></article>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900">Status Verifikasi PDF SPJ</h2>
        <dl class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl bg-emerald-50 p-3"><dt class="text-sm text-emerald-800">Lolos validasi</dt><dd class="text-xl font-bold text-emerald-900">{{ $report['document_statuses']['lolos_verifikasi'] }}</dd></div>
            <div class="rounded-xl bg-amber-50 p-3"><dt class="text-sm text-amber-800">Menunggu validasi</dt><dd class="text-xl font-bold text-amber-900">{{ $report['document_statuses']['menunggu_verifikasi'] }}</dd></div>
            <div class="rounded-xl bg-rose-50 p-3"><dt class="text-sm text-rose-800">Perlu perbaikan</dt><dd class="text-xl font-bold text-rose-900">{{ $report['document_statuses']['perlu_perbaikan'] }}</dd></div>
        </dl>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900">Kegiatan yang Selesai</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[620px] text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase text-slate-500"><tr><th class="py-3 pr-4">Nama Kegiatan</th><th class="py-3 pr-4">Bidang</th><th class="py-3 pr-4">Tahun</th><th class="py-3">Tanggal Selesai</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($report['completed_activities'] as $kegiatan)
                        <tr><td class="py-3 pr-4 font-semibold">{{ $kegiatan->nama_kegiatan }}</td><td class="py-3 pr-4">{{ $kegiatan->bidang->nama_bidang }}</td><td class="py-3 pr-4">{{ $kegiatan->tahun }}</td><td class="py-3">{{ $kegiatan->tanggal_selesai->format('d/m/Y') }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="py-5 text-center text-slate-500">Tidak ada kegiatan yang selesai pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <header class="flex flex-wrap items-end justify-between gap-2 border-b border-slate-100 pb-4">
            <div><h2 class="text-lg font-extrabold text-slate-900">Rincian Realisasi per Kegiatan dan Tahap</h2><p class="mt-1 text-sm text-slate-500">Nominal jenis belanja ditampilkan bersama kegiatan dan tahap asalnya.</p></div>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">{{ $report['stage_summaries']->count() }} tahap</span>
        </header>
        @forelse($report['stage_summaries'] as $item)
            <article class="overflow-hidden rounded-xl border border-slate-200">
                <div class="flex flex-col gap-3 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0"><p class="text-xs font-bold uppercase tracking-wide text-emerald-800">{{ $item['kegiatan']->bidang->nama_bidang }} · {{ $item['kegiatan']->tahun }}</p><h3 class="mt-1 break-words font-bold text-slate-900">{{ $item['kegiatan']->nama_kegiatan }}</h3><p class="mt-1 text-sm text-slate-600">Tahap {{ $item['stage']->nomor_tahapan }} <span class="mx-1 text-slate-300">·</span> {{ $item['stage']->tanggal->format('d/m/Y') }}</p></div>
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 sm:min-w-52 sm:text-right"><p class="text-[10px] font-bold uppercase tracking-wide text-emerald-800">Total Realisasi Tahap</p><p class="mt-1 font-extrabold text-emerald-950">Rp {{ number_format($item['total'], 0, ',', '.') }}</p></div>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($item['allocations'] as $allocation)
                        <div class="flex flex-col gap-1 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4"><div class="min-w-0"><p class="text-xs font-semibold text-slate-500">{{ $allocation->jenisBelanja?->kode }}</p><p class="break-words text-sm text-slate-800">{{ $allocation->jenisBelanja?->nama_jenis_belanja ?? 'Jenis belanja' }}</p></div><p class="shrink-0 text-sm font-semibold text-slate-900">Rp {{ number_format($allocation->nominal_realisasi, 0, ',', '.') }}</p></div>
                    @endforeach
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">Belum ada realisasi yang disetujui pada periode ini.</p>
        @endforelse
    </section>
</div>
@endsection
