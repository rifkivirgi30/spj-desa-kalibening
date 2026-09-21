<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gov: {
                            deep: '#14532D',
                            primary: '#166534',
                            emerald: '#15803D',
                            navy: '#1E3A5F',
                            bg: '#F8FAFC',
                            card: '#FFFFFF',
                            border: '#E2E8F0',
                        }
                    },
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
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col selection:bg-emerald-100 selection:text-emerald-900">
    <!-- Top Decorative Gov Line -->
    <div class="h-1.5 bg-[#14532D] w-full"></div>

    <!-- Header / Navbar -->
    <header class="bg-white border-b border-slate-200/90 shadow-[0_1px_3px_0_rgba(15,23,42,0.03)] sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <!-- Branding & Primary Nav -->
                <div class="flex items-center space-x-6 sm:space-x-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-[#14532D] text-white font-extrabold text-sm shadow-sm ring-1 ring-black/5 group-hover:bg-[#166534] transition">
                            SPJ
                        </div>
                        <div>
                            <div class="flex items-center space-x-1.5">
                                <h1 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none tracking-tight">
                                    Sistem Arsip & Monitoring SPJ
                                </h1>
                            </div>
                            <p class="text-[10px] font-bold text-[#166534] tracking-widest uppercase mt-0.5">
                                Desa Kalibening
                            </p>
                        </div>
                    </a>

                    @auth
                        <nav class="hidden md:flex items-center space-x-1.5 pl-6 border-l border-slate-200">
                            <a href="{{ route('dashboard') }}"
                                class="px-3.5 py-2 text-xs font-semibold rounded-lg transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-[#14532D] font-bold ring-1 ring-emerald-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('kegiatan.index') }}"
                                class="px-3.5 py-2 text-xs font-semibold rounded-lg transition-all duration-150 {{ request()->routeIs('kegiatan.*') ? 'bg-emerald-50 text-[#14532D] font-bold ring-1 ring-emerald-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Kegiatan Desa
                            </a>
                            <div class="relative group">
                                <button type="button" class="inline-flex items-center px-3.5 py-2 text-xs font-semibold rounded-lg transition-all duration-150 text-slate-600 hover:text-slate-900 hover:bg-slate-50 {{ request()->routeIs('master.*') ? 'bg-emerald-50 text-[#14532D] font-bold ring-1 ring-emerald-200/80' : '' }}">
                                    <span>Master Data</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1 text-slate-400 group-hover:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div class="absolute left-0 mt-1.5 w-52 bg-white rounded-xl shadow-lg border border-slate-200/90 py-1.5 hidden group-hover:block z-50 transition-all duration-150">
                                    <a href="{{ route('master.bidang.index') }}" class="block px-4 py-2.5 text-xs text-slate-700 hover:bg-emerald-50 hover:text-[#14532D] font-medium transition">
                                        Master Bidang
                                    </a>
                                    <a href="{{ route('master.jenis-belanja.index') }}" class="block px-4 py-2.5 text-xs text-slate-700 hover:bg-emerald-50 hover:text-[#14532D] font-medium transition">
                                        Master Jenis Belanja
                                    </a>
                                    <a href="{{ route('master.template-kelengkapan.index') }}" class="block px-4 py-2.5 text-xs text-slate-700 hover:bg-emerald-50 hover:text-[#14532D] font-medium transition">
                                        Template Kelengkapan
                                    </a>
                                </div>
                            </div>
                        </nav>
                    @endauth
                </div>

                <!-- User Profile & Actions -->
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="flex items-center space-x-3 border-r border-slate-200 pr-4 hidden sm:flex">
                            <div class="w-8 h-8 rounded-full bg-[#1E3A5F] text-white flex items-center justify-center font-bold text-xs ring-2 ring-slate-100 shadow-2xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-bold text-slate-900 leading-tight">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] font-semibold text-[#166534] mt-0.5">{{ Auth::user()->jabatan ?? 'Perangkat Desa' }}</p>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center px-3 py-1.5 border border-slate-300/90 text-xs font-semibold rounded-lg text-slate-700 bg-white hover:bg-slate-50 hover:text-slate-900 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-[#166534] transition shadow-2xs">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Bar -->
        @auth
            <div class="md:hidden border-t border-slate-200 px-4 py-2.5 bg-slate-50/80 flex flex-wrap gap-2 text-xs">
                <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold shadow-2xs">Dashboard</a>
                <a href="{{ route('kegiatan.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold shadow-2xs">Kegiatan Desa</a>
                <a href="{{ route('master.bidang.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold shadow-2xs">Bidang</a>
                <a href="{{ route('master.jenis-belanja.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold shadow-2xs">Jenis Belanja</a>
                <a href="{{ route('master.template-kelengkapan.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold shadow-2xs">Template</a>
            </div>
        @endauth
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200/90 text-[#14532D] text-xs font-semibold rounded-xl shadow-2xs flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#166534] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold rounded-xl shadow-2xs flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-rose-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500 font-medium">
        <div class="max-w-7xl mx-auto px-4 space-y-1">
            <p class="font-semibold text-slate-700">&copy; {{ date('Y') }} Pemerintah Desa Kalibening</p>
            <p class="text-[11px] text-slate-400">Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening — Panel Administrasi Resmi</p>
        </div>
    </footer>
</body>
</html>

