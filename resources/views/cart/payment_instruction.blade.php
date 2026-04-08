<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white shadow-2xl rounded-3xl p-10 text-center border border-gray-200">

            <div class="mb-6">
                <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-xs font-black uppercase tracking-widest">
                    Menunggu Pembayaran
                </span>
            </div>

            <h2 class="text-2xl font-black text-gray-800 mb-2 uppercase">Scan QRIS</h2>
            <p class="text-gray-500 mb-8 font-medium italic text-sm">Silakan scan kode di bawah ini untuk menyelesaikan pesanan jaket Anda</p>

            <div class="bg-white p-4 rounded-3xl mb-8 inline-block border-4 border-indigo-600 shadow-2xl transform hover:scale-105 transition-transform">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=TOKOJAKET-PAYMENT-SUCCESS" alt="QRIS Barcode" class="mx-auto">
            </div>

            <div class="space-y-4">
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Nama Merchant</p>
                    <p class="font-black text-gray-800">TOKO JAKET OFFICIAL</p>
                </div>

                <a href="{{ route('dashboard') }}" class="block w-full bg-green-600 text-white font-black py-5 rounded-2xl hover:bg-green-700 transition shadow-xl shadow-green-200 uppercase tracking-widest">
                    Konfirmasi & Selesai
                </a>

                <p class="text-[10px] text-gray-400 italic">Pesanan Anda akan segera diproses setelah pembayaran terverifikasi.</p>
            </div>
        </div>
    </div>
</x-app-layout>
