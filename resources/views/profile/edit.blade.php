<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-amber-600/5 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-slate-800/10 rounded-full blur-[120px] translate-y-1/2 -translate-x-1/2"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10 relative z-10">

            <div class="mb-12">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-1 w-10 bg-amber-500 rounded-full"></div>
                    <span class="text-amber-500 font-black text-[10px] uppercase tracking-[0.4em]">Account Control</span>
                </div>
                <h2 class="text-5xl font-black text-white tracking-tighter uppercase italic">
                    User <span class="text-amber-500">Profile</span>
                </h2>
            </div>

            <div class="p-8 bg-slate-900/40 backdrop-blur-xl border border-slate-800/80 shadow-2xl rounded-[2.5rem]">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-8 bg-slate-900/40 backdrop-blur-xl border border-slate-800/80 shadow-2xl rounded-[2.5rem]">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-8 bg-red-950/5 backdrop-blur-xl border border-red-900/20 shadow-2xl rounded-[2.5rem]">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>

    <style>
        input, select, textarea {
            background-color: #020617 !important;
            border-color: #1e293b !important;
            color: #ffffff !important;
            border-radius: 1rem !important;
        }
        input:focus {
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.2) !important;
        }
    </style>
</x-app-layout>
