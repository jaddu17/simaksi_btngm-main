<x-admin-layout>
    <!-- Header Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-black text-emerald-950 tracking-tighter">Laporan SIMAKSI</h2>
        <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-[0.3em] mt-1.5 opacity-60">Rekapitulasi Data</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Total Pengajuan -->
        <div class="bg-white p-6 rounded-2xl shadow-xl shadow-emerald-900/5 border border-emerald-50 relative overflow-hidden group hover:-translate-y-1 transition-all">
            <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:scale-110 transition-transform">
                <svg class="h-16 w-16" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2m0 16H5V5h14v14zM7 10h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z"/></svg>
            </div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                </div>
                <div>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest leading-none mb-1.5">Volume Pengajuan</p>
                    <h3 class="text-3xl font-black text-gray-900 leading-none">{{ $rekapStatus['total'] }}</h3>
                </div>
            </div>
        </div>

        <!-- Citizenship Recap (Span 2) -->
        <div class="lg:col-span-2 bg-emerald-950 p-6 rounded-2xl shadow-xl shadow-emerald-950/20 text-white relative overflow-hidden">
            <div class="absolute -right-8 -top-8 opacity-10">
                <svg class="h-48 w-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
            </div>
            <div class="relative z-10">
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] mb-4 opacity-40">Distribusi Kewarganegaraan</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white/5 border border-white/10 p-4 rounded-2xl backdrop-blur-md hover:bg-white/10 transition-colors">
                        <div class="flex items-end justify-between">
                            <p class="text-3xl font-black">{{ $rekapKewarganegaraan['wni'] }}</p>
                            <span class="text-[9px] bg-emerald-500 px-2.5 py-1 rounded-full font-black uppercase tracking-widest">WNI</span>
                        </div>
                        <p class="text-[8px] font-bold uppercase tracking-widest text-emerald-400 mt-1.5">Warga Negara Indonesia</p>
                    </div>
                    <div class="bg-white/5 border border-white/10 p-4 rounded-2xl backdrop-blur-md hover:bg-white/10 transition-colors">
                        <div class="flex items-end justify-between">
                            <p class="text-3xl font-black">{{ $rekapKewarganegaraan['wna'] }}</p>
                            <span class="text-[9px] bg-amber-500 px-2.5 py-1 rounded-full font-black text-amber-950 uppercase tracking-widest">WNA</span>
                        </div>
                        <p class="text-[8px] font-bold uppercase tracking-widest text-green-400 mt-1.5">Warga Negara Asing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export & Filter Toolbar -->
    <div class="space-y-6 mb-8">
        <!-- Main Filter Form -->
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="bg-white p-6 rounded-xl shadow-xl shadow-emerald-900/5 border border-emerald-50 flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label for="month" class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-1.5 block">Periode Bulan</label>
                <select name="month" id="month" class="w-full bg-gray-50 border-2 border-emerald-50 rounded-xl px-4 py-2.5 text-xs font-black text-gray-800 focus:outline-none focus:border-emerald-500 transition-all appearance-none cursor-pointer">
                    <option value="">Seluruh Bulan</option>
                    @foreach($months as $num => $name)
                        <option value="{{ $num }}" {{ $selectedMonth == $num ? 'selected' : '' }}>{{ strtoupper($name) }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex-1 min-w-[120px]">
                <label for="year" class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-1.5 block">Tahun Kalender</label>
                <select name="year" id="year" class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2.5 text-xs font-black text-gray-800 focus:outline-none focus:border-green-500 transition-all appearance-none cursor-pointer">
                    <option value="all" {{ $selectedYear == 'all' ? 'selected' : '' }}>SEMUA TAHUN</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-3 flex-1 min-w-[220px]">
                <div class="w-[100px]">
                    <label for="start_year" class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Range Awal</label>
                    <select name="start_year" id="start_year" class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2 text-[11px] font-black text-gray-800 focus:outline-none focus:border-green-500 transition-all cursor-pointer">
                        <option value="">-</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ $startYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-[100px]">
                    <label for="end_year" class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Range Akhir</label>
                    <select name="end_year" id="end_year" class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2 text-[11px] font-black text-gray-800 focus:outline-none focus:border-green-500 transition-all cursor-pointer">
                        <option value="">-</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ $endYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex-1 min-w-[250px]">
                <label for="jenis_kegiatan_id" class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Klasifikasi Kegiatan</label>
                <select name="jenis_kegiatan_id" id="jenis_kegiatan_id" class="w-full bg-gray-50 border-2 border-green-50 rounded-xl px-4 py-2 text-[11px] font-black text-gray-800 focus:outline-none focus:border-green-500 transition-all cursor-pointer">
                    <option value="">SELURUH KLASIFIKASI</option>
                    @foreach($jenisKegiatan as $jenis)
                        <option value="{{ $jenis->id }}" {{ $selectedJenisKegiatan == $jenis->id ? 'selected' : '' }}>{{ strtoupper($jenis->nama) }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-emerald-950 text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl h-[42px] hover:bg-emerald-800 transition-all active:scale-95 flex items-center justify-center">
                Filter Data
            </button>
        </form>

        <!-- Export Banner -->
        <div class="bg-emerald-900 p-6 rounded-xl shadow-xl shadow-emerald-900/10 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
            <div class="absolute left-0 top-0 w-full h-full opacity-10 pointer-events-none">
                <svg class="h-full w-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0 100 L100 0 L100 100 Z" /></svg>
            </div>
            <div class="relative z-10 flex items-center gap-6">
                <div class="w-14 h-14 rounded-2xl bg-emerald-500 flex items-center justify-center text-white shadow-xl shadow-emerald-500/20 shrink-0">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 17v-2a4 4 0 014-4h4m-4 4l-4-4m4 4l4-4m-5 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <div>
                    <h4 class="text-xl font-black text-white tracking-tight leading-tight">Export Spreadsheet (Excel)</h4>
                    <p class="text-[9px] text-emerald-300 font-bold uppercase tracking-widest mt-1 opacity-70">Automasi Rekap Kerja & Pengarsipan Digital</p>
                </div>
            </div>
            <button type="button" onclick="showExportPreview()" class="relative z-10 bg-white text-emerald-950 px-8 py-4 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-2xl hover:bg-emerald-50 transition-all flex items-center gap-3 group">
                Preview & Download
                <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </button>
        </div>
    </div>

    <!-- Analytics Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Distribution Pie Chart -->
        <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
            <div class="px-6 py-4 bg-green-50/30 border-b border-green-50 flex flex-col">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Komposisi Klasifikasi</h3>
                <span class="text-[8px] font-bold text-green-600 uppercase tracking-widest mt-0.5">Persentase distribusi per jenis kegiatan</span>
            </div>
            <div class="p-6">
                <div class="relative min-h-[300px] flex items-center justify-center">
                    @if($rekapStatus['total'] > 0)
                        <canvas id="overallChart"></canvas>
                    @else
                        <div class="text-center py-10 grayscale opacity-30">
                            <svg class="h-14 w-14 mx-auto mb-3 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" /><path d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" /></svg>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Tiada data tersedia</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Volume Bar Chart -->
        <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
            <div class="px-6 py-4 bg-green-50/30 border-b border-green-50">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Statistik Volume Per Jenis</h3>
                <span class="text-[8px] font-bold text-green-600 uppercase tracking-widest mt-0.5">Totalitas pengajuan dalam angka absolut</span>
            </div>
            <div class="p-6">
                <div class="relative min-h-[300px] flex items-center justify-center">
                    @if($rekapStatus['total'] > 0)
                        <canvas id="periodChart"></canvas>
                    @else
                        <div class="text-center py-10 grayscale opacity-30">
                            <svg class="h-14 w-14 mx-auto mb-3 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Periode tidak berpencatatan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Trend Line Chart -->
        <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
            <div class="px-6 py-4 bg-green-50/30 border-b border-green-50">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Tren Fluktuasi Bulanan</h3>
                <span class="text-[8px] font-bold text-green-600 uppercase tracking-widest mt-0.5">Pergerakan frekuensi pengajuan per periode</span>
            </div>
            <div class="p-6">
                <div class="relative min-h-[300px] flex items-center justify-center px-4">
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Yearly Comparison Chart -->
        <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
            <div class="px-6 py-4 bg-green-50/30 border-b border-green-50">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Komparasi Antar Tahun</h3>
                <span class="text-[8px] font-bold text-green-600 uppercase tracking-widest mt-0.5">Evaluasi pertumbuhan pengajuan tahunan</span>
            </div>
            <div class="p-6">
                <div class="relative min-h-[300px] flex items-center justify-center px-4">
                    <canvas id="yearlyComparisonChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table Summary -->
    <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden mb-8">
        <div class="px-6 py-5 border-b border-green-50 bg-green-50/30 flex items-center justify-between">
            <div>
                <h3 class="text-xl font-black text-gray-900 tracking-tight">Data Tabular Per Klasifikasi</h3>
                <p class="text-[9px] font-bold text-green-600 uppercase tracking-[0.2em] mt-0.5">Basis data kegiatan berdasarkan filter aktif</p>
            </div>
            <div class="px-5 py-2 bg-white border border-green-100 rounded-xl text-[9px] font-black text-green-800 uppercase tracking-widest shadow-sm">
                {{ isset($months[(string) $selectedMonth]) ? $months[(string) $selectedMonth] : 'Seluruh Bulan' }}
                @if($selectedYear !== 'all') / {{ $selectedYear }} @endif
            </div>
        </div>
        <div class="p-2 overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-[9px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">Jenis Klasifikasi Kegiatan</th>
                        <th class="px-6 py-4 text-[9px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 text-center">Volume Data</th>
                        <th class="px-6 py-4 text-[9px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 text-right">Aksi Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanJenis as $laporan)
                        <tr class="group hover:bg-green-50/30 transition-colors cursor-pointer" onclick="showDetail({{ $laporan['id'] }}, '{{ $laporan['nama'] }}')">
                            <td class="px-6 py-4 border-b border-gray-50">
                                <div class="flex items-center gap-4">
                                    <div class="w-3 h-3 rounded-full shadow-inner" style="background-color: var(--chart-color-{{ $loop->index }})"></div>
                                    <span class="text-sm font-black text-gray-800 tracking-tight group-hover:text-green-900 group-hover:translate-x-1 transition-all">{{ $laporan['nama'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 border-b border-gray-50 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black bg-green-50 text-green-700 shadow-sm border border-green-100">
                                    {{ $laporan['total'] }} UNIT
                                </span>
                            </td>
                            <td class="px-6 py-4 border-b border-gray-50 text-right">
                                <button class="w-8 h-8 rounded-xl bg-white border border-green-50 flex items-center justify-center text-green-400 group-hover:bg-green-950 group-hover:text-white group-hover:border-green-950 transition-all shadow-sm">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7" /></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-20 text-center grayscale opacity-30">
                                <svg class="h-16 w-16 mx-auto mb-4 text-green-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest">Rekaman data tidak ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Export Preview Modal (Modern Style) -->
    <div id="exportPreviewModal" class="fixed inset-0 z-[150] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-6 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-black/40 backdrop-blur-sm" onclick="closeExportPreview()"></div>
            
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-10 sm:align-middle sm:max-w-4xl sm:w-full border border-green-50">
                <div class="px-8 py-6 border-b border-green-50 bg-green-50/30 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Konfigurasi & Pratinjau Ekspor</h3>
                        <p class="text-[9px] font-bold text-green-600 uppercase tracking-widest mt-0.5">Validasi dataset sebelum kompilasi excel</p>
                    </div>
                    <button onclick="closeExportPreview()" class="text-gray-300 hover:text-gray-900 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                
                <div class="p-6">
                    <div class="bg-gray-50/50 rounded-2xl border border-green-50 overflow-hidden">
                        <div class="max-h-[350px] overflow-y-auto custom-scrollbar">
                            <table class="w-full text-left">
                                <thead class="sticky top-0 bg-green-950 text-white z-10">
                                    <tr>
                                        <th class="px-5 py-4 text-[8px] font-bold uppercase tracking-widest">No</th>
                                        <th class="px-5 py-4 text-[8px] font-bold uppercase tracking-widest">Referensi Surat</th>
                                        <th class="px-5 py-4 text-[8px] font-bold uppercase tracking-widest">Pemohon</th>
                                        <th class="px-5 py-4 text-[8px] font-bold uppercase tracking-widest">NIM/NIK</th>
                                        <th class="px-5 py-4 text-[8px] font-bold uppercase tracking-widest text-center">Periode Kegiatan</th>
                                    </tr>
                                </thead>
                                <tbody id="export-preview-body" class="divide-y divide-green-50 text-[11px] font-medium text-gray-700">
                                    <!-- Dynamic Content -->
                                </tbody>
                            </table>
                            <div id="export-loader" class="py-10 text-center hidden">
                                <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-green-600 border-t-transparent"></div>
                                <p class="mt-3 text-[10px] font-black text-green-900 tracking-widest uppercase">Sinkronisasi Data...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-8 py-6 bg-green-50/30 border-t border-green-50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="px-4 py-1.5 bg-green-950 rounded-full text-[9px] font-black text-white uppercase tracking-widest">
                            Dataset: <span id="export-total-count" class="text-green-300 ml-1">0</span> ITEM
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="closeExportPreview()" class="px-6 py-3 rounded-xl text-[10px] font-black uppercase text-gray-400 hover:text-gray-900 transition-all">Cancel</button>
                        <button onclick="confirmExport()" class="bg-green-950 text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl hover:bg-green-800 transition-all flex items-center gap-2">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            Download
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Selection Modal (Modern Style) -->
    <div id="detailModal" class="fixed inset-0 z-[150] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-6 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-black/40 backdrop-blur-sm" onclick="closeModal()"></div>
            
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-10 sm:align-middle sm:max-w-4xl sm:w-full border border-green-50">
                <div class="px-8 py-6 border-b border-green-50 bg-green-50/30 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight" id="modal-title">Lembar Rincian Klasifikasi</h3>
                        <p class="text-[9px] font-bold text-green-600 uppercase tracking-widest mt-0.5" id="modal-subtitle">Daftar entitas permohonan aktif</p>
                    </div>
                    <button onclick="closeModal()" class="text-gray-300 hover:text-gray-900 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                
                <div class="p-6">
                    <div class="bg-gray-50/50 rounded-2xl border border-green-50 overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-green-950 text-white">
                                <tr>
                                    <th class="px-6 py-4 text-[8px] font-bold uppercase tracking-widest">Identitas Pemohon</th>
                                    <th class="px-6 py-4 text-[8px] font-bold uppercase tracking-widest">Asal Instansi</th>
                                    <th class="px-6 py-4 text-[8px] font-bold uppercase tracking-widest">Kurun Waktu</th>
                                    <th class="px-6 py-4 text-[8px] font-bold uppercase tracking-widest text-center">Status</th>
                                    <th class="px-6 py-4"></th>
                                </tr>
                            </thead>
                            <tbody id="modal-content-body" class="divide-y divide-green-50 text-[11px] font-black text-gray-800 leading-tight">
                                <!-- Ajax Content -->
                            </tbody>
                        </table>
                        <div id="modal-loader" class="py-10 text-center hidden">
                            <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 border-green-600 border-t-transparent"></div>
                            <p class="mt-4 text-[10px] font-black text-green-950 tracking-widest uppercase">Mengambil data arsip...</p>
                        </div>
                    </div>
                </div>

                <div class="px-8 py-6 bg-gray-50 flex justify-end">
                    <button onclick="closeModal()" class="bg-green-950 text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl hover:bg-green-800 transition-all">Selesai</button>
                </div>
            </div>
        </div>
    </div>

    <!-- System Interaction Modals (Confirm, Success, Loader) -->
    <!-- Confirmation Modal -->
    <div id="exportConfirmModal" class="fixed inset-0 z-[160] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-6">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" onclick="closeExportConfirm()"></div>
            <div class="relative bg-white rounded-2xl p-8 max-w-sm w-full shadow-2xl text-center border border-green-50">
                <div class="w-16 h-16 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 mx-auto mb-6 shadow-inner shadow-green-900/5">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <h3 class="text-xl font-black text-gray-900 tracking-tight mb-2">Cetak Spreadsheet?</h3>
                <p class="text-[11px] font-bold text-gray-500 leading-relaxed mb-8 px-4 whitespace-pre-line">Dataset akan dikompilasi ke format .xlsx untuk sistem pelaporan eksternal.</p>
                <div class="space-y-3">
                    <button onclick="submitFinalExport()" class="w-full bg-green-950 text-white py-4 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl hover:bg-green-800 transition-all">YA, EKSEKUSI EKSPOR</button>
                    <button onclick="closeExportConfirm()" class="w-full py-3 rounded-xl text-[10px] font-black uppercase text-gray-400 hover:text-gray-900 transition-all">BATALKAN</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="exportSuccessModal" class="fixed inset-0 z-[170] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-6">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-md" onclick="closeExportSuccess()"></div>
            <div class="relative bg-white rounded-2xl p-8 max-w-xs w-full shadow-2xl text-center border border-green-50">
                <div class="w-16 h-16 rounded-full bg-green-500 flex items-center justify-center text-white mx-auto mb-6 shadow-xl shadow-green-500/20">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4"><path d="M5 13l4 4L19 7" /></svg>
                </div>
                <h3 class="text-xl font-black text-gray-900 tracking-tight mb-2">Export Berhasil</h3>
                <p class="text-[10px] font-bold text-green-600 uppercase tracking-widest mb-8 opacity-70">File excel telah siap diunduh</p>
                <button onclick="closeExportSuccess()" class="w-full bg-green-950 text-white py-4 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-green-800 transition-all shadow-xl">MENGERTI</button>
            </div>
        </div>
    </div>

    <!-- Full Screen Loader -->
    <div id="exportLoaderFull" class="fixed inset-0 z-[180] hidden flex flex-col items-center justify-center bg-green-950/90 backdrop-blur-xl">
        <div class="relative">
            <div class="h-20 w-20 rounded-full border-4 border-green-900"></div>
            <div class="absolute inset-0 h-20 w-20 rounded-full border-4 border-white border-t-transparent animate-spin"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <svg class="h-6 w-6 text-white animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
            </div>
        </div>
        <div class="mt-8 text-center">
            <h3 class="text-base font-black text-white tracking-[0.2em] uppercase">MENGUMPULKAN DATA...</h3>
            <p class="text-[8px] text-green-400 font-bold uppercase tracking-[0.5em] mt-3 opacity-50">Sedang menyusun struktur spreadsheet</p>
        </div>
    </div>
    
    <!-- Hidden Form for Final Export -->
    <form id="finalExportForm" action="{{ route('admin.laporan.export') }}" method="GET" class="hidden">
        <input type="hidden" name="month" id="hidden_month">
        <input type="hidden" name="year" id="hidden_year">
        <input type="hidden" name="start_year" id="hidden_start_year">
        <input type="hidden" name="end_year" id="hidden_end_year">
        <input type="hidden" name="jenis_kegiatan_id" id="hidden_jenis_kegiatan_id">
    </form>

    <!-- Chart Logic & Global Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Chart.register(ChartDataLabels);

            const colors = [
                '#052e16', // green-950
                '#166534', // green-800
                '#15803d', // green-700
                '#16a34a', // green-600
                '#22c55e', // green-500
                '#4ade80', // green-400
                '#14532d', // green-900 alternative
                '#064e3b', // emerald-950 (still looks good in green theme)
                '#065f46', // emerald-800
                '#0f766e', // teal-700
            ];

            colors.forEach((color, i) => {
                document.documentElement.style.setProperty(`--chart-color-${i}`, color);
            });

            // PIE CHART CONFIG
            const ctxOverall = document.getElementById('overallChart');
            new Chart(ctxOverall, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($laporanJenis->pluck('nama')) !!},
                    datasets: [{
                        data: {!! json_encode($laporanJenis->pluck('total')) !!},
                        backgroundColor: colors,
                        borderWidth: 8,
                        borderColor: '#ffffff',
                        hoverOffset: 20
                    }]
                },
                options: {
                    cutout: '65%',
                    plugins: {
                        legend: { display: false },
                        datalabels: {
                            color: (ctx) => '#fff',
                            anchor: 'end',
                            align: 'start',
                            offset: 10,
                            font: { size: 10, weight: '900' },
                            formatter: (value, ctx) => {
                                if (value === 0) return null;
                                let sum = 0;
                                ctx.chart.data.datasets[0].data.map(data => { sum += data; });
                                return (value * 100 / sum).toFixed(0) + '%';
                            },
                            textAlign: 'center',
                            display: 'auto'
                        },
                        tooltip: {
                            backgroundColor: '#052e16',
                            padding: 8,
                            titleFont: { size: 10, weight: 'bold' },
                            bodyFont: { size: 9 },
                            cornerRadius: 8,
                            displayColors: true
                        }
                    },
                    maintainAspectRatio: false,
                    responsive: true
                }
            });

            // BAR CHART CONFIG
            @if($rekapStatus['total'] > 0)
                const ctxPeriod = document.getElementById('periodChart');
                new Chart(ctxPeriod, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartLabels) !!},
                        datasets: [{
                            data: {!! json_encode($chartData) !!},
                            backgroundColor: colors,
                            borderRadius: 20,
                            barThickness: 30,
                            maxBarThickness: 50
                        }]
                    },
                    options: {
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { font: { size: 9, weight: '900' }, color: '#052e16' } },
                            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 9, weight: 'bold' }, stepSize: 1, color: '#94a3b8' } }
                        },
                        maintainAspectRatio: false,
                        responsive: true
                    }
                });
            @endif

            // TREND LINE CHART
            const ctxMonthlyTrend = document.getElementById('monthlyTrendChart');
            new Chart(ctxMonthlyTrend, {
                type: 'line',
                data: {
                    labels: {!! json_encode($monthlyTrendLabels) !!},
                    datasets: [{
                        data: {!! json_encode($monthlyTrendData) !!},
                        borderColor: '#052e16',
                        backgroundColor: 'rgba(5, 46, 22, 0.05)',
                        borderWidth: 4,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#052e16',
                        pointBorderWidth: 4,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { size: 9, weight: '900' }, color: '#052e16' } },
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 9, weight: 'bold' }, stepSize: 1, color: '#94a3b8' } }
                    },
                    maintainAspectRatio: false,
                    responsive: true
                }
            });

            // YEARLY COMPARISON
            const ctxYearlyComparison = document.getElementById('yearlyComparisonChart');
            new Chart(ctxYearlyComparison, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($yearlyComparisonLabels) !!},
                    datasets: [{
                        data: {!! json_encode($yearlyComparisonData) !!},
                        backgroundColor: '#064e3b',
                        borderRadius: 12,
                        barThickness: 40
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { size: 9, weight: '900' }, color: '#064e3b' } },
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 9, weight: 'bold' }, stepSize: 1, color: '#94a3b8' } }
                    },
                    maintainAspectRatio: false,
                    responsive: true
                }
            });

            // MODAL & AJAX HELPER FUNCTIONS
            window.showDetail = function (jenisId, jenisNama) {
                const modal = document.getElementById('detailModal');
                const modalTitle = document.getElementById('modal-title');
                const modalSubtitle = document.getElementById('modal-subtitle');
                const modalContent = document.getElementById('modal-content-body');
                const modalLoader = document.getElementById('modal-loader');

                modal.classList.remove('hidden');
                modalTitle.innerText = jenisNama;
                modalSubtitle.innerText = 'Rincian dataset per klasifikasi';
                modalContent.innerHTML = '';
                modalLoader.classList.remove('hidden');

                const month = document.getElementById('month').value;
                const year = document.getElementById('year').value;
                const startYear = document.getElementById('start_year').value;
                const endYear = document.getElementById('end_year').value;

                fetch(`{{ route('admin.laporan.detail') }}?jenis_kegiatan_id=${jenisId}&month=${month}&year=${year}&start_year=${startYear}&end_year=${endYear}`)
                    .then(response => response.json())
                    .then(data => {
                        modalLoader.classList.add('hidden');
                        if (data.length === 0) {
                            modalContent.innerHTML = `<tr><td colspan="5" class="py-20 text-center text-gray-400 font-bold italic text-xs uppercase tracking-widest">Dataset Kosong</td></tr>`;
                            return;
                        }

                        data.forEach(item => {
                            let statusBadge = '';
                            switch (item.status) {
                                case 'disetujui': statusBadge = 'bg-emerald-500 text-white'; break;
                                case 'menunggu': statusBadge = 'bg-amber-400 text-amber-950'; break;
                                case 'revisi': statusBadge = 'bg-purple-500 text-white'; break;
                                default: statusBadge = 'bg-gray-400 text-white';
                            }

                            modalContent.innerHTML += `
                                <tr class="hover:bg-emerald-50/50 transition-colors">
                                    <td class="px-8 py-6">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-gray-900">${item.nama_pemohon}</span>
                                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1">${item.identitas}</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-xs text-gray-500 font-bold uppercase truncate max-w-[200px]">${item.instansi || '-'}</td>
                                    <td class="px-8 py-6 text-[9px] font-black text-emerald-950 uppercase tracking-tighter">${item.tanggal_mulai} — ${item.tanggal_selesai}</td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest ${statusBadge}">
                                            ${item.status}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <a href="${item.url}" class="w-8 h-8 rounded-xl bg-white border border-emerald-50 inline-flex items-center justify-center text-emerald-600 hover:bg-emerald-950 hover:text-white hover:border-emerald-950 transition-all shadow-sm">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7" /></svg>
                                        </a>
                                    </td>
                                </tr>
                            `;
                        });
                    });
            };

            window.closeModal = function() { document.getElementById('detailModal').classList.add('hidden'); };

            window.showExportPreview = function() {
                const modal = document.getElementById('exportPreviewModal');
                const content = document.getElementById('export-preview-body');
                const loader = document.getElementById('export-loader');
                const totalCountLabel = document.getElementById('export-total-count');

                modal.classList.remove('hidden');
                content.innerHTML = '';
                loader.classList.remove('hidden');

                const month = document.getElementById('month').value;
                const year = document.getElementById('year').value;
                const startYear = document.getElementById('start_year').value;
                const endYear = document.getElementById('end_year').value;
                const jenisId = document.getElementById('jenis_kegiatan_id').value;

                fetch(`{{ route('admin.laporan.preview') }}?month=${month}&year=${year}&start_year=${startYear}&end_year=${endYear}&jenis_kegiatan_id=${jenisId}`)
                    .then(response => response.json())
                    .then(data => {
                        loader.classList.add('hidden');
                        totalCountLabel.innerText = data.length;
                        
                        if (data.length === 0) {
                            content.innerHTML = `<tr><td colspan="5" class="py-20 text-center text-gray-400 font-bold italic text-xs uppercase tracking-widest">Tiada rekaman data untuk diekspor</td></tr>`;
                            return;
                        }

                        data.slice(0, 50).forEach((item, index) => {
                            content.innerHTML += `
                                <tr class="hover:bg-emerald-50/30 transition-colors">
                                    <td class="px-6 py-4 text-[9px] font-black text-emerald-900/50">${index + 1}</td>
                                    <td class="px-6 py-4 text-[9px] font-black text-gray-400 font-mono tracking-tighter">${item.nomor_surat || '-'}</td>
                                    <td class="px-6 py-4 text-[10px] font-black text-gray-800">${item.nama_pemohon}</td>
                                    <td class="px-6 py-4 text-[9px] font-bold text-gray-400">${item.identitas}</td>
                                    <td class="px-6 py-4 text-center text-[9px] font-black text-emerald-950">${item.tanggal_mulai} — ${item.tanggal_selesai}</td>
                                </tr>
                            `;
                        });
                        
                        if(data.length > 50) {
                            content.innerHTML += `<tr><td colspan="5" class="py-4 text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">... showing first 50 results ...</td></tr>`;
                        }
                    });
            };

            window.closeExportPreview = function() { document.getElementById('exportPreviewModal').classList.add('hidden'); };
            window.confirmExport = function() { document.getElementById('exportConfirmModal').classList.remove('hidden'); };
            window.closeExportConfirm = function() { document.getElementById('exportConfirmModal').classList.add('hidden'); };

            window.submitFinalExport = function() {
                closeExportConfirm();
                closeExportPreview();
                document.getElementById('exportLoaderFull').classList.remove('hidden');

                // Sync hidden inputs for export form
                document.getElementById('hidden_month').value = document.getElementById('month').value;
                document.getElementById('hidden_year').value = document.getElementById('year').value;
                document.getElementById('hidden_start_year').value = document.getElementById('start_year').value;
                document.getElementById('hidden_end_year').value = document.getElementById('end_year').value;
                document.getElementById('hidden_jenis_kegiatan_id').value = document.getElementById('jenis_kegiatan_id').value;

                // Submit form
                setTimeout(() => {
                    document.getElementById('finalExportForm').submit();
                    document.getElementById('exportLoaderFull').classList.add('hidden');
                    document.getElementById('exportSuccessModal').classList.remove('hidden');
                }, 1500);
            };

            window.closeExportSuccess = function() { document.getElementById('exportSuccessModal').classList.add('hidden'); };
        });
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
        
        canvas {
            filter: drop-shadow(0 15px 30px rgba(6, 78, 59, 0.05));
        }
    </style>
</x-admin-layout>