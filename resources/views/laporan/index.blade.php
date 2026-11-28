@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="space-y-6">
    <header class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-gradient-to-br from-[#103d28] via-[#14532D] to-[#1c7040] p-5 text-white shadow-lg shadow-emerald-950/10 sm:p-7">
        <div class="absolute -right-9 -top-14 h-44 w-44 rounded-full border-[24px] border-white/5"></div>
        <div class="relative"><p class="text-[11px] font-bold uppercase tracking-[.16em] text-emerald-200">Rekapitulasi</p><h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Laporan SPJ Kegiatan</h1>
        <p class="mt-1 text-sm text-emerald-50/85">Pilih laporan per kegiatan, bulanan, atau tahunan. Laporan dapat dilihat dan diunduh sebagai PDF.</p></div>
    </header>

    <section class="grid gap-5 lg:grid-cols-3">
        <article class="app-page-card space-y-4 rounded-3xl border bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">
            <div class="flex items-start gap-3"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></span><div><h2 class="text-lg font-extrabold text-slate-900">Laporan per Kegiatan</h2><p class="mt-1 text-sm leading-relaxed text-slate-500">Realisasi setiap tahap, status PDF SPJ, dan jumlah foto.</p></div></div>
            <form action="{{ route('laporan.kegiatan') }}" method="GET" class="space-y-3">
                <label for="kegiatan-search" class="block text-sm font-semibold">Cari kegiatan</label>
                <div class="relative">
                    <input id="kegiatan-search" type="search" autocomplete="off" aria-autocomplete="list" aria-controls="kegiatan-search-results" aria-expanded="false" placeholder="Ketik nama kegiatan, bidang, atau bulan" class="w-full rounded-xl border-slate-300 text-sm">
                    <input id="kegiatan-id" type="hidden" name="kegiatan_id">
                    <div id="kegiatan-search-results" role="listbox" class="absolute z-20 mt-1 hidden max-h-64 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-lg"></div>
                </div>
                <p id="kegiatan-search-help" class="text-xs text-slate-500">Hasil tersaring otomatis saat Anda mengetik. Pilih kegiatan untuk membuka laporannya.</p>
                @error('kegiatan_id')<p class="text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                <button id="kegiatan-report-submit" disabled class="cursor-not-allowed rounded-xl bg-slate-300 px-4 py-2.5 text-sm font-bold text-white">Tampilkan</button>
            </form>
        </article>

        <article class="app-page-card space-y-4 rounded-3xl border bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">
            <div class="flex items-start gap-3"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M16 2v4M8 2v4M3 9h18"/></svg></span><div><h2 class="text-lg font-extrabold text-slate-900">Laporan Bulanan</h2><p class="mt-1 text-sm leading-relaxed text-slate-500">Kegiatan yang selesai dan realisasi tahap pada bulan pilihan.</p></div></div>
            <form action="{{ route('laporan.bulanan') }}" method="GET" class="space-y-3">
                <label for="bulan" class="block text-sm font-semibold">Bulan</label>
                <select id="bulan" name="bulan" required class="w-full rounded-xl border-slate-300 text-sm">
                    @foreach([1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'] as $number => $monthName)<option value="{{ $number }}" @selected((int) request('bulan', now()->month) === $number)>{{ $monthName }}</option>@endforeach
                </select>
                <label for="bulan-tahun" class="block text-sm font-semibold">Tahun</label>
                <input id="bulan-tahun" type="number" name="tahun" min="2000" max="2100" value="{{ request('tahun', now()->year) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                <button class="rounded-xl bg-[#14532D] px-4 py-2.5 text-sm font-bold text-white">Tampilkan</button>
            </form>
        </article>

        <article class="app-page-card space-y-4 rounded-3xl border bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">
            <div class="flex items-start gap-3"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-50 text-violet-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="M4 19V5m0 14h17M8 16v-5m4 5V8m4 8v-7m4 7V4"/></svg></span><div><h2 class="text-lg font-extrabold text-slate-900">Laporan Tahunan</h2><p class="mt-1 text-sm leading-relaxed text-slate-500">Ringkasan kegiatan, realisasi tahap, PDF, dan foto sepanjang tahun.</p></div></div>
            <form action="{{ route('laporan.tahunan') }}" method="GET" class="space-y-3">
                <label for="tahun" class="block text-sm font-semibold">Tahun</label>
                <select id="tahun" name="tahun" required class="w-full rounded-xl border-slate-300 text-sm">
                    @foreach($availableYears as $year)<option value="{{ $year }}" @selected((int) request('tahun', now()->year) === (int) $year)>{{ $year }}</option>@endforeach
                    @if(!$availableYears->contains((int) now()->year))<option value="{{ now()->year }}">{{ now()->year }}</option>@endif
                </select>
                <button class="rounded-xl bg-[#14532D] px-4 py-2.5 text-sm font-bold text-white">Tampilkan</button>
            </form>
        </article>
    </section>
</div>
<script>
    (() => {
        const activities = @js($activityOptions);
        const input = document.getElementById('kegiatan-search');
        const idInput = document.getElementById('kegiatan-id');
        const results = document.getElementById('kegiatan-search-results');
        const submit = document.getElementById('kegiatan-report-submit');
        const form = input.closest('form');

        const closeResults = () => {
            results.classList.add('hidden');
            input.setAttribute('aria-expanded', 'false');
        };

        const selectActivity = (activity) => {
            input.value = `${activity.name} · ${activity.year} · ${activity.field}`;
            idInput.value = activity.id;
            submit.disabled = false;
            submit.classList.remove('cursor-not-allowed', 'bg-slate-300');
            submit.classList.add('bg-[#14532D]');
            closeResults();
        };

        const renderResults = () => {
            const term = input.value.trim().toLocaleLowerCase('id');
            idInput.value = '';
            submit.disabled = true;
            submit.classList.add('cursor-not-allowed', 'bg-slate-300');
            submit.classList.remove('bg-[#14532D]');
            results.replaceChildren();

            if (!term) {
                closeResults();
                return;
            }

            const matches = activities.filter((activity) =>
                `${activity.name} ${activity.field} ${activity.months.join(' ')}`.toLocaleLowerCase('id').includes(term)
            ).slice(0, 8);

            if (matches.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'px-3 py-2 text-sm text-slate-500';
                empty.textContent = 'Kegiatan tidak ditemukan.';
                results.append(empty);
            } else {
                matches.forEach((activity) => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.role = 'option';
                    option.className = 'block w-full rounded-lg px-3 py-2 text-left hover:bg-emerald-50 focus:bg-emerald-50 focus:outline-none';
                    const name = document.createElement('span');
                    name.className = 'block text-sm font-semibold text-slate-900';
                    name.textContent = activity.name;
                    const detail = document.createElement('span');
                    detail.className = 'block text-xs text-slate-500';
                    detail.textContent = `${activity.year} · ${activity.field} · ${activity.start}–${activity.end}`;
                    option.append(name, detail);
                    option.addEventListener('click', () => selectActivity(activity));
                    results.append(option);
                });
            }

            results.classList.remove('hidden');
            input.setAttribute('aria-expanded', 'true');
        };

        input.addEventListener('input', renderResults);
        input.addEventListener('focus', () => {
            if (!idInput.value && input.value.trim()) renderResults();
        });
        document.addEventListener('click', (event) => {
            if (!event.target.closest('#kegiatan-search') && !event.target.closest('#kegiatan-search-results')) closeResults();
        });
        form.addEventListener('submit', (event) => {
            if (!idInput.value) {
                event.preventDefault();
                input.focus();
                renderResults();
            }
        });
    })();
</script>
@endsection
