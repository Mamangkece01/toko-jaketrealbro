<x-app-layout>
    {{-- Header Custom agar tidak putih --}}
    <div class="min-h-screen bg-slate-950 relative overflow-hidden pb-20">

        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-amber-600/5 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-slate-800/10 rounded-full blur-[120px] translate-y-1/2 -translate-x-1/2"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 relative z-10">

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <div class="h-1 w-6 bg-amber-500 rounded-full"></div>
                        <span class="text-amber-500 font-black text-[10px] uppercase tracking-[0.4em]">Inventory System</span>
                    </div>
                    <h2 class="font-black text-4xl text-white uppercase italic tracking-tighter leading-tight">
                        Product <span class="text-amber-500">Stock</span>
                    </h2>
                    <p class="text-slate-500 font-medium text-sm mt-1 italic">Manajemen katalog produk distro dan monitoring ketersediaan unit.</p>
                </div>

                <a href="{{ route('produk.create') }}" class="group flex items-center gap-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] shadow-xl shadow-amber-900/20 transition-all transform hover:-translate-y-1 active:scale-95">
                    <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Jaket Baru
                </a>
            </div>

            @if(session('success'))
                <div class="bg-slate-900/80 border border-amber-500/30 text-white px-6 py-4 rounded-2xl mb-8 flex items-center shadow-2xl backdrop-blur-md">
                    <div class="bg-amber-500 p-1.5 rounded-lg mr-4 shadow-lg shadow-amber-500/20">
                        <svg class="w-4 h-4 text-slate-950" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <span class="font-black text-xs uppercase tracking-widest text-amber-500">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-slate-900/40 backdrop-blur-xl rounded-[2.5rem] border border-slate-800/50 shadow-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-950/50 border-b border-slate-800 text-slate-500 uppercase text-[9px] tracking-[0.3em] font-black italic">
                                <th class="py-6 px-8 text-center w-32">Unit View</th>
                                <th class="py-6 px-8">Product Name</th>
                                <th class="py-6 px-8">Price Point</th>
                                <th class="py-6 px-8 text-center">Availability</th>
                                <th class="py-6 px-8 text-center">Command</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/50">
                            @forelse($products as $p)
                            <tr class="group hover:bg-slate-800/30 transition-all duration-300">
                                <td class="py-6 px-8">
                                    <div class="relative w-24 h-24 mx-auto transition-transform group-hover:scale-110 duration-500">
                                        @if($p->image)
                                            <img src="{{ asset('images/' . $p->image) }}"
                                                alt="Foto"
                                                class="w-full h-full object-cover rounded-[1.5rem] border-2 border-slate-800 shadow-2xl grayscale group-hover:grayscale-0 transition-all">
                                        @else
                                            <div class="w-full h-full bg-slate-950 rounded-[1.5rem] flex items-center justify-center border border-dashed border-slate-800">
                                                <span class="text-slate-700 text-[8px] font-black uppercase tracking-tighter">No Visual</span>
                                            </div>
                                        @endif
                                        <div class="absolute -bottom-2 -right-2 bg-amber-500 text-slate-950 text-[8px] font-black px-2 py-1 rounded-md shadow-lg italic">
                                            #{{ $p->id }}
                                        </div>
                                    </div>
                                </td>
                                <td class="py-6 px-8">
                                    <span class="block font-black text-white uppercase italic tracking-tighter text-lg leading-tight">{{ $p->nama_jaket }}</span>
                                    <span class="inline-flex mt-1 text-[9px] text-slate-500 font-black tracking-[0.2em] uppercase">Tactical Series</span>
                                </td>
                                <td class="py-6 px-8">
                                    <div class="flex flex-col">
                                        <span class="text-amber-500 font-black text-lg italic tracking-tighter">
                                            IDR {{ number_format($p->harga, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[8px] text-slate-600 font-black uppercase tracking-widest">Retail Price</span>
                                    </div>
                                </td>
                                <td class="py-6 px-8 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="flex items-center px-4 py-1.5 rounded-full {{ $p->stok > 5 ? 'bg-green-500/10 text-green-500' : 'bg-red-500/10 text-red-500' }} border border-current/20 mb-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse mr-2"></span>
                                            <span class="font-black text-[10px] uppercase tracking-tighter">{{ $p->stok }} UNIT</span>
                                        </div>
                                        <span class="text-[8px] font-black uppercase text-slate-700 tracking-widest">In Warehouse</span>
                                    </div>
                                </td>
                                <td class="py-6 px-8">
                                    <div class="flex justify-center items-center gap-4">
                                        <a href="{{ route('produk.edit', $p->id) }}" class="p-3 bg-slate-950 text-slate-400 border border-slate-800 rounded-xl hover:bg-amber-500 hover:text-slate-950 hover:border-amber-500 transition-all duration-300 shadow-xl group/btn">
                                            <svg class="w-5 h-5 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <form action="{{ route('produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari database?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-3 bg-slate-950 text-red-900 border border-red-900/20 rounded-xl hover:bg-red-600 hover:text-white hover:border-red-600 transition-all duration-300 shadow-xl group/btn">
                                                <svg class="w-5 h-5 transition-transform group-hover/btn:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-32 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-slate-950 border border-slate-800 rounded-full flex items-center justify-center mb-6 text-slate-700 shadow-inner">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V5"/>
                                            </svg>
                                        </div>
                                        <p class="text-slate-600 font-black uppercase tracking-[0.4em] text-[10px]">No Inventory Records Found</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8 flex justify-between items-center px-8 text-slate-700">
                <p class="text-[9px] font-black uppercase tracking-widest italic">Database Secure Connection: Est.</p>
                <p class="text-[9px] font-black uppercase tracking-widest italic">© {{ date('Y') }} Tactical Brand Auth.</p>
            </div>
        </div>
    </div>
</x-app-layout>
