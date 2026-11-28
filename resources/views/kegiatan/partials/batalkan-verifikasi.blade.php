@php($cancelRoute = ($isRealisasi ?? false) ? 'tahapan-spj.realisasi.verify.cancel' : 'tahapan-spj.verify.cancel')
<form method="POST" action="{{ route($cancelRoute, [$kegiatan, $tahap, $dokumen]) }}" onsubmit="return confirm('Batalkan hasil validasi untuk PDF ini? PDF akan kembali menunggu validasi Sekdes.')">
    @csrf
    <button class="inline-flex min-h-10 items-center justify-center rounded-xl border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-100">Batalkan Validasi Sekdes</button>
</form>
