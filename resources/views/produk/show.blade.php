<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_jaket }} | Tactical Detail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }

        input[type="radio"]:checked + label {
            background-color: #f59e0b !important;
            color: #020617 !important;
            border-color: #f59e0b !important;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
        }

        /* Scrollbar estetik */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #020617; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-6 relative overflow-x-hidden">

    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-amber-600/5 rounded-full blur-[100px]"></div>

    <div class="max-w-xl w-full">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-amber-500 font-black uppercase tracking-[0.2em] text-[9px] mb-6 transition-all group">
            <span class="group-hover:-translate-x-1 transition-transform">←</span> Kembali
        </a>

        <div class="bg-slate-900/40 backdrop-blur-xl rounded-[2.5rem] shadow-2xl p-8 border border-slate-800/50 relative z-10">

            <div class="text-center">
                <div class="flex items-center justify-center gap-2 mb-3">
                    <div class="h-[2px] w-6 bg-amber-500 rounded-full"></div>
                    <span class="text-amber-500 font-black text-[9px] uppercase tracking-[0.4em]">Unit Detail</span>
                </div>

                <h1 class="text-4xl font-black text-white mb-1 uppercase italic tracking-tighter leading-tight">
                    {{ $product->nama_jaket }}
                </h1>

                <p class="text-2xl font-black text-amber-500 mb-6 tracking-tight">
                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                </p>

                <div class="mb-8">
                    <h3 class="text-[8px] font-black text-slate-500 uppercase tracking-[0.4em] mb-3 text-center">Spesifikasi Unit</h3>
                    <div class="p-4 bg-slate-950/60 border border-slate-800/50 rounded-2xl">
                        <p class="text-slate-400 italic font-medium text-sm leading-relaxed">"{{ $product->deskripsi }}"</p>
                    </div>
                </div>

                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="space-y-8">
                    @csrf

                    <div class="max-w-xs mx-auto">
                        <h3 class="text-[8px] font-black text-slate-500 uppercase tracking-[0.4em] mb-4 text-center">Pilih Ukuran</h3>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach(['s', 'm', 'l', 'xl'] as $size)
                                @php $stok = $product->{'stok_'.$size}; @endphp
                                <div class="relative">
                                    <input type="radio" name="size" id="size_{{ $size }}" value="{{ strtoupper($size) }}" class="hidden peer" {{ $stok <= 0 ? 'disabled' : '' }} required>
                                    <label for="size_{{ $size }}" class="flex flex-col items-center justify-center py-3 rounded-xl border border-slate-800 bg-slate-950/50 text-slate-500 cursor-pointer hover:text-white transition-all">
                                        <span class="text-[9px] font-black mb-1">{{ strtoupper($size) }}</span>
                                        <span class="text-xs font-black">{{ $stok }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 py-4 rounded-2xl font-black uppercase tracking-[0.2em] shadow-lg transition-all transform active:scale-95 text-[10px]">
                        + Amankan Barang
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
