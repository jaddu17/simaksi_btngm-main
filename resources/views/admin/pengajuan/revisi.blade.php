<x-admin-layout>
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-6">
            <!-- Back Button -->
            <a href="{{ route('admin.dashboard') }}" 
               class="w-10 h-10 flex items-center justify-center bg-white border-2 border-purple-50 text-purple-600 rounded-xl hover:bg-purple-600 hover:text-white hover:border-purple-600 shadow-sm transition-all"
               title="Kembali ke Dashboard">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M15 19l-7-7 7-7"/></svg>
            </a>
            
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Perlu Revisi</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500 animate-pulse"></span>
                    <p class="text-[9px] text-purple-500 font-bold uppercase tracking-[0.3em]">Menunggu Perbaikan Dari Pemohon</p>
                </div>
            </div>
        </div>
        
        <!-- Search Interface -->
        <div class="w-full md:w-80">
            <form action="{{ route('admin.revision.index') }}" method="GET" class="relative group">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari nama pemohon..." 
                       class="w-full pl-10 pr-4 py-3 bg-white border-2 border-purple-50 rounded-xl text-xs font-medium focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 transition-all shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-purple-200 group-focus-within:text-purple-500 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if(request('search'))
                    <a href="{{ route('admin.revision.index') }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-300 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </form>
        </div>
    </div>

    @if($pengajuans->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-2xl p-16 text-center border-2 border-dashed border-purple-100">
            <div class="bg-purple-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-5 text-purple-200">
                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
            </div>
            <h3 class="text-xl font-black text-gray-900 mb-2">Tidak Ada Revisi</h3>
            <p class="text-gray-400 font-medium max-w-xs mx-auto">Saat ini tidak ada permohonan yang berstatus perlu revisi.</p>
        </div>
    @else
        <!-- Unified Table with Date Separators -->
        <div class="bg-white rounded-2xl shadow-xl shadow-purple-950/5 overflow-hidden border border-purple-50">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-purple-50/50">
                            <th class="px-6 py-4 text-left text-[9px] font-black text-purple-800 uppercase tracking-widest border-b border-purple-100/50">Informasi Pemohon</th>
                            <th class="px-6 py-4 text-left text-[9px] font-black text-purple-800 uppercase tracking-widest border-b border-purple-100/50">Kegiatan</th>
                            <th class="px-6 py-4 text-left text-[9px] font-black text-purple-800 uppercase tracking-widest border-b border-purple-100/50">Periode</th>
                            <th class="px-6 py-4 text-center text-[9px] font-black text-purple-800 uppercase tracking-widest border-b border-purple-100/50">Status</th>
                            <th class="px-6 py-4 text-right text-[9px] font-black text-purple-800 uppercase tracking-widest border-b border-purple-100/50">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pengajuans as $date => $items)
                            <!-- DATE SEPARATOR ROW -->
                            <tr class="bg-purple-100/20">
                                <td colspan="5" class="px-6 py-2 border-y border-purple-100/50">
                                    <div class="flex items-center gap-3">
                                        <div class="w-1 h-4 bg-purple-500 rounded-full"></div>
                                        <span class="text-[10px] font-black text-purple-900 uppercase tracking-[0.2em]">
                                            {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                                            <span class="ml-2 text-[8px] text-purple-500/60 font-bold">({{ count($items) }} Data)</span>
                                        </span>
                                    </div>
                                </td>
                            </tr>

                            <!-- DATA ROWS -->
                            @foreach($items as $p)
                                <tr class="hover:bg-purple-50/10 transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-purple-950 text-white flex items-center justify-center font-bold text-[10px] shadow-lg group-hover:scale-110 transition-transform">
                                                {{ substr($p->nama_pemohon, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-black text-gray-900 text-xs tracking-tight">{{ $p->nama_pemohon }}</div>
                                                <div class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter">{{ $p->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-[10px] font-black text-gray-800">{{ $p->jenisKegiatan->nama }}</span>
                                            <span class="text-[8px] text-gray-400 font-bold uppercase tracking-widest">{{ $p->instansi }}</span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span class="text-[10px] font-black text-purple-950">{{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M') }} – {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}</span>
                                            <span class="text-[8px] text-gray-400 font-bold uppercase tracking-widest">{{ \Carbon\Carbon::parse($p->tanggal_selesai)->diffInDays(\Carbon\Carbon::parse($p->tanggal_mulai)) + 1 }} Hari</span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-block px-2.5 py-1 rounded-full text-[8px] font-black uppercase tracking-widest border bg-purple-50 text-purple-700 border-purple-200">
                                            Perlu Revisi
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.pengajuan.show', $p->id) }}" 
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-gray-50 text-gray-400 border border-gray-100 hover:bg-purple-600 hover:text-white hover:border-purple-600 hover:shadow-xl transition-all group/btn">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-admin-layout>
