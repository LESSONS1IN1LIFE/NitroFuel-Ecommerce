<section class="space-y-8 bg-red-500/5 border border-red-500/10 rounded-[2rem] p-8 relative overflow-hidden group">
    <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-500/10 blur-[50px] group-hover:bg-red-500/20 transition-all"></div>
    
    <header class="relative z-10">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-2 h-6 bg-red-600 animate-pulse"></div>
            <h2 class="text-xl font-black uppercase tracking-[0.2em] italic text-red-500">
                {{ __('Terminate Protocol') }}
            </h2>
        </div>

        <p class="text-xs font-bold leading-relaxed text-gray-500 uppercase tracking-widest max-w-2xl">
            {{ __('Warning: Once this protocol is initiated, all operative data, mission history, and credits will be purged from the NitroFuel mainframe permanently. This action is irreversible.') }}
        </p>
    </header>

    <div class="pt-4">
        <x-danger-button
            class="px-8 py-4 bg-red-600/10 hover:bg-red-600 text-red-600 hover:text-white border border-red-600/20 rounded-xl font-black uppercase tracking-[0.2em] text-[10px] transition-all duration-500 shadow-lg shadow-red-900/5 hover:shadow-red-600/20 active:scale-95"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >
            <i class="fas fa-skull-crossbones me-2"></i> {{ __('Initiate Self-Destruct') }}
        </x-danger-button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <div class="bg-nitro-dark border border-red-500/30 rounded-[2.5rem] overflow-hidden shadow-[0_0_50px_rgba(239,68,68,0.1)]">
            <form method="post" action="{{ route('profile.destroy') }}" class="p-10">
                @csrf
                @method('delete')

                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-red-500/20 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 border border-red-500/30 animate-bounce">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-black uppercase tracking-tighter italic text-white">
                        {{ __('Final Confirmation Required') }}
                    </h2>
                    <p class="mt-4 text-xs font-bold text-gray-500 uppercase tracking-widest leading-loose">
                        {{ __('To authorize the permanent purge of this operative account, please input your secure access credential below.') }}
                    </p>
                </div>

                <div class="mt-8 max-w-md mx-auto">
                    <div class="relative">
                        <x-text-input
                            id="password"
                            name="password"
                            type="password"
                            class="block w-full bg-black/40 border-white/5 focus:border-red-500 rounded-xl py-4 text-center text-sm tracking-[0.3em] font-black placeholder:tracking-normal"
                            placeholder="AUTH-PASSWORD"
                        />
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none opacity-30">
                            <i class="fas fa-key text-xs"></i>
                        </div>
                    </div>

                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-4 text-center font-black text-[10px] uppercase tracking-widest" />
                </div>

                <div class="mt-12 flex flex-col md:flex-row justify-center gap-4">
                    <button type="button" 
                            x-on:click="$dispatch('close')"
                            class="px-8 py-4 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                        {{ __('Abort Mission') }}
                    </button>

                    <button type="submit"
                            class="px-10 py-4 bg-red-600 text-white rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-[0_10px_20px_rgba(220,38,38,0.3)] hover:shadow-red-600/50 hover:-translate-y-1 active:scale-95 transition-all">
                        {{ __('Confirm Destruction') }}
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</section>