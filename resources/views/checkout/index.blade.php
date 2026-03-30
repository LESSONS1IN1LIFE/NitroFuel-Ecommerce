<x-public-layout>
    <div class="pt-32 pb-24 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <h1 class="text-4xl font-black uppercase tracking-tighter mb-4 italic">Secure <span class="nitro-gradient-text">Checkpoint</span></h1>
            <p class="text-nitro-textMuted font-bold uppercase text-xs tracking-widest">Finalize Your Acquisition</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Checkout Form -->
            <div class="product-card rounded-2xl p-8 reveal delay-100">
                <h3 class="font-black uppercase tracking-widest text-sm mb-8 border-b border-nitro-gray pb-4">Shipping Intelligence</h3>
                <form action="{{ route('checkout.process') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-nitro-textMuted mb-2">Delivery Coordinates (Address)</label>
                        <input type="text" name="address" required placeholder="STREET, CITY, ZIP..." class="w-full bg-nitro-dark border border-nitro-gray rounded-xl px-4 py-4 text-nitro-text text-sm font-bold focus:outline-none focus:border-nitro-accent focus:ring-1 focus:ring-nitro-accent transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-nitro-textMuted mb-2">Encrypted Contact (Phone)</label>
                        <input type="text" name="phone" required placeholder="+123 456 789..." class="w-full bg-nitro-dark border border-nitro-gray rounded-xl px-4 py-4 text-nitro-text text-sm font-bold focus:outline-none focus:border-nitro-accent focus:ring-1 focus:ring-nitro-accent transition-all">
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full bg-nitro-accent text-black font-black text-xs uppercase tracking-[0.3em] py-5 rounded-xl hover:bg-white transition-all transform active:scale-95 shadow-[0_10px_20px_rgba(184,255,44,0.2)]">
                            Finalize Order
                        </button>
                    </div>
                </form>
            </div>

            <!-- Summary -->
            <div class="space-y-6 reveal delay-200">
                <div class="product-card rounded-2xl p-8">
                    <h3 class="font-black uppercase tracking-widest text-sm mb-8 border-b border-nitro-gray pb-4">Arsenal Summary</h3>
                    <div class="space-y-4 mb-8">
                        @foreach($cart->items as $item)
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-nitro-text font-bold truncate max-w-[150px]">{{ $item->product->name }} <span class="text-nitro-accent">x{{ $item->quantity }}</span></span>
                            <span class="font-black italic">${{ number_format($item->product->price * $item->quantity, 2) }}</span>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="border-t border-nitro-gray pt-6">
                        <div class="flex justify-between items-center">
                            <span class="text-nitro-textMuted font-black uppercase tracking-widest text-xs">Total Investment</span>
                            <span class="text-2xl font-black italic">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="product-card rounded-2xl p-6 bg-nitro-accent">
                    <div class="flex items-center gap-4 text-black">
                        <i class="fas fa-shield-alt text-2xl"></i>
                        <div>
                            <div class="font-black text-xs uppercase tracking-widest leading-none">Encrypted Checkout</div>
                            <div class="text-[10px] font-bold opacity-70 mt-1 uppercase tracking-wider">Your mission data is secured by nitro-encryption protocols.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
