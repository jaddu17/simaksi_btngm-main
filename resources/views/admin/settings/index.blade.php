<x-admin-layout>
    <div class="max-w-6xl mx-auto" x-data="{
        formatCurrency(val) {
            if (!val) return '';
            let valStr = val.toString().replace(/\D/g, '');
            return valStr.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    }">
        <div class="space-y-12 pb-16">
            <!-- HEADER AREA -->
            <div class="mb-8">
                <h2 class="text-2xl font-black text-emerald-950 tracking-tighter">Pengaturan Sistem</h2>
                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-[0.3em] mt-1.5 opacity-70">Konfigurasi Pejabat, Ketentuan, dan Tarif SIMAKSI</p>
            </div>

            <!-- SECTION: PENGATURAN PEJABAT -->
            <section>
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-1 bg-emerald-500 rounded-full"></div>
                            <h2 class="text-xl font-black text-gray-900 tracking-tight">Pejabat Administrasi</h2>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-xl shadow-emerald-900/5 border border-emerald-50 overflow-hidden">
                        <div class="px-6 py-4 bg-emerald-50/50 border-b border-emerald-100 flex items-center justify-between">
                            <h3 class="font-black text-emerald-800 text-[9px] uppercase tracking-[0.2em]">Informasi Penandatangan</h3>
                            <div class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                        </div>
                        
                        <div class="p-6 space-y-8">
                            @foreach($pejabat['settings'] as $groupKey => $group)
                                <div class="group/section">
                                    <div class="flex items-center gap-2 mb-6">
                                        <div class="w-1.5 h-1.5 rounded-full bg-emerald-200 group-hover/section:bg-emerald-500 transition-colors"></div>
                                        <h4 class="font-black text-gray-400 text-[9px] uppercase tracking-[0.3em]">{{ $group['label'] }}</h4>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        @foreach($group['fields'] as $setting)
                                            <div class="space-y-2">
                                                <label class="block text-[9px] font-black text-gray-500 uppercase tracking-widest ml-1">
                                                    {{ $setting->label }}
                                                </label>
                                                <input type="text" name="settings[{{ $setting->key }}]"
                                                    value="{{ old('settings.' . $setting->key, $setting->value) }}"
                                                    class="w-full px-4 py-2.5 rounded-xl border-2 border-emerald-50 bg-white text-gray-800 font-bold text-xs focus:outline-none focus:border-emerald-500 transition-all shadow-sm">
                                                <p class="text-[8px] text-gray-400 font-medium ml-1 italic opacity-60">{{ $setting->description }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @if(!$loop->last)
                                    <div class="h-px bg-emerald-50/50 my-8"></div>
                                @endif
                            @endforeach
                        </div>

                        <div class="px-6 py-5 bg-gray-50/50 border-t border-emerald-50 flex justify-end">
                            <button type="submit"
                                class="bg-emerald-950 hover:bg-emerald-800 text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg transition-all hover:-translate-y-0.5 active:scale-95 flex items-center gap-2">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                                Update Pejabat
                            </button>
                        </div>
                    </div>
                </form>
            </section>

            <!-- SECTION: PENGATURAN KETENTUAN SIMAKSI -->
            <section x-data='{ 
                lines: {{ json_encode(explode("\n", str_replace("\r", "", old("settings.simaksi_ketentuan", $simaksi["settings"][0]->value)))) }},
                dragIndex: null,
                init() {
                    if (this.lines.length === 0 || (this.lines.length === 1 && this.lines[0] === "")) {
                        this.lines = [""];
                    }
                },
                addLine() {
                    this.lines.push("");
                },
                removeLine(index) {
                    if (this.lines.length > 1) {
                        this.lines.splice(index, 1);
                    } else {
                        this.lines[0] = "";
                    }
                },
                getBullet(index) {
                    const alphabet = "abcdefghijklmnopqrstuvwxyz".split("");
                    return (alphabet[index] || (index + 1)) + ".";
                },
                onDragStart(index) {
                    this.dragIndex = index;
                },
                onDrop(index) {
                    if (this.dragIndex !== null && this.dragIndex !== index) {
                        const item = this.lines.splice(this.dragIndex, 1)[0];
                        this.lines.splice(index, 0, item);
                    }
                    this.dragIndex = null;
                }
            }'>
                <form action="{{ route("admin.settings.update") }}" method="POST">
                    @csrf
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-1 bg-green-500 rounded-full"></div>
                            <h2 class="text-xl font-black text-gray-900 tracking-tight">Ketentuan SIMAKSI</h2>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
                        <div class="px-6 py-4 bg-green-50/50 border-b border-green-100 flex justify-between items-center">
                            <h3 class="font-black text-green-800 text-[9px] uppercase tracking-[0.2em] italic">{{ $simaksi["label"] }}</h3>
                            <div class="flex items-center gap-4">
                                <span class="text-[9px] text-gray-400 font-black uppercase tracking-widest hidden md:block">Drag untuk mengatur urutan</span>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-3 max-w-5xl">
                                <template x-for="(line, index) in lines" :key="index">
                                    <div class="flex gap-4 items-center group bg-white p-2 rounded-xl border-2 border-transparent hover:border-green-100 hover:bg-green-50/20 transition-all cursor-move"
                                        draggable="true" @dragstart="onDragStart(index)" @dragover.prevent
                                        @drop="onDrop(index)"
                                        :class="{ 'opacity-50 scale-95 border-green-500': dragIndex === index }">

                                        {{-- Drag Handle --}}
                                        <div class="text-gray-200 group-hover:text-green-400 transition-colors shrink-0">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16" />
                                            </svg>
                                        </div>

                                        <div class="shrink-0 flex items-center justify-center w-6 h-6 rounded-lg bg-green-50 text-green-700 font-black text-[10px]">
                                            <span x-text="getBullet(index)"></span>
                                        </div>

                                        <div class="flex-grow">
                                            <input type="text" x-model="lines[index]"
                                                class="w-full px-4 py-2 rounded-lg border border-green-50/30 bg-white text-gray-700 font-bold text-xs focus:outline-none focus:border-green-500 transition-all"
                                                placeholder="Ketik poin ketentuan baru...">
                                        </div>

                                        <button type="button" @click="removeLine(index)"
                                            class="text-gray-200 hover:text-red-500 transition-all opacity-0 group-hover:opacity-100 transform hover:scale-125"
                                            title="Hapus baris ini">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <button type="button" @click="addLine()"
                                class="mt-8 flex items-center gap-2 text-[9px] font-black text-green-600 uppercase tracking-[0.2em] hover:text-white hover:bg-green-600 px-6 py-3 rounded-xl border-2 border-dashed border-green-200 transition-all w-full justify-center">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 4v16m8-8H4" /></svg>
                                Tambah Poin Baru
                            </button>
                        </div>

                        <input type="hidden" name="settings[simaksi_ketentuan]" :value="lines.join('\n')">

                        <div class="px-6 py-5 bg-gray-50/50 border-t border-green-50 flex justify-end">
                            <button type="submit"
                                class="bg-green-950 hover:bg-green-800 text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg transition-all hover:-translate-y-0.5 active:scale-95 flex items-center gap-2">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7" /></svg>
                                Simpan Daftar
                            </button>
                        </div>
                    </div>
                </form>
            </section>

            <!-- SECTION: PENGATURAN TARIF SIMAKSI -->
            <section>
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-1 bg-green-500 rounded-full"></div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Tarif Layanan</h2>
                </div>

                <div class="grid grid-cols-1 gap-12">
                    <!-- Kegiatan Wisata Alam -->
                    <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
                        <form action="{{ route('admin.settings.update') }}" method="POST">
                            @csrf
                            <div class="px-6 py-4 bg-green-950 text-white flex items-center justify-between">
                                <h3 class="font-black text-[9px] uppercase tracking-[0.3em]">{{ $tarifGroups['wisata']['label'] }}</h3>
                                <button type="submit"
                                    class="bg-white/10 hover:bg-white text-white hover:text-green-950 px-4 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all shadow-sm flex items-center gap-2">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7" /></svg>
                                    Update
                                </button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-green-50/50">
                                            <th class="px-6 py-4 text-left text-[9px] font-black text-green-700 uppercase tracking-widest">Kategori Kegiatan</th>
                                            <th class="px-6 py-4 text-left text-[9px] font-black text-green-700 uppercase tracking-widest">Satuan</th>
                                            <th class="px-6 py-4 text-right text-[9px] font-black text-green-700 uppercase tracking-widest">Nominal (IDR)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-green-50/50">
                                        @foreach($tarifGroups['wisata']['settings'] as $setting)
                                            <tr class="hover:bg-green-50/10 transition-colors">
                                                <td class="px-6 py-4 font-black text-gray-800 text-xs">
                                                    {{ $setting ? str_replace('Tarif ', '', $setting->label) : '?' }}
                                                </td>
                                                <td class="px-6 py-4 text-[9px] text-gray-400 font-bold uppercase tracking-widest italic">per orang per hari</td>
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center justify-end gap-2"
                                                        x-data="{ value: '{{ $setting ? number_format($setting->value, 0, ',', '.') : '0' }}' }">
                                                        <span class="text-green-300 font-black text-[10px]">Rp</span>
                                                        <input type="text" name="settings[{{ $setting?->key }}]"
                                                            x-model="value"
                                                            @input="value = formatCurrency($event.target.value)"
                                                            class="w-28 px-3 py-1.5 rounded-lg border border-green-50 bg-white text-gray-900 font-black text-xs text-right focus:outline-none focus:border-green-500 transition-all">
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>

                    <!-- Row 2: Grid for Research & Commercial -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Penelitian di Kawasan -->
                        <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
                            <form action="{{ route('admin.settings.update') }}" method="POST">
                                @csrf
                                <div class="px-6 py-4 bg-green-900 text-white flex items-center justify-between">
                                    <h3 class="font-black text-[8px] uppercase tracking-[0.3em]">{{ $tarifGroups['penelitian']['label'] }}</h3>
                                    <button type="submit"
                                        class="bg-white/10 hover:bg-white text-white hover:text-green-900 px-3 py-1.5 rounded-lg text-[8px] font-black uppercase tracking-widest transition-all">
                                        Update
                                    </button>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="bg-green-50/50">
                                                <th class="px-5 py-3 text-left text-[8px] font-black text-green-700 uppercase tracking-widest">Jenis</th>
                                                <th class="px-5 py-3 text-center text-[8px] font-black text-green-700 uppercase tracking-widest">WNA</th>
                                                <th class="px-5 py-3 text-center text-[8px] font-black text-green-700 uppercase tracking-widest">WNI</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-green-50/30">
                                            @foreach($tarifGroups['penelitian']['rows'] as $row)
                                                <tr class="hover:bg-green-50/10">
                                                    <td class="px-5 py-3 font-bold text-gray-800 text-[11px] truncate max-w-[150px]">{{ $row['label'] }}</td>
                                                    <td class="px-5 py-3">
                                                        <input type="text" name="settings[{{ $row['wna']?->key }}]"
                                                            x-data="{ value: '{{ $row['wna'] ? number_format($row['wna']->value, 0, ',', '.') : '0' }}' }"
                                                            x-model="value" @input="value = formatCurrency($event.target.value)"
                                                            class="w-full px-2 py-1 rounded border border-green-50 bg-white text-right text-[10px] font-black text-gray-700">
                                                    </td>
                                                    <td class="px-5 py-3">
                                                        <input type="text" name="settings[{{ $row['wni']?->key }}]"
                                                            x-data="{ value: '{{ $row['wni'] ? number_format($row['wni']->value, 0, ',', '.') : '0' }}' }"
                                                            x-model="value" @input="value = formatCurrency($event.target.value)"
                                                            class="w-full px-2 py-1 rounded border border-green-50 bg-white text-right text-[10px] font-black text-gray-700">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>

                        <!-- Pengambilan Gambar Komersial -->
                        <div class="bg-white rounded-2xl shadow-xl shadow-green-900/5 border border-green-50 overflow-hidden">
                            <form action="{{ route('admin.settings.update') }}" method="POST">
                                @csrf
                                <div class="px-6 py-4 bg-green-900 text-white flex items-center justify-between">
                                    <h3 class="font-black text-[8px] uppercase tracking-[0.3em]">{{ $tarifGroups['komersial']['label'] }}</h3>
                                    <button type="submit"
                                        class="bg-white/10 hover:bg-white text-white hover:text-green-900 px-3 py-1.5 rounded-lg text-[8px] font-black uppercase tracking-widest transition-all">
                                        Update
                                    </button>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="bg-green-50/50">
                                                <th class="px-5 py-3 text-left text-[8px] font-black text-green-700 uppercase tracking-widest">Kategori</th>
                                                <th class="px-5 py-3 text-center text-[8px] font-black text-green-700 uppercase tracking-widest">WNA</th>
                                                <th class="px-5 py-3 text-center text-[8px] font-black text-green-700 uppercase tracking-widest">WNI</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-green-50/30">
                                            @foreach($tarifGroups['komersial']['rows'] as $row)
                                                <tr class="hover:bg-green-50/10">
                                                    <td class="px-5 py-3 font-bold text-gray-800 text-[11px] truncate max-w-[150px]">{{ $row['label'] }}</td>
                                                    <td class="px-5 py-3">
                                                        <input type="text" name="settings[{{ $row['wna']?->key }}]"
                                                            x-data="{ value: '{{ $row['wna'] ? number_format($row['wna']->value, 0, ',', '.') : '0' }}' }"
                                                            x-model="value" @input="value = formatCurrency($event.target.value)"
                                                            class="w-full px-2 py-1 rounded border border-green-50 bg-white text-right text-[10px] font-black text-gray-700">
                                                    </td>
                                                    <td class="px-5 py-3">
                                                        <input type="text" name="settings[{{ $row['wni']?->key }}]"
                                                            x-data="{ value: '{{ $row['wni'] ? number_format($row['wni']->value, 0, ',', '.') : '0' }}' }"
                                                            x-model="value" @input="value = formatCurrency($event.target.value)"
                                                            class="w-full px-2 py-1 rounded border border-green-50 bg-white text-right text-[10px] font-black text-gray-700">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-admin-layout>