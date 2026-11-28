@extends('layouts.app')

@section('title', 'Verifikasi dan Persetujuan SPJ Kegiatan')

@section('content')
<main class="mx-auto w-full max-w-6xl space-y-5">
    <header class="app-page-card relative overflow-hidden rounded-3xl border bg-gradient-to-br from-white via-white to-sky-50/70 p-5 sm:p-7">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-slate-900 via-sky-800 to-sky-500"></div>
        <a href="{{ route('kades.paket.index') }}" class="app-back-link">&larr; Daftar paket SPJ</a>
        <p class="mt-3 text-sm text-slate-500">{{ $kegiatan->bidang->nama_bidang }} · {{ $kegiatan->tahun }}</p>
        <h1 class="mt-1 text-2xl font-extrabold">{{ $kegiatan->nama_kegiatan }}</h1>
        <p class="mt-1 text-sm text-slate-600">Tahap yang ditampilkan telah lolos validasi Sekdes. Kepala Desa melakukan verifikasi akhir dan memberi keputusan untuk setiap tahap.</p>
        @if($tahapanSiap->isNotEmpty())
            <div class="mt-4 flex flex-wrap gap-2">
                <a target="_blank" href="{{ route('kades.paket.pdf.view', $kegiatan) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold">Lihat PDF Keseluruhan</a>
                <a href="{{ route('kades.paket.pdf.download', $kegiatan) }}" class="rounded-lg bg-emerald-800 px-3 py-2 text-sm font-semibold text-white">Download PDF Keseluruhan</a>
            </div>
            <p class="mt-2 text-xs text-slate-500">PDF Gabungan dibatasi maksimal 50 MB dan 200 halaman.</p>
        @endif
    </header>

    <section class="app-page-card space-y-4 rounded-3xl border bg-white p-5 sm:p-6">
        <h2 class="border-b border-slate-100 pb-4 text-lg font-extrabold">Rincian Informasi Kegiatan</h2>
        <dl class="grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bidang</dt><dd class="mt-1 font-bold">{{ $kegiatan->bidang->nama_bidang }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tahun Anggaran</dt><dd class="mt-1 font-bold">{{ $kegiatan->tahun }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pagu Anggaran</dt><dd class="mt-1 font-bold">Rp {{ number_format($kegiatan->pagu_anggaran, 0, ',', '.') }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Realisasi Disetujui Kades</dt><dd class="mt-1 font-bold">Rp {{ number_format($kegiatan->anggaran_realisasi ?? 0, 0, ',', '.') }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Mulai</dt><dd class="mt-1 font-bold">{{ $kegiatan->tanggal_mulai?->format('d/m/Y') ?? '—' }}</dd></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Selesai</dt><dd class="mt-1 font-bold">{{ $kegiatan->tanggal_selesai?->format('d/m/Y') ?? '—' }}</dd></div>
        </dl>
        @if($kegiatan->deskripsi)
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Deskripsi Kegiatan</h3>
                <p class="mt-1 whitespace-pre-line text-sm">{{ $kegiatan->deskripsi }}</p>
            </div>
        @endif
    </section>
    @forelse($tahapanSiap as $tahap)
        @php
            $approved = $tahap->status_persetujuan_kades === 'disetujui';
            $returned = $tahap->status_persetujuan_kades === 'perlu_perbaikan';
            $approvalLabel = match ($tahap->status_persetujuan_kades) {
                'disetujui' => 'Disetujui Kades',
                'perlu_perbaikan' => 'Perlu Perbaikan Kades',
                default => 'Menunggu Verifikasi Kades',
            };
        @endphp
        <section class="app-page-card space-y-4 rounded-3xl border bg-white p-4 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 rounded-2xl border border-slate-100 bg-gradient-to-r from-slate-50 to-white p-4 sm:p-5">
                <div>
                    <h2 class="text-xl font-bold">Tahap {{ $tahap->nomor_tahapan }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $tahap->tanggal?->format('d/m/Y') }} · Progres fisik {{ $tahap->progres_fisik === null ? 'belum diisi' : $tahap->progres_fisik.'%' }}</p>
                </div>
                <span class="rounded-full px-3 py-1.5 text-xs font-bold {{ $approved ? 'bg-emerald-100 text-emerald-800' : ($returned ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">{{ $approvalLabel }}</span>
            </div>

            @if($tahap->catatan_kades)
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-900">
                    <p class="font-bold">Catatan Kades</p>
                    <p class="mt-1 whitespace-pre-line">{{ $tahap->catatan_kades }}</p>
                </div>
            @endif

            <div>
                <h3 class="font-semibold">Dokumen Umum SPJ</h3>
                <div class="mt-2 space-y-2">
                    @foreach($tahap->spjDocuments()->filter(fn ($document) => $document instanceof \App\Models\DokumenUmum && $document->status_validasi === 'lolos_verifikasi') as $dokumen)
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-slate-50 p-3">
                            <div>
                                <p class="break-all text-sm font-medium">{{ $dokumen instanceof \App\Models\DokumenUmum ? 'Dokumen Umum' : 'PDF '.$dokumen->jenisBelanja?->nama_jenis_belanja }} — {{ $dokumen->nama_file }}</p>
                                @if($dokumen->diverifikasi_pada)<p class="mt-1 text-xs text-slate-500">Lolos validasi Sekdes pada {{ $dokumen->diverifikasi_pada->format('d/m/Y H:i') }}</p>@endif
                            </div>
                            <span class="flex gap-3 text-sm">
                                <a class="text-blue-700 hover:underline" target="_blank" href="{{ route('tahapan-spj.pdf.view', [$kegiatan, $tahap, $dokumen]) }}">Lihat</a>
                                <a class="text-emerald-700 hover:underline" href="{{ route('tahapan-spj.pdf.download', [$kegiatan, $tahap, $dokumen]) }}">Download</a>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="font-semibold text-slate-900">SPJ dan Nominal Jenis Belanja</h3>
                    <span class="text-xs font-semibold text-emerald-800">{{ $approved ? 'Realisasi tahap disetujui' : 'Nominal yang ditinjau' }}</span>
                </div>
                @if($tahap->jenisBelanjas->isNotEmpty())
                    <div class="mt-3 space-y-2">
                        @foreach($tahap->jenisBelanjas as $alokasi)
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-emerald-100 bg-white p-3 text-sm">
                                <span class="min-w-0 flex-1">{{ $alokasi->jenisBelanja->kode }} — {{ $alokasi->jenisBelanja->nama_jenis_belanja }}</span>
                                <strong class="whitespace-nowrap">Rp {{ number_format($alokasi->nominal_realisasi, 0, ',', '.') }}</strong>
                                @if($alokasi->nama_file)
                                    <div class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3">
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">PDF SPJ Jenis Belanja</p>
                                                <p class="mt-1 break-all text-sm font-medium text-slate-800">{{ $alokasi->nama_file }}</p>
                                                @if($alokasi->diverifikasi_pada)<p class="mt-1 text-xs text-slate-500">Lolos validasi Sekdes pada {{ $alokasi->diverifikasi_pada->format('d/m/Y H:i') }}</p>@endif
                                            </div>
                                            <div class="flex flex-wrap gap-2">
                                                <a class="inline-flex items-center justify-center rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-50" target="_blank" href="{{ route('tahapan-spj.realisasi.pdf.view', [$kegiatan, $tahap, $alokasi]) }}">Lihat PDF</a>
                                                <a class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-white px-3 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-50" href="{{ route('tahapan-spj.realisasi.pdf.download', [$kegiatan, $tahap, $alokasi]) }}">Download</a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-3 border-t border-emerald-200 pt-3 font-extrabold text-emerald-950">
                        <span>Total Nominal Tahap {{ $tahap->nomor_tahapan }}</span>
                        <span class="whitespace-nowrap">Rp {{ number_format($tahap->jenisBelanjas->sum('nominal_realisasi'), 0, ',', '.') }}</span>
                    </div>
                @else
                    <p class="mt-2 text-sm text-slate-600">Tidak ada nominal jenis belanja pada tahap ini.</p>
                @endif
            </div>

            @if($tahap->foto->isNotEmpty())
                <div>
                    <h3 class="font-semibold">Foto Dokumentasi Tahap {{ $tahap->nomor_tahapan }}</h3>
                    <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($tahap->foto as $foto)
                            <a href="{{ route('tahapan-spj.photo.view', [$kegiatan, $tahap, $foto]) }}" target="_blank" class="overflow-hidden rounded-xl border border-slate-200">
                                <img src="{{ route('tahapan-spj.photo.view', [$kegiatan, $tahap, $foto]) }}" alt="Foto dokumentasi tahap {{ $tahap->nomor_tahapan }}" class="h-48 w-full bg-slate-100 object-cover">
                                <span class="block truncate px-3 py-2 text-xs text-slate-600">{{ $foto->nama_file }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!$approved && !$returned)
                <div class="grid items-start gap-3 border-t border-slate-100 pt-5 lg:grid-cols-2">
                    <form method="POST" action="{{ route('kades.paket.decide', [$kegiatan, $tahap]) }}" onsubmit="return confirm('Verifikasi dan setujui paket SPJ Tahap {{ $tahap->nomor_tahapan }}?')">
                        @csrf
                        <input type="hidden" name="keputusan" value="disetujui">
                        <button class="min-h-11 w-full rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">Verifikasi dan Setujui Tahap {{ $tahap->nomor_tahapan }}</button>
                    </form>
                    <details class="group rounded-lg" @if($errors->has('catatan')) open @endif>
                        <summary class="flex min-h-11 cursor-pointer list-none items-center justify-center rounded-lg border border-rose-300 bg-white px-4 py-2.5 text-center text-sm font-bold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 [&::-webkit-details-marker]:hidden">
                            Verifikasi dan Kembalikan Tahap {{ $tahap->nomor_tahapan }} untuk Perbaikan
                        </summary>
                        <form method="POST" action="{{ route('kades.paket.decide', [$kegiatan, $tahap]) }}" class="mt-3 space-y-3 rounded-xl border border-rose-200 bg-rose-50/50 p-4 sm:p-5">
                            @csrf
                            <input type="hidden" name="keputusan" value="perlu_perbaikan">
                            <label class="block text-sm font-bold text-slate-800">Catatan perbaikan <span class="font-normal text-rose-700">(wajib)</span>
                                <textarea name="catatan" rows="3" required maxlength="5000" class="mt-2 min-h-24 w-full resize-y rounded-lg border-slate-300 bg-white px-3 py-2.5 text-sm leading-relaxed" placeholder="Jelaskan bagian yang perlu diperbaiki"></textarea>
                            </label>
                            <button class="min-h-11 w-full rounded-lg bg-rose-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-rose-800 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">Kirim Catatan dan Kembalikan</button>
                        </form>
                    </details>
                </div>
            @elseif($approved)
                <div class="space-y-3 rounded-lg bg-emerald-50 p-3">
                    <p class="text-sm font-semibold text-emerald-900">Tahap ini sudah disetujui Kades. Jika persetujuan perlu dibatalkan, tahap akan kembali menunggu keputusan Kades.</p>
                    <form method="POST" action="{{ route('kades.paket.decide', [$kegiatan, $tahap]) }}" onsubmit="return confirm('Batalkan persetujuan Kades untuk Tahap {{ $tahap->nomor_tahapan }}? Tahap akan kembali menunggu persetujuan.')">
                        @csrf
                        <input type="hidden" name="keputusan" value="batalkan_persetujuan">
                        <button class="rounded-lg border border-amber-300 bg-white px-4 py-2 text-sm font-bold text-amber-800">Batalkan Persetujuan</button>
                    </form>
                </div>
            @else
                <p class="rounded-lg bg-rose-50 p-3 text-sm text-rose-900">Tahap ini sudah dikembalikan kepada Perangkat Desa. Keputusan berikutnya tersedia setelah berkas diperbaiki dan lolos validasi ulang Sekdes.</p>
            @endif
        </section>
    @empty
        <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">Belum ada tahap dengan dokumen SPJ yang lolos validasi Sekdes.</div>
    @endforelse
</main>
@endsection
