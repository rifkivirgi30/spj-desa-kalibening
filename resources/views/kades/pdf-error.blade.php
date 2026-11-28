@extends('layouts.app')

@section('title', 'PDF Gabungan tidak dapat dibuat')

@section('content')
<main class="mx-auto w-full max-w-3xl space-y-5">
    <header class="app-page-card rounded-3xl border bg-white p-5 sm:p-7">
        <a href="{{ route('kades.paket.show', $kegiatan) }}" class="app-back-link">&larr; Kembali ke paket tahap</a>
        <p class="mt-4 text-sm font-semibold text-slate-500">{{ $kegiatan->nama_kegiatan }}</p>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-900">PDF Gabungan tidak dapat dibuat</h1>
    </header>

    <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-950" role="alert">
        <p class="font-semibold">{{ $message }}</p>
        @if($statusCode === 413)
            <p class="mt-2 text-sm">Batas PDF Gabungan adalah 50 MB dan 200 halaman.</p>
        @endif
        <p class="mt-2 text-sm">Berkas SPJ asli tetap tersimpan dan dapat dibuka satu per satu dari halaman paket tahap.</p>
    </section>

    <div class="flex flex-wrap gap-3">
        <a href="{{ route('kades.paket.show', $kegiatan) }}" class="rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white">Kembali ke paket tahap</a>
        <button type="button" onclick="window.history.back()" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Kembali</button>
    </div>
</main>
@endsection
