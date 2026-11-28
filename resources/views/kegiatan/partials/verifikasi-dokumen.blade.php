@php
    $verificationKind = ($isRealisasi ?? false) ? 'realisasi' : 'dokumen';
    $verifikasiErrorBag = $errors->getBag('verifikasi_'.$verificationKind.'_'.$dokumen->id);
    $statusField = 'status_validasi_'.$verificationKind.'_'.$dokumen->id;
    $noteField = 'catatan_validasi_'.$verificationKind.'_'.$dokumen->id;
    $verificationRoute = $verificationKind === 'realisasi' ? 'tahapan-spj.realisasi.verify' : 'tahapan-spj.verify';
@endphp
<form id="form-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}" method="POST" action="{{ route($verificationRoute, [$kegiatan, $tahap, $dokumen]) }}" class="space-y-3 rounded-2xl border border-blue-200 bg-gradient-to-br from-blue-50/80 to-white p-4">@csrf
    <label for="status-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}" class="block text-sm font-bold text-slate-800">Hasil validasi Sekdes</label>
    <select id="status-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}" name="{{ $statusField }}" required class="w-full rounded-xl border-slate-300 bg-white text-sm"><option value="">Pilih hasil validasi</option><option value="lolos_verifikasi" @selected(old($statusField) === 'lolos_verifikasi')>Valid</option><option value="perlu_perbaikan" @selected(old($statusField) === 'perlu_perbaikan')>Perlu perbaikan</option></select>
    @if($verifikasiErrorBag->has($statusField))<p class="text-xs font-semibold text-rose-700">{{ $verifikasiErrorBag->first($statusField) }}</p>@endif
    <div id="catatan-perbaikan-wrapper-{{ $verificationKind }}-{{ $dokumen->id }}" class="space-y-1.5 @if(old($statusField) !== 'perlu_perbaikan') hidden @endif">
        <label for="catatan-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}" class="block text-xs font-semibold text-slate-700">Catatan perbaikan <span class="font-normal text-rose-700">(wajib)</span></label>
        <textarea id="catatan-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}" name="{{ $noteField }}" rows="3" @if(old($statusField) === 'perlu_perbaikan') required @endif class="w-full rounded-xl border-slate-300 bg-white text-sm" placeholder="Tuliskan bagian berkas yang perlu diperbaiki">{{ old($noteField) }}</textarea>
        @if($verifikasiErrorBag->has($noteField))<p class="text-xs font-semibold text-rose-700">{{ $verifikasiErrorBag->first($noteField) }}</p>@endif
    </div>
    <button id="simpan-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}" disabled class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-xl bg-blue-800 px-4 py-2.5 text-sm font-bold text-white opacity-50 transition enabled:cursor-pointer enabled:opacity-100 enabled:hover:bg-blue-900 sm:w-auto">Simpan Hasil Validasi</button>
</form>
<script>
    (() => {
        const form = document.getElementById('form-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}');
        const status = document.getElementById('status-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}');
        const note = document.getElementById('catatan-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}');
        const noteWrapper = document.getElementById('catatan-perbaikan-wrapper-{{ $verificationKind }}-{{ $dokumen->id }}');
        const button = document.getElementById('simpan-verifikasi-{{ $verificationKind }}-{{ $dokumen->id }}');
        if (!form || !status || !note || !noteWrapper || !button) return;

        const updateButtonState = () => {
            const noteIsRequired = status.value === 'perlu_perbaikan';
            noteWrapper.classList.toggle('hidden', !noteIsRequired);
            note.required = noteIsRequired;
            if (!noteIsRequired) note.value = '';
            button.disabled = !status.value || (noteIsRequired && !note.value.trim());
        };

        status.addEventListener('change', updateButtonState);
        note.addEventListener('input', updateButtonState);
        updateButtonState();
    })();
</script>
