<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Unit | Admin System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0f111a] text-slate-200 min-h-screen p-6 md:p-12 selection:bg-amber-500/30">

    {{-- Background Decoration --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -right-[5%] w-[400px] h-[400px] bg-amber-500/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[10%] -left-[5%] w-[300px] h-[300px] bg-blue-500/5 rounded-full blur-[100px]"></div>
    </div>

    <div class="max-w-4xl mx-auto relative z-10">

        {{-- Header Section with Back Button --}}
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                {{-- Tombol Kembali Atas --}}
                <a href="{{ route('produk.index') }}" class="group p-3 bg-slate-900 border border-slate-800 rounded-2xl hover:border-amber-500/50 transition-all shadow-xl hover:shadow-amber-500/10">
                    <svg class="w-6 h-6 text-slate-500 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>

                <div class="flex items-center gap-4">
                    <div class="h-12 w-1.5 bg-amber-500 shadow-[0_0_15px_rgba(245,158,11,0.4)] rounded-full"></div>
                    <div>
                        <h1 class="text-3xl font-black text-white uppercase italic tracking-tighter">
                            TAMBAH <span class="text-amber-500">JAKET</span>
                        </h1>
                        <p class="text-slate-500 text-[9px] font-bold uppercase tracking-[0.4em]">Inventory Acquisition Protocol</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Error Alert --}}
        @if ($errors->any())
            <div class="mb-8 p-4 bg-red-500/10 border border-red-500/20 rounded-2xl animate-pulse">
                <p class="text-red-500 font-black text-xs uppercase tracking-widest mb-2">Warning: Entry Denied</p>
                <ul class="text-red-400/80 text-[11px] list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Main Form Card --}}
        <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-800/60 rounded-[2.5rem] p-8 md:p-12 shadow-2xl">
            <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Nama Jaket --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-2">Product Designation</label>
                        <input type="text" name="nama_jaket" value="{{ old('nama_jaket') }}"
                               class="w-full bg-slate-950 border border-slate-800 p-4 rounded-2xl focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 outline-none text-white placeholder:text-slate-700 transition-all font-bold italic"
                               placeholder="VARSITY X-CORE..." required>
                    </div>

                    {{-- Harga --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-2">Retail Price (IDR)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-amber-500 font-black italic text-sm">Rp</span>
                            <input type="number" name="harga" value="{{ old('harga') }}"
                                   class="w-full bg-slate-950 border border-slate-800 p-4 pl-12 rounded-2xl focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 outline-none text-white placeholder:text-slate-700 transition-all font-black tracking-tight"
                                   placeholder="750000" required>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-2">Unit Specifications</label>
                    <textarea name="deskripsi" rows="4"
                              class="w-full bg-slate-950 border border-slate-800 p-4 rounded-2xl focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 outline-none text-white placeholder:text-slate-700 transition-all font-medium"
                              placeholder="Detail material, fitur, dan spesifikasi unit..." required>{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Stock Inventory --}}
                <div class="bg-slate-950/50 border border-slate-800 p-8 rounded-[2rem]">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-ping"></div>
                        <h3 class="text-white font-black uppercase tracking-widest text-[11px]">Initial Inventory Allocation</h3>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                        @foreach(['s', 'm', 'l', 'xl'] as $size)
                        <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl text-center hover:border-amber-500/40 transition-all group">
                            <label class="block text-[9px] font-black text-slate-500 uppercase mb-3 group-hover:text-amber-500 transition-colors">Size {{ strtoupper($size) }}</label>
                            <input type="number" name="stok_{{ $size }}" value="{{ old('stok_'.$size, 0) }}" min="0"
                                   class="w-full bg-transparent text-center font-black text-white outline-none text-xl tracking-tighter" required>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Image Upload --}}
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-2">Visual Asset Data</label>
                    <div class="group relative border-2 border-dashed border-slate-800 rounded-[2rem] p-12 text-center hover:border-amber-500/50 hover:bg-amber-500/[0.02] transition-all cursor-pointer overflow-hidden">
                        <input type="file" name="image" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="flex flex-col items-center justify-center gap-4">
                            <div class="p-5 bg-slate-950 rounded-2xl border border-slate-800 group-hover:border-amber-500/50 transition-all">
                                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="space-y-1">
                                <p class="text-white font-black uppercase tracking-widest text-[11px]">Deploy Visual Data</p>
                                <p class="text-slate-600 text-[9px] font-bold uppercase">PNG, JPG, WEBP (MAX 2MB)</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col md:flex-row items-center gap-6 pt-10 border-t border-slate-800/50">
                    <button type="submit"
                        class="w-full md:w-auto bg-amber-500 hover:bg-amber-400 text-slate-950 font-black px-14 py-5 rounded-2xl shadow-[0_10px_25px_rgba(245,158,11,0.2)] hover:shadow-amber-500/40 transition-all active:scale-[0.95] uppercase tracking-[0.2em] text-[11px] italic">
                        Confirm & Store Unit
                    </button>

                    {{-- Tombol Batal Bawah --}}
                    <a href="{{ route('produk.index') }}" class="group flex items-center gap-2 text-slate-500 font-black uppercase tracking-widest text-[10px] hover:text-white transition-colors italic">
                        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 8.959 8.959 0 01-9 9m-9-9a8.959 8.959 0 019-9"/>
                        </svg>
                        Abort Process
                    </a>
                </div>
            </form>
        </div>

        {{-- Footer --}}
        <div class="mt-8 text-center">
            <p class="text-slate-700 text-[8px] font-black uppercase tracking-[0.5em]">Toko Jaket Management System v2.0</p>
        </div>
    </div>
</body>
</html>
