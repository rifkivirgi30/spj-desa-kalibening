<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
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

        #anggaran_awal::-webkit-inner-spin-button,
        #anggaran_awal::-webkit-outer-spin-button,
        #anggaran::-webkit-inner-spin-button,
        #anggaran::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        #anggaran_awal,
        #anggaran {
            -moz-appearance: textfield;
            appearance: textfield;
        }
    </style>
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased selection:bg-emerald-100 selection:text-emerald-900">

@auth
    <!-- Main App Container: Sidebar + Right Content Area -->
    <div class="min-h-screen flex flex-col md:flex-row bg-[#F8FAFC]">

        <!-- Mobile Sidebar Backdrop Overlay -->
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 z-40 hidden md:hidden transition-opacity"></div>

        <!-- Left Vertical Sidebar -->
        <aside id="app-sidebar" class="fixed md:sticky top-0 left-0 z-50 h-screen w-64 bg-[#14532D] text-white flex flex-col justify-between shadow-lg transform -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out flex-shrink-0">
            <div class="flex-1 overflow-y-auto">
                <!-- Brand Header -->
                <div class="p-5 border-b border-emerald-800/80 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 text-white font-extrabold text-sm ring-1 ring-white/20 group-hover:bg-white/20 transition shadow-xs">
                            SPJ
                        </div>
                        <div>
                            <h1 class="text-xs font-extrabold text-white leading-tight tracking-tight uppercase">
                                SPJ Desa Kalibening
                            </h1>
                            <p class="text-[10px] font-semibold text-emerald-200 tracking-wider uppercase mt-0.5">
                                Panel Administrasi
                            </p>
                        </div>
                    </a>
                    <button onclick="toggleSidebar()" class="md:hidden text-emerald-200 hover:text-white p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="p-3 space-y-1 text-xs font-medium">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#166534] text-white font-bold shadow-xs border-l-4 border-emerald-400 pl-2.5' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3 {{ request()->routeIs('dashboard') ? 'text-emerald-300' : 'text-emerald-300/80' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Kegiatan Desa -->
                    <a href="{{ route('kegiatan.index') }}"
                       class="flex items-center px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('kegiatan.*') ? 'bg-[#166534] text-white font-bold shadow-xs border-l-4 border-emerald-400 pl-2.5' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3 {{ request()->routeIs('kegiatan.*') ? 'text-emerald-300' : 'text-emerald-300/80' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Kegiatan Desa</span>
                    </a>

                    <!-- Master Data Category Header -->
                    <div class="pt-4 pb-1 px-3">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300/70">Master Data</p>
                    </div>

                    <!-- Master Bidang -->
                    <a href="{{ route('master.bidang.index') }}"
                       class="flex items-center pl-7 pr-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('master.bidang.*') ? 'bg-[#166534] text-white font-bold shadow-xs border-l-4 border-emerald-400' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-2.5 text-emerald-300/80 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Bidang</span>
                    </a>

                    <!-- Master Jenis Belanja -->
                    <a href="{{ route('master.jenis-belanja.index') }}"
                       class="flex items-center pl-7 pr-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('master.jenis-belanja.*') ? 'bg-[#166534] text-white font-bold shadow-xs border-l-4 border-emerald-400' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-2.5 text-emerald-300/80 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h10M7 15h10" />
                        </svg>
                        <span>Jenis Belanja</span>
                    </a>

                    <!-- Master Template Kelengkapan -->
                    <a href="{{ route('master.template-kelengkapan.index') }}"
                       class="flex items-center pl-7 pr-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('master.template-kelengkapan.*') ? 'bg-[#166534] text-white font-bold shadow-xs border-l-4 border-emerald-400' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-2.5 text-emerald-300/80 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Template Kelengkapan</span>
                    </a>
                </nav>
            </div>

            <!-- Footer / Logout Button at Sidebar Bottom -->
            <div class="p-4 border-t border-emerald-800/80 bg-[#0F3920]/40 flex-shrink-0">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-3.5 py-2.5 text-xs font-bold rounded-xl text-rose-200 bg-rose-950/40 hover:bg-rose-900/60 hover:text-white transition group border border-rose-800/40">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-rose-300 group-hover:text-white flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar Aplikasi</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Right Content Area -->
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">
            <!-- Topbar Header -->
            <header class="bg-white border-b border-slate-200/90 sticky top-0 z-30 shadow-2xs">
                <!-- Top Gov Line -->
                <div class="h-1 bg-[#14532D] w-full"></div>

                <div class="px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                    <!-- Left: Mobile Menu Toggle & Title -->
                    <div class="flex items-center space-x-3">
                        <button onclick="toggleSidebar()" type="button" class="md:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight leading-tight">
                                @yield('title', 'Dashboard')
                            </h2>
                            <p class="text-[10px] font-semibold text-[#166534] tracking-wide">
                                Sistem Arsip & Monitoring SPJ Desa Kalibening
                            </p>
                        </div>
                    </div>

                    <!-- Right: User Info -->
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-full bg-[#1E3A5F] text-white flex items-center justify-center font-bold text-xs ring-2 ring-slate-100 shadow-2xs">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-slate-900 leading-tight">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-semibold text-[#166534] mt-0.5">{{ Auth::user()->jabatan ?? 'Perangkat Desa' }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Section -->
            <main class="flex-grow p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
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
            <footer class="bg-white border-t border-slate-200 py-5 text-center text-xs text-slate-500 font-medium">
                <div class="max-w-7xl mx-auto px-4 space-y-1">
                    <p class="font-semibold text-slate-700">&copy; {{ date('Y') }} Pemerintah Desa Kalibening</p>
                    <p class="text-[11px] text-slate-400">Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening — Panel Administrasi Resmi</p>
                </div>
            </footer>
        </div>
    </div>
@else
    <!-- Guest Layout (e.g. Login Page if extending app layout) -->
    <div class="min-h-screen flex flex-col justify-between bg-[#F8FAFC]">
        <div class="h-1.5 bg-[#14532D] w-full"></div>
        <main class="flex-grow flex items-center justify-center p-4">
            @yield('content')
        </main>
        <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-500 font-medium">
            <p class="font-semibold text-slate-700">&copy; {{ date('Y') }} Pemerintah Desa Kalibening</p>
        </footer>
    </div>
@endauth

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (sidebar && backdrop) {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    }

    document.querySelectorAll('#anggaran_awal, #anggaran').forEach((input) => {
        input.addEventListener('wheel', (event) => {
            event.preventDefault();
        }, { passive: false });
    });
</script>
</body>
</html>
