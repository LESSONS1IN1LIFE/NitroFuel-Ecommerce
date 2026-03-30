<x-app-layout>
    <x-slot name="header">
        Owner System Protocols
    </x-slot>

    <div class="space-y-10">
        <div class="product-card rounded-[2.5rem] p-12 reveal border-white/5 bg-white/[0.02] backdrop-blur-md relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-48 h-48 bg-nitro-accent/5 rounded-full blur-[100px] group-hover:bg-nitro-accent/10 transition-colors pointer-events-none"></div>
            
            <div class="flex items-center gap-6 mb-12">
                <div class="w-16 h-16 rounded-2xl bg-black border border-white/10 flex items-center justify-center text-3xl shadow-[0_0_20px_rgba(184,255,44,0.1)] group-hover:shadow-nitro-accent/30 transition-shadow">
                    <i class="fas fa-cogs text-nitro-accent animate-[spin_10s_linear_infinite]"></i>
                </div>
                <div>
                    <h2 class="text-3xl font-black uppercase tracking-tighter italic text-white mb-1">Global <span class="text-nitro-accent">Configuration</span></h2>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-relaxed">Modify absolute environmental variables for the NitroFuel architecture.</p>
                </div>
            </div>

            <form action="#" method="POST" class="space-y-8 relative z-10 border-t border-white/5 pt-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <label class="block text-[10px] uppercase tracking-[0.3em] font-black text-white/50">Tax Protocol Rate (%)</label>
                        <input type="number" value="5.00" step="0.01" class="w-full bg-black/40 border border-white/10 rounded-xl px-5 py-4 focus:border-nitro-accent text-white font-black italic text-xl shadow-inner transition-colors outline-none" disabled>
                        <p class="text-[8px] text-nitro-textMuted uppercase tracking-widest font-bold">Standard government extraction parameter.</p>
                    </div>

                    <div class="space-y-4">
                        <label class="block text-[10px] uppercase tracking-[0.3em] font-black text-white/50">Global Shipping Subroutine ($)</label>
                        <input type="number" value="15.00" step="0.01" class="w-full bg-black/40 border border-white/10 rounded-xl px-5 py-4 focus:border-nitro-accent text-white font-black italic text-xl shadow-inner transition-colors outline-none" disabled>
                        <p class="text-[8px] text-nitro-textMuted uppercase tracking-widest font-bold">Flat rate logistic deployment cost.</p>
                    </div>
                </div>

                <div class="border-t border-white/5 pt-8 flex items-center gap-4">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" value="" class="sr-only peer" checked disabled>
                        <div class="w-11 h-6 bg-white/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-nitro-accent shadow-[0_0_15px_rgba(184,255,44,0.3)]"></div>
                        <span class="ml-4 text-xs font-black uppercase text-white tracking-widest">Enforce Re-Captcha For Recruitment</span>
                    </label>
                </div>

                <div class="pt-8 border-t border-white/5 flex justify-end gap-4">
                    <button type="button" class="bg-nitro-accent text-black font-black uppercase text-[10px] tracking-widest px-10 py-4 rounded-xl hover:bg-white transition-all shadow-[0_10px_30px_rgba(184,255,44,0.2)] active:scale-95 disabled:opacity-50">
                        Compile Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
