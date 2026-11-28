@extends('layouts.app')
@section('title', 'Dashboard Sekdes')
@section('content')
<div class="space-y-6">
    <header class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Sekretaris Desa</p>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Dashboard Validasi SPJ</h1>
        <p class="mt-1 text-sm text-slate-600">Pantau PDF SPJ yang perlu divalidasi. Hasil validasi dan catatan perbaikan dicatat pada halaman validasi.</p>
    </header>

    <section class="grid gap-4 sm:grid-cols-3">
        <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wider text-amber-800">Menunggu Validasi</p><p class="mt-2 text-3xl font-extrabold text-amber-950">{{ $pendingCount }}</p></article>
        <article class="rounded-2xl border border-rose-200 bg-rose-50 p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wider text-rose-800">Perlu Perbaikan</p><p class="mt-2 text-3xl font-extrabold text-rose-950">{{ $revisionCount }}</p></article>
        <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Lolos Validasi</p><p class="mt-2 text-3xl font-extrabold text-emerald-950">{{ $approvedCount }}</p></article>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex sm:items-center sm:justify-between">
        <div><h2 class="text-lg font-bold text-slate-900">Antrean Validasi</h2><p class="mt-1 text-sm text-slate-600">Validasi PDF dan nominal realisasi, lalu catat hasilnya. Catatan wajib diisi jika berkas perlu diperbaiki.</p></div>
        <a href="{{ route('sekdes.review.index') }}" class="mt-4 inline-flex rounded-lg bg-[#1E3A5F] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#162d4a] sm:mt-0">Buka Validasi SPJ</a>
    </section>
</div>
@endsection
