<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800 leading-tight tracking-tighter uppercase">
            {{ __('User Access Control') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
                <div>
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Daftar Pengguna</h3>
                    <p class="text-sm text-slate-500 font-medium">Kelola hak akses dan identitas member toko Anda.</p>
                </div>
                <a href="{{ route('admin.users.create') }}" class="group inline-flex items-center justify-center px-6 py-3 font-bold text-slate-900 bg-amber-400 rounded-2xl hover:bg-amber-300 shadow-lg shadow-amber-950/20 transition-all duration-300 transform hover:-translate-y-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <span class="uppercase tracking-widest text-xs">Tambah User</span>
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-[2rem] border border-slate-100 shadow-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white uppercase text-[10px] tracking-[0.2em] font-black">
                            <th class="px-8 py-5">Profile Member</th>
                            <th class="px-6 py-5 text-center">Otoritas</th>
                            <th class="px-6 py-5 text-center">Join Date</th>
                            <th class="px-8 py-5 text-center">Kontrol</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-200">
                            <td class="px-8 py-5">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-900 flex items-center justify-center text-amber-400 font-black shadow-inner border-2 border-slate-800">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-black text-slate-800 uppercase tracking-tight">{{ $user->name }}</div>
                                        <div class="text-[11px] text-slate-400 font-medium lowercase tracking-wider">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($user->role === 'admin')
                                    <span class="px-4 py-1.5 inline-flex text-[10px] font-black uppercase tracking-widest rounded-full bg-slate-900 text-amber-400 border border-amber-400/30">
                                        {{ $user->role }}
                                    </span>
                                @else
                                    <span class="px-4 py-1.5 inline-flex text-[10px] font-black uppercase tracking-widest rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                        Customer
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="text-xs text-slate-400 font-bold italic">
                                    {{ $user->created_at->format('d M, Y') }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center">
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akses pengguna ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-3 bg-white text-red-500 border border-red-100 rounded-xl hover:bg-red-500 hover:text-white transition-all duration-300 shadow-sm group">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:rotate-12 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <div class="inline-flex items-center px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                                        <span class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Logged In</span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 p-6 bg-slate-900 rounded-[2rem] border-l-8 border-amber-400 flex items-center shadow-xl">
                <div class="bg-amber-400 p-2 rounded-xl mr-5 shadow-lg shadow-amber-400/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-white font-black uppercase tracking-tighter text-sm">Protokol Keamanan Utama</h4>
                    <p class="text-slate-400 text-xs font-medium leading-relaxed mt-1">
                        Penghapusan data pengguna bersifat **irreversible** (tidak bisa dibatalkan). Mohon verifikasi identitas sebelum mencabut hak akses administrator.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
