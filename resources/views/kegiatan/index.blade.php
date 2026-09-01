@extends('layouts.app')

@section('title', 'Manajemen & Pencarian Kegiatan Desa')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen & Pencarian Kegiatan Desa</h2>
            <p class="text-xs text-slate-500 mt-1">Pencarian global, saring multi-kriteria, dan kelola data kegiatan Pemerintah Desa Kalibening.</p>
        </div>
        <div>
            <a href="{{ route('kegiatan.create') }}"
                class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kegiatan Baru
            </a>
        </div>
    </div>

    <!-- Search & Advanced Filter Card -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
        <form method="GET" action="{{ route('kegiatan.index') }}" class="space-y-4">

            <!-- Global Search Box Row -->
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-700 mb-1">Pencarian Global</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Cari nama kegiatan, deskripsi, atau bidang..."
                        class="w-full pl-9 pr-4 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                </div>
            </div>

            <!-- Multi-Criteria Grid Filters -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Status Kegiatan -->
                <div>
                    <label for="status_kegiatan" class="block text-xs font-semibold text-slate-700 mb-1">Status Kegiatan</label>
                    <select name="status_kegiatan" id="status_kegiatan" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Status</option>
                        <option value="Direncanakan" {{ request('status_kegiatan') == 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                        <option value="Berlangsung" {{ request('status_kegiatan') == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="Selesai" {{ request('status_kegiatan') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <!-- Bidang -->
                <div>
                    <label for="bidang_id" class="block text-xs font-semibold text-slate-700 mb-1">Bidang Kegiatan</label>
                    <select name="bidang_id" id="bidang_id" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Bidang</option>
                        @foreach ($bidangs as $b)
                            <option value="{{ $b->id }}" {{ request('bidang_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_bidang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Jenis Belanja -->
                <div>
                    <label for="jenis_belanja_id" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Belanja</label>
                    <select name="jenis_belanja_id" id="jenis_belanja_id" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Jenis Belanja</option>
                        @foreach ($jenisBelanjas as $jb)
                            <option value="{{ $jb->id }}" {{ request('jenis_belanja_id') == $jb->id ? 'selected' : '' }}>
                                {{ $jb->nama_jenis_belanja }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status SPJ -->
                <div>
                    <label for="spj_status" class="block text-xs font-semibold text-slate-700 mb-1">Kelengkapan SPJ</label>
                    <select name="spj_status" id="spj_status" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Status SPJ</option>
                        <option value="0_percent" {{ request('spj_status') == '0_percent' ? 'selected' : '' }}>Belum Mulai (0%)</option>
                        <option value="belum_lengkap" {{ request('spj_status') == 'belum_lengkap' ? 'selected' : '' }}>Belum Lengkap (&lt;100%)</option>
                        <option value="lengkap_100" {{ request('spj_status') == 'lengkap_100' ? 'selected' : '' }}>Lengkap (100%)</option>
                    </select>
                </div>

                <!-- Tanggal Mulai Dari -->
                <div>
                    <label for="tanggal_mulai_min" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai Dari</label>
                    <input type="date" name="tanggal_mulai_min" id="tanggal_mulai_min" value="{{ request('tanggal_mulai_min') }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <!-- Tanggal Mulai Sampai -->
                <div>
                    <label for="tanggal_mulai_max" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai Sampai</label>
                    <input type="date" name="tanggal_mulai_max" id="tanggal_mulai_max" value="{{ request('tanggal_mulai_max') }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <!-- Anggaran Min -->
                <div>
                    <label for="min_anggaran" class="block text-xs font-semibold text-slate-700 mb-1">Anggaran Min (Rp)</label>
                    <input type="number" name="min_anggaran" id="min_anggaran" min="0" value="{{ request('min_anggaran') }}" placeholder="0"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <!-- Anggaran Max -->
                <div>
                    <label for="max_anggaran" class="block text-xs font-semibold text-slate-700 mb-1">Anggaran Max (Rp)</label>
                    <input type="number" name="max_anggaran" id="max_anggaran" min="0" value="{{ request('max_anggaran') }}" placeholder="Tanpa batas"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <!-- Tahun -->
                <div>
                    <label for="tahun" class="block text-xs font-semibold text-slate-700 mb-1">Tahun Anggaran</label>
                    <select name="tahun" id="tahun" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Tahun</option>
                        @foreach ($availableYears as $yearOption)
                            <option value="{{ $yearOption }}" {{ request('tahun') == $yearOption ? 'selected' : '' }}>
                                {{ $yearOption }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Arsip -->
                <div>
                    <label for="archive" class="block text-xs font-semibold text-slate-700 mb-1">Status Arsip</label>
                    <select name="archive" id="archive" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="active" {{ request('archive', 'active') == 'active' ? 'selected' : '' }}>Aktif Sahaja</option>
                        <option value="archived" {{ request('archive') == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                        <option value="all" {{ request('archive') == 'all' ? 'selected' : '' }}>Semua Data</option>
                    </select>
                </div>

                <!-- Sorting -->
                <div>
                    <label for="sort" class="block text-xs font-semibold text-slate-700 mb-1">Urutkan</label>
                    <select name="sort" id="sort" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="terbaru" {{ request('sort', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="anggaran_terbesar" {{ request('sort') == 'anggaran_terbesar' ? 'selected' : '' }}>Anggaran Terbesar</option>
                        <option value="anggaran_terkecil" {{ request('sort') == 'anggaran_terkecil' ? 'selected' : '' }}>Anggaran Terkecil</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full py-2 px-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('kegiatan.index') }}" class="w-full py-2 px-3 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <!-- Active Filter Indicator Badges -->
        @php
            $activeFilters = array_filter(request()->only([
                'search', 'status_kegiatan', 'bidang_id', 'jenis_belanja_id',
                'spj_status', 'tanggal_mulai_min', 'tanggal_mulai_max',
                'min_anggaran', 'max_anggaran', 'tahun', 'sort'
            ]));
        @endphp

        @if (!empty($activeFilters))
            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
                <span class="font-semibold text-slate-500">Filter Aktif:</span>

                @if (request('search'))
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                        Search: "{{ request('search') }}"
                    </span>
                @endif

                @if (request('status_kegiatan'))
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-blue-50 text-blue-800 border border-blue-200">
                        Status: {{ request('status_kegiatan') }}
                    </span>
                @endif

                @if (request('bidang_id') && $bidangs->firstWhere('id', request('bidang_id')))
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-indigo-50 text-indigo-800 border border-indigo-200">
                        Bidang: {{ $bidangs->firstWhere('id', request('bidang_id'))->nama_bidang }}
                    </span>
                @endif

                @if (request('jenis_belanja_id') && $jenisBelanjas->firstWhere('id', request('jenis_belanja_id')))
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-purple-50 text-purple-800 border border-purple-200">
                        Jenis Belanja: {{ $jenisBelanjas->firstWhere('id', request('jenis_belanja_id'))->nama_jenis_belanja }}
                    </span>
                @endif

                @if (request('spj_status'))
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        SPJ: {{ str_replace('_', ' ', request('spj_status')) }}
                    </span>
                @endif

                @if (request('tanggal_mulai_min') || request('tanggal_mulai_max'))
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-800 border border-slate-200">
                        Tanggal: {{ request('tanggal_mulai_min') ?? '...' }} s/d {{ request('tanggal_mulai_max') ?? '...' }}
                    </span>
                @endif

                <a href="{{ route('kegiatan.index') }}" class="text-[11px] font-semibold text-red-600 hover:text-red-800 underline ml-1">
                    Bersihkan Semua
                </a>
            </div>
        @endif
    </div>

    <!-- Table Card & Results Counter -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <p>
                Menampilkan <span class="font-bold text-slate-800">{{ $kegiatans->firstItem() ?? 0 }}</span>
                sampai <span class="font-bold text-slate-800">{{ $kegiatans->lastItem() ?? 0 }}</span>
                dari <span class="font-bold text-slate-800">{{ $kegiatans->total() }}</span> kegiatan desa.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Nama Kegiatan</th>
                        <th class="py-3.5 px-4">Bidang</th>
                        <th class="py-3.5 px-4 text-center">Tahun</th>
                        <th class="py-3.5 px-4 text-center">Status Kegiatan</th>
                        <th class="py-3.5 px-4 text-center">Progress SPJ</th>
                        <th class="py-3.5 px-4 text-center">Arsip</th>
                        <th class="py-3.5 px-4">Dibuat Oleh</th>
                        <th class="py-3.5 px-4 text-center w-56">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($kegiatans as $index => $kegiatan)
                        <tr class="hover:bg-slate-50/80 transition {{ $kegiatan->is_archived ? 'bg-slate-50/50 opacity-75' : '' }}">
                            <td class="py-3.5 px-4 text-center font-medium text-slate-500">
                                {{ $kegiatans->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900 max-w-[220px]">
                                <a href="{{ route('kegiatan.show', $kegiatan) }}" class="hover:text-emerald-600 transition">
                                    {{ $kegiatan->nama_kegiatan }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $kegiatan->bidang->nama_bidang ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center font-medium text-slate-800">{{ $kegiatan->tahun }}</td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($kegiatan->status_kegiatan === 'Direncanakan')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        Direncanakan
                                    </span>
                                @elseif ($kegiatan->status_kegiatan === 'Berlangsung')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-800">
                                        Berlangsung
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center space-x-1.5">
                                    <div class="w-14 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        @php
                                            $pColor = $kegiatan->progress_spj < 50 ? 'bg-amber-500' : ($kegiatan->progress_spj < 100 ? 'bg-indigo-600' : 'bg-emerald-600');
                                        @endphp
                                        <div class="{{ $pColor }} h-1.5 rounded-full" style="width: {{ $kegiatan->progress_spj }}%"></div>
                                    </div>
                                    <span class="font-bold text-[10px] text-slate-700 min-w-[26px] text-right">{{ $kegiatan->progress_spj }}%</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($kegiatan->is_archived)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-700">
                                        Diarsipkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $kegiatan->createdBy->name ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center space-x-1">
                                <a href="{{ route('kegiatan.show', $kegiatan) }}"
                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded transition"
                                    title="Detail">
                                    Detail
                                </a>
                                <a href="{{ route('kegiatan.edit', $kegiatan) }}"
                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded transition"
                                    title="Edit">
                                    Edit
                                </a>
                                <form action="{{ route('kegiatan.archive', $kegiatan) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium {{ $kegiatan->is_archived ? 'text-blue-700 bg-blue-50 hover:bg-blue-100' : 'text-amber-700 bg-amber-50 hover:bg-amber-100' }} rounded transition"
                                        title="{{ $kegiatan->is_archived ? 'Aktifkan Kembali' : 'Arsipkan' }}">
                                        {{ $kegiatan->is_archived ? 'Buka' : 'Arsip' }}
                                    </button>
                                </form>
                                <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan {{ $kegiatan->nama_kegiatan }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded transition"
                                        title="Hapus">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-500 text-xs space-y-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <p class="font-bold text-slate-700 text-sm">Tidak ada kegiatan yang sesuai dengan pencarian atau filter.</p>
                                <p class="text-slate-400">Silakan sesuaikan kriteria pencarian atau tekan tombol di bawah ini untuk mereset seluruh filter.</p>
                                <div class="pt-2">
                                    <a href="{{ route('kegiatan.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg shadow-sm hover:bg-emerald-700 transition">
                                        Reset Semua Filter
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        @if ($kegiatans->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $kegiatans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
