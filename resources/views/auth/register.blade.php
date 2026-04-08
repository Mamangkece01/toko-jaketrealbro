<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-slate-950 px-4 relative overflow-hidden">
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-amber-600/10 rounded-full blur-[120px]"></div>
        <div class="w-full sm:max-w-md px-10 py-10 bg-slate-900 border border-slate-800/80 rounded-[3rem] relative z-10 shadow-2xl">
            <div class="mb-8 text-center">
                <h2 class="text-4xl font-black text-white tracking-tighter uppercase italic leading-none">Register <span class="text-amber-500">User</span></h2>
                <div class="mt-3 h-1 w-16 bg-amber-500 mx-auto rounded-full"></div>
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.4em] mt-5 italic">Enlist New Operative</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-amber-500 uppercase tracking-widest mb-1 ml-1">Full Name</label>
                    <input type="text" name="name" :value="old('name')" required class="block w-full bg-slate-800/60 border-slate-700 text-white rounded-2xl focus:ring-amber-500 py-3 px-5 transition-all outline-none" placeholder="Ex: Alfarezi">
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-[10px]" />
                </div>

                <div>
                    <label class="block text-[10px] font-black text-amber-500 uppercase tracking-widest mb-1 ml-1">Email Address</label>
                    <input type="email" name="email" :value="old('email')" required class="block w-full bg-slate-800/60 border-slate-700 text-white rounded-2xl focus:ring-amber-500 py-3 px-5 transition-all outline-none" placeholder="email@example.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px]" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-amber-500 uppercase tracking-widest mb-1 ml-1">Key</label>
                        <input type="password" name="password" required class="block w-full bg-slate-800/60 border-slate-700 text-white rounded-2xl focus:ring-amber-500 py-3 px-5 transition-all outline-none" placeholder="••••">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-amber-500 uppercase tracking-widest mb-1 ml-1">Repeat</label>
                        <input type="password" name="password_confirmation" required class="block w-full bg-slate-800/60 border-slate-700 text-white rounded-2xl focus:ring-amber-500 py-3 px-5 transition-all outline-none" placeholder="••••">
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 font-black uppercase tracking-[0.2em] rounded-2xl hover:scale-[1.02] transition-all shadow-lg mt-4">Create Operative</button>

                <div class="text-center pt-4 border-t border-slate-800/50 mt-6">
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-[0.2em]">Already Enlisted? <a href="{{ route('login') }}" class="text-white hover:text-amber-500 underline underline-offset-4 decoration-amber-500/50">Login Here</a></p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
