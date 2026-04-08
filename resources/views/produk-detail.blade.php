<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-amber-600/5 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-blue-600/5 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="mb-8">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-amber-500 transition-all group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="font-bold uppercase tracking-[0.2em] text-[10px]">Kembali ke Katalog</span>
                </a>
            </div>

            <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-800/80 shadow-2xl rounded-[3rem] overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 p-8 md:p-12">

                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-amber-500 to-amber-600 rounded-[2rem] blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                        <div class="relative bg-slate-950 h-[450px] rounded-[2rem] border border-slate-800 flex items-center justify-center overflow-hidden shadow-2xl">
                            <div class="text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-slate-800 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-slate-600 font-black uppercase tracking-[0.3em] text-xs italic">Tactical Gear: {{ $product->nama_jaket }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-center">
                        <div class="mb-6">
                            <div class="flex items-center gap-2 mb-4">
                                <div class="h-1 w-8 bg-amber-500 rounded-full"></div>
                                <span class="text-amber-500 font-black text-[10px] uppercase tracking-[0.3em]">Premium Quality</span>
                            </div>
                            <h3 class="text-5xl font-black text-white uppercase italic tracking-tighter leading-none mb-4">
                                {{ $product->nama_jaket }}
                            </h3>
                            <p class="text-3xl font-black text-amber-500 tracking-tight">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="space-y-6 mb-8">
                            <div>
                                <h4 class="text-slate-500 font-black uppercase text-[10px] tracking-[0.2em] mb-2 italic">Deskripsi Unit:</h4>
                                <div class="p-4 bg-slate-950/50 border border-slate-800/50 rounded-2xl">
                                    <p class="text-slate-400 leading-relaxed font-medium">
                                        {{ $product->deskripsi }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-6">
                                <div>
                                    <h4 class="text-slate-500 font-black uppercase text-[10px] tracking-[0.2em] mb-1 italic">Status Stok:</h4>
                                    <p class="text-white font-bold tracking-widest text-lg">
                                        {{ $product->stok }} <span class="text-slate-600 text-sm font-normal uppercase">Available</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <div class="flex flex-col sm:flex-row items-center gap-4">
                                <div class="relative w-full sm:w-32">
                                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stok }}"
                                        class="w-full bg-slate-950 border-slate-800 text-white rounded-2xl py-4 px-6 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 font-bold text-center">
                                </div>
                                <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 px-8 py-4 rounded-2xl font-black uppercase tracking-[0.2em] shadow-[0_10px_25px_rgba(245,158,11,0.2)] transition-all transform hover:-translate-y-1 active:scale-95 text-xs">
                                    Tambah ke Keranjang
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 1;
            filter: invert(1);
        }
    </style>
</x-app-layout>
