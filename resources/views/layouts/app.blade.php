<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=20261125-2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=20261125-2">
    <title>@yield('title', 'Dashboard') - Sistem Pengelolaan Dokumen Surat Pertanggungjawaban Kegiatan Desa Kalibening</title>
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
            background-color: #f3f7f5;
        }

        .app-workspace {
            background: radial-gradient(ellipse at 12% 0%, rgba(209, 250, 229, .38), transparent 34rem), #f3f7f5;
        }

        .app-sidebar {
            background: linear-gradient(165deg, #123f29 0%, #14532d 48%, #103d28 100%);
            box-shadow: 12px 0 30px rgba(15, 55, 35, .08);
        }

        .app-nav-link {
            min-height: 2.75rem;
            font-size: .8125rem;
            letter-spacing: .005em;
        }

        .app-page-card {
            border-color: #dce7e1;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .035);
        }

        .app-back-link {
            display: inline-flex;
            min-height: 2.5rem;
            align-items: center;
            gap: .5rem;
            border: 1px solid #cbd5e1;
            border-radius: .75rem;
            background: #fff;
            padding: .5rem .875rem;
            color: #334155;
            font-size: .8125rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .05);
            transition: border-color .15s ease, background-color .15s ease, color .15s ease, box-shadow .15s ease;
        }

        .app-back-link:hover {
            border-color: #86efac;
            background: #f0fdf4;
            color: #14532d;
            box-shadow: 0 2px 5px rgba(15, 23, 42, .07);
        }

        .app-stat-card {
            position: relative;
            overflow: hidden;
            border-color: #dce7e1;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .app-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, .08);
        }

        .app-stat-card::after {
            position: absolute;
            right: -1.25rem;
            top: -1.5rem;
            width: 5rem;
            height: 5rem;
            border-radius: 9999px;
            background: rgba(16, 185, 129, .06);
            content: '';
        }

        /* Make form controls visibly interactive across all authenticated pages. */
        input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="submit"]):not([type="button"]),
        select,
        textarea {
            min-height: 2.75rem;
            border: 1px solid #cbd5e1;
            border-radius: .75rem;
            color: #0f172a;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="submit"]):not([type="button"]),
        select,
        textarea {
            padding: .625rem .875rem;
        }

        select {
            appearance: none;
            padding-right: 2.75rem;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='m5 7.5 5 5 5-5' stroke='%23334155' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right .8rem center;
            background-size: 1.1rem;
        }

        .app-workspace select:not([multiple]) {
            padding-left: .875rem !important;
            padding-right: 2.75rem !important;
        }

        input[type="date"],
        input[type="month"] {
            cursor: pointer;
        }

        input[type="file"] {
            display: block;
            width: 100%;
            min-height: 2.9rem;
            padding: .35rem;
            border: 1px solid #cbd5e1;
            border-radius: .75rem;
            background: #fff;
            color: #334155;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            min-height: 2.1rem;
            margin-right: .7rem;
            padding: .4rem .8rem;
            border: 1px solid #cbd5e1;
            border-radius: .55rem;
            background: #f1f5f9;
            color: #1e293b;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button:hover {
            background: #e2e8f0;
        }

        input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="submit"]):not([type="button"]):focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #166534;
            box-shadow: 0 0 0 3px rgb(22 101 52 / 15%);
        }

        .border-rose-400 {
            border-color: #fb7185 !important;
        }

        :focus-visible {
            outline: 3px solid rgb(22 101 52 / 35%);
            outline-offset: 2px;
        }

        #pagu_anggaran::-webkit-inner-spin-button,
        #pagu_anggaran::-webkit-outer-spin-button,
        #anggaran::-webkit-inner-spin-button,
        #anggaran::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        #pagu_anggaran,
        #anggaran {
            -moz-appearance: textfield;
            appearance: textfield;
        }

        @media (max-width: 639px) {
            input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="file"]),
            select,
            textarea {
                font-size: 16px;
            }

            button {
                min-height: 2.75rem;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/visual-refresh.css') }}?v=20261213">
</head>
<body class="h-full bg-[#F3F7F5] text-slate-800 antialiased selection:bg-emerald-100 selection:text-emerald-900">

@auth
    <!-- Main App Container: Sidebar + Right Content Area -->
    <div class="min-h-screen flex flex-col md:flex-row bg-[#F3F7F5]">

        <!-- Mobile Sidebar Backdrop Overlay -->
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 z-40 hidden md:hidden transition-opacity"></div>

        <!-- Left Vertical Sidebar -->
        <aside id="app-sidebar" class="app-sidebar fixed md:sticky top-0 left-0 z-50 h-screen w-64 text-white flex flex-col justify-between transform -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out flex-shrink-0">
            <div class="flex-1 overflow-y-auto">
                <!-- Brand Header -->
                <div class="p-5 border-b border-white/10 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="flex items-center justify-center w-11 h-11 rounded-2xl bg-white text-emerald-900 font-extrabold text-sm ring-1 ring-white/30 group-hover:bg-emerald-50 transition shadow-lg shadow-black/10">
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
                <nav class="p-3 space-y-1.5 text-sm font-medium">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                       class="app-nav-link flex items-center px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white font-bold shadow-inner border border-white/10' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3 {{ request()->routeIs('dashboard') ? 'text-emerald-300' : 'text-emerald-300/80' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    @if(auth()->user()->hasRole('perangkat_desa'))
                    <!-- Kegiatan Desa -->
                    <a href="{{ route('kegiatan.index') }}"
                       class="app-nav-link flex items-center px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('kegiatan.index', 'kegiatan.create', 'kegiatan.show', 'kegiatan.edit', 'tahapan-spj.*') ? 'bg-white/15 text-white font-bold shadow-inner border border-white/10' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3 {{ request()->routeIs('kegiatan.index', 'kegiatan.create', 'kegiatan.show', 'kegiatan.edit', 'tahapan-spj.*') ? 'text-emerald-300' : 'text-emerald-300/80' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Kegiatan Desa</span>
                    </a>
                    @elseif(auth()->user()->hasRole('sekretaris_desa'))
                    <a href="{{ route('sekdes.review.index') }}" class="app-nav-link flex items-center rounded-xl px-3.5 py-2.5 transition-colors {{ request()->routeIs('sekdes.*') ? 'bg-white/15 font-bold text-white border border-white/10' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="mr-3 h-4 w-4 shrink-0 text-emerald-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-5v6a8 8 0 11-16 0V5l8-3 8 3z"/></svg><span>Validasi SPJ</span>
                    </a>
                    @elseif(auth()->user()->hasRole('kepala_desa'))
                    <a href="{{ route('kades.paket.index') }}" class="app-nav-link flex items-center rounded-xl px-3.5 py-2.5 transition-colors {{ request()->routeIs('kades.*') ? 'bg-white/15 font-bold text-white border border-white/10' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="mr-3 h-4 w-4 shrink-0 text-emerald-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-5v6a8 8 0 11-16 0V5l8-3 8 3z"/></svg><span>Verifikasi SPJ Kades</span>
                    </a>
                    @endif
                    <a href="{{ route('kegiatan.arsip.index') }}" class="app-nav-link flex items-center rounded-xl px-3.5 py-2.5 transition-colors {{ request()->routeIs('kegiatan.arsip.*') ? 'bg-white/15 font-bold text-white border border-white/10' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-3 h-4 w-4 shrink-0 text-emerald-300/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18v13H3zM3 7l2-4h14l2 4M9 11h6" /></svg>
                        <span>Arsip</span>
                    </a>
                    <a href="{{ route('laporan.index') }}" class="app-nav-link flex items-center rounded-xl px-3.5 py-2.5 transition-colors {{ request()->routeIs('laporan.*') ? 'bg-white/15 font-bold text-white border border-white/10' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-3 h-4 w-4 shrink-0 text-emerald-300/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-3M8 3v5h5M8 3l7 7m-8 7h10m-10-4h10m-10-4h4" /></svg>
                        <span>Laporan</span>
                    </a>
                    <a href="{{ route('akun.index') }}" class="app-nav-link flex items-center rounded-xl px-3.5 py-2.5 transition-colors {{ request()->routeIs('akun.*') ? 'bg-white/15 font-bold text-white border border-white/10' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                        <svg class="mr-3 h-4 w-4 shrink-0 text-emerald-300/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 2v6m3-3h-6" /></svg>
                        <span>Kelola Akun</span>
                    </a>
                </nav>
            </div>

            <!-- Footer / Logout Button at Sidebar Bottom -->
            <div class="p-4 border-t border-white/10 bg-black/10 flex-shrink-0">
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
            <header class="app-topbar bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30 shadow-sm">
                <!-- Top Gov Line -->
                <div class="h-1 bg-gradient-to-r from-emerald-900 via-emerald-700 to-emerald-500 w-full"></div>

                <div class="flex items-center justify-between gap-3 px-3 py-3 sm:px-6 lg:px-8">
                    <!-- Left: Mobile Menu Toggle & Title -->
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <button onclick="toggleSidebar()" type="button" class="md:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-extrabold leading-tight tracking-tight text-slate-900 sm:text-base">
                                @yield('title', 'Dashboard')
                            </h2>
                            <p class="hidden text-[10px] font-semibold tracking-wide text-[#166534] sm:block">
                                Sistem Pengelolaan Dokumen SPJ Desa Kalibening
                            </p>
                        </div>
                    </div>

                    <!-- Right: Workflow reminders and User Info -->
                    @php($topbarNotifications = $workflowNotifications ?? collect())
                    @php($topbarNotificationCount = $topbarNotifications->count())
                    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                        <details class="relative">
                            <summary aria-label="Notifikasi" class="relative flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-700 [&::-webkit-details-marker]:hidden">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 004 0"/></svg>
                                @if($topbarNotificationCount > 0)<span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full border-2 border-white bg-rose-600 px-1 text-[10px] font-extrabold leading-none text-white">{{ $topbarNotificationCount > 9 ? '9+' : $topbarNotificationCount }}</span>@endif
                            </summary>
                            <div class="absolute right-0 z-50 mt-3 w-[min(22rem,calc(100vw-1.5rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
                                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
                                    <div><h3 class="text-sm font-extrabold text-slate-900">Notifikasi</h3><p class="mt-0.5 text-xs text-slate-500">{{ $topbarNotificationCount }} perlu ditindaklanjuti</p></div>
                                </div>
                                <div class="max-h-[min(70vh,28rem)] overflow-y-auto divide-y divide-slate-100">
                                    @forelse($topbarNotifications as $notification)
                                        <a href="{{ $notification['url'] }}" class="block bg-white px-4 py-3 transition hover:bg-emerald-50">
                                            <div class="flex items-start justify-between gap-2"><p class="text-sm font-bold text-slate-900">{{ $notification['title'] }}</p><span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-rose-600" aria-label="Perlu ditindaklanjuti"></span></div>
                                            <p class="mt-1 text-xs font-semibold text-slate-600">{{ $notification['source'] }} · {{ $notification['kegiatan'] }}@if($notification['tahap']) · Tahap {{ $notification['tahap'] }}@endif</p>
                                            @if($notification['file'])<p class="mt-1 break-words text-xs text-slate-600">{{ $notification['file'] }}</p>@endif
                                            @if($notification['note'])<p class="mt-1 line-clamp-2 text-xs text-rose-700">Catatan: {{ $notification['note'] }}</p>@endif
                                        </a>
                                    @empty
                                        <p class="px-4 py-8 text-center text-sm text-slate-500">Belum ada notifikasi.</p>
                                    @endforelse
                                </div>
                            </div>
                        </details>
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-800 to-emerald-950 text-white flex items-center justify-center font-extrabold text-xs ring-2 ring-emerald-100 shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-slate-900 leading-tight">{{ Auth::user()->name }}</p>
                            <p class="mt-1 inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-800">{{ auth()->user()->hasRole('kepala_desa') ? 'Kepala Desa' : (auth()->user()->hasRole('sekretaris_desa') ? 'Sekretaris Desa' : 'Perangkat Desa') }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Section -->
            <div class="app-workspace mx-auto w-full max-w-[1600px] flex-grow p-3 sm:p-6 lg:p-8">
                @if (session('status'))
                    <div id="flash-status" class="mb-6 p-4 bg-emerald-50 border border-emerald-200/90 text-[#14532D] text-xs font-semibold rounded-xl shadow-2xs flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#166534] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div id="flash-error" class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold rounded-xl shadow-2xs flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-rose-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="app-footer bg-white border-t border-slate-200 py-5 text-center text-xs text-slate-500 font-medium">
                <div class="max-w-7xl mx-auto px-4 space-y-1">
                    <p class="font-semibold text-slate-700">&copy; {{ date('Y') }} Pemerintah Desa Kalibening</p>
                    <p class="text-[11px] text-slate-400">Sistem Pengelolaan Dokumen Surat Pertanggungjawaban Kegiatan Desa Kalibening</p>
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

    (() => {
        const storageKey = 'spj-upload-scroll-position';

        const getFormBySavedPosition = (savedPosition) => {
            if (savedPosition.formId) {
                const formById = document.getElementById(savedPosition.formId);
                return formById instanceof HTMLFormElement ? formById : null;
            }

            if (!savedPosition.formAction) return null;
            const matchingForms = Array.from(document.forms).filter((form) => form.action === savedPosition.formAction);
            return matchingForms[savedPosition.formIndex] || null;
        };

        try {
            const savedPosition = JSON.parse(sessionStorage.getItem(storageKey) || 'null');
            sessionStorage.removeItem(storageKey);

            if (savedPosition && savedPosition.path === window.location.pathname + window.location.search) {
                requestAnimationFrame(() => requestAnimationFrame(() => {
                    const stage = savedPosition.stageId ? document.getElementById(savedPosition.stageId) : null;
                    const form = getFormBySavedPosition(savedPosition);
                    const submitter = savedPosition.submitterId ? document.getElementById(savedPosition.submitterId) : null;
                    const flash = document.getElementById('flash-status') || document.getElementById('flash-error');
                    let contextTarget = null;

                    if (flash) {
                        if (form) {
                            const closedDetails = form.closest('details:not([open])');
                            contextTarget = closedDetails
                                ? (closedDetails.closest('figure') || closedDetails.parentElement)
                                : (form.closest('figure') || form);
                        } else {
                            contextTarget = stage;
                        }

                        if (contextTarget) {
                            contextTarget.insertBefore(flash, contextTarget.firstChild);
                            flash.classList.remove('mb-6');
                            flash.classList.add('mb-3', 'w-full');
                        }
                    }

                    const target = contextTarget && flash
                        ? flash
                        : (stage || (submitter && form?.contains(submitter) ? submitter : form));
                    const targetOffset = contextTarget && flash
                        ? 24
                        : (stage
                            ? savedPosition.stageOffset
                            : (submitter && form?.contains(submitter) ? savedPosition.submitterOffset : savedPosition.formOffset));
                    const top = target && Number.isFinite(targetOffset)
                        ? window.scrollY + target.getBoundingClientRect().top - targetOffset
                        : savedPosition.scrollY;
                    window.scrollTo({ top: Math.max(0, top), behavior: 'auto' });
                }));
            }
        } catch (error) {}

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() === 'get' || form.target === '_blank') return;

            const stage = form.closest('[data-stage-card]');
            const matchingForms = Array.from(document.forms).filter((candidate) => candidate.action === form.action);
            const submitter = event.submitter instanceof HTMLElement ? event.submitter : null;
            try {
                sessionStorage.setItem(storageKey, JSON.stringify({
                    path: window.location.pathname + window.location.search,
                    scrollY: window.scrollY,
                    stageId: stage?.id ?? null,
                    stageOffset: stage?.getBoundingClientRect().top ?? null,
                    formId: form.id || null,
                    formAction: form.action,
                    formIndex: matchingForms.indexOf(form),
                    formOffset: form.getBoundingClientRect().top,
                    submitterId: submitter?.id || null,
                    submitterOffset: submitter?.getBoundingClientRect().top ?? null,
                }));
            } catch (error) {
                // Keep the form submission working when session storage is unavailable.
            }
        });
    })();

    const formatThousands = (value) => {
        const digits = String(value).replace(/\D/g, '');
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };

    document.querySelectorAll('[data-thousand-separator]').forEach((input) => {
        input.value = formatThousands(input.value);
    });

    document.addEventListener('input', (event) => {
        const input = event.target;
        if (!(input instanceof HTMLInputElement) || !input.matches('[data-thousand-separator]')) return;

        const caret = input.selectionStart ?? input.value.length;
        const digitsBeforeCaret = (input.value.slice(0, caret).match(/\d/g) || []).length;
        input.value = formatThousands(input.value);

        let nextCaret = 0;
        let digitsSeen = 0;
        while (nextCaret < input.value.length && digitsSeen < digitsBeforeCaret) {
            if (/\d/.test(input.value[nextCaret])) digitsSeen++;
            nextCaret++;
        }
        input.setSelectionRange(nextCaret, nextCaret);
    });

    document.addEventListener('submit', (event) => {
        if (!(event.target instanceof HTMLFormElement)) return;
        event.target.querySelectorAll('[data-thousand-separator]').forEach((input) => {
            input.value = input.value.replace(/\D/g, '');
        });
    }, true);

    document.querySelectorAll('#pagu_anggaran, #anggaran').forEach((input) => {
        input.addEventListener('wheel', (event) => {
            event.preventDefault();
        }, { passive: false });
    });
</script>
</body>
</html>
