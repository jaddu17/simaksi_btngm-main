<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel | SIMAKSI Balai TNGM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Premium Typography: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        
        body {
            font-family: 'Outfit', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .bg-admin-soft {
            background-color: #f8fafc;
        }

        /* Sidebar Styling - Dark Emerald */
        .sidebar-premium {
            background: linear-gradient(180deg, #064e3b 0%, #022c22 100%);
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
        
        .nav-link-active {
            background: var(--color-emerald-600);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2);
            color: white !important;
        }
    </style>
</head>

<body class="bg-admin-soft min-h-screen">

    <div x-data="{ sidebarOpen: false, logoutModalOpen: false }" class="flex min-h-screen overflow-hidden">

        <!-- MOBILE SIDEBAR OVERLAY -->
        <div x-show="sidebarOpen" 
             @click="sidebarOpen = false"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-emerald-950/60 backdrop-blur-sm z-40 md:hidden"></div>

        <!-- SIDEBAR -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 sidebar-premium text-white flex flex-col shadow-2xl transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-auto">

            <!-- LOGO AREA -->
            <div class="px-6 py-8 flex flex-col items-center border-b border-white/5 relative">
                <div class="bg-white p-2 rounded-xl shadow-xl mb-4 group hover:rotate-3 transition-transform">
                    <img src="{{ asset('images/logo-simaksi.webp') }}" class="h-8">
                </div>
                <div class="text-center">
                    <h2 class="font-black tracking-[0.2em] text-[12px] uppercase">SIMAKSI</h2>
                    <p class="text-[8px] text-emerald-400 font-bold uppercase tracking-[0.3em] mt-1 opacity-80">Admin Panel</p>
                </div>
                
                <!-- mobile close button -->
                <button @click="sidebarOpen = false" class="absolute right-4 top-4 md:hidden text-emerald-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5"/></svg>
                </button>
            </div>

            <!-- MENU NAVIGATION -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3.5 px-5 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : 'text-emerald-100/70 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="text-[11px] font-black uppercase tracking-widest">Dashboard</span>
                </a>

                <!-- Data Pengajuan -->
                <a href="{{ route('admin.pengajuan.index') }}"
                    class="flex items-center gap-3.5 px-5 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.pengajuan.*') ? 'nav-link-active' : 'text-emerald-100/70 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="text-[11px] font-black uppercase tracking-widest">Data Pemohon</span>
                </a>

                <!-- Laporan -->
                <a href="{{ route('admin.laporan.index') }}"
                    class="flex items-center gap-3.5 px-5 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.laporan.*') ? 'nav-link-active' : 'text-emerald-100/70 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="text-[11px] font-black uppercase tracking-widest">Laporan</span>
                </a>

                <!-- Settings -->
                <a href="{{ route('admin.settings.index') }}"
                    class="flex items-center gap-3.5 px-5 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.settings.*') ? 'nav-link-active' : 'text-emerald-100/70 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span class="text-[11px] font-black uppercase tracking-widest">Pengaturan</span>
                </a>

                <!-- Logout -->
                <button type="button" @click="logoutModalOpen = true"
                    class="w-full flex items-center gap-3.5 px-5 py-2.5 rounded-xl text-red-500 hover:text-white hover:bg-red-600 transition-all group font-bold">
                    <svg class="h-4 w-4 text-red-500 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="text-[11px] font-black uppercase tracking-widest">Keluar</span>
                </button>
            </nav>


            
            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
        </aside>

        <!-- MAIN WINDOW -->
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-300">
            
            <!-- Mobile Header -->
            <div class="md:hidden bg-white shadow-sm p-4 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="text-emerald-900 border border-emerald-100 p-1.5 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <span class="font-black text-emerald-950 text-[10px] tracking-[0.2em] uppercase">Simaksi Panel</span>
                </div>
                <img src="{{ asset('images/logo-simaksi.webp') }}" class="h-7 w-auto">
            </div>

            <!-- Content Slot -->
            <main class="flex-1 p-4 md:p-8 relative overflow-y-auto custom-scrollbar bg-gray-50/50">
                
                <!-- Feedback Toast -->
                @if(session('success'))
                    <div id="success-alert" class="fixed bottom-8 right-8 z-[100] animate-bounce-short">
                        <div class="bg-white border border-emerald-100 rounded-2xl shadow-2xl p-4 pr-10 flex items-center gap-4">
                            <div class="bg-emerald-500 text-white p-2 rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest">Notifikasi Sistem</p>
                                <p class="text-[11px] font-black text-gray-900 tracking-tight">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                    <script>
                        setTimeout(() => {
                            const alert = document.getElementById('success-alert');
                            if (alert) {
                                alert.style.opacity = '0';
                                alert.style.transform = 'translateY(20px)';
                                alert.style.transition = 'all 0.5s ease';
                                setTimeout(() => alert.remove(), 500);
                            }
                        }, 3000);
                    </script>
                @endif

                {{ $slot }}
            </main>
        </div>

        <!-- Logout Confirmation Modal -->
        <div x-show="logoutModalOpen" class="fixed inset-0 z-[200] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 p-0">
                <div x-show="logoutModalOpen" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click="logoutModalOpen = false" class="fixed inset-0 bg-emerald-950/80 backdrop-blur-md"></div>

                <div x-show="logoutModalOpen" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="relative inline-block align-middle bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all max-w-sm w-full border border-emerald-50">
                    <div class="bg-white px-8 pt-10 pb-8 text-center">
                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-2xl bg-red-50 text-red-600 mb-6 border border-red-50 shadow-inner">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight mb-2">Konfirmasi Logout</h3>
                        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest leading-relaxed px-4">
                            Selesaikan sesi administrasi aktif Anda?
                        </p>
                    </div>
                    <div class="bg-gray-50/50 px-8 py-6 flex flex-col gap-3 border-t border-gray-100">
                        <button type="button" @click="document.getElementById('logout-form').submit()"
                            class="w-full py-3.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-red-500/20 transition-all">
                            Keluar Sekarang
                        </button>
                        <button type="button" @click="logoutModalOpen = false"
                            class="w-full py-3 text-[10px] font-black text-gray-400 hover:text-gray-900 uppercase tracking-widest transition-colors">
                            Batalkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>