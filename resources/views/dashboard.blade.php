<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen relative overflow-hidden">

        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-amber-600/5 rounded-full blur-[120px] translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-slate-800/10 rounded-full blur-[120px] -translate-x-1/2 translate-y-1/2"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="mb-12 px-4 sm:px-0">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-1 w-10 bg-amber-500 rounded-full"></div>
                    <span class="text-amber-500 font-black text-[10px] uppercase tracking-[0.4em]">Tactical Catalog</span>
                </div>
                <h2 class="text-5xl font-black text-white tracking-tighter uppercase italic leading-none mb-3">
                    Koleksi <span class="text-amber-500">Jaket</span>
                </h2>
                <p class="text-slate-500 font-medium italic">Temukan gaya taktis terbaikmu hari ini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($products as $product)
                    <div class="group relative bg-slate-900/40 backdrop-blur-xl rounded-[2.5rem] border border-slate-800/80 p-5 hover:border-amber-500/50 transition-all duration-500 flex flex-col h-full shadow-[0_20px_50px_rgba(0,0,0,0.3)] hover:-translate-y-2">

                        <div class="relative w-full aspect-[3/4] mb-6 overflow-hidden rounded-[2rem] bg-slate-950 border border-slate-800 flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ asset('images/' . $product->image) }}"
                                     alt="{{ $product->nama_jaket }}"
                                     class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                                     onerror="this.onerror=null;this.src='https://via.placeholder.com/300x400?text=No+Image';">
                            @else
                                <div class="flex flex-col items-center text-slate-700">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                    <span class="text-[10px] font-black uppercase tracking-widest">Image Missing</span>
                                </div>
                            @endif

                            <div class="absolute top-4 right-4 px-4 py-1.5 bg-slate-950/80 backdrop-blur-md border border-slate-700 rounded-full text-[10px] font-black text-amber-500 uppercase tracking-tighter">
                                Stok: {{ $product->stok }}
                            </div>
                        </div>

                        <div class="flex flex-col flex-grow px-2">
                            <h3 class="text-xl font-black text-white uppercase italic tracking-tighter mb-2 group-hover:text-amber-500 transition-colors line-clamp-1">
                                {{ $product->nama_jaket }}
                            </h3>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed line-clamp-2 mb-6">
                                {{ $product->deskripsi }}
                            </p>
                        </div>

                        <div class="mt-auto px-2 pb-2">
                            <div class="flex items-center justify-between mb-6 pt-4 border-t border-slate-800/50">
                                <div class="flex flex-col">
                                    <span class="text-[9px] text-slate-600 font-black uppercase tracking-[0.2em]">Price Point</span>
                                    <span class="text-xl font-black text-white italic">
                                        <span class="text-amber-500 text-sm not-italic">Rp</span> {{ number_format($product->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="h-10 w-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-500 group-hover:bg-amber-500 group-hover:text-slate-950 transition-all duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </div>
                            </div>

                            <a href="{{ route('produk.show', $product->id) }}"
                               class="block w-full text-center bg-slate-800 hover:bg-amber-500 text-white hover:text-slate-950 font-black py-4 rounded-2xl text-[11px] uppercase tracking-[0.2em] transition-all duration-300 border border-slate-700 hover:border-amber-500 shadow-xl overflow-hidden relative group/btn">
                                <span class="relative z-10">Lihat Detail</span>
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
