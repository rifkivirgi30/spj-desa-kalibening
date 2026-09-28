@extends('layouts.app')

@section('title', 'Kegiatan Desa')

@section('content')
<div class="space-y-6">

    <!-- Header Page -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-xs relative overflow-hidden">
        <!-- Subtle Top Gov Line Accent -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kegiatan Desa</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 font-medium">Pencarian global, saring multi-kriteria, dan kelola data kegiatan Pemerintah Desa Kalibening.</p>
            </div>
            <div>
                <a href="{{ route('kegiatan.create') }}"
                    class="inline-flex items-center px-4 py-2.5 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition focus:outline-none focus:ring-2 focus:ring-[#166534]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Kegiatan Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Search & Filter Panel -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs space-y-5">
        <form method="GET" action="{{ route('kegiatan.index') }}" class="space-y-4">

            <!-- Global Search Box Row -->
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-700 mb-1.5">Pencarian Global</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Cari nama kegiatan, deskripsi, atau bidang..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs font-normal border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none transition shadow-2xs bg-white text-slate-900 placeholder-slate-400">
                </div>
            </div>

            <!-- Multi-Criteria Grid Filters -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Status Kegiatan -->
                <div>
                    <label for="status_kegiatan" class="block text-xs font-semibold text-slate-700 mb-1.5">Status Kegiatan</label>
                    <select name="status_kegiatan" id="status_kegiatan" class="w-full px-3 py-2.5 text-xs font-medium border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
                        <option value="">Semua Status</option>
                        <option value="Direncanakan" {{ request('status_kegiatan') == 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                        <option value="Berlangsung" {{ request('status_kegiatan') == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="Selesai" {{ request('status_kegiatan') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <!-- Bidang -->
                <div>
                    <label for="bidang_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Bidang Kegiatan</label>
                    <select name="bidang_id" id="bidang_id" class="w-full px-3 py-2.5 text-xs font-medium border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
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
                    <label for="jenis_belanja_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Belanja</label>
                    <select name="jenis_belanja_id" id="jenis_belanja_id" class="w-full px-3 py-2.5 text-xs font-medium border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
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
                    <label for="spj_status" class="block text-xs font-semibold text-slate-700 mb-1.5">Kelengkapan SPJ</label>
                    <select name="spj_status" id="spj_status" class="w-full px-3 py-2.5 text-xs font-medium border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
                        <option value="">Semua Status SPJ</option>
                        <option value="0_percent" {{ request('spj_status') == '0_percent' ? 'selected' : '' }}>Belum Mulai (0%)</option>
                        <option value="belum_lengkap" {{ request('spj_status') == 'belum_lengkap' ? 'selected' : '' }}>Belum Lengkap (&lt;100%)</option>
                        <option value="lengkap_100" {{ request('spj_status') == 'lengkap_100' ? 'selected' : '' }}>Lengkap (100%)</option>
                    </select>
                </div>

                <!-- Tanggal Mulai Dari -->
                <div>
                    <label for="tanggal_mulai_min" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Mulai Dari</label>
                    <input type="date" name="tanggal_mulai_min" id="tanggal_mulai_min" value="{{ request('tanggal_mulai_min') }}"
                        class="w-full px-3 py-2.5 text-xs font-normal border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
                </div>

                <!-- Tanggal Mulai Sampai -->
                <div>
                    <label for="tanggal_mulai_max" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Mulai Sampai</label>
                    <input type="date" name="tanggal_mulai_max" id="tanggal_mulai_max" value="{{ request('tanggal_mulai_max') }}"
                        class="w-full px-3 py-2.5 text-xs font-normal border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
                </div>

                <!-- Anggaran Min -->
                <div>
                    <label for="min_anggaran" class="block text-xs font-semibold text-slate-700 mb-1.5">Anggaran Min (Rp)</label>
                    <input type="number" name="min_anggaran" id="min_anggaran" min="0" value="{{ request('min_anggaran') }}" placeholder="0"
                        class="w-full px-3 py-2.5 text-xs font-normal border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
                </div>

                <!-- Anggaran Max -->
                <div>
                    <label for="max_anggaran" class="block text-xs font-semibold text-slate-700 mb-1.5">Anggaran Max (Rp)</label>
                    <input type="number" name="max_anggaran" id="max_anggaran" min="0" value="{{ request('max_anggaran') }}" placeholder="Tanpa batas"
                        class="w-full px-3 py-2.5 text-xs font-normal border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
                </div>

                <!-- Tahun -->
                <div>
                    <label for="tahun" class="block text-xs font-semibold text-slate-700 mb-1.5">Tahun Anggaran</label>
                    <select name="tahun" id="tahun" class="w-full px-3 py-2.5 text-xs font-medium border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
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
                    <label for="archive" class="block text-xs font-semibold text-slate-700 mb-1.5">Status Arsip</label>
                    <select name="archive" id="archive" class="w-full px-3 py-2.5 text-xs font-medium border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
                        <option value="active" {{ request('archive', 'active') == 'active' ? 'selected' : '' }}>Aktif Sahaja</option>
                        <option value="archived" {{ request('archive') == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                        <option value="all" {{ request('archive') == 'all' ? 'selected' : '' }}>Semua Data</option>
                    </select>
                </div>

                <!-- Sorting -->
                <div>
                    <label for="sort" class="block text-xs font-semibold text-slate-700 mb-1.5">Urutkan Data</label>
                    <select name="sort" id="sort" class="w-full px-3 py-2.5 text-xs font-medium border border-slate-300 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none shadow-2xs bg-white text-slate-900">
                        <option value="terbaru" {{ request('sort', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="anggaran_terbesar" {{ request('sort') == 'anggaran_terbesar' ? 'selected' : '' }}>Anggaran Terbesar</option>
                        <option value="anggaran_terkecil" {{ request('sort') == 'anggaran_terkecil' ? 'selected' : '' }}>Anggaran Terkecil</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full py-2.5 px-3 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('kegiatan.index') }}" class="w-full py-2.5 px-3 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition shadow-2xs">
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
            <div class="pt-3.5 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
                <span class="font-bold text-slate-500">Filter Aktif:</span>

                @if (request('search'))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-emerald-50 text-[#14532D] border border-emerald-200">
                        Search: "{{ request('search') }}"
                    </span>
                @endif

                @if (request('status_kegiatan'))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                        Status: {{ request('status_kegiatan') }}
                    </span>
                @endif

                @if (request('bidang_id') && $bidangs->firstWhere('id', request('bidang_id')))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                        Bidang: {{ $bidangs->firstWhere('id', request('bidang_id'))->nama_bidang }}
                    </span>
                @endif

                @if (request('jenis_belanja_id') && $jenisBelanjas->firstWhere('id', request('jenis_belanja_id')))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                        Jenis Belanja: {{ $jenisBelanjas->firstWhere('id', request('jenis_belanja_id'))->nama_jenis_belanja }}
                    </span>
                @endif

                @if (request('spj_status'))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        SPJ: {{ str_replace('_', ' ', request('spj_status')) }}
                    </span>
                @endif

                @if (request('tanggal_mulai_min') || request('tanggal_mulai_max'))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                        Tanggal: {{ request('tanggal_mulai_min') ?? '...' }} s/d {{ request('tanggal_mulai_max') ?? '...' }}
                    </span>
                @endif

                <a href="{{ route('kegiatan.index') }}" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 underline ml-1">
                    Bersihkan Semua
                </a>
            </div>
        @endif
    </div>

    <!-- Table Card & Results Counter -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium">
            <p>
                Menampilkan <span class="font-bold text-slate-900">{{ $kegiatans->firstItem() ?? 0 }}</span>
                sampai <span class="font-bold text-slate-900">{{ $kegiatans->lastItem() ?? 0 }}</span>
                dari <span class="font-bold text-slate-900">{{ $kegiatans->total() }}</span> kegiatan desa.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/90 border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Nama Kegiatan</th>
                        <th class="py-3.5 px-4">Bidang</th>
                        <th class="py-3.5 px-4 text-center">Tahun</th>
                        <th class="py-3.5 px-4 text-right">Anggaran Tetap</th>
                        <th class="py-3.5 px-4 text-center">Status Kegiatan</th>
                        <th class="py-3.5 px-4 text-center">Progress SPJ</th>
                        <th class="py-3.5 px-4 text-center">Arsip</th>
                        <th class="py-3.5 px-4">Dibuat Oleh</th>
                        <th class="py-3.5 px-4 text-center w-72">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-800">
                    @forelse ($kegiatans as $index => $kegiatan)
                        <tr class="hover:bg-slate-50/80 transition-colors {{ $kegiatan->is_archived ? 'bg-slate-50/50 opacity-75' : '' }}">
                            <td class="py-3.5 px-4 text-center font-semibold text-slate-500">
                                {{ $kegiatans->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 max-w-[220px]">
                                <a href="{{ route('kegiatan.show', $kegiatan) }}" class="hover:text-[#166534] transition">
                                    {{ $kegiatan->nama_kegiatan }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 font-medium">{{ $kegiatan->bidang->nama_bidang ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $kegiatan->tahun }}</td>
                            <td class="py-3.5 px-4 text-right font-semibold text-slate-800 whitespace-nowrap">{{ $kegiatan->anggaran !== null ? 'Rp ' . number_format($kegiatan->anggaran, 0, ',', '.') : '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($kegiatan->status_kegiatan === 'Direncanakan')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        Direncanakan
                                    </span>
                                @elseif ($kegiatan->status_kegiatan === 'Berlangsung')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        Berlangsung
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-[#14532D] border border-emerald-200">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <div class="w-14 bg-slate-100 rounded-full h-1.5 overflow-hidden border border-slate-200/60">
                                        @php
                                            $pColor = $kegiatan->progress_spj < 50 ? 'bg-amber-500' : ($kegiatan->progress_spj < 100 ? 'bg-[#1E3A5F]' : 'bg-[#166534]');
                                        @endphp
                                        <div class="{{ $pColor }} h-1.5 rounded-full" style="width: {{ $kegiatan->progress_spj }}%"></div>
                                    </div>
                                    <span class="font-extrabold text-[10px] text-slate-900 min-w-[26px] text-right">{{ $kegiatan->progress_spj }}%</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($kegiatan->is_archived)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        Diarsipkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-[#14532D] border border-emerald-200">
                                        Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">
                                {{ $kegiatan->createdBy->name ?? '-' }}
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap sm:flex-nowrap items-center justify-center gap-1.5">
                                    <a href="{{ route('kegiatan.show', $kegiatan) }}"
                                        class="inline-flex items-center justify-center h-7 px-2.5 text-[11px] font-bold text-white bg-[#1E3A5F] hover:bg-[#172E4D] rounded-lg shadow-2xs transition whitespace-nowrap"
                                        title="Detail">
                                        Detail
                                    </a>
                                    <a href="{{ route('kegiatan.edit', $kegiatan) }}"
                                        class="inline-flex items-center justify-center h-7 px-2.5 text-[11px] font-bold text-[#14532D] bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 rounded-lg transition whitespace-nowrap"
                                        title="Edit">
                                        Edit
                                    </a>
                                    <form action="{{ route('kegiatan.archive', $kegiatan) }}" method="POST" class="contents">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center justify-center h-7 px-2.5 text-[11px] font-bold {{ $kegiatan->is_archived ? 'text-blue-800 bg-blue-50 border border-blue-200 hover:bg-blue-100' : 'text-amber-800 bg-amber-50 border border-amber-200 hover:bg-amber-100' }} rounded-lg transition whitespace-nowrap"
                                            title="{{ $kegiatan->is_archived ? 'Aktifkan Kembali' : 'Arsipkan' }}">
                                            {{ $kegiatan->is_archived ? 'Buka' : 'Arsip' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST" class="contents"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan {{ $kegiatan->nama_kegiatan }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center h-7 px-2.5 text-[11px] font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 rounded-lg transition whitespace-nowrap"
                                            title="Hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-500 text-xs space-y-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <p class="font-extrabold text-slate-800 text-sm">Tidak ada kegiatan yang sesuai dengan pencarian atau filter.</p>
                                <p class="text-slate-500 font-medium">Silakan sesuaikan kriteria pencarian atau tekan tombol di bawah ini untuk mereset seluruh filter.</p>
                                <div class="pt-2">
                                    <a href="{{ route('kegiatan.index') }}" class="inline-flex items-center px-4 py-2.5 bg-[#14532D] text-white text-xs font-bold rounded-xl shadow-xs hover:bg-[#166534] transition">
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
