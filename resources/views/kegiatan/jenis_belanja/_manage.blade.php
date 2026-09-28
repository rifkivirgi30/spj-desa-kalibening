    <!-- Form Alokasi Jenis Belanja Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs space-y-4">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#14532D] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Alokasi Jenis Belanja Baru
        </h3>

        @if ($availableJenisBelanjas->isNotEmpty())
            <form action="{{ route('kegiatan.jenis-belanja.store', $kegiatan) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                @csrf
                <div class="flex-grow">
                    <label for="jenis_belanja_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Jenis Belanja <span class="text-red-500">*</span></label>
                    <select name="jenis_belanja_id" id="jenis_belanja_id" required
                        class="w-full px-3.5 py-2.5 text-xs font-medium border rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none transition-all shadow-2xs text-slate-900 @error('jenis_belanja_id') border-red-500 bg-red-50/50 @else border-slate-300 bg-white @enderror">
                        <option value="">-- Pilih Jenis Belanja Tersedia --</option>
                        @foreach ($availableJenisBelanjas as $jb)
                            <option value="{{ $jb->id }}">
                                {{ $jb->kode_jenis_belanja ? '[' . $jb->kode_jenis_belanja . '] ' : '' }}{{ $jb->nama_jenis_belanja }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition whitespace-nowrap">
                    + Tambah Jenis Belanja
                </button>
            </form>
        @else
            <p class="text-xs font-semibold text-[#14532D] bg-emerald-50/70 p-3.5 rounded-xl border border-emerald-200/80">
                Seluruh Jenis Belanja yang terdaftar pada sistem sudah dialokasikan ke kegiatan ini.
            </p>
        @endif
    </div>

    <div class="space-y-4">

        @forelse ($kegiatan->kegiatanJenisBelanjas as $allocation)
            @include('kegiatan.checklist._allocation', ['showAllocationDelete' => true])
        @empty
            <div class="bg-white p-8 rounded-2xl border border-slate-200/90 shadow-xs text-center space-y-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <p class="text-xs font-extrabold text-slate-800 text-sm">Belum ada Jenis Belanja yang dialokasikan pada kegiatan desa ini.</p>
                <p class="text-xs text-slate-500 max-w-md mx-auto font-medium">Pilih Jenis Belanja pada form di atas untuk memulai alokasi dan membuat checklist SPJ secara otomatis.</p>
            </div>
        @endforelse
    </div>
