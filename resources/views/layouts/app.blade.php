<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col">
    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- App Title & Primary Nav -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                        <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-emerald-600 text-white font-bold">
                            SPJ
                        </div>
                        <div>
                            <h1 class="text-sm font-bold text-slate-900 leading-tight">
                                Sistem Arsip & Monitoring SPJ
                            </h1>
                            <p class="text-xs text-slate-500">Desa Kalibening</p>
                        </div>
                    </a>

                    @auth
                        <nav class="hidden md:flex items-center space-x-1 pl-4 border-l border-slate-200">
                            <a href="{{ route('dashboard') }}"
                                class="px-3 py-2 text-xs font-medium rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('kegiatan.index') }}"
                                class="px-3 py-2 text-xs font-medium rounded-lg transition {{ request()->routeIs('kegiatan.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Kegiatan Desa
                            </a>
                            <div class="relative group">
                                <button type="button" class="inline-flex items-center px-3 py-2 text-xs font-medium rounded-lg transition text-slate-600 hover:text-slate-900 hover:bg-slate-50 {{ request()->routeIs('master.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : '' }}">
                                    <span>Master Data</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div class="absolute left-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-1 hidden group-hover:block z-50">
                                    <a href="{{ route('master.bidang.index') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                                        Master Bidang
                                    </a>
                                    <a href="{{ route('master.jenis-belanja.index') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                                        Master Jenis Belanja
                                    </a>
                                    <a href="{{ route('master.template-kelengkapan.index') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                                        Template Kelengkapan
                                    </a>
                                </div>
                            </div>
                        </nav>
                    @endauth
                </div>

                <!-- User Profile & Logout -->
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ Auth::user()->jabatan ?? 'Perangkat Desa' }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center px-3 py-1.5 border border-slate-300 text-xs font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
        <!-- Mobile Nav bar -->
        @auth
            <div class="md:hidden border-t border-slate-200 px-4 py-2 bg-slate-50 flex flex-wrap gap-2 text-xs">
                <a href="{{ route('dashboard') }}" class="px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700 font-medium">Dashboard</a>
                <a href="{{ route('kegiatan.index') }}" class="px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700 font-medium">Kegiatan Desa</a>
                <a href="{{ route('master.bidang.index') }}" class="px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700 font-medium">Bidang</a>
                <a href="{{ route('master.jenis-belanja.index') }}" class="px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700 font-medium">Jenis Belanja</a>
                <a href="{{ route('master.template-kelengkapan.index') }}" class="px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700 font-medium">Template</a>
            </div>
        @endauth
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-lg shadow-sm flex items-center justify-between">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg shadow-sm flex items-center justify-between">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4">
            &copy; {{ date('Y') }} Pemerintah Desa Kalibening — Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening
        </div>
    </footer>
</body>
</html>
