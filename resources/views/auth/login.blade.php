<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background-color: #F8FAFC;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-emerald-100 selection:text-emerald-900">
    <!-- Top Gov Line -->
    <div class="h-1.5 bg-[#14532D] w-full"></div>

    <div class="flex-grow flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200/90 p-6 sm:p-8 space-y-6">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#14532D] text-white font-extrabold text-xl shadow-md mb-4 ring-4 ring-emerald-50">
                    SPJ
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-snug tracking-tight">
                    Sistem Arsip & Monitoring SPJ
                </h1>
                <p class="text-xs font-bold text-[#166534] tracking-wider uppercase mt-1">
                    Pemerintah Desa Kalibening
                </p>
                <p class="text-xs text-slate-500 mt-2">
                    Silakan masuk dengan email dan password akun Anda.
                </p>
            </div>

            @if (session('status'))
                <div class="p-3 bg-emerald-50 border border-emerald-200 text-[#14532D] text-xs font-semibold rounded-xl">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-3.5 py-2.5 text-xs font-normal border rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none transition shadow-2xs @error('email') border-rose-400 bg-rose-50/50 @else border-slate-300 bg-white @enderror"
                        placeholder="contoh@gmail.com">
                    @error('email')
                        <p class="text-[11px] text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" id="password" required
                        class="w-full px-3.5 py-2.5 text-xs font-normal border rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent outline-none transition shadow-2xs @error('password') border-rose-400 bg-rose-50/50 @else border-slate-300 bg-white @enderror"
                        placeholder="••••••••">
                    @error('password')
                        <p class="text-[11px] text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#166534] focus:ring-[#166534] mr-2 h-4 w-4">
                        <span class="font-medium">Ingat Saya</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3 px-4 bg-[#14532D] hover:bg-[#166534] text-white text-xs font-bold rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-[#166534] focus:ring-offset-2 transition">
                        Masuk ke Panel Administrasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer class="text-center py-6 text-xs text-slate-400 font-medium">
        &copy; {{ date('Y') }} Pemerintah Desa Kalibening — Panel Administrasi Resmi
    </footer>
</body>
</html>

