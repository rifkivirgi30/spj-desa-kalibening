@extends('layouts.app')

@section('title', 'Kelola Akun')

@section('content')
<main class="mx-auto w-full max-w-7xl space-y-4 sm:space-y-6">
    <header class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-gradient-to-br from-[#103d28] via-[#14532D] to-[#1c7040] p-4 text-white shadow-lg shadow-emerald-950/10 sm:p-7">
        <div class="absolute -right-8 -top-14 h-48 w-48 rounded-full border-[24px] border-white/5"></div>
        <div class="relative flex flex-col items-stretch justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[.16em] text-emerald-200">Pengaturan Pengguna</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Kelola Akun</h1>
                <p class="mt-1 text-sm text-emerald-50/85">Kelola informasi akun, kata sandi, dan kode pemulihan.</p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold text-white ring-1 ring-white/20">
                {{ auth()->user()->hasRole('kepala_desa') ? 'Kepala Desa' : (auth()->user()->hasRole('sekretaris_desa') ? 'Sekretaris Desa' : 'Perangkat Desa') }}
            </span>
        </div>
    </header>

    <section class="app-page-card rounded-3xl border bg-white p-4 sm:p-5">
        <div class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Nama</p><p class="mt-1 break-words text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Username</p><p class="mt-1 break-words text-sm font-bold text-slate-900">{{ auth()->user()->username }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5"><p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Kode Pemulihan</p><p class="mt-1 text-sm font-bold {{ auth()->user()->kode_pemulihan ? 'text-emerald-800' : 'text-amber-700' }}">{{ auth()->user()->kode_pemulihan ? 'Sudah dibuat' : 'Belum dibuat' }}</p></div>
        </div>
    </section>

    @if($errors->has('account'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-800" role="alert">{{ $errors->first('account') }}</div>
    @endif

    @if(!auth()->user()->kode_pemulihan)
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-900">Lengkapi pengaturan awal akun dengan membuat kata sandi baru dan kode pemulihan.</div>
    @endif

    @if(!auth()->user()->kode_pemulihan)
    <section class="app-page-card overflow-hidden rounded-3xl border bg-white">
        <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
            <h2 class="text-lg font-extrabold text-slate-900">Pengaturan Keamanan Awal</h2>
            <p class="mt-1 text-sm text-slate-600">Ganti kata sandi awal dan buat kode pemulihan dalam satu langkah.</p>
        </div>
        <form method="POST" action="{{ route('akun.security.setup') }}">
            @csrf @method('PUT')
            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                <div class="sm:col-span-2">
                    <label for="current_password" class="mb-1.5 block text-sm font-bold text-slate-700">Kata Sandi Awal / Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                    @error('current_password')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-bold text-slate-700">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                    <p class="mt-1.5 text-xs text-slate-500">Minimal 12 karakter.</p>
                    @error('password')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-slate-700">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                </div>
                <div>
                    <label for="kode_pemulihan" class="mb-1.5 block text-sm font-bold text-slate-700">Kode Pemulihan</label>
                    <div class="relative">
                        <input id="kode_pemulihan" name="kode_pemulihan" type="password" required minlength="12" maxlength="72" autocomplete="new-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 pr-12 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                        <button type="button" data-toggle-secret="kode_pemulihan" aria-label="Tampilkan kode yang diketik" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-xl text-slate-500 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-800">
                            <svg data-eye-show class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z"/><circle cx="12" cy="12" r="2.75" stroke-width="1.8"/></svg>
                            <svg data-eye-hide class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.9 5.9A10.9 10.9 0 0 1 12 5.75c6.25 0 9.75 6.25 9.75 6.25s-3.5 6.25-9.75 6.25a10 10 0 0 1-3.1-.5"/></svg>
                        </button>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">12 sampai 72 karakter. Simpan di tempat aman.</p>
                    @error('kode_pemulihan')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="kode_pemulihan_confirmation" class="mb-1.5 block text-sm font-bold text-slate-700">Konfirmasi Kode Pemulihan</label>
                    <div class="relative">
                        <input id="kode_pemulihan_confirmation" name="kode_pemulihan_confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 pr-12 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                        <button type="button" data-toggle-secret="kode_pemulihan_confirmation" aria-label="Tampilkan konfirmasi kode yang diketik" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-xl text-slate-500 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-800">
                            <svg data-eye-show class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z"/><circle cx="12" cy="12" r="2.75" stroke-width="1.8"/></svg>
                            <svg data-eye-hide class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.9 5.9A10.9 10.9 0 0 1 12 5.75c6.25 0 9.75 6.25 9.75 6.25s-3.5 6.25-9.75 6.25a10 10 0 0 1-3.1-.5"/></svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="flex justify-end border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:px-6">
                <button class="inline-flex min-h-10 items-center justify-center rounded-xl bg-[#14532D] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#166534]">Simpan Pengaturan Awal</button>
            </div>
        </form>
    </section>
    @else
    <section class="app-page-card overflow-hidden rounded-3xl border bg-white">
        <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
            <h2 class="text-lg font-extrabold text-slate-900">Ganti Kata Sandi</h2>
            <p class="mt-1 text-sm text-slate-600">Masukkan kata sandi saat ini, lalu tentukan kata sandi baru.</p>
        </div>
        <form method="POST" action="{{ route('akun.password.update') }}">
            @csrf @method('PUT')
            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                <div class="sm:col-span-2">
                    <label for="current_password" class="mb-1.5 block text-sm font-bold text-slate-700">Kata Sandi Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                    @error('current_password')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-bold text-slate-700">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                    <p class="mt-1.5 text-xs text-slate-500">Minimal 12 karakter.</p>
                    @error('password')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-slate-700">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                </div>
            </div>
            <div class="flex justify-end border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:px-6">
                <button class="inline-flex min-h-10 items-center justify-center rounded-xl bg-[#14532D] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#166534]">Simpan Kata Sandi</button>
            </div>
        </form>
    </section>

    <details class="app-page-card group overflow-hidden rounded-3xl border bg-white" @if($errors->has('kode_pemulihan') || $errors->has('recovery_current_password')) open @endif>
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 marker:hidden transition hover:bg-slate-50 sm:px-6 [&::-webkit-details-marker]:hidden">
            <span class="flex min-w-0 items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v4h8z" /></svg>
                </span>
                <span class="min-w-0"><span class="block text-base font-extrabold text-slate-900">Kode Pemulihan</span><span class="mt-0.5 block text-xs text-slate-500">{{ auth()->user()->kode_pemulihan ? 'Kode sudah diatur · klik untuk mengganti' : 'Belum diatur · klik untuk membuat' }}</span></span>
            </span>
            <svg class="h-5 w-5 shrink-0 text-slate-500 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" /></svg>
        </summary>
        <div class="border-t border-slate-100 p-5 sm:p-6">
            @if(auth()->user()->kode_pemulihan)
                <p class="mb-4 rounded-xl border border-blue-100 bg-blue-50 p-3.5 text-sm leading-5 text-blue-900">Kode lama tersimpan dengan aman dan tidak dapat ditampilkan kembali. Untuk menggantinya, masukkan kode pemulihan baru di bawah.</p>
            @else
                <p class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-sm leading-5 text-amber-900">Buat kode pemulihan yang berbeda dari kata sandi. Simpan kode tersebut di tempat aman karena sistem tidak dapat menampilkannya kembali setelah disimpan.</p>
            @endif
            <form method="POST" action="{{ route('akun.recovery.update') }}">
                @csrf @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="recovery_current_password" class="mb-1.5 block text-sm font-bold text-slate-700">Kata Sandi Saat Ini</label>
                        <input id="recovery_current_password" name="recovery_current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                        @error('recovery_current_password')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="kode_pemulihan" class="mb-1.5 block text-sm font-bold text-slate-700">{{ auth()->user()->kode_pemulihan ? 'Kode Pemulihan Baru' : 'Kode Pemulihan' }}</label>
                        <div class="relative">
                            <input id="kode_pemulihan" name="kode_pemulihan" type="password" required minlength="12" maxlength="72" autocomplete="new-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 pr-12 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                            <button type="button" data-toggle-secret="kode_pemulihan" aria-label="Tampilkan kode yang diketik" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-xl text-slate-500 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-800">
                                <svg data-eye-show class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z"/><circle cx="12" cy="12" r="2.75" stroke-width="1.8"/></svg>
                                <svg data-eye-hide class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.9 5.9A10.9 10.9 0 0 1 12 5.75c6.25 0 9.75 6.25 9.75 6.25s-3.5 6.25-9.75 6.25a10 10 0 0 1-3.1-.5"/></svg>
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">12 sampai 72 karakter.</p>
                        @error('kode_pemulihan')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="kode_pemulihan_confirmation" class="mb-1.5 block text-sm font-bold text-slate-700">Konfirmasi Kode Pemulihan</label>
                        <div class="relative">
                            <input id="kode_pemulihan_confirmation" name="kode_pemulihan_confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 pr-12 text-sm focus:border-emerald-800 focus:ring-emerald-800">
                            <button type="button" data-toggle-secret="kode_pemulihan_confirmation" aria-label="Tampilkan konfirmasi kode yang diketik" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-xl text-slate-500 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-800">
                                <svg data-eye-show class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z"/><circle cx="12" cy="12" r="2.75" stroke-width="1.8"/></svg>
                                <svg data-eye-hide class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.9 5.9A10.9 10.9 0 0 1 12 5.75c6.25 0 9.75 6.25 9.75 6.25s-3.5 6.25-9.75 6.25a10 10 0 0 1-3.1-.5"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex justify-end border-t border-slate-100 pt-4">
                    <button class="inline-flex min-h-10 items-center justify-center rounded-xl bg-[#14532D] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#166534]">Simpan Kode Pemulihan</button>
                </div>
            </form>
        </div>
    </details>
    @endif

    @if($canManageAccounts)
        <section class="app-page-card overflow-hidden rounded-3xl border bg-white">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 p-5 sm:px-6">
                <span class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14"/></svg></span>
                    <span><span class="block text-base font-extrabold text-slate-900">Tambah Akun</span><span class="mt-0.5 block text-xs text-slate-500">Buat akun baru dan tentukan role pengguna.</span></span>
                </span>
            </div>
            <form method="POST" action="{{ route('akun.store') }}">
                @csrf
                <div class="space-y-5 p-5 sm:p-6">
                    <div class="space-y-4">
                        <h3 class="border-b border-slate-100 pb-2 text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Akun</h3>
                        <div>
                            <label for="username" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Username <span class="text-rose-500">*</span></label>
                            <input id="username" name="username" value="{{ old('username') }}" maxlength="20" required autocomplete="off" placeholder="Contoh: perangkat01" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800 @error('username') border-rose-400 bg-rose-50/40 @enderror">
                            @error('username')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Nama Pengguna <span class="text-rose-500">*</span></label>
                                <input id="name" name="name" value="{{ old('name') }}" maxlength="255" required placeholder="Nama lengkap" class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800 @error('name') border-rose-400 bg-rose-50/40 @enderror">
                                @error('name')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="role" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Role <span class="text-rose-500">*</span></label>
                                <select id="role" name="role" required class="w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-800 focus:ring-emerald-800 @error('role') border-rose-400 bg-rose-50/40 @enderror">
                                    <option value="">Pilih role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role }}" @selected(old('role') === $role)>{{ match($role) {'perangkat_desa' => 'Perangkat Desa', 'sekretaris_desa' => 'Sekretaris Desa', 'kepala_desa' => 'Kepala Desa'} }}</option>
                                    @endforeach
                                </select>
                                @error('role')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="rounded-xl border border-blue-100 bg-blue-50 p-3.5 text-sm leading-5 text-blue-900">Sistem membuat kata sandi awal secara otomatis. Sampaikan kepada pengguna; saat login pertama, pengguna wajib mengganti kata sandi dan membuat kode pemulihan.</div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-200 bg-slate-50/80 px-5 py-4 sm:px-6">
                    <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-[#14532D] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#166534]"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg>Buat Akun</button>
                </div>
            </form>

            @if (session('temporary_password'))
                <div class="border-t border-amber-200 bg-amber-50 p-5 sm:p-6" role="alert">
                    <h3 class="font-bold text-amber-950">{{ session('temporary_password.message') }}</h3>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-xl border border-amber-200 bg-white p-3.5"><p class="text-xs font-semibold text-amber-800">Username</p><p class="mt-1 break-all font-bold text-slate-900">{{ session('temporary_password.username') }}</p></div>
                        <div class="rounded-xl border border-amber-200 bg-white p-3.5"><p class="text-xs font-semibold text-amber-800">Kata sandi awal</p><code class="mt-1 block break-all font-mono text-base font-extrabold tracking-wide text-slate-900">{{ session('temporary_password.password') }}</code></div>
                    </div>
                    <p class="mt-3 text-xs leading-5 text-amber-900">Sampaikan langsung kepada pemilik akun. Kata sandi ini hanya ditampilkan setelah akun dibuat.</p>
                </div>
            @endif
        </section>

        <section class="app-page-card overflow-hidden rounded-3xl border bg-white">
            <div class="flex flex-col gap-1 border-b border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div><h2 class="text-lg font-extrabold text-slate-900">Daftar Akun</h2><p class="mt-0.5 text-xs text-slate-500">Ubah identitas akun atau hapus akun pengguna.</p></div>
                <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-slate-700 ring-1 ring-slate-200">{{ $users->count() }} akun</span>
            </div>
            <div class="space-y-3 p-3 md:hidden">
                @forelse($users as $user)
                    <article class="space-y-3 rounded-xl border border-slate-200 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0"><h3 class="break-words font-bold text-slate-900">{{ $user->name }}</h3><p class="mt-1 break-all text-sm text-slate-500">{{ $user->username }}</p></div>
                            <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ match($user->role) {'perangkat_desa' => 'Perangkat Desa', 'sekretaris_desa' => 'Sekretaris Desa', 'kepala_desa' => 'Kepala Desa', default => $user->role} }}</span>
                        </div>
                        <div class="grid w-fit grid-cols-[4rem_4rem] gap-2 border-t border-slate-100 pt-3">
                            <a href="{{ route('akun.edit', $user) }}" class="inline-flex min-h-9 w-16 items-center justify-center rounded-lg border border-slate-300 bg-white px-2 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50">Ubah</a>
                            @if(!$user->is(auth()->user()))
                                <form method="POST" action="{{ route('akun.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->username }}? Akun tidak dapat dipulihkan setelah dihapus.')">@csrf @method('DELETE')<button class="inline-flex min-h-9 w-16 items-center justify-center rounded-lg border border-rose-200 bg-white px-2 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-50">Hapus</button></form>
                            @else
                                <span class="inline-flex min-h-9 w-16 items-center justify-center rounded-lg bg-slate-100 px-1 py-2 text-center text-[11px] font-semibold leading-tight text-slate-600">Akun Anda</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="rounded-xl bg-slate-50 p-4 text-center text-sm text-slate-500">Belum ada akun pengguna.</p>
                @endforelse
            </div>
            <div class="hidden overflow-x-auto md:block"><table class="w-full min-w-[760px] table-fixed border-collapse text-left text-sm">
                <colgroup><col class="w-[30%]"><col class="w-[25%]"><col class="w-[25%]"><col class="w-[20%]"></colgroup>
                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-600"><tr><th class="border-b border-r border-slate-200 p-4 last:border-r-0">Nama Pengguna</th><th class="border-b border-r border-slate-200 p-4 last:border-r-0">Username</th><th class="border-b border-r border-slate-200 p-4 last:border-r-0">Role</th><th class="border-b border-r border-slate-200 p-4 text-center last:border-r-0">Aksi</th></tr></thead><tbody>
                @forelse($users as $user)
                    <tr class="align-middle transition hover:bg-slate-50"><td class="break-words border-b border-r border-slate-200 p-4 font-semibold text-slate-900 last:border-r-0">{{ $user->name }}</td><td class="break-all border-b border-r border-slate-200 p-4 text-slate-600 last:border-r-0">{{ $user->username }}</td><td class="border-b border-r border-slate-200 p-4 last:border-r-0"><span class="inline-flex max-w-full rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ match($user->role) {'perangkat_desa' => 'Perangkat Desa', 'sekretaris_desa' => 'Sekretaris Desa', 'kepala_desa' => 'Kepala Desa', default => $user->role} }}</span></td><td class="border-b border-r border-slate-200 p-2 last:border-r-0"><div class="grid grid-cols-[4rem_4rem] justify-center gap-2"><a href="{{ route('akun.edit', $user) }}" class="inline-flex min-h-9 w-16 items-center justify-center rounded-lg border border-slate-300 bg-white px-2 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50">Ubah</a>
                        @if(!$user->is(auth()->user()))<form method="POST" action="{{ route('akun.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->username }}? Akun tidak dapat dipulihkan setelah dihapus.')">@csrf @method('DELETE')<button class="inline-flex min-h-9 w-16 items-center justify-center rounded-lg border border-rose-200 bg-white px-2 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-50">Hapus</button></form>@else<span class="inline-flex min-h-9 w-16 items-center justify-center rounded-lg bg-slate-100 px-1 py-2 text-center text-[11px] font-semibold leading-tight text-slate-600">Akun Anda</span>@endif
                    </div></td></tr>
                @empty
                    <tr><td colspan="4" class="border-b border-slate-200 p-12 text-center text-sm text-slate-500">Belum ada akun pengguna.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>
    @endif
</main>

<script>
    document.querySelectorAll('[data-toggle-secret]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.toggleSecret);
            if (!input) return;
            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(reveal));
            button.setAttribute('aria-label', reveal ? 'Sembunyikan kode yang diketik' : 'Tampilkan kode yang diketik');
            button.querySelector('[data-eye-show]')?.classList.toggle('hidden', reveal);
            button.querySelector('[data-eye-hide]')?.classList.toggle('hidden', !reveal);
        });
    });
</script>
@endsection
