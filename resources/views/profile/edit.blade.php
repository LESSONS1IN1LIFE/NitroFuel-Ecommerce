<section class="nitro-card rounded-[2.5rem] p-10 reveal border-white/5 bg-white/[0.02] backdrop-blur-sm relative overflow-hidden group">
    <div class="absolute top-0 right-0 p-10 opacity-[0.02] pointer-events-none group-hover:opacity-[0.05] transition-opacity">
        <i class="fas fa-id-badge text-[12rem] -rotate-12"></i>
    </div>

    <header class="relative z-10 mb-10">
        <div class="flex items-center gap-4 mb-4">
            <div class="p-3 bg-nitro-primary/10 rounded-2xl border border-nitro-primary/20">
                <i class="fas fa-user-gear text-nitro-primary text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-black uppercase tracking-[0.2em] italic text-white">
                    {{ __('Operative Identity') }}
                </h2>
                <p class="mt-1 text-[10px] font-bold text-gray-500 uppercase tracking-[0.15em]">
                    {{ __('Synchronize your personal credentials with the NitroFuel mainframe.') }}
                </p>
            </div>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-8 max-w-2xl relative z-10">
        @csrf
        @method('patch')

        <div class="group/input relative">
            <label for="name" class="text-[9px] font-black uppercase tracking-[0.3em] text-gray-500 mb-2 block group-focus-within/input:text-nitro-primary transition-colors">
                {{ __('Designation (Name)') }}
            </label>
            <div class="relative">
                <x-text-input 
                    id="name" 
                    name="name" 
                    type="text" 
                    class="block w-full bg-black/40 border-white/10 focus:border-nitro-primary rounded-xl py-4 px-5 text-sm font-bold text-white transition-all shadow-inner" 
                    :value="old('name', $user->name)" 
                    required 
                    autofocus 
                    autocomplete="name" 
                    placeholder="ENTER DESIGNATION"
                />
                <i class="fas fa-signature absolute right-5 top-4 text-white/10 group-focus-within/input:text-nitro-primary transition-colors"></i>
            </div>
            <x-input-error class="mt-2 text-[9px] font-black uppercase tracking-widest text-red-500" :messages="$errors->get('name')" />
        </div>

        <div class="group/input relative">
            <label for="email" class="text-[9px] font-black uppercase tracking-[0.3em] text-gray-500 mb-2 block group-focus-within/input:text-nitro-primary transition-colors">
                {{ __('Communication Uplink (Email)') }}
            </label>
            <div class="relative">
                <x-text-input 
                    id="email" 
                    name="email" 
                    type="email" 
                    class="block w-full bg-black/40 border-white/10 focus:border-nitro-primary rounded-xl py-4 px-5 text-sm font-bold text-white transition-all shadow-inner" 
                    :value="old('email', $user->email)" 
                    required 
                    autocomplete="username" 
                    placeholder="IDENTIFIER@CORE.COM"
                />
                <i class="fas fa-envelope absolute right-5 top-4 text-white/10 group-focus-within/input:text-nitro-primary transition-colors"></i>
            </div>
            <x-input-error class="mt-2 text-[9px] font-black uppercase tracking-widest text-red-500" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-orange-500/5 border border-orange-500/20 rounded-xl">
                    <p class="text-[10px] font-black uppercase tracking-widest text-orange-400 flex items-center gap-2">
                        <i class="fas fa-triangle-exclamation animate-pulse"></i>
                        {{ __('Uplink Unverified.') }}
                    </p>

                    <button form="send-verification" class="mt-2 text-[9px] font-black uppercase tracking-tighter text-gray-400 hover:text-white underline transition-colors">
                        {{ __('Re-issue verification signal') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-[9px] font-black uppercase tracking-widest text-nitro-primary italic">
                            {{ __('New signal transmitted to your inbox.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-6 pt-6 border-t border-white/5">
            <button type="submit" class="bg-nitro-primary text-black px-10 py-4 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-[0_10px_30px_rgba(184,255,44,0.15)] hover:shadow-nitro-primary/40 hover:-translate-y-1 active:scale-95 transition-all duration-300">
                {{ __('Update Identity') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div 
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    x-init="setTimeout(() => show = false, 4000)"
                    class="flex items-center gap-2 text-[10px] text-nitro-primary font-black uppercase tracking-[0.2em]"
                >
                    <i class="fas fa-check-circle animate-bounce"></i>
                    {{ __('Data Synced Successfully') }}
                </div>
            @endif
        </div>
    </form>
</section>