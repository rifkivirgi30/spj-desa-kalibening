@extends('layouts.app')

@section('title', 'Arsip')

@section('content')
<main class="mx-auto w-full max-w-7xl space-y-6">
    <header class="relative flex flex-wrap items-center justify-between gap-4 overflow-hidden rounded-3xl border border-emerald-900/10 bg-gradient-to-br from-[#103d28] via-[#14532D] to-[#1c7040] p-5 text-white shadow-lg shadow-emerald-950/10 sm:p-7">
        <div class="absolute -right-10 -top-14 h-44 w-44 rounded-full border-[24px] border-white/5"></div>
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[.16em] text-emerald-200">Penyimpanan Kegiatan</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Arsip</h1>
            <p class="mt-1 max-w-2xl text-sm text-emerald-50/85">Kegiatan yang sudah dipindahkan dari daftar kerja. Data serta berkas tetap dapat dilihat dan diunduh.</p>
        </div>
    </header>

    <section class="app-page-card rounded-3xl border bg-white p-4 sm:p-5">
        <form method="GET" action="{{ route('kegiatan.arsip.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2">
                <label for="search" class="mb-1 block text-xs font-semibold text-slate-700">Cari kegiatan</label>
                <input id="search" name="search" value="{{ request('search') }}" placeholder="Nama kegiatan atau bidang" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label for="bidang_id" class="mb-1 block text-xs font-semibold text-slate-700">Bidang</label>
                <select id="bidang_id" name="bidang_id" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">Semua bidang</option>
                    @foreach($bidangs as $bidang)<option value="{{ $bidang->id }}" @selected(request('bidang_id') == $bidang->id)>{{ $bidang->nama_bidang }}</option>@endforeach
                </select>
            </div>
            <div>
                <label for="tahun" class="mb-1 block text-xs font-semibold text-slate-700">Tahun</label>
                <select id="tahun" name="tahun" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">Semua tahun</option>
                    @foreach($availableYears as $year)<option value="{{ $year }}" @selected(request('tahun') == $year)>{{ $year }}</option>@endforeach
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-2 lg:col-span-4">
                <button class="min-h-11 flex-1 rounded-lg bg-emerald-800 px-4 py-2 text-sm font-semibold text-white sm:flex-none">Terapkan Filter</button>
                <a href="{{ route('kegiatan.arsip.index') }}" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 sm:flex-none">Reset</a>
            </div>
        </form>
    </section>

    <section class="app-page-card overflow-hidden rounded-3xl border bg-white">
        <div class="border-b border-slate-100 p-4 text-sm text-slate-600">Menampilkan {{ $kegiatans->firstItem() ?? 0 }}–{{ $kegiatans->lastItem() ?? 0 }} dari {{ $kegiatans->total() }} kegiatan selesai.</div>
        <div class="space-y-3 p-3 md:hidden">
            @forelse($kegiatans as $kegiatan)
                <article class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-4">
                    <div class="min-w-0"><h2 class="break-words font-bold text-slate-900">{{ $kegiatan->nama_kegiatan }}</h2><p class="mt-1 text-xs text-slate-500">{{ $kegiatan->bidang->nama_bidang }} · {{ $kegiatan->tahun }}</p><p class="mt-2 text-sm text-slate-600">Realisasi disetujui Kades <strong class="ml-1 text-slate-900">Rp {{ number_format($kegiatan->realisasi_disetujui, 0, ',', '.') }}</strong></p></div>
                    <a href="{{ route('kegiatan.arsip.show', $kegiatan) }}" class="shrink-0 rounded-lg bg-[#1E3A5F] px-3 py-2 text-sm font-bold text-white">Detail</a>
                </article>
            @empty
                <p class="rounded-xl bg-slate-50 p-4 text-center text-sm text-slate-500">Belum ada kegiatan dalam arsip.</p>
            @endforelse
        </div>
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-600"><tr><th class="p-4">Nama Kegiatan</th><th class="p-4">Bidang</th><th class="p-4 text-center">Tahun</th><th class="p-4">Realisasi Disetujui Kades</th><th class="p-4 text-center">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kegiatans as $kegiatan)
                        <tr class="hover:bg-slate-50">
                            <td class="max-w-sm p-4 font-semibold text-slate-900">{{ $kegiatan->nama_kegiatan }}</td>
                            <td class="p-4">{{ $kegiatan->bidang->nama_bidang }}</td>
                            <td class="p-4 text-center">{{ $kegiatan->tahun }}</td>
                            <td class="whitespace-nowrap p-4 font-semibold">Rp {{ number_format($kegiatan->realisasi_disetujui, 0, ',', '.') }}</td>
                            <td class="p-4 text-center"><a href="{{ route('kegiatan.arsip.show', $kegiatan) }}" class="rounded-lg bg-[#1E3A5F] px-3 py-2 text-xs font-bold text-white">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-12 text-center"><p class="font-bold text-slate-800">Belum ada kegiatan dalam arsip.</p><p class="mt-1 text-sm text-slate-500">Kegiatan akan muncul di sini setelah seluruh tahap disetujui Kades dan Perangkat Desa memindahkannya ke arsip.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kegiatans->hasPages())<div class="border-t border-slate-100 p-4">{{ $kegiatans->links() }}</div>@endif
    </section>
</main>
@endsection
