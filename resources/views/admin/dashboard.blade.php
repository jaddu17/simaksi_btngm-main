<x-admin-layout>
    <!-- Header / Greeting -->
    <div class="mb-10">
        <h2 class="text-3xl font-black text-emerald-600 tracking-tight">Selamat Datang!</h2>
        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] mt-1 opacity-70">Monitoring SIMAKSI Balai TNGM</p>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-12">
        
        <!-- Total Card -->
        <div class="premium-card p-0.5 rounded-2xl group hover:-translate-y-1 transition-all duration-500">
            <div class="bg-white p-5 rounded-[0.85rem] h-full shadow-sm border border-emerald-50">
                <div class="flex items-start justify-between">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest">TOTAL PENGAJUAN</p>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tighter mt-1">{{ number_format($total) }}</h3>
                </div>
            </div>
        </div>

        <!-- Pending Card -->
        <div class="premium-card p-0.5 rounded-3xl group hover:-translate-y-1 transition-all duration-500">
            <div class="bg-white p-5 rounded-[1.35rem] h-full flex flex-col justify-between border border-yellow-50">
                <div class="flex items-start justify-between">
                    <div class="p-3 bg-yellow-50 text-yellow-600 rounded-xl group-hover:bg-yellow-500 group-hover:text-white transition-all duration-300 shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    @if($pending > 0)
                        <span class="flex h-2.5 w-2.5 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-yellow-500"></span>
                        </span>
                    @endif
                </div>
                <div class="mt-4">
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Verifikasi</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-black text-gray-900 tracking-tighter mt-0.5">{{ number_format($pending) }}</h3>
                        <a href="{{ route('admin.verifikasi.index') }}" class="mb-0.5 text-yellow-600 hover:text-yellow-700 font-bold text-[9px] uppercase underline underline-offset-4 decoration-yellow-200">Lihat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revision Card -->
        <div class="premium-card p-0.5 rounded-3xl group hover:-translate-y-1 transition-all duration-500">
            <div class="bg-white p-5 rounded-[1.35rem] h-full flex flex-col justify-between border border-purple-50">
                <div class="flex items-start justify-between">
                    <div class="p-3 bg-purple-50 text-purple-600 rounded-xl group-hover:bg-purple-600 group-hover:text-white transition-all duration-300 shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </div>
                    @if($revision > 0)
                        <span class="flex h-2.5 w-2.5 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-purple-500"></span>
                        </span>
                    @endif
                </div>
                <div class="mt-4">
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Perlu Revisi</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-black text-gray-900 tracking-tighter mt-0.5">{{ number_format($revision) }}</h3>
                        <a href="{{ route('admin.revision.index') }}" class="mb-0.5 text-purple-600 hover:text-purple-700 font-bold text-[9px] uppercase underline underline-offset-4 decoration-purple-200">Lihat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approved Card -->
        <div class="premium-card p-0.5 rounded-2xl group hover:-translate-y-1 transition-all duration-500">
            <div class="bg-white p-5 rounded-[0.85rem] h-full shadow-sm border border-emerald-50">
                 <div class="flex items-start justify-between">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest">DISETUJUI</p>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tighter mt-1">{{ number_format($approved) }}</h3>
                </div>
            </div>
        </div>

        <!-- Scheduled Card -->
        <div class="premium-card p-0.5 rounded-3xl group hover:-translate-y-1 transition-all duration-500">
            <div class="bg-white p-5 rounded-[1.35rem] h-full flex flex-col justify-between border border-indigo-50">
                 <div class="flex items-start justify-between">
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Presentasi</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-black text-gray-900 tracking-tighter mt-0.5">{{ number_format($scheduled) }}</h3>
                        <a href="{{ route('admin.scheduled.index') }}" class="mb-0.5 text-indigo-600 hover:text-indigo-700 font-bold text-[9px] uppercase underline underline-offset-4 decoration-indigo-200">Lihat</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Recent Activity -->
    <div class="max-w-5xl">
        <div class="bg-white p-6 rounded-2xl shadow-xl shadow-green-900/5 border border-green-50">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="font-black text-gray-900 text-xl tracking-tight">Timeline Permohonan</h3>
                    <p class="text-[9px] text-green-500 font-bold uppercase tracking-[0.2em] mt-1">Update status pendaftar terbaru</p>
                </div>
                <div class="h-8 w-8 bg-green-50 rounded-xl flex items-center justify-center text-green-600 shadow-inner">
                    <svg class="w-4 h-4 animate-spin-slow" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
            </div>

            <div class="space-y-8">
                @forelse($recentActivity as $activity)
                    @php
                        $initials = collect(explode(' ', $activity->nama_pemohon))->take(2)->map(fn($n) => substr($n, 0, 1))->join('');
                        $statusStyle = match ($activity->status) {
                            'menunggu' => ['bg-yellow-50 text-yellow-700 border-yellow-200', 'Verifikasi'],
                            'disetujui' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'Disetujui'],
                            'dijadwalkan presentasi' => ['bg-indigo-50 text-indigo-700 border-indigo-200', 'Presentasi'],
                            'revisi' => ['bg-purple-50 text-purple-700 border-purple-200', 'Revisi'],
                            default => ['bg-gray-50 text-gray-700 border-gray-200', $activity->status],
                        };
                    @endphp

                    <div class="flex items-center gap-6 group">
                        <!-- Avatar / Identity -->
                        <div class="relative">
                            <div class="w-12 h-12 rounded-xl bg-emerald-950 text-white flex items-center justify-center font-black text-lg shadow-lg transition-all duration-500 group-hover:rotate-6 group-hover:scale-105">
                                {{ $initials }}
                            </div>
                            <div class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-md bg-white border border-gray-100 flex items-center justify-center shadow-sm">
                                <span class="w-2 h-2 rounded-full {{ explode(' ', $statusStyle[0])[1] }}"></span>
                            </div>
                        </div>

                        <!-- Data Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1.5 flex-wrap gap-2">
                                <h4 class="text-lg font-black text-gray-900 group-hover:text-emerald-700 transition-colors">{{ $activity->nama_pemohon }}</h4>
                                <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2 text-[11px] text-gray-400 font-bold uppercase tracking-widest">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5" stroke-width="2"/></svg>
                                    {{ $activity->jenisKegiatan?->nama ?? 'Umum' }}
                                </div>
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider border {{ $statusStyle[0] }}">
                                    {{ $statusStyle[1] }}
                                </span>
                            </div>
                        </div>

                        <!-- Action -->
                        <a href="{{ route('admin.pengajuan.show', $activity->id) }}" class="p-3 bg-gray-50 text-gray-400 rounded-xl hover:bg-emerald-600 hover:text-white hover:shadow-lg transition-all duration-300">
                             <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                @empty
                    <div class="text-center py-20 bg-gray-50 rounded-[2rem] border border-dashed border-gray-200">
                        <p class="text-gray-400 font-bold italic">Bekerja dengan antrian kosong itu menyenangkan.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10 flex justify-center">
                <a href="{{ route('admin.pengajuan.index') }}" class="px-8 py-3 bg-green-900 text-white text-[10px] font-black uppercase tracking-[0.3em] rounded-xl hover:bg-green-800 hover:shadow-xl transition-all">Kelola Seluruh Data Permohonan</a>
            </div>
        </div>
    </div>
</x-admin-layout>