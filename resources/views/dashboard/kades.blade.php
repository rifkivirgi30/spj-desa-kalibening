@extends('layouts.app')
@section('title', 'Dashboard Kades')
@section('content')
<div class="space-y-6">
    <header class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Kepala Desa</p>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Dashboard Tinjauan SPJ</h1>
        <p class="mt-1 text-sm text-slate-600">Tinjau paket tahap yang seluruh PDF-nya telah lolos validasi Sekdes, lalu lakukan verifikasi dan berikan keputusan.</p>
    </header>

    <section class="grid gap-4 sm:grid-cols-3">
        <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Tahap Siap Ditinjau</p><p class="mt-2 text-3xl font-extrabold text-emerald-950">{{ $readyStages }}</p></article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wider text-slate-500">Kegiatan dengan Paket Siap</p><p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $readyActivities }}</p></article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wider text-slate-500">Foto Dokumentasi Tersedia</p><p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $photoCount }}</p></article>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex sm:items-center sm:justify-between">
        <div><h2 class="text-lg font-bold text-slate-900">Paket SPJ Siap Diverifikasi</h2><p class="mt-1 text-sm text-slate-600">Halaman ini menampilkan tahap yang seluruh PDF-nya lolos validasi Sekdes dan siap diputuskan Kepala Desa.</p></div>
        <a href="{{ route('kades.paket.index') }}" class="mt-4 inline-flex rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900 sm:mt-0">Lihat Paket SPJ</a>
    </section>
</div>
@endsection
