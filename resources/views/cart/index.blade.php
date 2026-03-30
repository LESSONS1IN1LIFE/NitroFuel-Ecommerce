<x-public-layout>
    <div class="pt-32 pb-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center reveal">
            <h1 class="text-6xl font-black uppercase tracking-tighter mb-4 italic">Preparation <span class="nitro-gradient-text">Zone</span></h1>
            <p class="text-nitro-textMuted font-black uppercase tracking-[0.2em] text-xs">Verify your arsenal before deployment</p>
        </div>

        @if(count($cartItems) > 0)
            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Cart Items -->
                <div class="w-full lg:w-2/3">
                    <div class="product-card rounded-2xl overflow-hidden reveal delay-100">
                        <div class="hidden md:grid grid-cols-12 gap-4 p-6 border-b border-nitro-gray text-[10px] font-black uppercase tracking-[0.2em] text-nitro-textMuted bg-nitro-dark/30">
                            <div class="col-span-6">Tactical Item</div>
                            <div class="col-span-2 text-center">Investment</div>
                            <div class="col-span-2 text-center">Quantity</div>
                            <div class="col-span-2 text-right">Total</div>
                        </div>

                        <div class="divide-y divide-white/5">
                            @foreach($cartItems as $item)
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 p-6 items-center hover:bg-white/5 transition-colors group">
                                    <div class="col-span-12 md:col-span-6 flex items-center gap-6">
                                        <div class="w-24 h-24 bg-nitro-dark rounded-xl flex-shrink-0 overflow-hidden relative border border-nitro-gray p-2">
                                            <img src="{{ Str::startsWith($item->product->image, 'http') ? $item->product->image : asset($item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-contain transform group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                        <div>
                                            <div class="text-[10px] text-nitro-accent font-black uppercase tracking-[0.2em] mb-1">{{ $item->product->category->name }}</div>
                                            <h3 class="font-black uppercase tracking-tight text-base mb-1 truncate max-w-[200px]"><a href="#" class="hover:text-nitro-accent transition-colors">{{ $item->product->name }}</a></h3>
                                            <p class="text-[10px] text-nitro-textMuted line-clamp-1 font-bold uppercase tracking-wider">{{ $item->product->description }}</p>
                                        </div>
                                    </div>
                                    <div class="col-span-6 md:col-span-2 text-left md:text-center text-sm font-black italic">
                                        <span class="md:hidden text-nitro-textMuted text-[10px] font-black uppercase tracking-widest mr-2">Investment:</span>${{ number_format($item->product->price, 2) }}
                                    </div>
                                    <div class="col-span-6 md:col-span-2 flex justify-start md:justify-center">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center">
                                            @csrf
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-16 bg-nitro-dark border border-nitro-gray rounded-lg px-2 py-2 text-center text-xs font-black focus:outline-none focus:border-nitro-accent transition-all" onchange="this.form.submit()">
                                        </form>
                                    </div>
                                    <div class="col-span-12 md:col-span-2 flex justify-between md:block text-right">
                                        <span class="md:hidden text-nitro-textMuted text-[10px] font-black uppercase tracking-widest">Total:</span>
                                        <div class="font-black text-nitro-accent italic text-lg mb-2">${{ number_format($item->product->price * $item->quantity, 2) }}</div>
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-nitro-textMuted hover:text-red-500 text-xs uppercase tracking-widest font-bold transition-colors">
                                                <i class="fas fa-trash-alt mr-1"></i> Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="w-full lg:w-1/3">
                    <div class="product-card rounded-2xl p-8 sticky top-32 reveal delay-200">
                        <div class="relative z-10">
                            <h3 class="font-black text-sm uppercase tracking-widest mb-8 pb-4 border-b border-nitro-gray">Deployment Logistics</h3>
                            
                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-nitro-textMuted">Subtotal</span>
                                    <span class="font-bold">${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-nitro-textMuted">Shipping</span>
                                    <span class="font-bold text-nitro-accent uppercase text-xs tracking-widest">Free</span>
                                </div>
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-nitro-textMuted">Taxes (Est.)</span>
                                    <span class="font-bold">${{ number_format($total * 0.08, 2) }}</span>
                                </div>
                            </div>
                            
                            <div class="flex justify-between items-center py-6 border-t border-nitro-gray mb-10">
                                <span class="font-black uppercase tracking-widest text-xs text-nitro-textMuted">Final Investment</span>
                                <span class="font-black text-3xl italic">${{ number_format($total + ($total * 0.08), 2) }}</span>
                            </div>
                            
                            <a href="{{ route('checkout.index') }}" class="block w-full text-center bg-nitro-accent text-black font-black uppercase tracking-[0.3em] text-xs py-5 rounded-xl hover:bg-white transition-all transform hover:-translate-y-1 shadow-[0_10px_20px_rgba(184,255,44,0.3)] mb-4">
                                Initiate Checkout <i class="fas fa-lock ml-2 text-[10px]"></i>
                            </a>
                            
                            <div class="mt-6 flex justify-center gap-4 text-white/30 text-2xl">
                                <i class="fab fa-cc-visa hover:text-white transition-colors"></i>
                                <i class="fab fa-cc-mastercard hover:text-white transition-colors"></i>
                                <i class="fab fa-cc-amex hover:text-white transition-colors"></i>
                                <i class="fab fa-paypal hover:text-white transition-colors"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-32 product-card rounded-2xl reveal">
                <div class="w-24 h-24 bg-nitro-dark border border-nitro-gray rounded-full mx-auto flex items-center justify-center text-4xl text-nitro-textMuted/20 mb-8">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="text-4xl font-black italic uppercase tracking-tighter mb-4">The Armory is Empty</h3>
                <p class="text-nitro-textMuted max-w-md mx-auto mb-10 font-bold uppercase tracking-widest text-[10px]">Your arsenal is currently depleted. Head to the store to weaponize your workouts.</p>
                <a href="/shop" class="inline-block bg-nitro-accent text-black font-black uppercase tracking-widest text-xs px-12 py-5 rounded-xl hover:bg-white transition-all shadow-[0_10px_20px_rgba(184,255,44,0.2)]">
                    Return to Arsenal
                </a>
            </div>
        @endif
    </div>
</x-public-layout>
