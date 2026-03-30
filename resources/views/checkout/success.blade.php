<x-public-layout>
    <div class="pt-48 pb-32 max-w-2xl mx-auto px-4 text-center">
        <div class="product-card rounded-3xl p-12 reveal">
            <div class="w-20 h-20 bg-nitro-accent rounded-full flex items-center justify-center text-black mx-auto mb-8 shadow-[0_0_40px_rgba(184,255,44,0.4)] animate-bounce">
                <i class="fas fa-check text-3xl"></i>
            </div>
            
            <h1 class="text-5xl font-black italic uppercase tracking-tighter mb-4">Mission <span class="nitro-gradient-text">Accomplished</span></h1>
            <p class="text-nitro-textMuted font-bold uppercase tracking-widest text-xs mb-10">Your training fuel is being weaponized for deployment.</p>
            
            <div class="bg-nitro-dark border border-nitro-gray rounded-2xl p-6 mb-10">
                <p class="text-nitro-text font-bold italic">Expect delivery coordinates to match your designated zone shortly.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('dashboard') }}" class="bg-nitro-gray text-nitro-text font-black uppercase text-[10px] tracking-widest py-4 rounded-xl hover:bg-nitro-accent hover:text-black transition-all">
                    View Orders
                </a>
                <a href="{{ route('shop') }}" class="bg-nitro-accent text-black font-black uppercase text-[10px] tracking-widest py-4 rounded-xl hover:bg-white transition-all shadow-[0_10px_20px_rgba(184,255,44,0.2)]">
                    Back to Arsenal
                </a>
            </div>
        </div>
    </div>
</x-public-layout>
