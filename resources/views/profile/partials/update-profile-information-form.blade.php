<section class="relative">
    <header class="relative z-10 mb-8">
        <div class="flex items-center gap-3 mb-2">
            <div class="h-1 w-10 bg-amber-500 rounded-full shadow-[0_0_15px_rgba(245,158,11,0.5)]"></div>
            <h2 class="text-3xl font-black text-white uppercase italic tracking-tighter">
                {{ __('Secure Access') }}
            </h2>
        </div>
        <p class="mt-1 text-sm text-slate-500 font-medium italic">
            {{ __('Gunakan kombinasi karakter yang kuat untuk mengunci akun Anda.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-8 relative z-10">
        @csrf
        @method('put')

        <div class="space-y-6">
            <div class="space-y-2">
                <x-input-label for="update_password_current_password" :value="__('Current Password')" class="!text-amber-500/80 !font-black !uppercase !text-[10px] !tracking-[0.3em] !ml-2" />
                <div class="relative">
                    <input id="update_password_current_password" name="current_password" type="password" class="block w-full bg-slate-950 border-slate-800 text-white rounded-2xl py-4 px-6 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 shadow-inner font-bold transition-all placeholder:text-slate-800" autocomplete="current-password" placeholder="••••••••">
                </div>
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 !text-red-500 !text-xs !font-bold !italic !uppercase !tracking-tighter" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <x-input-label for="update_password_password" :value="__('New Password')" class="!text-amber-500/80 !font-black !uppercase !text-[10px] !tracking-[0.3em] !ml-2" />
                    <input id="update_password_password" name="password" type="password" class="block w-full bg-slate-950 border-slate-800 text-white rounded-2xl py-4 px-6 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 shadow-inner font-bold transition-all placeholder:text-slate-800" autocomplete="new-password" placeholder="••••••••">
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 !text-red-500 !text-xs !font-bold !italic !uppercase !tracking-tighter" />
                </div>

                <div class="space-y-2">
                    <x-input-label for="update_password_password_confirmation" :value="__('Confirm New')" class="!text-amber-500/80 !font-black !uppercase !text-[10px] !tracking-[0.3em] !ml-2" />
                    <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="block w-full bg-slate-950 border-slate-800 text-white rounded-2xl py-4 px-6 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 shadow-inner font-bold transition-all placeholder:text-slate-800" autocomplete="new-password" placeholder="••••••••">
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 !text-red-500 !text-xs !font-bold !italic !uppercase !tracking-tighter" />
                </div>
            </div>
        </div>

        <div class="flex items-center gap-6 pt-6 border-t border-slate-800/50">
            <button type="submit" class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 px-12 py-4 rounded-2xl font-black uppercase tracking-[0.25em] shadow-[0_10px_30px_rgba(245,158,11,0.2)] transition-all transform hover:-translate-y-1 active:scale-95 text-[11px] border-none outline-none">
                {{ __('Update Key') }}
            </button>

            @if (session('status') === 'password-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="flex items-center gap-2">
                    <span class="text-[10px] font-black uppercase italic tracking-widest text-green-500 animate-pulse">{{ __('Success Synchronized.') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>
