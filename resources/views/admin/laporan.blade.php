<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between px-4 sm:px-0">
                <div>
                    <h2 class="font-black text-4xl text-white leading-tight tracking-tighter uppercase">
                        {{ __('Financial Audit Report') }}
                    </h2>
                    <p class="text-amber-500 text-xs font-bold uppercase tracking-[0.2em] mt-1">
                        Monitoring & Transaksi Real-time
                    </p>
                </div>
                <div class="mt-4 md:mt-0">
                    <span class="px-4 py-2 bg-slate-900 border border-slate-800 rounded-full text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        System Status: <span class="text-emerald-500">Operational</span>
                    </span>
                </div>
            </div>

            <div class="bg-slate-900 overflow-hidden shadow-2xl rounded-[2rem] mb-10 border border-slate-800 transition-all hover:border-amber-500/50">
                <div class="p-10 flex flex-col md:flex-row items-center justify-between relative overflow-hidden">
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-amber-500/10 blur-[100px] rounded-full"></div>

                    <div class="relative z-10">
                        <p class="text-amber-500 text-xs font-black uppercase tracking-[0.3em] mb-2">Total Revenue Stream</p>
                        <h3 class="text-6xl font-black text-white tracking-tighter">
                            <span class="text-amber-600 text-3xl">Rp</span> {{ number_format($totalRevenue, 0, ',', '.') }}
                        </h3>
                        <p class="text-slate-500 text-xs mt-3 font-medium flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Akumulasi pendapatan bersih dari seluruh transaksi valid.
                        </p>
                    </div>

                    <div class="mt-8 md:mt-0 bg-slate-800 p-8 rounded-[2.5rem] border border-slate-700 shadow-inner relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 shadow-2xl rounded-[2rem] overflow-hidden border border-slate-800">
                <div class="p-8 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                    <div>
                        <h3 class="text-lg font-black text-white uppercase tracking-tight">Riwayat Transaksi Masuk</h3>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Real-time Transaction Ledger</p>
                    </div>
                    <div class="flex items-center gap-3 bg-slate-950 px-4 py-2 rounded-full border border-slate-800">
                        <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Live Updates Active</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-950/50 text-slate-400 uppercase text-[10px] tracking-[0.2em] font-black">
                                <th class="px-8 py-6">Customer</th>
                                <th class="px-6 py-6">Product Details</th>
                                <th class="px-6 py-6 text-center">Qty</th>
                                <th class="px-6 py-6 text-center">Payment</th>
                                <th class="px-6 py-6 text-right">Amount</th>
                                <th class="px-8 py-6 text-center">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse($sales as $item)
                            <tr class="hover:bg-slate-800/30 transition-all duration-300 group">
                                <td class="px-8 py-5">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-amber-500 font-black text-xs group-hover:border-amber-500/50 transition-colors">
                                            {{ strtoupper(substr($item->user->name, 0, 1)) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-black text-white uppercase tracking-tight">{{ $item->user->name }}</div>
                                            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">Verified Member</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="text-sm font-bold text-slate-300">{{ $item->nama_produk }}</div>
                                    <div class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Size: {{ $item->ukuran }}</div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="inline-block px-3 py-1 bg-slate-950 text-slate-300 border border-slate-800 rounded-lg text-xs font-black">
                                        {{ $item->jumlah }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-3 py-1.5 {{ $item->payment_method == 'QRIS' ? 'bg-purple-900/20 text-purple-400 border-purple-800/50' : 'bg-emerald-900/20 text-emerald-400 border-emerald-800/50' }} rounded-full text-[9px] font-black uppercase tracking-widest border">
                                        {{ $item->payment_method ?? 'CASH' }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <div class="text-sm font-black text-white tracking-tight">
                                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-center text-[10px] font-bold text-slate-500 uppercase">
                                    <span class="text-slate-300">{{ $item->created_at->format('d M y') }}</span> <br>
                                    <span class="font-medium lowercase text-slate-600">{{ $item->created_at->format('H:i') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-800 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span class="text-sm font-black uppercase tracking-[0.3em] text-slate-700">No Transactions Found</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-6 bg-slate-950/80 text-center border-t border-slate-800">
                    <p class="text-[9px] font-black text-slate-600 uppercase tracking-[0.5em]">Toko Jaket Management System &copy; 2026</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
