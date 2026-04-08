<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen relative overflow-hidden">

        <div class="absolute top-0 left-0 w-96 h-96 bg-amber-600/5 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-slate-800/10 rounded-full blur-[120px]"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="mb-10 px-4 sm:px-0">
                <h2 class="text-4xl font-black text-white tracking-tighter uppercase italic leading-none">
                    My <span class="text-amber-500">Cart</span>
                </h2>
                <div class="mt-3 h-1.5 w-20 bg-amber-500 rounded-full"></div>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-xl overflow-hidden shadow-[0_35px_100px_rgba(0,0,0,0.5)] border border-slate-800/80 sm:rounded-[2.5rem] p-6 md:p-10">

                @if($cartItems && $cartItems->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-3">
                            <thead>
                                <tr class="text-amber-500/60 uppercase text-[10px] font-black tracking-[0.2em]">
                                    <th class="pb-4 px-6">Product Information</th>
                                    <th class="pb-4 px-6 text-center">Unit Price</th>
                                    <th class="pb-4 px-6 text-center">Quantity</th>
                                    <th class="pb-4 px-6 text-right">Subtotal</th>
                                    <th class="pb-4 px-6 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr class="group">
                                    <td class="bg-slate-800/40 group-hover:bg-slate-800/80 transition-all rounded-l-2xl py-6 px-6 border-y border-l border-slate-700/50">
                                        <div class="flex items-center gap-4">
                                            <div class="h-16 w-16 bg-slate-700 rounded-xl flex items-center justify-center border border-slate-600">
                                                <svg class="w-8 h-8 text-amber-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                            </div>
                                            <div>
                                                <span class="block text-lg font-black text-white uppercase italic tracking-tight">{{ $item->product->nama_jaket }}</span>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black bg-amber-500/10 text-amber-500 border border-amber-500/20 uppercase mt-1">
                                                    Size: {{ $item->size }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="bg-slate-800/40 group-hover:bg-slate-800/80 transition-all py-6 px-6 text-center border-y border-slate-700/50">
                                        <span class="text-slate-300 font-bold">Rp {{ number_format($item->product->harga, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="bg-slate-800/40 group-hover:bg-slate-800/80 transition-all py-6 px-6 text-center border-y border-slate-700/50">
                                        <span class="bg-slate-950 text-amber-500 px-4 py-2 rounded-xl text-xs font-black border border-slate-700 shadow-inner">
                                            {{ $item->quantity }}
                                        </span>
                                    </td>
                                    <td class="bg-slate-800/40 group-hover:bg-slate-800/80 transition-all py-6 px-6 text-right border-y border-slate-700/50 font-black text-white text-lg">
                                        Rp {{ number_format($item->product->harga * $item->quantity, 0, ',', '.') }}
                                    </td>
                                    <td class="bg-slate-800/40 group-hover:bg-slate-800/80 transition-all rounded-r-2xl py-6 px-6 text-center border-y border-r border-slate-700/50">
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-500 hover:text-red-500 transition-colors duration-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-12 pt-10 border-t border-slate-800/50">
                        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-8">

                            <div class="w-full lg:max-w-xs">
                                <label class="block text-[10px] font-black text-amber-500 uppercase tracking-[0.2em] mb-3 ml-1">Payment Method</label>
                                <div class="relative">
                                    <select name="payment_method" form="form-checkout" required class="w-full bg-slate-800 border-slate-700 text-white rounded-2xl py-4 px-5 shadow-inner focus:ring-amber-500 focus:border-amber-500 appearance-none font-bold">
                                        <option value="QRIS">QRIS (Otomatis Scan)</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-amber-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <div class="w-full lg:w-auto text-right">
                                <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.3em] mb-2">Total Amount to Pay</p>
                                <h2 class="text-5xl font-black text-white mb-8 tracking-tighter italic">
                                    <span class="text-amber-500">Rp</span> {{ number_format($total, 0, ',', '.') }}
                                </h2>

                                <div class="flex flex-col sm:flex-row gap-4 justify-end">
                                    <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-slate-800 hover:bg-slate-700 text-slate-300 font-black uppercase tracking-widest rounded-2xl transition-all border border-slate-700 text-center">
                                        Continue Shopping
                                    </a>

                                    <form action="{{ route('checkout') }}" method="POST" id="form-checkout">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Initiate Payment Sequence?')"
                                            class="w-full sm:w-auto bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 px-12 py-4 rounded-2xl font-black uppercase tracking-[0.2em] shadow-[0_15px_30px_rgba(245,158,11,0.2)] transition-all transform hover:-translate-y-1 active:scale-95">
                                            Initiate Checkout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                @else
                    <div class="text-center py-24">
                        <div class="relative inline-block mb-8">
                            <div class="absolute inset-0 bg-amber-500/20 rounded-full blur-2xl"></div>
                            <div class="relative bg-slate-800 w-24 h-24 rounded-[2rem] flex items-center justify-center mx-auto border border-slate-700 shadow-2xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-black text-white mb-3 uppercase italic tracking-tight">Your Cart is Empty</h3>
                        <p class="text-slate-500 mb-10 max-w-xs mx-auto font-medium">No tactical gear detected. Visit the store to initialize your first order.</p>
                        <a href="{{ route('dashboard') }}" class="inline-block bg-amber-500 hover:bg-amber-400 text-slate-950 px-12 py-4 rounded-2xl font-black uppercase tracking-widest shadow-xl transition-all transform hover:-translate-y-1">
                            Go To Store
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
