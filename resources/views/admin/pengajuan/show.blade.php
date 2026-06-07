<x-admin-layout>
    <!-- Top Bar / Navigation -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.pengajuan.index') }}" class="w-8 h-8 rounded-full bg-white shadow-sm border border-emerald-50 flex items-center justify-center text-emerald-600 hover:bg-emerald-50 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <h2 class="text-2xl font-black text-emerald-950 tracking-tighter">Lembar Data Permohonan</h2>
            </div>
            <div class="flex items-center gap-2 ml-11">
                <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">ID:</span>
                <span class="text-[9px] font-black text-emerald-700 uppercase tracking-widest">{{ $pengajuan->id }}</span>
                <span class="mx-2 text-gray-200">|</span>
                <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Dibuat:</span>
                <span class="text-[9px] font-black text-gray-700 uppercase tracking-widest">{{ $pengajuan->created_at->format('d M Y') }}</span>
            </div>
        </div>

        <div class="flex items-center gap-4">
            @if($pengajuan->approval && $pengajuan->approval->file_pdf)
                <a href="{{ route('admin.pengajuan.preview-pdf', $pengajuan->id) }}"
                    class="bg-green-500 hover:bg-green-400 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-green-500/20 transition-all flex items-center gap-2 hover:scale-105">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Review SIMAKSI
                </a>
            @endif

            @php
                $statusMap = [
                    'menunggu' => ['label' => 'Menunggu Review', 'color' => 'bg-amber-400 text-amber-950', 'icon' => 'M12 8v4l3 3'],
                    'disetujui' => ['label' => 'Telah Disetujui', 'color' => 'bg-emerald-500 text-white', 'icon' => 'M5 13l4 4L19 7'],
                    'dijadwalkan presentasi' => ['label' => 'Jadwal Presentasi', 'color' => 'bg-indigo-500 text-white', 'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'],
                    'revisi' => ['label' => 'Butuh Revisi', 'color' => 'bg-purple-500 text-white', 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5'],
                ];
                $currentStatus = $statusMap[$pengajuan->status] ?? ['label' => ucfirst($pengajuan->status), 'color' => 'bg-gray-500 text-white', 'icon' => ''];
            @endphp
            <div class="{{ $currentStatus['color'] }} px-5 py-2.5 rounded-xl flex items-center gap-2.5 shadow-xl shadow-green-950/10 transition-all hover:scale-105">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $currentStatus['icon'] }}" />
                </svg>
                <span class="text-[10px] font-black uppercase tracking-[0.2em]">{{ $currentStatus['label'] }}</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
            <div class="w-8 h-8 rounded-xl bg-emerald-500 flex items-center justify-center shrink-0">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7" /></svg>
            </div>
            <p class="text-xs font-bold text-emerald-900">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- LEFT COLUMN: Main Info -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- SECTION: PEMOHON & KEGIATAN -->
            <div class="bg-white rounded-2xl shadow-xl shadow-emerald-900/5 border border-emerald-50 overflow-hidden">
                <div class="px-6 py-5 bg-emerald-50/30 border-b border-emerald-50 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Data Pemohon & Kegiatan</h3>
                    </div>
                    <button type="button" @click="document.getElementById('modalEditData').classList.remove('hidden')"
                        class="px-4 py-2 bg-white border border-emerald-100 text-emerald-600 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition-all shadow-sm">
                        Edit Informasi
                    </button>
                </div>
                
                <div class="p-6 lg:p-8 grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-10">
                    <div class="space-y-1">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Nama Lengkap</span>
                        <p class="text-base font-black text-gray-800 leading-tight">{{ $pengajuan->nama_pemohon }}</p>
                        <p class="text-[11px] text-emerald-600 font-bold opacity-60">{{ $pengajuan->user->email }}</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Nomor Identitas</span>
                        <p class="text-base font-black text-gray-800 leading-tight">{{ $pengajuan->identitas }}</p>
                        <p class="text-[9px] font-bold text-gray-500 uppercase tracking-widest">{{ $pengajuan->jabatan }}</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Asal Instansi</span>
                        <p class="text-base font-black text-gray-800 leading-tight truncate" title="{{ $pengajuan->instansi }}">{{ $pengajuan->instansi }}</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Kontak WhatsApp</span>
                        <p class="text-base font-black text-gray-800 leading-tight">{{ $pengajuan->nomor_hp ?: '-' }}</p>
                    </div>
                    <div class="space-y-1 md:col-span-2 p-5 bg-emerald-50/20 rounded-2xl border border-emerald-50/50">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-[13px]">
                            <div class="space-y-0.5">
                                <span class="text-[8px] font-black text-emerald-700 uppercase tracking-widest">Jenis Kegiatan</span>
                                <p class="font-black text-gray-900">{{ $pengajuan->jenisKegiatan->nama }}</p>
                            </div>
                            <div class="space-y-0.5">
                                <span class="text-[8px] font-black text-emerald-700 uppercase tracking-widest">Rentang Waktu</span>
                                <p class="font-black text-gray-900">
                                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d M') }} — 
                                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('d M Y') }}
                                </p>
                            </div>
                            <div class="space-y-0.5 md:col-span-2">
                                <span class="text-[8px] font-black text-emerald-700 uppercase tracking-widest">Lokasi & Tujuan</span>
                                <p class="font-black text-gray-900 mb-0.5">{{ $pengajuan->lokasi }}</p>
                                <p class="text-[11px] text-gray-500 font-medium leading-relaxed">{{ $pengajuan->tujuan }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION: DOKUMEN & ANGGOTA -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Dokumen -->
                <div class="bg-white rounded-2xl shadow-xl shadow-emerald-900/5 border border-emerald-50 overflow-hidden">
                    <div class="px-6 py-4 bg-emerald-50/30 border-b border-emerald-50">
                        <h3 class="text-base font-black text-gray-900 tracking-tight">Dokumen Pendukung</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        @forelse($pengajuan->dokumens as $dok)
                            <div class="group flex items-center justify-between p-3.5 bg-white rounded-xl border border-emerald-50 hover:border-emerald-200 transition-all">
                                <div class="flex items-center gap-3 overflow-hidden">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                                        <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-black text-gray-800 truncate">{{ $dok->nama_dokumen }}</p>
                                        <p class="text-[8px] text-gray-400 font-bold truncate">{{ basename($dok->file_path) }}</p>
                                    </div>
                                </div>
                                <a href="/storage/{{ $dok->file_path }}" target="_blank"
                                    class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center hover:bg-emerald-950 hover:text-white transition-all shadow-sm">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </div>
                        @empty
                            <div class="text-center py-6 grayscale opacity-40">
                                <svg class="h-10 w-10 mx-auto text-emerald-200 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2" /></svg>
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Dokumen Kosong</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Anggota -->
                <div class="bg-white rounded-2xl shadow-xl shadow-emerald-900/5 border border-emerald-50 overflow-hidden">
                    <div class="px-6 py-4 bg-emerald-50/30 border-b border-emerald-50">
                        <h3 class="text-base font-black text-gray-900 tracking-tight">Anggota Tim</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @forelse($pengajuan->anggotas as $agt)
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-950 text-white flex items-center justify-center font-black text-[9px] shrink-0">
                                        {{ strtoupper(substr($agt->nama, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-gray-800 leading-tight mb-0.5">{{ $agt->nama }}</p>
                                        <p class="text-[8px] text-green-600 font-bold uppercase tracking-widest opacity-60 mb-1">{{ $agt->peran }}</p>
                                        <div class="px-1.5 py-0.5 bg-gray-50 border border-green-50 rounded-md inline-block">
                                            <span class="text-[7.5px] font-black text-gray-400 font-mono">{{ $agt->identitas }}</span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6 grayscale opacity-40">
                                    <svg class="h-10 w-10 mx-auto text-green-200 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Tiada Anggota</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION: PDF SIMAKSI CONFIG -->
            @if($pengajuan->status === 'disetujui')
                <div class="bg-green-950 rounded-3xl shadow-xl shadow-green-950/20 overflow-hidden relative border-4 border-green-900/50">
                    <div class="absolute top-0 right-0 p-8 opacity-5">
                        <svg class="h-32 w-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    </div>
                    
                    <div class="p-8 relative z-10">
                        <div class="mb-8">
                            <h3 class="text-xl font-black text-white tracking-widest mb-2">Persiapan Cetak SIMAKSI</h3>
                            <p class="text-green-400 text-[10px] font-bold uppercase tracking-[0.2em]">Otorisasi Dokumen Perizinan</p>
                        </div>

                        @if($pengajuan->approval && $pengajuan->approval->file_pdf)
                            <div class="mb-8 bg-green-500/10 border border-green-500/30 rounded-2xl p-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                <div>
                                    <h4 class="text-sm font-black text-green-400 mb-1">PDF SIMAKSI Sudah Dibuat</h4>
                                    <p class="text-[10px] font-bold text-green-100/60 tracking-wider">Nomor: {{ $pengajuan->approval->nomor_surat ?? '-' }}</p>
                                </div>
                                <a href="{{ route('admin.pengajuan.preview-pdf', $pengajuan->id) }}"
                                    class="bg-green-600 hover:bg-green-500 text-white px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-[0.1em] shadow-xl shadow-green-900/20 transition-all flex items-center gap-2">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Lihat / Preview PDF
                                </a>
                            </div>
                            <p class="text-[9px] text-green-100/40 mb-6 font-bold uppercase tracking-widest leading-relaxed">Anda dapat memperbarui data di bawah ini untuk men-generate ulang PDF (Nomor surat akan mengikuti urutan terbaru).</p>
                        @endif

                        <form action="{{ route('admin.pengajuan.generate-pdf', $pengajuan->id) }}" method="POST" class="space-y-12">
                            @csrf
                            
                            <!-- Kode Surat -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                                <div class="md:pt-2">
                                    <label class="text-[10px] font-black text-green-500 uppercase tracking-[0.3em]">Klasifikasi Surat</label>
                                    <p class="text-[8px] text-green-100/50 font-bold uppercase mt-1 leading-relaxed">Kode penomoran dokumen tengah.</p>
                                </div>
                                <div class="md:col-span-2">
                                    @php
                                        $currentKode = $pengajuan->approval->kode_surat ?? 'LIT.0.0';
                                        $isPreset = in_array($currentKode, ['LIT.0.0', 'HMS.2.0']);
                                    @endphp
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" x-data="{ selectedKode: '{{ $isPreset ? $currentKode : 'opsional' }}' }">
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="kode_choice" value="LIT.0.0" @change="selectedKode = 'LIT.0.0'" {{ $currentKode == 'LIT.0.0' ? 'checked' : '' }} class="peer absolute opacity-0">
                                            <div class="px-4 py-3 rounded-xl bg-green-900/50 border border-green-800 text-green-100 text-center transition-all peer-checked:bg-green-500 peer-checked:border-green-400 peer-checked:text-white peer-checked:shadow-xl peer-checked:shadow-green-500/20">
                                                <p class="text-xs font-black tracking-widest">LIT.0.0</p>
                                                <p class="text-[7px] font-bold uppercase tracking-widest mt-0.5 opacity-60">Penelitian</p>
                                            </div>
                                        </label>
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="kode_choice" value="HMS.2.0" @change="selectedKode = 'HMS.2.0'" {{ $currentKode == 'HMS.2.0' ? 'checked' : '' }} class="peer absolute opacity-0">
                                            <div class="px-4 py-3 rounded-xl bg-green-900/50 border border-green-800 text-green-100 text-center transition-all peer-checked:bg-green-500 peer-checked:border-green-400 peer-checked:text-white peer-checked:shadow-xl peer-checked:shadow-green-500/20">
                                                <p class="text-xs font-black tracking-widest">HMS.2.0</p>
                                                <p class="text-[7px] font-bold uppercase tracking-widest mt-0.5 opacity-60">Dokumentasi</p>
                                            </div>
                                        </label>
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="kode_choice" value="opsional" @change="selectedKode = 'opsional'" {{ !$isPreset ? 'checked' : '' }} class="peer absolute opacity-0">
                                            <div class="px-4 py-3 rounded-xl bg-green-900/50 border border-green-800 text-green-100 text-center transition-all peer-checked:bg-green-500 peer-checked:border-green-400 peer-checked:text-white">
                                                <p class="text-xs font-black tracking-widest">CUSTOM</p>
                                                <p class="text-[7px] font-bold uppercase tracking-widest mt-0.5 opacity-60">Manual</p>
                                            </div>
                                        </label>
                                        
                                        <div class="sm:col-span-3 mt-2" x-show="selectedKode === 'opsional'" x-transition>
                                            <input type="text" name="kode_surat_manual" class="w-full bg-green-900/50 border border-green-800 rounded-xl px-5 py-3 text-white font-black text-xs focus:border-green-500 outline-none" placeholder="Masukkan kode manual... (Cth: HKM.1.2)">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="h-px bg-white/10"></div>

                            <!-- Penandatangan -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start" x-data="{ 
                                selectedTtd: 'ttd_a',
                                data: {
                                    'ttd_a': { nama: '{{ addslashes($ttd_a['nama'] ?? '') }}', nip: '{{ addslashes($ttd_a['nip'] ?? '') }}', jabatan: '{{ addslashes($ttd_a['jabatan'] ?? '') }}' },
                                    'ttd_b': { nama: '{{ addslashes($ttd_b['nama'] ?? '') }}', nip: '{{ addslashes($ttd_b['nip'] ?? '') }}', jabatan: '{{ addslashes($ttd_b['jabatan'] ?? '') }}' },
                                    'manual': { nama: '', nip: '', jabatan: '' }
                                }
                            }">
                                <div class="md:pt-2">
                                    <label class="text-[10px] font-black text-green-500 uppercase tracking-[0.3em]">Pejabat Pengesah</label>
                                    <p class="text-[8px] text-green-100/50 font-bold uppercase mt-1 leading-relaxed">Pilih pejabat penandatangan PDF.</p>
                                </div>
                                <div class="md:col-span-2 space-y-6">
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="ttd_choice" value="ttd_a" x-model="selectedTtd" class="peer absolute opacity-0">
                                            <div class="px-4 py-3 rounded-xl bg-green-900/50 border border-green-800 text-green-100 transition-all peer-checked:bg-green-500 peer-checked:border-green-400 peer-checked:text-white">
                                                <p class="text-[8px] font-black uppercase tracking-widest opacity-60">Kepala Balai</p>
                                                <p class="text-[10px] font-black truncate mt-1">{{ explode(',', $ttd_a['nama'])[0] }}</p>
                                            </div>
                                        </label>
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="ttd_choice" value="ttd_b" x-model="selectedTtd" class="peer absolute opacity-0">
                                            <div class="px-4 py-3 rounded-xl bg-green-900/50 border border-green-800 text-green-100 transition-all peer-checked:bg-green-500 peer-checked:border-green-400 peer-checked:text-white">
                                                <p class="text-[8px] font-black uppercase tracking-widest opacity-60">Kasubag TU</p>
                                                <p class="text-[10px] font-black truncate mt-1">{{ explode(',', $ttd_b['nama'])[0] }}</p>
                                            </div>
                                        </label>
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="ttd_choice" value="manual" x-model="selectedTtd" class="peer absolute opacity-0">
                                            <div class="px-4 py-3 rounded-xl bg-green-900/50 border border-green-800 text-green-100 transition-all peer-checked:bg-green-500 peer-checked:border-green-400 peer-checked:text-white">
                                                <p class="text-[8px] font-black uppercase tracking-widest opacity-60">Lainnya</p>
                                                <p class="text-[10px] font-black truncate mt-1">Manual</p>
                                            </div>
                                        </label>
                                    </div>

                                    <div x-show="selectedTtd === 'manual'" x-transition class="grid grid-cols-1 gap-4 p-6 bg-black/20 rounded-2xl border border-white/5">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="space-y-1 md:col-span-2">
                                                <label class="text-[8px] font-black text-green-600 uppercase tracking-widest">Nama Pejabat</label>
                                                <input type="text" name="penandatangan_nama" x-model="data[selectedTtd].nama" class="w-full bg-transparent border-b border-green-900/50 py-1.5 text-white font-black text-xs focus:border-green-500 outline-none transition-colors" placeholder="Ketik nama lengkap pejabat...">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-[8px] font-black text-green-600 uppercase tracking-widest">NIP / Identitas</label>
                                                <input type="text" name="penandatangan_nip" x-model="data[selectedTtd].nip" class="w-full bg-transparent border-b border-green-900/50 py-1.5 text-white font-black text-xs focus:border-green-500 outline-none transition-colors" placeholder="Ketik NIP...">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-[8px] font-black text-green-600 uppercase tracking-widest">Jabatan Administratif</label>
                                                <input type="text" name="penandatangan_jabatan" x-model="data[selectedTtd].jabatan" class="w-full bg-transparent border-b border-green-900/50 py-1.5 text-white font-black text-xs focus:border-green-500 outline-none transition-colors" placeholder="Ketik jabatan...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="h-px bg-white/10"></div>

                            <!-- Additional Fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black text-green-500 uppercase tracking-widest">Referensi Surat Pengantar</label>
                                    <textarea name="keterangan_surat_pengantar" rows="2" required class="w-full bg-green-900/30 border border-green-800 rounded-2xl px-5 py-3 text-green-100 font-bold text-[11px] focus:border-green-500 outline-none transition-all placeholder:text-green-800/50" placeholder="Ketik rincian surat pengantar pemohon...">{{ old('keterangan_surat_pengantar', $pengajuan->approval->keterangan_surat_pengantar ?? '') }}</textarea>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black text-green-500 uppercase tracking-widest">Tarif PNBP Setoran (IDR)</label>
                                    <div class="relative">
                                        <div class="absolute left-5 top-1/2 -translate-y-1/2 text-green-700 font-black text-[11px]">RP</div>
                                        <input type="number" name="tarif_pnbp" required class="w-full bg-green-900/30 border border-green-800 rounded-2xl px-12 py-3 text-green-100 font-black text-lg focus:border-green-500 outline-none transition-all" value="{{ old('tarif_pnbp', $pengajuan->approval->tarif_pnbp ?? '') }}">
                                    </div>
                                    <p class="text-[8px] text-green-500 font-bold uppercase tracking-widest text-center">Nominal yang akan dicantumkan di PDF</p>
                                </div>
                            </div>

                            <div class="pt-4">
                                <button type="submit"
                                    class="w-full bg-white text-green-950 px-8 py-5 rounded-2xl text-[12px] font-black uppercase tracking-[0.4em] shadow-2xl shadow-white/5 hover:bg-green-100 hover:-translate-y-1 active:scale-95 transition-all flex items-center justify-center gap-3 group">
                                    <svg class="h-4 w-4 transition-transform group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                    Generate SIMAKSI
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            @if($pengajuan->approval && $pengajuan->approval->file_pdf)
                <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden mt-8">
                    <div class="px-6 py-4 bg-green-50/30 border-b border-green-50 flex justify-between items-center">
                        <h3 class="text-base font-black text-gray-900 tracking-tight">Preview SIMAKSI PDF</h3>
                        <div class="flex gap-3">
                            <a href="{{ route('admin.pengajuan.preview-pdf', $pengajuan->id) }}" class="text-xs font-bold text-green-700 bg-green-100 hover:bg-green-200 px-3 py-1.5 rounded-lg transition-all">Mode Cetak</a>
                            <a href="{{ asset('storage/' . $pengajuan->approval->file_pdf) }}" target="_blank" class="text-xs font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-all">Buka Tab Baru</a>
                        </div>
                    </div>
                    <div class="p-0 h-[600px] w-full bg-gray-50 relative">
                        <iframe src="{{ asset('storage/' . str_replace(' ', '%20', $pengajuan->approval->file_pdf)) }}#view=FitH" class="w-full h-full border-none">
                            <p class="text-center mt-10 text-sm text-gray-500">Browser Anda tidak mendukung preview PDF. <a href="{{ asset('storage/' . $pengajuan->approval->file_pdf) }}" target="_blank" class="text-blue-500 underline">Unduh PDF</a>.</p>
                        </iframe>
                    </div>
                </div>
            @endif

        </div>

        <!-- RIGHT COLUMN: Tools & Logs -->
        <div class="space-y-12">
            
            <!-- UPDATE STATUS CARD -->
            <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
                <div class="px-6 py-4 bg-green-50/30 border-b border-green-50">
                    <h3 class="text-base font-black text-gray-900 tracking-tight">Opsi Kontrol Admin</h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.pengajuan.status', $pengajuan->id) }}" method="POST" class="space-y-5">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-3">
                            <div class="relative" x-data="{ open: false, status: '{{ $pengajuan->status }}' }">
                                <label class="text-[8px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-1.5 block">Ubah Status Progres</label>
                                <select name="status" id="statusSelect" @change="toggleSchedulingFields()" class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-3 text-[11px] font-black text-gray-800 appearance-none focus:outline-none focus:border-green-500 transition-all cursor-pointer">
                                    <option value="menunggu" {{ $pengajuan->status == 'menunggu' ? 'selected' : '' }}>MENUNGGU</option>
                                    <option value="disetujui" {{ $pengajuan->status == 'disetujui' ? 'selected' : '' }}>DISETUJUI (GEN-PDF)</option>
                                    <option value="dijadwalkan presentasi" {{ $pengajuan->status == 'dijadwalkan presentasi' ? 'selected' : '' }}>JADWAL PRESENTASI</option>
                                    <option value="revisi" {{ $pengajuan->status == 'revisi' ? 'selected' : '' }}>BUTUH REVISI</option>
                                </select>
                            </div>

                            <div id="schedulingFields" class="{{ $pengajuan->status !== 'dijadwalkan presentasi' ? 'hidden' : '' }} space-y-4 animate-in slide-in-from-top-2 duration-300">
                                <div class="p-4 bg-blue-50/30 rounded-2xl border border-blue-100/50 space-y-3">
                                    <div>
                                        <label class="text-[8px] font-black text-blue-600 uppercase tracking-widest ml-1 block mb-1.5">Link Virtual Meeting</label>
                                        <input type="url" name="zoom_link" value="{{ $pengajuan->zoom_link }}" class="w-full bg-white border-2 border-blue-50 rounded-xl px-4 py-2.5 text-[10px] font-bold text-gray-700 outline-none focus:border-blue-400" placeholder="https://zoom.us/...">
                                    </div>
                                    <div>
                                        <label class="text-[8px] font-black text-blue-600 uppercase tracking-widest ml-1 block mb-1.5">Waktu Presentasi</label>
                                        <input type="datetime-local" name="jadwal_presentasi" value="{{ $pengajuan->jadwal_presentasi ? \Carbon\Carbon::parse($pengajuan->jadwal_presentasi)->format('Y-m-d\TH:i') : '' }}" class="w-full bg-white border-2 border-blue-50 rounded-xl px-4 py-2.5 text-[10px] font-bold text-gray-700 outline-none focus:border-blue-400">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="text-[8px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-1.5 block">Catatan Internal / Untuk Pemohon</label>
                                <textarea name="catatan" rows="3" class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-3 text-[10px] font-bold text-gray-700 focus:outline-none focus:border-green-500 transition-all" placeholder="Tulis instruksi revisi atau catatan penting disini...">{{ $pengajuan->catatan }}</textarea>
                            </div>

                            <button type="submit" class="w-full bg-green-950 text-white px-6 py-4 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg hover:bg-green-800 transition-all hover:-translate-y-0.5 active:scale-95">
                                Update Progres
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TIMELINE CARD -->
            <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
                <div class="px-6 py-4 bg-green-50/30 border-b border-green-50">
                    <h3 class="text-base font-black text-gray-900 tracking-tight">Riwayat Progres</h3>
                </div>
                <div class="p-6">
                    <div class="relative pl-6 space-y-8">
                        <div class="absolute left-[3px] top-2 bottom-4 w-0.5 bg-green-50"></div>
                        
                        @forelse($pengajuan->statusLogs as $log)
                            <div class="relative group">
                                @php
                                    $pointColor = match($log->status) {
                                        'disetujui' => 'bg-green-500',
                                        'revisi' => 'bg-purple-500',
                                        'sudah di revisi' => 'bg-blue-500',
                                        'menunggu' => 'bg-amber-400',
                                        'dijadwalkan presentasi' => 'bg-blue-400',
                                        default => 'bg-gray-400'
                                    };
                                @endphp
                                <div class="absolute -left-[27px] top-1 w-5 h-5 rounded-full border-[3px] border-white shadow-sm {{ $pointColor }} transition-transform group-hover:scale-125 z-10 transition-all"></div>
                                <div class="flex flex-col">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="text-[9px] font-black uppercase tracking-widest text-green-900">{{ $log->status == 'sudah di revisi' ? 'KIRIM ULANG REVISI' : $log->status }}</span>
                                        <span class="text-[8px] font-bold text-gray-300 uppercase tracking-tighter">{{ $log->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-[11px] font-medium text-gray-500 leading-relaxed">{{ $log->catatan ?: 'Status berhasil diperbarui.' }}</p>
                                    <p class="text-[7.5px] font-black text-green-600/30 uppercase mt-1 tracking-widest">{{ $log->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 opacity-40">
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Tiada riwayat awal</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Data (Keep Logic, Refine Style) -->
    <div id="modalEditData" class="fixed inset-0 z-[200] hidden overflow-y-auto" x-data="{ closing: false }">
        <div class="flex items-center justify-center min-h-screen px-6 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-black/40 backdrop-blur-sm" @click="document.getElementById('modalEditData').classList.add('hidden')" aria-hidden="true"></div>
            
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-10 sm:align-middle sm:max-w-xl sm:w-full border border-green-50">
                <form action="{{ route('admin.pengajuan.data', $pengajuan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="px-8 py-6 border-b border-green-50 bg-green-50/30 flex justify-between items-center">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Koreksi Lembar Data</h3>
                        <button type="button" @click="document.getElementById('modalEditData').classList.add('hidden')" class="text-gray-400 hover:text-gray-900 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="px-8 py-8 space-y-6 max-h-[60vh] overflow-y-auto custom-scrollbar">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama Pemohon</label>
                                <input type="text" name="nama_pemohon" value="{{ $pengajuan->nama_pemohon }}" required class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-green-500 transition-all">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1">No. Identitas</label>
                                <input type="text" name="identitas" value="{{ $pengajuan->identitas }}" required class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-green-500 transition-all">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1">Jabatan</label>
                                <input type="text" name="jabatan" value="{{ $pengajuan->jabatan }}" required class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-green-500 transition-all">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1">Asal Instansi</label>
                                <input type="text" name="instansi" value="{{ $pengajuan->instansi }}" required class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-green-500 transition-all">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1">Nomor WhatsApp</label>
                            <input type="text" name="nomor_hp" value="{{ $pengajuan->nomor_hp }}" class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-green-500 transition-all">
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1">Tujuan & Objek Kegiatan</label>
                            <textarea name="tujuan" required rows="3" class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-[11px] font-bold text-gray-700 focus:outline-none focus:border-green-500 transition-all">{{ $pengajuan->tujuan }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" value="{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('Y-m-d') }}" required class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-green-500 transition-all">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" value="{{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('Y-m-d') }}" required class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:outline-none focus:border-green-500 transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="px-8 py-6 bg-gray-50 flex justify-end gap-3">
                        <button type="button" @click="document.getElementById('modalEditData').classList.add('hidden')" class="px-6 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest text-gray-400 hover:text-gray-900 transition-all">Batal</button>
                        <button type="submit" class="bg-green-950 text-white px-8 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-xl hover:bg-green-800 transition-all">Simpan Koreksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleSchedulingFields() {
            const status = document.getElementById('statusSelect').value;
            const fields = document.getElementById('schedulingFields');
            if (status === 'dijadwalkan presentasi') {
                fields.classList.remove('hidden');
            } else {
                fields.classList.add('hidden');
            }
        }
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</x-admin-layout>