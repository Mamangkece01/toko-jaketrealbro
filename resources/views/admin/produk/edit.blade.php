<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - {{ $product->nama_jaket }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6 md:p-10">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
        <h1 class="text-2xl font-black text-gray-800 mb-8 uppercase tracking-tight">Edit Produk Jaket</h1>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl text-red-700 text-sm font-bold">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block font-bold text-gray-700 mb-2">Nama Jaket</label>
                    <input type="text" name="nama_jaket" value="{{ old('nama_jaket', $product->nama_jaket) }}"
                           class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $product->harga) }}"
                           class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block font-bold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" rows="3" required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>

            <div class="mb-8 p-6 bg-blue-50 rounded-2xl border border-blue-100">
                <label class="block font-black text-blue-800 mb-4 uppercase text-sm tracking-widest text-center">Update Stok</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white p-3 rounded-xl shadow-sm border border-blue-200 text-center">
                        <label class="block text-xs font-bold text-gray-500 mb-1">S</label>
                        <input type="number" name="stok_s" value="{{ old('stok_s', $product->stok_s) }}" class="w-full text-center font-bold border-none focus:ring-0" min="0" required>
                    </div>
                    <div class="bg-white p-3 rounded-xl shadow-sm border border-blue-200 text-center">
                        <label class="block text-xs font-bold text-gray-500 mb-1">M</label>
                        <input type="number" name="stok_m" value="{{ old('stok_m', $product->stok_m) }}" class="w-full text-center font-bold border-none focus:ring-0" min="0" required>
                    </div>
                    <div class="bg-white p-3 rounded-xl shadow-sm border border-blue-200 text-center">
                        <label class="block text-xs font-bold text-gray-500 mb-1">L</label>
                        <input type="number" name="stok_l" value="{{ old('stok_l', $product->stok_l) }}" class="w-full text-center font-bold border-none focus:ring-0" min="0" required>
                    </div>
                    <div class="bg-white p-3 rounded-xl shadow-sm border border-blue-200 text-center">
                        <label class="block text-xs font-bold text-gray-500 mb-1">XL</label>
                        <input type="number" name="stok_xl" value="{{ old('stok_xl', $product->stok_xl) }}" class="w-full text-center font-bold border-none focus:ring-0" min="0" required>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <label class="block font-bold text-gray-700 mb-3">Foto Produk</label>

                <div class="flex items-center gap-6 mb-4 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                    <div class="w-24 h-24 overflow-hidden rounded-xl border-2 border-white shadow-md bg-gray-200 flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('images/' . $product->image) }}"
                                 alt="{{ $product->nama_jaket }}"
                                 class="h-full w-full object-cover"
                                 onerror="this.onerror=null;this.src='https://via.placeholder.com/150?text=Error+Path';">
                        @else
                            <span class="text-[10px] text-gray-400 italic">No Photo</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-600">Foto Saat Ini</p>
                        <p class="text-xs text-gray-400">Kosongkan jika tidak ingin mengubah foto</p>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 rounded-2xl border-2 border-dashed border-gray-300 text-center">
                    <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                    <p class="text-xs text-gray-400 mt-3 italic text-center">Format: JPG, PNG, JPEG (Maks. 2MB)</p>
                </div>
            </div>

            <div class="flex items-center gap-4 border-t pt-6">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-black px-10 py-4 rounded-2xl shadow-lg transition active:scale-95">
                    Update Produk
                </button>
                <a href="{{ route('produk.index') }}" class="text-gray-500 font-bold hover:underline">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
