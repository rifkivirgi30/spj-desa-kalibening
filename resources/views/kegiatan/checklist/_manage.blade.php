    <!-- Overall Progress Card -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3.5">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#166534] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Progress Keseluruhan Kegiatan
            </h3>
            <span class="text-xs font-bold text-[#14532D] bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200/80">
                {{ $overallProgress }}% Selesai
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div class="bg-slate-50/90 p-4 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <div>
                    <span class="text-slate-500 font-semibold uppercase tracking-wider text-[11px] block">Total Dokumen Checklist</span>
                    <span class="text-xl font-extrabold text-slate-900 mt-0.5 block">{{ $totalChecklists }}</span>
                </div>
                <div class="p-2.5 bg-slate-100 text-[#1E3A5F] rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>

            <div class="bg-emerald-50/70 p-4 rounded-xl border border-emerald-200/80 flex items-center justify-between">
                <div>
                    <span class="text-[#14532D] font-bold uppercase tracking-wider text-[11px] block">Dokumen Lengkap</span>
                    <span class="text-xl font-extrabold text-[#14532D] mt-0.5 block">{{ $completedChecklists }}</span>
                </div>
                <div class="p-2.5 bg-emerald-100 text-[#14532D] rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <div class="bg-amber-50/70 p-4 rounded-xl border border-amber-200/80 flex items-center justify-between">
                <div>
                    <span class="text-amber-800 font-bold uppercase tracking-wider text-[11px] block">Belum Lengkap</span>
                    <span class="text-xl font-extrabold text-amber-900 mt-0.5 block">{{ $remainingChecklists }}</span>
                </div>
                <div class="p-2.5 bg-amber-100 text-amber-800 rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Overall Visual Progress Bar -->
        <div class="space-y-1.5 pt-2">
            <div class="flex justify-between text-xs text-slate-600 font-medium">
                <span>Capaian Progress SPJ</span>
                <span class="font-extrabold text-slate-900">{{ $overallProgress }}% ({{ $completedChecklists }} / {{ $totalChecklists }})</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden border border-slate-200/60 p-0.5">
                @php
                    $overallBarColor = $overallProgress < 50 ? 'bg-amber-500' : ($overallProgress < 100 ? 'bg-[#1E3A5F]' : 'bg-[#166534]');
                @endphp
                <div class="{{ $overallBarColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $overallProgress }}%"></div>
            </div>
        </div>
    </div>

    <!-- Grouped Checklists by Jenis Belanja -->
    <div class="space-y-6">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center tracking-tight">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1E3A5F] mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Checklist SPJ per Jenis Belanja
        </h3>

        @forelse ($kegiatan->kegiatanJenisBelanjas as $allocation)
            @include('kegiatan.checklist._allocation')
        @empty
            <div class="bg-white p-8 rounded-2xl border border-slate-200/90 shadow-xs text-center space-y-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <p class="text-xs font-extrabold text-slate-800 text-sm">Belum ada Jenis Belanja yang dialokasikan pada kegiatan desa ini.</p>
                <p class="text-xs text-slate-500 max-w-md mx-auto font-medium">Gunakan formulir pada bagian Jenis Belanja di atas untuk mengalokasikan jenis belanja dan membuat checklist SPJ.</p>
            </div>
        @endforelse
    </div>
