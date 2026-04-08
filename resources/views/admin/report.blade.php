<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris & Penjualan | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-6 md:p-10">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-black text-slate-800 uppercase tracking-tighter">Laporan Inventaris</h1>
                <p class="text-slate-500 font-medium">Ringkasan data produk, stok, dan performa penjualan.</p>
            </div>
            <button onclick="window.print()" class="bg-slate-800 hover:bg-black text-white px-6 py-3 rounded-2xl font-bold text-sm transition shadow-lg">
                Print Laporan
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Jenis Produk</p>
                <h2 class="text-4xl font-black text-blue-600">{{ $products->count() }}</h2>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Pengguna Terdaftar</p>
                <h2 class="text-4xl font-black text-purple-600">{{ $users->count() }}</h2>
            </div>
            <div class="bg-blue-600 p-8 rounded-[2rem] shadow-xl shadow-blue-100 text-white">
                <p class="text-blue-100 text-[10px] font-black uppercase tracking-widest mb-1">Total Pendapatan</p>
                <h2 class="text-3xl font-black italic">
                    {{-- Ganti dengan variabel pendapatan dari controller jika sudah ada --}}
                    Rp {{ number_format($products->sum('harga'), 0, ',', '.') }}
                </h2>
                <p class="text-[10px] text-blue-200 mt-1">*Estimasi nilai aset barang</p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden mb-10">
            <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
                <h3 class="font-black text-slate-700 uppercase text-xs tracking-widest">Detail Inventaris & Stok</h3>
                <span class="text-[10px] font-bold text-slate-400 italic">Terakhir diperbarui: {{ date('d M Y') }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b">
                            <th class="p-6">Nama Produk</th>
                            <th class="p-6 text-center">S</th>
                            <th class="p-6 text-center">M</th>
                            <th class="p-6 text-center">L</th>
                            <th class="p-6 text-center">XL</th>
                            <th class="p-6">Harga Unit</th>
                            <th class="p-6">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-medium text-slate-600">
                        @foreach($products as $product)
                        <tr class="border-b last:border-0 hover:bg-slate-50 transition">
                            <td class="p-6 font-extrabold text-slate-800 tracking-tight">{{ $product->nama_jaket }}</td>
                            <td class="p-6 text-center font-bold {{ $product->stok_s == 0 ? 'text-red-400' : '' }}">{{ $product->stok_s }}</td>
                            <td class="p-6 text-center font-bold {{ $product->stok_m == 0 ? 'text-red-400' : '' }}">{{ $product->stok_m }}</td>
                            <td class="p-6 text-center font-bold {{ $product->stok_l == 0 ? 'text-red-400' : '' }}">{{ $product->stok_l }}</td>
                            <td class="p-6 text-center font-bold {{ $product->stok_xl == 0 ? 'text-red-400' : '' }}">{{ $product->stok_xl }}</td>
                            <td class="p-6 font-bold text-slate-400">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="p-6 font-black text-blue-600">
                                @php
                                    $totalStok = $product->stok_s + $product->stok_m + $product->stok_l + $product->stok_xl;
                                @endphp
                                Rp {{ number_format($totalStok * $product->harga, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-between items-center mt-8">
            <a href="{{ route('admin.dashboard') }}" class="text-slate-400 font-bold text-sm hover:text-blue-600 transition-colors flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
            <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest">Toko Jaket Admin Panel &copy; 2026</p>
        </div>
    </div>
</body>
</html>
