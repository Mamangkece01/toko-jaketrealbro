<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_jaket }} | Detail Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen">
    <div class="max-w-6xl mx-auto p-6 md:p-12">
        <a href="{{ url('/') }}" class="inline-flex items-center text-slate-400 hover:text-blue-600 font-bold mb-10 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali Belanja
        </a>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            <div class="bg-slate-50 rounded-[3rem] p-8 flex items-center justify-center overflow-hidden border border-slate-100">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->nama_jaket }}" class="w-full h-auto object-cover rounded-2xl transform hover:scale-105 transition duration-500">
                @else
                    <div class="text-slate-300 font-black uppercase tracking-widest text-xl">No Image</div>
                @endif
            </div>

            <div class="flex flex-col justify-center">
                <span class="text-blue-600 font-black uppercase tracking-[0.3em] text-xs mb-4 italic">Koleksi Terbaru</span>
                <h1 class="text-5xl font-black text-slate-900 mb-4 tracking-tighter capitalize">{{ $product->nama_jaket }}</h1>
                <p class="text-3xl font-bold text-slate-800 mb-8 tracking-tight">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>

                <div class="mb-10">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Deskripsi Produk</h3>
                    <p class="text-slate-500 leading-relaxed text-lg">{{ $product->deskripsi }}</p>
                </div>

                <div class="grid grid-cols-4 gap-3 mb-12">
                    <div class="text-center p-3 border border-slate-100 rounded-2xl {{ $product->stok_s > 0 ? 'bg-slate-50' : 'opacity-30' }}">
                        <p class="text-[10px] font-black text-slate-400 uppercase">S</p>
                        <p class="font-bold text-slate-800">{{ $product->stok_s }}</p>
                    </div>
                    <div class="text-center p-3 border border-slate-100 rounded-2xl {{ $product->stok_m > 0 ? 'bg-slate-50' : 'opacity-30' }}">
                        <p class="text-[10px] font-black text-slate-400 uppercase">M</p>
                        <p class="font-bold text-slate-800">{{ $product->stok_m }}</p>
                    </div>
                    <div class="text-center p-3 border border-slate-100 rounded-2xl {{ $product->stok_l > 0 ? 'bg-slate-50' : 'opacity-30' }}">
                        <p class="text-[10px] font-black text-slate-400 uppercase">L</p>
                        <p class="font-bold text-slate-800">{{ $product->stok_l }}</p>
                    </div>
                    <div class="text-center p-3 border border-slate-100 rounded-2xl {{ $product->stok_xl > 0 ? 'bg-slate-50' : 'opacity-30' }}">
                        <p class="text-[10px] font-black text-slate-400 uppercase">XL</p>
                        <p class="font-bold text-slate-800">{{ $product->stok_xl }}</p>
                    </div>
                </div>

                <button class="w-full bg-slate-900 hover:bg-black text-white py-5 rounded-2xl font-black text-sm uppercase tracking-widest shadow-2xl transition-all active:scale-95">
                    Tambahkan ke Keranjang
                </button>
            </div>
        </div>
    </div>
</body>
</html>
