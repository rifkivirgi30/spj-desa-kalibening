<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=20261125-2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=20261125-2">
    <title>Lupa Kata Sandi - Sistem Pengelolaan Dokumen Surat Pertanggungjawaban Kegiatan Desa Kalibening</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 p-4 font-sans text-slate-800">
    <main class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="h-1.5 bg-[#14532D]"></div>
        <div class="p-5 sm:p-8">
            <a href="{{ route('login') }}" class="inline-flex min-h-10 items-center rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-50">&larr; Kembali ke Login</a>

            @if(!$recoveryVerified)
                <div class="mt-6 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v4h8z"/></svg></span>
                    <div><p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Langkah 1 dari 2</p><h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Verifikasi Akun</h1></div>
                </div>
                <p class="mt-3 text-sm leading-6 text-slate-600">Masukkan username dan kode pemulihan. Form untuk membuat kata sandi baru akan muncul setelah data ini cocok.</p>

                @if($errors->has('username'))<div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-sm text-rose-800" role="alert">{{ $errors->first('username') }}</div>@endif
                @error('kode_pemulihan')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror

                <form method="POST" action="{{ route('password.recovery.verify') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-bold text-slate-700">Username</label>
                        <input id="username" name="username" value="{{ old('username') }}" required maxlength="20" autocomplete="username" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm outline-none transition focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800">
                    </div>
                    <div>
                        <label for="kode_pemulihan" class="mb-1.5 block text-sm font-bold text-slate-700">Kode Pemulihan</label>
                        <div class="relative">
                            <input id="kode_pemulihan" name="kode_pemulihan" type="password" required minlength="12" maxlength="72" autocomplete="off" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 pr-12 text-sm shadow-sm outline-none transition focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800">
                            <button type="button" id="toggle-recovery-code" aria-label="Tampilkan kode pemulihan yang diketik" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-xl text-slate-500 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-800">
                                <svg id="recovery-eye-show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z"/><circle cx="12" cy="12" r="2.75" stroke-width="1.8"/></svg>
                                <svg id="recovery-eye-hide" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.9 5.9A10.9 10.9 0 0 1 12 5.75c6.25 0 9.75 6.25 9.75 6.25s-3.5 6.25-9.75 6.25a10 10 0 0 1-3.1-.5"/></svg>
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">Masukkan kode yang dibuat saat pengaturan awal akun.</p>
                    </div>
                    <button class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#14532D] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#166534]">Verifikasi Kode Pemulihan</button>
                </form>
                <p class="mt-5 border-t border-slate-100 pt-4 text-xs leading-5 text-slate-500">Jika kata sandi dan kode pemulihan sama-sama terlupa, hubungi Admin Sistem untuk menghapus dan membuat ulang akun.</p>
            @else
                <div class="mt-6 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6"/></svg></span>
                    <div><p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Langkah 2 dari 2</p><h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Buat Kata Sandi Baru</h1></div>
                </div>
                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-900">Kode pemulihan terverifikasi untuk username <strong>{{ $recoveryUsername }}</strong>.</div>
                <p class="mt-3 text-sm leading-6 text-slate-600">Verifikasi berlaku selama 10 menit. Tentukan kata sandi baru untuk menyelesaikan pemulihan akun.</p>

                @error('password')<div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-sm text-rose-800" role="alert">{{ $message }}</div>@enderror

                <form method="POST" action="{{ route('password.recovery.reset') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-bold text-slate-700">Kata Sandi Baru</label>
                        <input id="password" name="password" type="password" required minlength="12" maxlength="255" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm outline-none transition focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800">
                        <p class="mt-1.5 text-xs text-slate-500">Minimal 12 karakter dan harus berbeda dari kode pemulihan.</p>
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-slate-700">Konfirmasi Kata Sandi Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" maxlength="255" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm outline-none transition focus:border-emerald-800 focus:ring-2 focus:ring-emerald-800">
                    </div>
                    <button class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#14532D] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#166534]">Simpan Kata Sandi Baru</button>
                </form>
                <form method="POST" action="{{ route('password.recovery.cancel') }}" class="mt-3">
                    @csrf
                    <button class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">Batalkan dan Mulai Ulang</button>
                </form>
            @endif
        </div>
    </main>

    <script>
        (() => {
            const input = document.getElementById('kode_pemulihan');
            const button = document.getElementById('toggle-recovery-code');
            const showIcon = document.getElementById('recovery-eye-show');
            const hideIcon = document.getElementById('recovery-eye-hide');
            if (!input || !button || !showIcon || !hideIcon) return;

            button.addEventListener('click', () => {
                const reveal = input.type === 'password';
                input.type = reveal ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(reveal));
                button.setAttribute('aria-label', reveal ? 'Sembunyikan kode pemulihan yang diketik' : 'Tampilkan kode pemulihan yang diketik');
                showIcon.classList.toggle('hidden', reveal);
                hideIcon.classList.toggle('hidden', !reveal);
            });
        })();
    </script>
</body>
</html>
