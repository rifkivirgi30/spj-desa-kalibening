@extends('layouts.app')

@section('title', 'Tambah Template Dokumen')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- ── Header ── --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
        {{-- Gov accent line --}}
        <div class="absolute top-0 left-0 right-0 h-1 bg-[#14532D]"></div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Template Dokumen</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 font-medium">Tambahkan item kelengkapan dokumen standar untuk jenis belanja tertentu.</p>
            </div>
            <a href="{{ route('master.template-kelengkapan.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-2 rounded-xl transition whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- ── Form Card ── --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <form action="{{ route('master.template-kelengkapan.store') }}" method="POST" id="form-create-template">
            @csrf

            <div class="p-6 sm:p-8 space-y-5">

                {{-- 1. Jenis Belanja --}}
                <div>
                    <label for="jenis_belanja_id"
                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jenis Belanja <span class="text-rose-500">*</span>
                    </label>
                    <select name="jenis_belanja_id" id="jenis_belanja_id" required
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all
                               focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D]
                               @error('jenis_belanja_id') border-rose-400 bg-rose-50/40 @else border-slate-300 bg-white @enderror">
                        <option value="">— Pilih Jenis Belanja —</option>
                        @foreach ($jenisBelanjas as $jb)
                            <option value="{{ $jb->id }}"
                                {{ old('jenis_belanja_id', $selectedJenisBelanjaId) == $jb->id ? 'selected' : '' }}>
                                {{ $jb->nama_jenis_belanja }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_belanja_id')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 2. Nama Dokumen --}}
                <div>
                    <label for="nama_dokumen"
                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Dokumen Standar <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nama_dokumen" id="nama_dokumen"
                        value="{{ old('nama_dokumen') }}" required
                        placeholder="Contoh: Nota Pembelian, Kuitansi, RAB"
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all
                               focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D]
                               @error('nama_dokumen') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror">
                    @error('nama_dokumen')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 3. No Urut Tampilan --}}
                <div>
                    <label for="urutan"
                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        No Urut Tampilan <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="urutan" id="urutan"
                        value="{{ old('urutan', 1) }}" min="1" required
                        class="w-full sm:w-32 px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all
                               focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D]
                               @error('urutan') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror">
                    @error('urutan')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-slate-500 mt-1.5 font-medium" id="urutan-hint">
                        Menentukan posisi dokumen dalam daftar template untuk jenis belanja yang dipilih. Nomor otomatis diisi berdasarkan urutan terbesar yang sudah ada.
                    </p>
                </div>

                {{-- 4. Keterangan Dokumen --}}
                <div>
                    <label for="deskripsi"
                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Keterangan Dokumen
                        <span class="text-[10px] font-medium text-slate-400 normal-case tracking-normal ml-1">(opsional)</span>
                    </label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                        placeholder="Petunjuk spesifik mengenai jenis dokumen ini..."
                        class="w-full px-3.5 py-2.5 text-sm border rounded-xl outline-none transition-all resize-none
                               focus:ring-2 focus:ring-[#14532D] focus:border-[#14532D]
                               @error('deskripsi') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 5. Status Wajib --}}
                <div class="py-1">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="is_wajib" value="1"
                            {{ old('is_wajib', 1) ? 'checked' : '' }}
                            class="rounded border-slate-300 text-[#14532D] focus:ring-[#14532D] h-4 w-4 cursor-pointer">
                        <span class="text-xs font-semibold text-slate-700">
                            Dokumen ini bersifat <span class="text-rose-600 font-bold">WAJIB</span> disertakan pada SPJ
                        </span>
                    </label>
                    @error('is_wajib')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

            </div>{{-- /p-6 --}}

            {{-- ── Form Actions ── --}}
            <div class="flex items-center justify-end gap-3 px-6 sm:px-8 py-4 bg-slate-50/80 border-t border-slate-200">
                <a href="{{ route('master.template-kelengkapan.index') }}"
                    class="inline-flex items-center justify-center h-9 px-5 text-xs font-bold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition whitespace-nowrap">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center h-9 px-5 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-xs transition focus:outline-none focus:ring-2 focus:ring-[#166534] whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Template Dokumen
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── No-Urut Auto-fill Script ── --}}
{{-- Data: max urutan per jenis_belanja_id, di-embed langsung dari Blade --}}
<script>
(function () {
    // Build map: jenis_belanja_id -> next urutan (max existing + 1)
    // Data dikumpulkan dari relasi yang di-lazy-load saat Blade me-render.
    var nextUrutanMap = {
        @foreach ($jenisBelanjas as $jb)
        "{{ $jb->id }}": {{ ($jb->templateKelengkapans()->max('urutan') ?? 0) + 1 }},
        @endforeach
    };

    var selectEl   = document.getElementById('jenis_belanja_id');
    var urutanEl   = document.getElementById('urutan');
    var hintEl     = document.getElementById('urutan-hint');
    var userEdited = false;

    // Detect if old() value came back (validation fail), skip auto-fill
    var hasOldUrutan = {{ old('urutan') ? 'true' : 'false' }};

    function updateUrutan(jbId, force) {
        if (hasOldUrutan && !force) return; // respect old() after validation
        if (userEdited && !force)  return; // respect manual edit
        if (!jbId) {
            urutanEl.value = 1;
            hintEl.textContent = 'Menentukan posisi dokumen dalam daftar template untuk jenis belanja yang dipilih. Pilih jenis belanja untuk mengisi nomor urut otomatis.';
            return;
        }
        var next = nextUrutanMap[jbId];
        if (next !== undefined) {
            urutanEl.value = next;
            hintEl.textContent = 'Nomor otomatis: urutan ke-' + next + ' untuk jenis belanja ini. Anda dapat mengubahnya secara manual.';
        }
    }

    // Auto-fill on page load for pre-selected jenis belanja
    var initId = selectEl.value;
    if (initId && !hasOldUrutan) {
        updateUrutan(initId, true);
    }

    // Auto-fill when select changes
    selectEl.addEventListener('change', function () {
        userEdited = false; // reset on new selection
        hasOldUrutan = false;
        updateUrutan(this.value, true);
    });

    // Track if user manually edits urutan
    urutanEl.addEventListener('input', function () {
        userEdited = true;
    });
})();
</script>
@endsection
