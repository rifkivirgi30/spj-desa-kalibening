@extends('layouts.app')
@section('title', 'Verifikasi dan Persetujuan SPJ Kegiatan')
@section('content')
<main class="mx-auto w-full max-w-6xl space-y-5 sm:space-y-7">
    <header class="relative overflow-hidden rounded-3xl border border-slate-800 bg-gradient-to-br from-slate-900 via-[#17314c] to-[#1d496b] p-5 text-white shadow-lg shadow-slate-900/10 sm:p-7">
        <div class="absolute -right-10 -top-14 h-48 w-48 rounded-full border-[26px] border-white/5"></div>
        <div class="relative"><p class="text-[11px] font-bold uppercase tracking-[.16em] text-sky-200">Ruang Kerja Kepala Desa</p><h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Verifikasi dan Persetujuan SPJ Kegiatan</h1><p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-200">Tinjau paket tahap yang telah lolos validasi Sekdes, kemudian setujui atau kembalikan dengan catatan.</p></div>
    </header>

    <section class="space-y-3">
        @forelse($kegiatans as $kegiatan)
            <article class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md sm:p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-start gap-3.5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-800 ring-1 ring-sky-100"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/></svg></span>
                        <div class="min-w-0"><p class="text-xs font-bold text-sky-800">{{ $kegiatan->bidang->nama_bidang }} <span class="mx-1 text-slate-300">/</span> {{ $kegiatan->tahun }}</p><h2 class="mt-1 break-words text-base font-extrabold leading-snug text-slate-900 sm:text-lg">{{ $kegiatan->nama_kegiatan }}</h2><div class="mt-2 flex flex-wrap gap-2 text-xs font-semibold"><span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-800">{{ $kegiatan->pending_kades_count }} tahap menunggu keputusan</span>@if($kegiatan->approved_kades_count > 0)<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-800">{{ $kegiatan->approved_kades_count }} tahap disetujui</span>@endif</div></div>
                    </div>
                    <a href="{{ route('kades.paket.show', $kegiatan) }}" class="inline-flex min-h-11 w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-700 sm:w-auto">Tinjau Tahap <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm"><span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-800"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/></svg></span><p class="mt-3 font-bold text-slate-900">Belum ada paket tahap untuk diverifikasi</p><p class="mt-1 text-sm text-slate-500">Paket akan muncul setelah seluruh PDF SPJ lolos validasi Sekdes.</p></div>
        @endforelse
    </section>
</main>
@endsection
