@extends('layouts.app')

@section('title', 'Global Monitoring Dashboard')

@section('content')
<div class="space-y-6">

    <!-- 1. Header & Greeting Banner -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-xs relative overflow-hidden">
        <!-- Subtle Top Gov Line Accent -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>
        
        <div class="flex flex-col sm:flex-row items-start justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-[#14532D] border border-emerald-200/80">
                    <span class="w-2 h-2 rounded-full bg-[#166534]"></span>
                    <span>Monitoring SPJ Real-time</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Selamat Datang, {{ $user->name }}!
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 font-medium">
                    Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening — Panel Kontrol Utama
                </p>
            </div>
            
            <div class="flex items-center space-x-3 text-xs bg-slate-50 border border-slate-200/80 p-3.5 rounded-xl self-stretch sm:self-auto justify-between shadow-2xs">
                <div>
                    <p class="text-slate-500 font-medium">Jabatan Pengguna</p>
                    <p class="font-bold text-slate-900 text-xs mt-0.5">{{ $user->jabatan ?? 'Perangkat Desa' }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-[#1E3A5F] text-white flex items-center justify-center font-bold text-sm shadow-2xs ring-2 ring-slate-100 flex-shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
        </div>
    </div>

    <!-- 2. KPI Cards Grid (5 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <!-- Card 1: Total Kegiatan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center space-x-4 hover:border-slate-300 transition">
            <div class="p-3 bg-slate-100 text-[#1E3A5F] rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500 font-semibold truncate">Total Kegiatan</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5 tracking-tight">{{ $totalKegiatan }}</p>
            </div>
        </div>

        <!-- Card 2: Direncanakan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center space-x-4 hover:border-slate-300 transition">
            <div class="p-3 bg-blue-50 text-blue-700 rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500 font-semibold truncate">Direncanakan</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5 tracking-tight">{{ $totalDirencanakan }}</p>
            </div>
        </div>

        <!-- Card 3: Berlangsung -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center space-x-4 hover:border-slate-300 transition">
            <div class="p-3 bg-amber-50 text-amber-700 rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500 font-semibold truncate">Berlangsung</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5 tracking-tight">{{ $totalBerlangsung }}</p>
            </div>
        </div>

        <!-- Card 4: Selesai -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center space-x-4 hover:border-slate-300 transition">
            <div class="p-3 bg-emerald-50 text-[#166534] rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500 font-semibold truncate">Selesai</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5 tracking-tight">{{ $totalSelesai }}</p>
            </div>
        </div>

        <!-- Card 5: Total Anggaran -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center space-x-4 hover:border-slate-300 transition">
            <div class="p-3 bg-slate-100 text-slate-800 rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500 font-semibold truncate">Total Anggaran</p>
                <p class="text-sm sm:text-base font-extrabold text-slate-900 truncate mt-0.5 tracking-tight" title="Rp {{ number_format($totalAnggaran, 0, ',', '.') }}">
                    Rp {{ number_format($totalAnggaran, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- 3. Global Progress SPJ Card -->
    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/90 p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#166534] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Progress Kelengkapan SPJ Keseluruhan
                </h3>
                <p class="text-xs text-slate-500 mt-0.5 font-medium">Persentase agregat seluruh item checklist kelengkapan dokumen SPJ desa.</p>
            </div>
            <div class="text-right">
                <span class="text-3xl font-black text-slate-900 tracking-tight">{{ $globalProgressSpj }}%</span>
                <span class="text-xs font-semibold text-slate-500 block">Terpenuhi</span>
            </div>
        </div>

        <!-- Visual Progress Bar -->
        <div class="w-full bg-slate-100 rounded-full h-3.5 overflow-hidden p-0.5 border border-slate-200/60">
            @php
                $barColor = $globalProgressSpj < 50 ? 'bg-amber-500' : ($globalProgressSpj < 100 ? 'bg-[#1E3A5F]' : 'bg-[#166534]');
            @endphp
            <div class="{{ $barColor }} h-2.5 rounded-full transition-all duration-300" style="width: {{ $globalProgressSpj }}%"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs pt-1">
            <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80 flex justify-between items-center">
                <span class="text-slate-600 font-semibold">Total Checklist SPJ:</span>
                <span class="font-extrabold text-slate-900">{{ $totalGlobalChecklist }} Item</span>
            </div>
            <div class="bg-emerald-50/70 p-3.5 rounded-xl border border-emerald-200/80 flex justify-between items-center">
                <span class="text-[#14532D] font-bold">Checklist Lengkap:</span>
                <span class="font-extrabold text-[#14532D]">{{ $completedGlobalChecklist }} Item</span>
            </div>
            <div class="bg-amber-50/70 p-3.5 rounded-xl border border-amber-200/80 flex justify-between items-center">
                <span class="text-amber-800 font-bold">Belum Lengkap:</span>
                <span class="font-extrabold text-amber-900">{{ $remainingGlobalChecklist }} Item</span>
            </div>
        </div>
    </div>

    <!-- 4. Filter Bar Card -->
    <div id="dashboard-filter" class="bg-white rounded-2xl shadow-xs border border-slate-200/90 p-5 sm:p-6 scroll-mt-20">
        <form method="GET" action="{{ route('dashboard') }}#dashboard-filter" class="flex flex-col sm:flex-row items-end gap-4">
            <div class="w-full sm:w-1/3">
                <label for="status" class="block text-xs font-semibold text-slate-700 mb-1.5">Filter Status Kegiatan</label>
                <select name="status" id="status" class="w-full text-xs font-medium border border-slate-300 rounded-xl p-2.5 bg-white text-slate-900 outline-none focus:ring-2 focus:ring-[#166534] focus:border-transparent shadow-2xs">
                    <option value="">Semua Status</option>
                    <option value="Direncanakan" {{ $selectedStatus === 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                    <option value="Berlangsung" {{ $selectedStatus === 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                    <option value="Selesai" {{ $selectedStatus === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="w-full sm:w-1/3">
                <label for="bidang_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Filter Bidang Kegiatan</label>
                <select name="bidang_id" id="bidang_id" class="w-full text-xs font-medium border border-slate-300 rounded-xl p-2.5 bg-white text-slate-900 outline-none focus:ring-2 focus:ring-[#166534] focus:border-transparent shadow-2xs">
                    <option value="">Semua Bidang</option>
                    @foreach ($bidangs as $bidang)
                        <option value="{{ $bidang->id }}" {{ (string)$selectedBidangId === (string)$bidang->id ? 'selected' : '' }}>
                            {{ $bidang->nama_bidang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center space-x-2.5 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-initial px-5 py-2.5 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl transition shadow-sm focus:outline-none focus:ring-2 focus:ring-[#166534]">
                    Terapkan Filter
                </button>
                @if ($selectedStatus || $selectedBidangId)
                    <a href="{{ route('dashboard') }}#dashboard-filter" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition shadow-2xs">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 5. Priority Monitoring: Kegiatan yang Membutuhkan Perhatian -->
    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/90 p-6 space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Kegiatan yang Membutuhkan Perhatian ({{ $priorityKegiatans->count() }})
            </h3>
            <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200/80">SPJ Belum 100% Lengkap</span>
        </div>

        @if ($priorityKegiatans->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($priorityKegiatans->take(6) as $kegiatan)
                    <div class="bg-white rounded-xl border border-amber-200/90 p-4 space-y-3 flex flex-col justify-between shadow-2xs hover:border-amber-300 transition">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-slate-900 text-white">
                                    {{ $kegiatan->bidang->nama_bidang ?? 'Umum' }}
                                </span>
                                @php
                                    $statusClass = match ($kegiatan->status_kegiatan) {
                                        'Berlangsung' => 'bg-amber-100 text-amber-800 border-amber-200',
                                        'Selesai' => 'bg-emerald-100 text-[#14532D] border-emerald-200',
                                        default => 'bg-blue-100 text-blue-800 border-blue-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full border {{ $statusClass }}">
                                    {{ $kegiatan->status_kegiatan }}
                                </span>
                            </div>

                            <h4 class="text-xs font-bold text-slate-900 line-clamp-1 leading-snug" title="{{ $kegiatan->nama_kegiatan }}">
                                {{ $kegiatan->nama_kegiatan }}
                            </h4>

                            <div class="flex items-center justify-between text-xs pt-1">
                                <span class="text-slate-500 font-medium">Progress SPJ:</span>
                                <span class="font-extrabold text-amber-700">{{ $kegiatan->progress_spj }}%</span>
                            </div>

                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200/60">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: {{ $kegiatan->progress_spj }}%"></div>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-[11px] font-semibold text-slate-500">
                                Checklist: {{ $kegiatan->completed_checklist_count }}/{{ $kegiatan->total_checklist_count }}
                            </span>
                            <a href="{{ route('kegiatan.show', $kegiatan) }}" class="text-[#1E3A5F] hover:text-[#14532D] font-bold text-xs flex items-center">
                                Detail
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-emerald-50/70 p-4 rounded-xl border border-emerald-200 text-center text-xs text-[#14532D] font-bold">
                ✓ Tidak ada kegiatan yang membutuhkan perhatian khusus. Seluruh SPJ kegiatan terpantau lengkap.
            </div>
        @endif
    </div>

    <!-- 6. Table Monitoring SPJ Kegiatan -->
    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/90 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1E3A5F] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Monitoring SPJ Kegiatan ({{ $kegiatans->count() }})
                </h3>
                <p class="text-xs text-slate-500 mt-0.5 font-medium">Daftar rincian kelengkapan dan progres dokumen kegiatan desa.</p>
            </div>
        </div>

        @if ($kegiatans->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/90 text-slate-700 font-bold border-b border-slate-200 uppercase tracking-wider text-[11px]">
                            <th class="p-4">Kegiatan</th>
                            <th class="p-4">Bidang</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Anggaran</th>
                            <th class="p-4 text-center">Progress SPJ</th>
                            <th class="p-4 text-center">Dokumen</th>
                            <th class="p-4 text-center">Foto</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @foreach ($kegiatans as $kegiatan)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="p-4 font-bold text-slate-900 max-w-[240px]">
                                    <a href="{{ route('kegiatan.show', $kegiatan) }}" class="hover:text-[#166534] transition">
                                        {{ $kegiatan->nama_kegiatan }}
                                    </a>
                                </td>
                                <td class="p-4 text-slate-600 font-medium">
                                    {{ $kegiatan->bidang->nama_bidang ?? '-' }}
                                </td>
                                <td class="p-4">
                                    @php
                                        $statusBadge = match ($kegiatan->status_kegiatan) {
                                            'Berlangsung' => 'bg-amber-100 text-amber-800 border-amber-200',
                                            'Selesai' => 'bg-emerald-100 text-[#14532D] border-emerald-200',
                                            default => 'bg-blue-100 text-blue-800 border-blue-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $statusBadge }}">
                                        {{ $kegiatan->status_kegiatan }}
                                    </span>
                                </td>
                                <td class="p-4 text-right font-bold text-slate-900">
                                    {{ $kegiatan->anggaran !== null ? 'Rp ' . number_format($kegiatan->anggaran, 0, ',', '.') : '—' }}
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <div class="w-16 bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200/60">
                                            @php
                                                $pColor = $kegiatan->progress_spj < 50 ? 'bg-amber-500' : ($kegiatan->progress_spj < 100 ? 'bg-[#1E3A5F]' : 'bg-[#166534]');
                                            @endphp
                                            <div class="{{ $pColor }} h-2 rounded-full" style="width: {{ $kegiatan->progress_spj }}%"></div>
                                        </div>
                                        <span class="font-extrabold text-[11px] text-slate-900 min-w-[28px] text-right">{{ $kegiatan->progress_spj }}%</span>
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                                        {{ $kegiatan->dokumens_count }} File
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                                        {{ $kegiatan->foto_dokumentasis_count }} Foto
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <a href="{{ route('kegiatan.show', $kegiatan) }}" class="inline-flex items-center px-3 py-1.5 bg-[#1E3A5F] hover:bg-[#172E4D] text-white text-[11px] font-bold rounded-lg transition shadow-2xs">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-10 text-center text-xs text-slate-500 space-y-1">
                <p class="font-bold text-slate-800 text-sm">Tidak ada kegiatan yang sesuai dengan kriteria filter.</p>
                <p>Silakan sesuaikan kriteria filter atau buat kegiatan baru.</p>
            </div>
        @endif
    </div>

    <!-- 7. Summary Cards: Dokumen SPJ & Foto Dokumentasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Dokumen SPJ Summary -->
        <div class="bg-white rounded-2xl shadow-xs border border-slate-200/90 p-6 space-y-3">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center border-b border-slate-100 pb-3 tracking-tight">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#1E3A5F] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Ringkasan Dokumen SPJ
            </h3>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                    <p class="text-slate-500 font-semibold">Total Dokumen SPJ</p>
                    <p class="text-base font-extrabold text-slate-900 mt-0.5">{{ $totalDokumens }} Berkas</p>
                </div>
                <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80">
                    <p class="text-slate-500 font-semibold">Total Ukuran Penyimpanan</p>
                    <p class="text-base font-extrabold text-slate-900 mt-0.5">{{ $totalFileSizeFormatted }}</p>
                </div>
                <div class="bg-emerald-50/70 p-3.5 rounded-xl border border-emerald-200/80">
                    <p class="text-[#14532D] font-bold">Kegiatan Memiliki Dokumen</p>
                    <p class="text-base font-extrabold text-[#14532D] mt-0.5">{{ $kegiatanWithDokumenCount }} Kegiatan</p>
                </div>
                <div class="bg-amber-50/70 p-3.5 rounded-xl border border-amber-200/80">
                    <p class="text-amber-800 font-bold">Kegiatan Belum Ada Dokumen</p>
                    <p class="text-base font-extrabold text-amber-900 mt-0.5">{{ $kegiatanWithoutDokumenCount }} Kegiatan</p>
                </div>
            </div>
        </div>

        <!-- Foto Dokumentasi Summary -->
        <div class="bg-white rounded-2xl shadow-xs border border-slate-200/90 p-6 space-y-3">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center border-b border-slate-100 pb-3 tracking-tight">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#166534] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Ringkasan Dokumentasi Foto
            </h3>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="bg-slate-50/90 p-3.5 rounded-xl border border-slate-200/80 col-span-2">
                    <p class="text-slate-500 font-semibold">Total Berkas Foto Dokumentasi</p>
                    <p class="text-base font-extrabold text-slate-900 mt-0.5">{{ $totalFotos }} Foto</p>
                </div>
                <div class="bg-emerald-50/70 p-3.5 rounded-xl border border-emerald-200/80">
                    <p class="text-[#14532D] font-bold">Kegiatan Memiliki Foto</p>
                    <p class="text-base font-extrabold text-[#14532D] mt-0.5">{{ $kegiatanWithFotoCount }} Kegiatan</p>
                </div>
                <div class="bg-amber-50/70 p-3.5 rounded-xl border border-amber-200/80">
                    <p class="text-amber-800 font-bold">Kegiatan Belum Ada Foto</p>
                    <p class="text-base font-extrabold text-amber-900 mt-0.5">{{ $kegiatanWithoutFotoCount }} Kegiatan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 8. Recent Activities Section -->
    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/90 p-6 space-y-4">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center border-b border-slate-100 pb-3 tracking-tight">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-600 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Kegiatan Terbaru Terdaftar
        </h3>

        @if ($recentKegiatans->isNotEmpty())
            <div class="divide-y divide-slate-100">
                @foreach ($recentKegiatans as $recent)
                    <div class="py-3.5 flex items-center justify-between text-xs">
                        <div class="space-y-0.5">
                            <a href="{{ route('kegiatan.show', $recent) }}" class="font-bold text-slate-900 hover:text-[#166534] transition">
                                {{ $recent->nama_kegiatan }}
                            </a>
                            <p class="text-[11px] text-slate-500">
                                Bidang: <span class="font-semibold text-slate-700">{{ $recent->bidang->nama_bidang ?? '-' }}</span> —
                                Didaftarkan: <span class="font-semibold text-slate-700">{{ $recent->created_at ? $recent->created_at->format('d M Y H:i') : '-' }}</span>
                            </p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                                {{ $recent->status_kegiatan }}
                            </span>
                            <a href="{{ route('kegiatan.show', $recent) }}" class="text-[#1E3A5F] hover:text-[#14532D] font-bold">
                                Detail &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-500 text-center py-6">Belum ada data kegiatan terdaftar dalam sistem.</p>
        @endif
    </div>

</div>
@endsection
