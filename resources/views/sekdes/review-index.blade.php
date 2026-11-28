@extends('layouts.app')
@section('title', 'Validasi SPJ')
@section('content')
<main class="mx-auto w-full max-w-6xl space-y-5 sm:space-y-7">
    <header class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-gradient-to-br from-[#103d28] to-[#1c7040] p-5 text-white shadow-lg shadow-emerald-950/10 sm:p-7">
        <div class="absolute -right-12 -top-14 h-44 w-44 rounded-full border-[24px] border-white/5"></div>
        <div class="relative"><p class="text-[11px] font-bold uppercase tracking-[.16em] text-emerald-200">Ruang Kerja Sekretaris Desa</p><h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Validasi Dokumen SPJ</h1><p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-50/85">Validasi PDF SPJ dan nominal realisasi. Tahap yang sudah lolos tetap terlihat sampai Kades memberi keputusan.</p></div>
    </header>
    <section class="space-y-3">
        @forelse($kegiatans as $kegiatan)
            <article class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md sm:p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-start gap-3.5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-800 ring-1 ring-amber-100"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zM14 3v5h5M8 13h8M8 17h5"/></svg></span>
                        <div class="min-w-0"><p class="text-xs font-bold text-emerald-800">{{ $kegiatan->bidang->nama_bidang }} <span class="mx-1 text-slate-300">/</span> {{ $kegiatan->tahun }}</p><h2 class="mt-1 break-words text-base font-extrabold leading-snug text-slate-900 sm:text-lg">{{ $kegiatan->nama_kegiatan }}</h2><p class="mt-1.5 text-sm text-slate-500">{{ $kegiatan->tahapKegiatans->count() }} tahap kegiatan</p></div>
                    </div>
                    <a href="{{ route('tahapan-spj.show', $kegiatan) }}" class="inline-flex min-h-11 w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-[#173e2a] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800 sm:w-auto">Buka Tahap <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm"><span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-800"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/></svg></span><p class="mt-3 font-bold text-slate-900">Tidak ada tahap untuk ditampilkan</p><p class="mt-1 text-sm text-slate-500">Semua tahap sudah diputuskan Kades atau belum memiliki PDF lengkap untuk diperiksa.</p></div>
        @endforelse
    </section>
</main>
@endsection
