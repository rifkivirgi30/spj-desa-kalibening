@extends('layouts.app')

@section('title', 'Global Monitoring Dashboard')

@section('content')
<div class="space-y-6">

    <!-- 1. Header & Greeting Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row items-start justify-between gap-4">
            <div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 mb-2">
                    Monitoring SPJ Real-time
                </span>
                <h2 class="text-2xl font-bold text-slate-900">
                    Selamat Datang, {{ $user->name }}!
                </h2>
                <p class="text-sm text-slate-600 mt-1">
                    Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening — Panel Kontrol Utama
                </p>
            </div>
            <div class="flex items-center space-x-3 text-xs bg-slate-50 border border-slate-200 p-3 rounded-xl self-stretch sm:self-auto justify-between">
                <div>
                    <p class="text-slate-500 font-medium">Jabatan Pengguna</p>
                    <p class="font-bold text-slate-800">{{ $user->jabatan ?? 'Perangkat Desa' }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-base">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
        </div>
    </div>

    <!-- 2. KPI Cards Grid (Minimal 5 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Card 1: Total Kegiatan -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Kegiatan</p>
                <p class="text-xl font-bold text-slate-900">{{ $totalKegiatan }}</p>
            </div>
        </div>

        <!-- Card 2: Direncanakan -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-amber-50 text-amber-600 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Direncanakan</p>
                <p class="text-xl font-bold text-slate-900">{{ $totalDirencanakan }}</p>
            </div>
        </div>

        <!-- Card 3: Berlangsung -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-indigo-50 text-indigo-600 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Berlangsung</p>
                <p class="text-xl font-bold text-slate-900">{{ $totalBerlangsung }}</p>
            </div>
        </div>

        <!-- Card 4: Selesai -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Selesai</p>
                <p class="text-xl font-bold text-slate-900">{{ $totalSelesai }}</p>
            </div>
        </div>

        <!-- Card 5: Total Anggaran -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-purple-50 text-purple-600 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Anggaran</p>
                <p class="text-sm font-bold text-slate-900 truncate" title="Rp {{ number_format($totalAnggaran, 0, ',', '.') }}">
                    Rp {{ number_format($totalAnggaran, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- 3. Global Progress SPJ Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Progress Kelengkapan SPJ Keseluruhan
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Persentase agregat seluruh item checklist kelengkapan dokumen SPJ desa.</p>
            </div>
            <div class="text-right">
                <span class="text-2xl font-black text-slate-900">{{ $globalProgressSpj }}%</span>
                <span class="text-xs text-slate-500 block">Terpenuhi</span>
            </div>
        </div>

        <!-- Visual Progress Bar -->
        <div class="w-full bg-slate-100 rounded-full h-3.5 overflow-hidden">
            @php
                $barColor = $globalProgressSpj < 50 ? 'bg-amber-500' : ($globalProgressSpj < 100 ? 'bg-indigo-600' : 'bg-emerald-600');
            @endphp
            <div class="{{ $barColor }} h-3.5 rounded-full transition-all duration-500" style="width: {{ $globalProgressSpj }}%"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs pt-1">
            <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 flex justify-between items-center">
                <span class="text-slate-600">Total Checklist SPJ:</span>
                <span class="font-bold text-slate-900">{{ $totalGlobalChecklist }} Item</span>
            </div>
            <div class="bg-emerald-50/60 p-3 rounded-lg border border-emerald-100 flex justify-between items-center">
                <span class="text-emerald-700 font-medium">Checklist Lengkap:</span>
                <span class="font-bold text-emerald-800">{{ $completedGlobalChecklist }} Item</span>
            </div>
            <div class="bg-amber-50/60 p-3 rounded-lg border border-amber-100 flex justify-between items-center">
                <span class="text-amber-700 font-medium">Belum Lengkap:</span>
                <span class="font-bold text-amber-800">{{ $remainingGlobalChecklist }} Item</span>
            </div>
        </div>
    </div>

    <!-- 4. Filter Bar Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col sm:flex-row items-end gap-4">
            <div class="w-full sm:w-1/3">
                <label for="status" class="block text-xs font-semibold text-slate-700 mb-1">Filter Status Kegiatan</label>
                <select name="status" id="status" class="w-full text-xs border border-slate-200 rounded-lg p-2.5 bg-white outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    <option value="Direncanakan" {{ $selectedStatus === 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                    <option value="Berlangsung" {{ $selectedStatus === 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                    <option value="Selesai" {{ $selectedStatus === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="w-full sm:w-1/3">
                <label for="bidang_id" class="block text-xs font-semibold text-slate-700 mb-1">Filter Bidang Kegiatan</label>
                <select name="bidang_id" id="bidang_id" class="w-full text-xs border border-slate-200 rounded-lg p-2.5 bg-white outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Bidang</option>
                    @foreach ($bidangs as $bidang)
                        <option value="{{ $bidang->id }}" {{ (string)$selectedBidangId === (string)$bidang->id ? 'selected' : '' }}>
                            {{ $bidang->nama_bidang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center space-x-2 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-initial px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                    Terapkan Filter
                </button>
                @if ($selectedStatus || $selectedBidangId)
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 5. Priority Monitoring: Kegiatan yang Membutuhkan Perhatian -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900 flex items-center text-amber-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Kegiatan yang Membutuhkan Perhatian ({{ $priorityKegiatans->count() }})
            </h3>
            <span class="text-xs text-slate-500">SPJ Belum 100% Lengkap</span>
        </div>

        @if ($priorityKegiatans->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($priorityKegiatans->take(6) as $kegiatan)
                    <div class="bg-amber-50/40 rounded-xl border border-amber-200 p-4 space-y-3 flex flex-col justify-between">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-900 text-white">
                                    {{ $kegiatan->bidang->nama_bidang ?? 'Umum' }}
                                </span>
                                @php
                                    $statusClass = match ($kegiatan->status_kegiatan) {
                                        'Berlangsung' => 'bg-indigo-100 text-indigo-800',
                                        'Selesai' => 'bg-emerald-100 text-emerald-800',
                                        default => 'bg-amber-100 text-amber-800',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full {{ $statusClass }}">
                                    {{ $kegiatan->status_kegiatan }}
                                </span>
                            </div>

                            <h4 class="text-sm font-bold text-slate-900 line-clamp-1" title="{{ $kegiatan->nama_kegiatan }}">
                                {{ $kegiatan->nama_kegiatan }}
                            </h4>

                            <div class="flex items-center justify-between text-xs pt-1">
                                <span class="text-slate-500">Progress SPJ:</span>
                                <span class="font-bold text-amber-700">{{ $kegiatan->progress_spj }}%</span>
                            </div>

                            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: {{ $kegiatan->progress_spj }}%"></div>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-amber-200/60 flex items-center justify-between text-xs">
                            <span class="text-[11px] text-slate-500">
                                Checklist: {{ $kegiatan->completed_checklist_count }}/{{ $kegiatan->total_checklist_count }}
                            </span>
                            <a href="{{ route('kegiatan.show', $kegiatan) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold text-xs flex items-center">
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
            <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-200 text-center text-xs text-emerald-800 font-medium">
                ✓ Tidak ada kegiatan yang membutuhkan perhatian khusus. Seluruh SPJ kegiatan terpantau lengkap.
            </div>
        @endif
    </div>

    <!-- 6. Table Monitoring SPJ Kegiatan -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Monitoring SPJ Kegiatan ({{ $kegiatans->count() }})
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar rincian kelengkapan dan progres dokumen kegiatan desa.</p>
            </div>
        </div>

        @if ($kegiatans->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                            <th class="p-3.5">Kegiatan</th>
                            <th class="p-3.5">Bidang</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5 text-right">Anggaran</th>
                            <th class="p-3.5 text-center">Progress SPJ</th>
                            <th class="p-3.5 text-center">Dokumen</th>
                            <th class="p-3.5 text-center">Foto</th>
                            <th class="p-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @foreach ($kegiatans as $kegiatan)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-3.5 font-bold text-slate-900 max-w-[220px]">
                                    <a href="{{ route('kegiatan.show', $kegiatan) }}" class="hover:text-indigo-600 transition">
                                        {{ $kegiatan->nama_kegiatan }}
                                    </a>
                                </td>
                                <td class="p-3.5 text-slate-600">
                                    {{ $kegiatan->bidang->nama_bidang ?? '-' }}
                                </td>
                                <td class="p-3.5">
                                    @php
                                        $statusBadge = match ($kegiatan->status_kegiatan) {
                                            'Berlangsung' => 'bg-indigo-100 text-indigo-800',
                                            'Selesai' => 'bg-emerald-100 text-emerald-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $statusBadge }}">
                                        {{ $kegiatan->status_kegiatan }}
                                    </span>
                                </td>
                                <td class="p-3.5 text-right font-medium text-slate-900">
                                    Rp {{ number_format($kegiatan->anggaran ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="p-3.5 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <div class="w-16 bg-slate-100 rounded-full h-2 overflow-hidden">
                                            @php
                                                $pColor = $kegiatan->progress_spj < 50 ? 'bg-amber-500' : ($kegiatan->progress_spj < 100 ? 'bg-indigo-600' : 'bg-emerald-600');
                                            @endphp
                                            <div class="{{ $pColor }} h-2 rounded-full" style="width: {{ $kegiatan->progress_spj }}%"></div>
                                        </div>
                                        <span class="font-bold text-[11px] text-slate-800 min-w-[28px] text-right">{{ $kegiatan->progress_spj }}%</span>
                                    </div>
                                </td>
                                <td class="p-3.5 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700">
                                        {{ $kegiatan->dokumens_count }} File
                                    </span>
                                </td>
                                <td class="p-3.5 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700">
                                        {{ $kegiatan->foto_dokumentasis_count }} Foto
                                    </span>
                                </td>
                                <td class="p-3.5 text-center">
                                    <a href="{{ route('kegiatan.show', $kegiatan) }}" class="inline-flex items-center px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-semibold rounded-md transition">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-xs text-slate-500 space-y-1">
                <p class="font-semibold text-slate-700">Tidak ada kegiatan yang sesuai dengan kriteria filter.</p>
                <p>Silakan sesuaikan kriteria filter atau buat kegiatan baru.</p>
            </div>
        @endif
    </div>

    <!-- 7. Summary Cards: Dokumen SPJ & Foto Dokumentasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Dokumen SPJ Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-3">
            <h3 class="text-sm font-bold text-slate-900 flex items-center border-b border-slate-100 pb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Ringkasan Dokumen SPJ
            </h3>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                    <p class="text-slate-500 font-medium">Total Dokumen SPJ</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $totalDokumens }} Berkas</p>
                </div>
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                    <p class="text-slate-500 font-medium">Total Ukuran Penyimpanan</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $totalFileSizeFormatted }}</p>
                </div>
                <div class="bg-emerald-50/60 p-3 rounded-lg border border-emerald-100">
                    <p class="text-emerald-700 font-medium">Kegiatan Memiliki Dokumen</p>
                    <p class="text-base font-bold text-emerald-900 mt-0.5">{{ $kegiatanWithDokumenCount }} Kegiatan</p>
                </div>
                <div class="bg-amber-50/60 p-3 rounded-lg border border-amber-100">
                    <p class="text-amber-700 font-medium">Kegiatan Belum Ada Dokumen</p>
                    <p class="text-base font-bold text-amber-900 mt-0.5">{{ $kegiatanWithoutDokumenCount }} Kegiatan</p>
                </div>
            </div>
        </div>

        <!-- Foto Dokumentasi Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-3">
            <h3 class="text-sm font-bold text-slate-900 flex items-center border-b border-slate-100 pb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Ringkasan Dokumentasi Foto
            </h3>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 col-span-2">
                    <p class="text-slate-500 font-medium">Total Berkas Foto Dokumentasi</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $totalFotos }} Foto</p>
                </div>
                <div class="bg-emerald-50/60 p-3 rounded-lg border border-emerald-100">
                    <p class="text-emerald-700 font-medium">Kegiatan Memiliki Foto</p>
                    <p class="text-base font-bold text-emerald-900 mt-0.5">{{ $kegiatanWithFotoCount }} Kegiatan</p>
                </div>
                <div class="bg-amber-50/60 p-3 rounded-lg border border-amber-100">
                    <p class="text-amber-700 font-medium">Kegiatan Belum Ada Foto</p>
                    <p class="text-base font-bold text-amber-900 mt-0.5">{{ $kegiatanWithoutFotoCount }} Kegiatan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 8. Recent Activities Section -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
        <h3 class="text-base font-bold text-slate-900 flex items-center border-b border-slate-100 pb-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Kegiatan Terbaru Terdaftar
        </h3>

        @if ($recentKegiatans->isNotEmpty())
            <div class="divide-y divide-slate-100">
                @foreach ($recentKegiatans as $recent)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="space-y-0.5">
                            <a href="{{ route('kegiatan.show', $recent) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition">
                                {{ $recent->nama_kegiatan }}
                            </a>
                            <p class="text-[11px] text-slate-500">
                                Bidang: <span class="font-medium text-slate-700">{{ $recent->bidang->nama_bidang ?? '-' }}</span> —
                                Didaftarkan: <span class="font-medium text-slate-700">{{ $recent->created_at ? $recent->created_at->format('d M Y H:i') : '-' }}</span>
                            </p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700">
                                {{ $recent->status_kegiatan }}
                            </span>
                            <a href="{{ route('kegiatan.show', $recent) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                Detail &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-500 text-center py-4">Belum ada data kegiatan terdaftar dalam sistem.</p>
        @endif
    </div>

</div>
@endsection
