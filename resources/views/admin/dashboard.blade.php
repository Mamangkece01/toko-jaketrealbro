<x-app-layout>
    {{-- Kita abaikan slot header bawaan biar nggak ada bar putih di atas --}}

    <div class="min-h-screen bg-slate-950 relative overflow-hidden pb-20">

        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-amber-600/5 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-slate-800/10 rounded-full blur-[120px] translate-y-1/2 -translate-x-1/2"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 relative z-10">

            <div class="flex items-center gap-3 mb-10">
                <div class="h-8 w-1.5 bg-amber-500 rounded-full"></div>
                <h2 class="font-black text-3xl text-white uppercase italic tracking-tighter">
                    Admin Command Center
                </h2>
            </div>

            <div class="relative overflow-hidden bg-slate-900/40 backdrop-blur-xl rounded-[3rem] p-10 mb-12 border border-slate-800/80 shadow-2xl">
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
                    <div class="text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start gap-2 mb-3">
                            <span class="px-3 py-1 bg-amber-500/10 border border-amber-500/20 rounded-full text-[10px] text-amber-500 font-black uppercase tracking-widest">System Online</span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-black text-white mb-3 uppercase italic tracking-tighter leading-none">
                            Chief Mode: <span class="text-amber-500">Activated!</span> 🚀
                        </h1>
                        <p class="text-slate-400 font-medium leading-relaxed max-w-xl italic">
                            Monitoring pertumbuhan brand dan kelola koleksi jaket eksklusif toko Anda hari ini dengan presisi tinggi.
                        </p>
                    </div>

                    <div class="shrink-0">
                        <div class="bg-slate-950/80 backdrop-blur-md px-8 py-5 rounded-[2rem] border border-slate-800 shadow-2xl">
                            <p class="text-[10px] text-slate-500 font-black uppercase tracking-[0.3em] mb-2 text-center">Engine Status</p>
                            <div class="flex items-center gap-3">
                                <span class="relative flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                                </span>
                                <span class="text-green-400 font-black text-lg uppercase tracking-tighter">Operational</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="group bg-slate-900/20 backdrop-blur-sm overflow-hidden rounded-[2.5rem] border border-slate-800/50 p-8 transform transition-all duration-500 hover:-translate-y-2 hover:border-amber-500/50 flex flex-col justify-between shadow-xl">
                    <div>
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-950 border border-slate-800 text-amber-500 rounded-2xl mb-7 transition-all duration-500 group-hover:border-amber-500 group-hover:shadow-[0_0_20px_rgba(245,158,11,0.2)]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V5" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3 uppercase italic tracking-tighter">Jaket Inventory</h3>
                        <p class="text-slate-500 font-medium mb-10 leading-relaxed text-sm">Update katalog, atur variasi ukuran, dan pantau stok jaket premium dengan mudah.</p>
                    </div>
                    <a href="{{ route('produk.index') }}" class="w-full inline-flex items-center justify-center px-6 py-4 font-black text-slate-950 bg-amber-500 rounded-2xl hover:bg-amber-400 transition-all duration-300 uppercase tracking-widest text-[10px] shadow-lg shadow-amber-900/20">
                        Kelola Produk
                    </a>
                </div>

                <div class="group bg-slate-900/20 backdrop-blur-sm overflow-hidden rounded-[2.5rem] border border-slate-800/50 p-8 transform transition-all duration-500 hover:-translate-y-2 hover:border-amber-500/50 flex flex-col justify-between shadow-xl">
                    <div>
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-950 border border-slate-800 text-amber-500 rounded-2xl mb-7 transition-all duration-500 group-hover:border-amber-500 group-hover:shadow-[0_0_20px_rgba(245,158,11,0.2)]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3 uppercase italic tracking-tighter">Database Member</h3>
                        <p class="text-slate-500 font-medium mb-10 leading-relaxed text-sm">Manajemen profil pengguna, pantau aktivitas member, dan hak akses pelanggan.</p>
                    </div>
                    <a href="{{ route('admin.users') }}" class="w-full inline-flex items-center justify-center px-6 py-4 font-black text-slate-950 bg-amber-500 rounded-2xl hover:bg-amber-400 transition-all duration-300 uppercase tracking-widest text-[10px] shadow-lg shadow-amber-900/20">
                        Lihat Member
                    </a>
                </div>

                <div class="group bg-slate-900/20 backdrop-blur-sm overflow-hidden rounded-[2.5rem] border border-slate-800/50 p-8 transform transition-all duration-500 hover:-translate-y-2 hover:border-amber-500/50 flex flex-col justify-between shadow-xl">
                    <div>
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-950 border border-slate-800 text-amber-500 rounded-2xl mb-7 transition-all duration-500 group-hover:border-amber-500 group-hover:shadow-[0_0_20px_rgba(245,158,11,0.2)]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3 uppercase italic tracking-tighter">Sales Analytics</h3>
                        <p class="text-slate-500 font-medium mb-10 leading-relaxed text-sm">Analisis grafik pendapatan harian, total transaksi, dan audit hasil penjualan toko.</p>
                    </div>
                    <a href="{{ route('admin.laporan') }}" class="w-full inline-flex items-center justify-center px-6 py-4 font-black text-slate-950 bg-amber-500 rounded-2xl hover:bg-amber-400 transition-all duration-300 uppercase tracking-widest text-[10px] shadow-lg shadow-amber-900/20">
                        Buka Laporan
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
