<x-admin-layout>
    <div class="fixed inset-0 z-50 flex flex-col bg-gray-900 overflow-hidden">
        <!-- Notification Text -->
        <div class="bg-white py-1 text-center">
            <p class="text-[9px] font-medium text-gray-500 tracking-widest uppercase">
                HALAMAN INI SUDAH DIATUR OTOMATIS UNTUK UKURAN KERTAS A4.
            </p>
        </div>

        <!-- Header / Control Bar -->
        <div
            class="min-h-16 h-auto py-2 flex flex-col md:flex-row items-center justify-between px-4 bg-white border-b border-gray-200 gap-3">
            <div class="flex items-center gap-2 w-full md:w-auto justify-between md:justify-start">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm md:text-lg font-bold text-gray-800 flex items-center gap-2">
                        Preview
                    </h2>
                    <span
                        class="text-[10px] md:text-xs py-0.5 px-2 bg-gray-700 text-gray-300 rounded border border-gray-600 truncate max-w-[150px]">
                        {{ $approval->nomor_surat }}
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto justify-end">
                <p class="text-[10px] text-gray-400 mr-2 italic hidden lg:block">Hal ini diatur otomatis untuk ukuran
                    kertas A4.</p>

                <button type="button" onclick="showPrintConfirm()"
                    class="bg-[#00a65a] hover:bg-[#008d4c] text-white px-3 md:px-6 py-2 rounded font-bold text-xs md:text-sm tracking-wide transition-all shadow-sm whitespace-nowrap">
                    Cetak Laporan
                </button>

                <a href="{{ request('back') === 'index' ? route('admin.pengajuan.index') : route('admin.pengajuan.show', $pengajuan->id) }}"
                    class="bg-[#605ca8] hover:bg-[#535093] text-white px-3 md:px-6 py-2 rounded font-bold text-xs md:text-sm tracking-wide transition-all shadow-sm whitespace-nowrap">
                    Kembali
                </a>
            </div>
        </div>

        <!-- PDF Container -->
        <div class="flex-grow bg-gray-900 p-4 sm:p-8 overflow-auto flex justify-center">
            <div class="w-full max-w-5xl h-full bg-white shadow-2xl rounded-sm overflow-hidden border border-gray-800 relative">
                <iframe src="{{ asset('storage/' . str_replace(' ', '%20', $approval->file_pdf)) }}#view=FitH" class="w-full h-full border-none"
                    style="height: calc(100vh - 120px)">
                    <p class="text-center mt-10">Browser Anda tidak mendukung preview PDF. <a href="{{ asset('storage/' . $approval->file_pdf) }}" target="_blank" class="text-blue-500 underline">Klik di sini untuk mengunduh/melihat PDF</a>.</p>
                </iframe>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Print Confirmation Modal -->
    <div id="printConfirmModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closePrintConfirm()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-gray-100">
                <div class="bg-white px-8 pt-8 pb-6 text-center">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-50 mb-6">
                        <svg class="h-10 w-10 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">Konfirmasi Cetak</h3>
                    <p class="text-gray-500 text-sm font-medium leading-relaxed">
                        Apakah Anda yakin ingin mencetak surat SIMAKSI ini?
                    </p>
                </div>
                <div class="bg-gray-50 px-8 py-6 flex flex-col gap-3">
                    <button type="button" onclick="submitPrint()"
                        class="w-full py-3.5 bg-green-700 hover:bg-green-800 text-white rounded-2xl text-sm font-bold transition-all shadow-lg shadow-green-100 flex items-center justify-center gap-2">
                        Ya, Cetak
                    </button>
                    <button type="button" onclick="closePrintConfirm()"
                        class="w-full py-3.5 bg-white border border-gray-200 rounded-2xl text-sm font-bold text-gray-600 hover:bg-gray-50 transition">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Success Modal -->
    <div id="printSuccessModal" class="fixed inset-0 z-[70] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-30 transition-opacity" aria-hidden="true" onclick="closePrintSuccess()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-gray-100">
                <div class="bg-white px-8 pt-8 pb-6 text-center">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-50 mb-6">
                        <svg class="h-10 w-10 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">Cetak Berhasil!</h3>
                    <p class="text-gray-500 text-sm font-medium leading-relaxed">
                        Surat <span class="text-green-600 font-bold italic">SIMAKSI berhasil di cetak</span> dan siap Anda unduh/simpan.
                    </p>
                </div>
                <div class="bg-gray-50 px-8 py-6">
                    <button type="button" onclick="closePrintSuccess()"
                        class="w-full py-4 bg-green-700 hover:bg-green-800 text-white rounded-2xl text-sm font-bold transition-all shadow-lg shadow-green-100">
                        Selesai
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Screen Loader -->
    <div id="printLoaderFull" class="fixed inset-0 z-[80] hidden flex flex-col items-center justify-center bg-white/80 backdrop-blur-sm transition-all duration-300">
        <div class="relative">
            <div class="h-24 w-24 rounded-full border-8 border-gray-100"></div>
            <div class="absolute inset-0 h-24 w-24 rounded-full border-8 border-green-700 border-t-transparent animate-spin"></div>
        </div>
        <div class="mt-8 text-center">
            <h3 class="text-xl font-black text-gray-900">Menyiapkan Dokumen...</h3>
            <p class="text-xs text-gray-500 mt-2 font-medium tracking-widest uppercase">Mohon tunggu sebentar</p>
        </div>
    </div>

    <!-- Override x-admin-layout style to remove its padding/margins on this specific page -->
    <style>
        main {
            padding: 0 !important;
            margin: 0 !important;
        }

        aside {
            display: none !important;
        }

        nav {
            display: none !important;
        }
    </style>

    <script>
        const printConfirmModal = document.getElementById('printConfirmModal');
        const printSuccessModal = document.getElementById('printSuccessModal');
        const printLoaderFull = document.getElementById('printLoaderFull');

        window.showPrintConfirm = function() {
            printConfirmModal.classList.remove('hidden');
        };

        window.closePrintConfirm = function() {
            printConfirmModal.classList.add('hidden');
        };

        window.submitPrint = function() {
            printConfirmModal.classList.add('hidden');
            printLoaderFull.classList.remove('hidden');

            const url = "{{ route('admin.pengajuan.download-pdf', $pengajuan->id) }}";

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.blob();
                })
                .then(blob => {
                    const downloadUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = downloadUrl;
                    
                    // Specific filename for PDF
                    const fileName = "SIMAKSI_{{ str_replace(['/', '\\'], '_', $approval->nomor_surat) }}.pdf";
                    a.download = fileName;
                    
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(downloadUrl);
                    
                    // Show success modal
                    printLoaderFull.classList.add('hidden');
                    setTimeout(() => {
                        printSuccessModal.classList.remove('hidden');
                    }, 300);
                })
                .catch(error => {
                    console.error('Print failed:', error);
                    printLoaderFull.classList.add('hidden');
                    alert('Terjadi kesalahan saat menyiapkan dokumen. Silakan coba lagi.');
                });
        };

        window.closePrintSuccess = function() {
            printSuccessModal.classList.add('hidden');
        };
    </script>
</x-admin-layout>