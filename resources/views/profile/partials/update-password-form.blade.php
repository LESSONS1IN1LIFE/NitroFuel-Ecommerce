<section class="nitro-card rounded-[2.5rem] p-10 reveal border-white/5 bg-white/[0.02] backdrop-blur-sm relative overflow-hidden group">
    <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-nitro-primary to-transparent opacity-20 group-hover:opacity-100 group-hover:top-full transition-all duration-[3000ms] ease-linear"></div>

    <header class="relative z-10 mb-10">
        <div class="flex items-center gap-4 mb-4">
            <div class="p-3 bg-nitro-primary/10 rounded-2xl border border-nitro-primary/20">
                <i class="fas fa-fingerprint text-nitro-primary text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-black uppercase tracking-[0.2em] italic text-white">
                    {{ __('Access Encryption') }}
                </h2>
                <p class="mt-1 text-[10px] font-bold text-gray-500 uppercase tracking-[0.15em]">
                    {{ __('Reinforce your operative account with a high-entropy credential.') }}
                </p>
            </div>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-8 max-w-2xl">
        @csrf
        @method('put')

        <div class="group/input relative">
            <label for="update_password_current_password" class="text-[9px] font-black uppercase tracking-[0.3em] text-gray-500 mb-2 block group-focus-within/input:text-nitro-primary transition-colors">
                {{ __('Verification: Current Key') }}
            </label>
            <div class="relative">
                <x-text-input 
                    id="update_password_current_password" 
                    name="current_password" 
                    type="password" 
                    class="block w-full bg-black/40 border-white/10 focus:border-nitro-primary rounded-xl py-4 px-5 text-sm tracking-[0.3em] text-white transition-all shadow-inner" 
                    autocomplete="current-password" 
                    placeholder="••••••••••••"
                />
                <i class="fas fa-lock absolute right-5 top-4 text-white/10 group-focus-within/input:text-nitro-primary transition-colors"></i>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-[9px] font-black uppercase tracking-widest text-red-500" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="group/input relative">
                <label for="update_password_password" class="text-[9px] font-black uppercase tracking-[0.3em] text-gray-500 mb-2 block group-focus-within/input:text-nitro-primary transition-colors">
                    {{ __('New Cipher Key') }}
                </label>
                <x-text-input 
                    id="update_password_password" 
                    name="password" 
                    type="password" 
                    class="block w-full bg-black/40 border-white/10 focus:border-nitro-primary rounded-xl py-4 px-5 text-sm tracking-[0.3em] text-white transition-all shadow-inner" 
                    autocomplete="new-password" 
                    placeholder="NEW-KEY"
                />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-[9px] font-black uppercase tracking-widest text-red-500" />
            </div>

            <div class="group/input relative">
                <label for="update_password_password_confirmation" class="text-[9px] font-black uppercase tracking-[0.3em] text-gray-500 mb-2 block group-focus-within/input:text-nitro-primary transition-colors">
                    {{ __('Synchronize Key') }}
                </label>
                <x-text-input 
                    id="update_password_password_confirmation" 
                    name="password_confirmation" 
                    type="password" 
                    class="block w-full bg-black/40 border-white/10 focus:border-nitro-primary rounded-xl py-4 px-5 text-sm tracking-[0.3em] text-white transition-all shadow-inner" 
                    autocomplete="new-password" 
                    placeholder="RE-TYPE-KEY"
                />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-[9px] font-black uppercase tracking-widest text-red-500" />
            </div>
        </div>

        <div class="flex items-center gap-6 pt-6 border-t border-white/5">
            <button type="submit" class="bg-nitro-primary text-black px-10 py-4 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-[0_10px_30px_rgba(184,255,44,0.15)] hover:shadow-nitro-primary/40 hover:-translate-y-1 active:scale-95 transition-all duration-300">
                {{ __('Update Security Layers') }}
            </button>

            @if (session('status') === 'password-updated')
                <div 
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    x-init="setTimeout(() => show = false, 4000)"
                    class="flex items-center gap-2 text-[10px] text-nitro-primary font-black uppercase tracking-[0.2em]"
                >
                    <i class="fas fa-check-double animate-bounce"></i>
                    {{ __('Protocols Updated Successfully') }}
                </div>
            @endif
        </div>
    </form>
</section>