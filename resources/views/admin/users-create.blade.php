<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pengguna Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100 p-10">

                <div class="mb-10 text-center">
                    <h3 class="text-2xl font-bold text-gray-900">Registrasi Akun</h3>
                    <p class="text-sm text-gray-500">Isi formulir di bawah ini untuk mendaftarkan pengguna baru.</p>
                </div>

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" class="w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-sm px-4 py-3" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                            <input type="email" name="email" class="w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-sm px-4 py-3" placeholder="email@contoh.com" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                                <input type="password" name="password" class="w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-sm px-4 py-3" placeholder="Min. 8 karakter" required>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Role / Hak Akses</label>
                                <select name="role" class="w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-sm px-4 py-3">
                                    <option value="user">Pelanggan (User)</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-8 border-gray-100">

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('admin.users') }}"
                               class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition duration-200 text-sm">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-200 transform transition active:scale-95 duration-200 text-sm">
                                Simpan Pengguna
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
