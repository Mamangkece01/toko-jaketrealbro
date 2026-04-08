<nav x-data="{ open: false }" class="bg-slate-900/95 backdrop-blur-md border-b border-slate-800 sticky top-0 z-50 shadow-2xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">
                        <div class="p-2.5 bg-amber-500 rounded-xl shadow-[0_0_20px_rgba(245,158,11,0.3)] transition-transform group-hover:scale-110 duration-300">
                            <span class="font-black text-2xl text-slate-900 tracking-tighter italic block transform -rotate-12">
                                T<span class="text-white">J</span>
                            </span>
                        </div>
                        <div class="hidden md:block">
                            <span class="font-black text-lg text-white uppercase tracking-widest leading-none block">TOKO</span>
                            <span class="font-bold text-xs text-amber-500 uppercase tracking-[0.3em] leading-none">JAKET</span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="font-black uppercase text-[10px] tracking-[0.2em] transition-all duration-300 {{ request()->routeIs('dashboard') ? 'text-amber-400 border-amber-400' : 'text-slate-400 hover:text-white border-transparent' }}">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('produk.index')" :active="request()->routeIs('produk.*')"
                            class="font-black uppercase text-[10px] tracking-[0.2em] transition-all duration-300 {{ request()->routeIs('produk.*') ? 'text-amber-400 border-amber-400' : 'text-slate-400 hover:text-white border-transparent' }}">
                            {{ __('Kelola Produk') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')"
                            class="font-black uppercase text-[10px] tracking-[0.2em] transition-all duration-300 {{ request()->routeIs('admin.users') ? 'text-amber-400 border-amber-400' : 'text-slate-400 hover:text-white border-transparent' }}">
                            {{ __('Data Pengguna') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.laporan')" :active="request()->routeIs('admin.laporan')"
                            class="font-black uppercase text-[10px] tracking-[0.2em] transition-all duration-300 {{ request()->routeIs('admin.laporan') ? 'text-amber-400 border-amber-400' : 'text-slate-400 hover:text-white border-transparent' }}">
                            {{ __('Laporan') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->role !== 'admin')
                        <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')"
                            class="font-black uppercase text-[10px] tracking-[0.2em] relative {{ request()->routeIs('cart.index') ? 'text-amber-400 border-amber-400' : 'text-slate-400 hover:text-white border-transparent' }}">
                            {{ __('Keranjang') }}
                            <span class="absolute -top-1 -right-4 flex h-4 w-4 items-center justify-center rounded-full bg-amber-500 text-[8px] font-black text-slate-900 shadow-lg">
                                {{ \App\Models\Cart::where('user_id', Auth::id())->count() }}
                            </span>
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-slate-700 text-xs font-black uppercase tracking-widest rounded-xl text-white bg-slate-800/50 hover:bg-slate-800 hover:border-amber-500/50 transition-all duration-300 shadow-inner">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full {{ Auth::user()->role === 'admin' ? 'bg-amber-500 shadow-[0_0_8px_rgba(245,158,11,0.8)]' : 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]' }}"></div>
                                <span>{{ Auth::user()->name }}</span>
                            </div>
                            <svg class="ms-2 h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-slate-900 border border-slate-800 rounded-lg overflow-hidden">
                            <x-dropdown-link :href="route('profile.edit')" class="font-bold text-[10px] uppercase tracking-widest text-slate-300 hover:bg-slate-800 hover:text-white">
                                {{ __('My Profile') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="font-bold text-[10px] uppercase tracking-widest text-red-400 hover:bg-red-500/10">
                                    {{ __('Log Out System') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition duration-150 border border-slate-700">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-800 bg-slate-900">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="font-black uppercase tracking-widest text-[10px] text-slate-300">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            </div>
    </div>
</nav>
