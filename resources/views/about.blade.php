<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tentang Toko Jaket') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100 p-10">

                <div class="text-center mb-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 text-blue-600 rounded-full mb-6 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight">Visi & Misi Kami</h3>
                    <div class="mt-2 h-1 w-20 bg-blue-600 mx-auto rounded-full"></div>
                </div>

                <div class="prose prose-blue mx-auto text-gray-600 leading-relaxed space-y-8">
                    <section>
                        <h4 class="text-xl font-bold text-gray-800 mb-3 uppercase tracking-wide">Siapa Kami?</h4>
                        <p>
                            Selamat datang di <strong>Toko Jaket Premium</strong>. Kami adalah destinasi utama bagi para pecinta fashion yang mencari kualitas, kenyamanan, dan gaya dalam satu paket. Didirikan dengan semangat untuk menyediakan pakaian luar terbaik, kami percaya bahwa jaket bukan sekadar pakaian, tapi pernyataan karakter.
                        </p>
                    </section>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 py-6">
                        <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100">
                            <h5 class="font-bold text-blue-800 mb-2">Kualitas Terjamin</h5>
                            <p class="text-sm text-blue-700">Setiap produk kami melalui proses seleksi ketat untuk memastikan bahan dan jahitan terbaik sampai di tangan Anda.</p>
                        </div>
                        <div class="bg-indigo-50 p-6 rounded-2xl border border-indigo-100">
                            <h5 class="font-bold text-indigo-800 mb-2">Pelayanan Prima</h5>
                            <p class="text-sm text-indigo-700">Tim kami berdedikasi untuk memberikan pengalaman belanja yang aman, mudah, dan transparan bagi setiap pelanggan.</p>
                        </div>
                    </div>

                    <section class="border-t border-gray-100 pt-8">
                        <h4 class="text-xl font-bold text-gray-800 mb-3 uppercase tracking-wide text-center">Lokasi & Kontak</h4>
                        <div class="flex flex-col md:flex-row justify-around items-center space-y-4 md:space-y-0 text-center">
                            <div>
                                <p class="font-bold">Alamat</p>
                                <p class="text-sm">Jl. Karanggan, Kab. Bogor</p>
                            </div>
                            <div>
                                <p class="font-bold">Email</p>
                                <p class="text-sm">njnn@tokojaket.com</p>
                            </div>
                            <div>
                                <p class="font-bold">Jam Operasional</p>
                                <p class="text-sm">Senin - Sabtu (09:00 - 18:00)</p>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="mt-12 text-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-8 py-3 bg-gray-800 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 transition ease-in-out duration-150">
                        Kembali ke Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
