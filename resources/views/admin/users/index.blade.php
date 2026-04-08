<x-app-layout>
    {{-- Main Container with Deep Dark Background --}}
    <div class="min-h-screen bg-[#0f111a] text-slate-200 antialiased selection:bg-amber-500/30">

        {{-- Background Ornament --}}
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-[10%] -right-[5%] w-[400px] h-[400px] bg-amber-500/5 rounded-full blur-[100px]"></div>
            <div class="absolute top-[20%] -left-[5%] w-[300px] h-[300px] bg-blue-500/5 rounded-full blur-[100px]"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            {{-- Header Section --}}
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6 border-b border-slate-800/50 pb-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="h-[2px] w-12 bg-amber-500 shadow-[0_0_10px_rgba(245,158,11,0.5)]"></span>
                        <span class="text-amber-500 font-black text-[10px] uppercase tracking-[0.5em]">System Authority</span>
                    </div>
                    <h1 class="text-5xl font-black text-white uppercase italic tracking-tighter">
                        User <span class="text-amber-500">Control</span> Center
                    </h1>
                </div>

                {{-- Tombol dihapus karena user menggunakan sistem registrasi sendiri --}}
            </div>

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl flex items-center gap-4 animate-in fade-in slide-in-from-top-4 duration-500">
                    <div class="bg-emerald-500 p-1.5 rounded-lg shadow-[0_0_15px_rgba(16,185,129,0.4)]">
                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-emerald-400 text-xs font-black uppercase tracking-widest">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Table Container - Glassmorphism Effect --}}
            <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-800/60 rounded-[2.5rem] overflow-hidden shadow-2xl transition-all duration-500 hover:border-slate-700/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-950/80 border-b border-slate-800">
                                <th class="py-7 px-10 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 italic">Identitas Personnel</th>
                                <th class="py-7 px-8 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 italic text-center">Otoritas</th>
                                <th class="py-7 px-8 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 italic text-center">Join Date</th>
                                <th class="py-7 px-10 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 italic text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/30 text-sm">
                            @foreach($users as $user)
                            <tr class="group hover:bg-amber-500/[0.03] transition-all duration-300">
                                <td class="py-6 px-10">
                                    <div class="flex items-center gap-5">
                                        {{-- Profile Icon --}}
                                        <div class="w-14 h-14 rounded-2xl bg-slate-950 border border-slate-800 flex items-center justify-center text-amber-500 font-black italic shadow-inner group-hover:border-amber-500/50 transition-all duration-500 transform group-hover:rotate-3">
                                            <span class="text-xl uppercase">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="text-white font-black uppercase tracking-tight italic group-hover:text-amber-500 transition-colors duration-300">{{ $user->name }}</div>
                                            <div class="text-slate-500 text-[10px] font-medium tracking-wide">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-6 px-8 text-center">
                                    {{-- Role Badge --}}
                                    @php
                                        $isAdmin = $user->usertype === 'admin' || $user->role === 'admin';
                                    @endphp
                                    <span class="inline-block px-5 py-1.5 rounded-full border {{ $isAdmin ? 'border-amber-500/50 bg-amber-500/10 text-amber-500 shadow-[0_0_15px_rgba(245,158,11,0.1)]' : 'border-slate-700 bg-slate-800/50 text-slate-400' }} text-[9px] font-black uppercase tracking-widest transition-all duration-300">
                                        {{ $isAdmin ? 'ADMIN' : 'CUSTOMER' }}
                                    </span>
                                </td>
                                <td class="py-6 px-8 text-center">
                                    <span class="text-slate-400 font-bold italic tracking-tighter text-xs">{{ $user->created_at->format('d M, Y') }}</span>
                                </td>
                                <td class="py-6 px-10 text-right">
                                    <div class="flex justify-end items-center gap-3">
                                        @if($user->id !== Auth::id())
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akses pengguna ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="group/btn p-3 bg-slate-950/50 border border-slate-800 text-slate-500 hover:text-red-500 hover:border-red-500/50 rounded-xl transition-all duration-300 shadow-lg">
                                                    <svg class="w-5 h-5 transform group-hover/btn:scale-110 group-active/btn:scale-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        @else
                                            <div class="bg-slate-800/50 px-4 py-2 rounded-xl border border-slate-700/50">
                                                <span class="text-[8px] font-black text-slate-500 uppercase tracking-[0.2em] italic">Active Session</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Navigation Back --}}
            <div class="mt-12 flex justify-between items-center px-4">
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-4 text-slate-500 hover:text-white transition-all duration-300">
                    <div class="p-2.5 bg-slate-900 border border-slate-800 rounded-xl group-hover:border-amber-500/50 group-hover:shadow-[0_0_15px_rgba(245,158,11,0.2)]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-[0.3em]">Return to Core Dashboard</span>
                </a>
                <div class="hidden md:block text-[9px] font-black text-slate-700 uppercase tracking-[0.5em] italic">
                    Toko Jaket Management System v2.0
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
