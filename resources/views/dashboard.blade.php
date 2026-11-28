@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="space-y-5 sm:space-y-7">
    <header class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-gradient-to-br from-[#103d28] via-[#14532D] to-[#1c7040] p-5 text-white shadow-lg shadow-emerald-950/10 sm:p-7">
        <div class="absolute -right-10 -top-16 h-56 w-56 rounded-full border-[28px] border-white/5"></div>
        <div class="absolute -bottom-24 right-28 h-48 w-48 rounded-full bg-emerald-300/10 blur-2xl"></div>
        <div class="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[.18em] text-emerald-200">Pemerintah Desa Kalibening</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Dashboard</h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-emerald-50/85">Ringkasan pengelolaan dokumen SPJ, kelengkapan kegiatan, dan penggunaan penyimpanan.</p>
            </div>
            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-emerald-50 backdrop-blur">
                <span class="h-2 w-2 rounded-full bg-emerald-300 shadow-[0_0_0_4px_rgba(110,231,183,.12)]"></span>
                {{ auth()->user()->hasRole('kepala_desa') ? 'Ringkasan Kepala Desa' : (auth()->user()->hasRole('sekretaris_desa') ? 'Ringkasan Sekretaris Desa' : 'Ringkasan Perangkat Desa') }}
            </div>
        </div>
    </header>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 2xl:grid-cols-4">
        <article class="app-stat-card rounded-2xl border bg-white p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3"><div><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Kegiatan</p><p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">{{ $totalKegiatan }}</p><p class="mt-1 text-xs text-slate-500">Kegiatan aktif dan diarsipkan</p></div><span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-50 text-blue-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></span></div>
        </article>
        <article class="app-stat-card rounded-2xl border bg-white p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3"><div><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Kelengkapan SPJ</p><p class="mt-3 text-3xl font-extrabold tracking-tight text-emerald-800">{{ $globalProgressSpj }}%</p><p class="mt-1 text-xs text-slate-500">Berdasarkan paket tahap yang disetujui Kades</p></div><span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/></svg></span></div>
        </article>
        <article class="app-stat-card rounded-2xl border bg-white p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Dokumen PDF</p><p class="mt-3 break-words text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">{{ $storage['pdf_count'] }} file</p><p class="mt-1 text-xs text-slate-500">{{ number_format($storage['pdf_bytes'] / 1048576, 2, ',', '.') }} MB tersimpan</p></div><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zM14 3v5h5M8 13h8M8 17h6"/></svg></span></div>
        </article>
        <article class="app-stat-card rounded-2xl border bg-white p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Foto Dokumentasi</p><p class="mt-3 break-words text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">{{ $storage['photo_count'] }} foto</p><p class="mt-1 text-xs text-slate-500">{{ number_format($storage['photo_bytes'] / 1048576, 2, ',', '.') }} MB tersimpan</p></div><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-50 text-violet-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a2 2 0 012-2h12a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm0 11l5-5 4 4 3-3 4 4M9 8h.01"/></svg></span></div>
        </article>
    </section>

    <section class="grid gap-4 lg:grid-cols-2">
        <article class="relative overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-wide text-emerald-800">Total Realisasi Disetujui Kades</p><p class="mt-3 break-words text-2xl font-extrabold tracking-tight text-emerald-950 sm:text-3xl">Rp {{ number_format($totalAnggaranRealisasi, 0, ',', '.') }}</p><p class="mt-2 text-xs leading-relaxed text-emerald-800">Akumulasi nominal tahap yang PDF jenis belanjanya lolos validasi Sekdes dan telah disetujui Kades.</p></div><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white text-emerald-800 shadow-sm ring-1 ring-emerald-100"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-2.2 0-4 1.1-4 2.5S9.8 13 12 13s4 1.1 4 2.5S14.2 18 12 18m0-10V6m0 2v10m0 0v2m8-8a8 8 0 11-16 0 8 8 0 0116 0z"/></svg></span></div>
        </article>
        <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#123f29] to-[#166534] p-5 text-white shadow-lg shadow-emerald-950/10 sm:p-6">
            <div class="absolute -right-5 -top-10 h-36 w-36 rounded-full border-[20px] border-white/5"></div>
            <div class="relative flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-wide text-emerald-100">Total Penyimpanan Berkas</p><p class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ number_format($storage['total_bytes'] / 1048576, 2, ',', '.') }} <span class="text-lg font-bold text-emerald-100">MB</span></p><p class="mt-2 text-xs text-emerald-100">Ukuran gabungan seluruh PDF dan foto, termasuk arsip.</p></div><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-emerald-100 ring-1 ring-white/15"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M6 7V5a1 1 0 011-1h10a1 1 0 011 1v2m-13 0l1 13h12l1-13M10 11v5m4-5v5"/></svg></span></div>
        </article>
    </section>

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <div><p class="text-[11px] font-bold uppercase tracking-[.14em] text-emerald-700">Pemantauan</p><h2 class="mt-1 text-lg font-extrabold text-slate-900">Monitoring SPJ Kegiatan</h2></div>
            <p class="max-w-xl text-xs leading-relaxed text-slate-500">Progres bertambah setelah seluruh PDF tahap lolos validasi Sekdes dan paket disetujui Kades. Tahap Pembangunan juga harus memiliki foto.</p>
        </div>
        <div class="space-y-3 p-3 md:hidden">
            @forelse($kegiatans as $kegiatan)
                <article class="rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-slate-50/70 p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3"><div class="min-w-0"><h3 class="break-words font-bold leading-snug text-slate-900">{{ $kegiatan->nama_kegiatan }}</h3><p class="mt-1 text-xs text-slate-500">{{ $kegiatan->bidang->nama_bidang }} &middot; {{ $kegiatan->tahun }}</p></div><span class="shrink-0 rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-extrabold text-emerald-800">{{ $kegiatan->progress_spj }}%</span></div>
                    <div class="mt-3"><span class="inline-flex max-w-full items-center rounded-full px-2.5 py-1 text-xs font-bold leading-snug ring-1 ring-inset {{ $kegiatan->status_spj_class }}">{{ $kegiatan->status_spj }}</span></div>
                    <p class="mt-3 text-sm text-slate-600">Realisasi disetujui Kades <strong class="ml-1 text-slate-900">Rp {{ number_format($kegiatan->realisasi_disetujui, 0, ',', '.') }}</strong></p>
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-200"><div class="h-full rounded-full bg-gradient-to-r from-emerald-700 to-emerald-400" style="width: {{ $kegiatan->progress_spj }}%"></div></div>
                    <a href="{{ auth()->user()->hasRole('kepala_desa') ? route('kades.paket.show', $kegiatan) : route('tahapan-spj.show', $kegiatan) }}" class="mt-4 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#173e2a] px-4 py-2 text-sm font-bold text-white transition hover:bg-emerald-800">Detail Kegiatan <span aria-hidden="true">&rarr;</span></a>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center"><p class="font-bold text-slate-800">Belum ada data kegiatan</p><p class="mt-1 text-sm text-slate-500">Ringkasan kegiatan akan muncul di sini.</p></div>
            @endforelse
        </div>
        <div class="hidden overflow-x-auto md:block"><table class="w-full min-w-[1020px] text-left text-sm"><thead class="bg-slate-50/80 text-[11px] font-extrabold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Kegiatan</th><th class="px-5 py-4">Bidang</th><th class="px-5 py-4 text-center">Tahun</th><th class="px-5 py-4">Progress SPJ</th><th class="px-5 py-4">Realisasi Disetujui Kades</th><th class="px-5 py-4">Status Kegiatan</th><th class="px-5 py-4 text-center">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($kegiatans as $kegiatan)<tr class="transition hover:bg-emerald-50/30"><td class="px-5 py-4 font-bold text-slate-900">{{ $kegiatan->nama_kegiatan }}</td><td class="px-5 py-4 text-slate-600">{{ $kegiatan->bidang->nama_bidang }}</td><td class="px-5 py-4 text-center text-slate-600">{{ $kegiatan->tahun }}</td><td class="px-5 py-4"><div class="flex items-center gap-3"><div class="h-2 w-36 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-gradient-to-r from-emerald-700 to-emerald-400" style="width: {{ $kegiatan->progress_spj }}%"></div></div><span class="text-xs font-extrabold text-emerald-800">{{ $kegiatan->progress_spj }}%</span></div></td><td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">Rp {{ number_format($kegiatan->realisasi_disetujui, 0, ',', '.') }}</td><td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold ring-1 ring-inset {{ $kegiatan->status_spj_class }}">{{ $kegiatan->status_spj }}</span></td><td class="px-5 py-4 text-center"><a href="{{ auth()->user()->hasRole('kepala_desa') ? route('kades.paket.show', $kegiatan) : route('tahapan-spj.show', $kegiatan) }}" class="inline-flex rounded-lg bg-[#173e2a] px-3.5 py-2 text-xs font-bold text-white transition hover:bg-emerald-800">Detail</a></td></tr>@empty<tr><td colspan="7" class="p-12 text-center text-slate-500">Belum ada data kegiatan.</td></tr>@endforelse</tbody></table></div>
    </section>
</div>
@endsection
