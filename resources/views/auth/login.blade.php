<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-slate-950 px-4 sm:px-0 relative overflow-hidden">

        <div class="absolute -top-40 -left-40 w-96 h-96 bg-amber-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-slate-800/20 rounded-full blur-[120px]"></div>

        <div class="w-full sm:max-w-md mt-6 px-10 py-12 bg-slate-900 shadow-[0_35px_100px_rgba(0,0,0,0.6)] border border-slate-800/80 overflow-hidden sm:rounded-[3rem] relative z-10 backdrop-blur-sm">

            <div class="mb-12 text-center">
                <h2 class="text-4xl font-black text-white tracking-tighter uppercase italic leading-none">
                    Log <span class="text-amber-500">In</span>
                </h2>
                <div class="mt-3 h-1 w-16 bg-amber-500 mx-auto rounded-full"></div>
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.4em] mt-5 italic">Authorized Personnel Only</p>
            </div>

            <x-auth-session-status class="mb-6 text-amber-400 font-bold text-xs text-center p-3 bg-amber-500/10 rounded-xl border border-amber-500/20" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="relative group">
                    <label for="email" class="block text-[10px] font-black text-amber-500 uppercase tracking-widest mb-2.5 ml-1 transition-all group-focus-within:text-white">
                        Authorized Identity
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-amber-600/50 group-focus-within:text-amber-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="block w-full bg-slate-800/60 border-slate-700 text-white rounded-2xl focus:ring-amber-500 focus:border-amber-500 shadow-inner py-4 pl-12 pr-5 transition-all outline-none placeholder:text-slate-600 placeholder:text-sm"
                            placeholder="username@email.com">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-bold uppercase tracking-tight text-red-500 p-2 bg-red-500/10 rounded-lg" />
                </div>

                <div class="relative group">
                    <div class="flex justify-between items-center mb-2.5">
                        <label for="password" class="block text-[10px] font-black text-amber-500 uppercase tracking-widest ml-1 transition-all group-focus-within:text-white">
                            Access Key
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-[9px] font-bold text-slate-500 hover:text-amber-400 uppercase tracking-tighter transition-colors" href="{{ route('password.request') }}">
                                Lost Access Key?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-amber-600/50 group-focus-within:text-amber-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <input id="password" type="password" name="password" required
                            class="block w-full bg-slate-800/60 border-slate-700 text-white rounded-2xl focus:ring-amber-500 focus:border-amber-500 shadow-inner py-4 pl-12 pr-5 transition-all outline-none placeholder:text-slate-600 placeholder:text-sm"
                            placeholder="••••••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-[10px] font-bold uppercase tracking-tight text-red-500 p-2 bg-red-500/10 rounded-lg" />
                </div>

                <div class="flex items-center justify-between px-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded-lg bg-slate-800 border-slate-700 text-amber-500 focus:ring-amber-500 shadow-sm transition-all cursor-pointer">
                        <span class="ms-3 text-[10px] font-bold text-slate-500 group-hover:text-slate-300 uppercase tracking-widest transition-colors">{{ __('Stay Logged In') }}</span>
                    </label>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black uppercase tracking-[0.2em] rounded-2xl shadow-[0_15px_30px_rgba(245,158,11,0.2)] transition-all duration-300 transform hover:-translate-y-1 active:scale-95">
                        {{ __('Initiate Login Sequence') }}
                    </button>
                </div>

                <div class="text-center pt-5 border-t border-slate-800/50 mt-8">
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-[0.2em]">
                        New Personnel?
                        <a href="{{ route('register') }}" class="text-white hover:text-amber-500 transition-all font-black ml-1 underline underline-offset-4 decoration-amber-500/50 hover:decoration-amber-500">
                            Create Operative Profile
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
