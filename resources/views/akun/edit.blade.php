@extends('layouts.app')

@section('title', 'Ubah Akun')

@section('content')
<main class="mx-auto w-full max-w-5xl space-y-4 sm:space-y-6">
    <header class="app-page-card overflow-hidden rounded-3xl border bg-gradient-to-br from-white via-white to-emerald-50/70 p-5 sm:p-7">
        <a href="{{ route('akun.index') }}" class="app-back-link">&larr; Kelola Akun</a>
        <div class="mt-4">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Ubah Akun</h1>
            <p class="mt-1 text-sm text-slate-600">Perbarui nama atau username akun. Role akun tidak dapat diubah.</p>
        </div>
    </header>

    <section class="app-page-card rounded-3xl border bg-white p-5 sm:p-7">
        <form method="POST" action="{{ route('akun.update', $user) }}" class="space-y-5">
            @csrf @method('PUT')
            <div><label for="name" class="mb-1.5 block text-sm font-bold text-slate-700">Nama</label><input id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required class="w-full rounded-xl border border-slate-400">@error('name')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <div><label for="username" class="mb-1.5 block text-sm font-bold text-slate-700">Username</label><input id="username" name="username" value="{{ old('username', $user->username) }}" maxlength="20" required class="w-full rounded-xl border border-slate-400" autocomplete="off">@error('username')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <div><span class="mb-1.5 block text-sm font-bold text-slate-700">Role</span><div class="rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-3 text-sm font-semibold text-slate-700">{{ match($user->role) {'perangkat_desa' => 'Perangkat Desa', 'sekretaris_desa' => 'Sekretaris Desa', 'kepala_desa' => 'Kepala Desa', default => $user->role} }}</div></div>
            <div class="flex flex-wrap gap-2 pt-2"><button class="rounded-xl bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900">Simpan Perubahan</button><a href="{{ route('akun.index') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Batal</a></div>
        </form>
    </section>
</main>
@endsection
