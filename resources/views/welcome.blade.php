<x-public-layout>
    <div class="relative min-h-screen flex items-center overflow-hidden bg-nitro-dark">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(184,255,44,0.12),transparent_70%)]"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-10"></div>
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="w-full h-[2px] bg-nitro-accent/20 absolute top-0 left-0 animate-scanline shadow-[0_0_15px_rgba(184,255,44,0.5)]"></div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="reveal">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="h-[1px] w-12 bg-nitro-accent"></span>
                        <span class="text-nitro-accent text-[10px] font-black uppercase tracking-[0.5em]">System Status: Online</span>
                    </div>
                    
                    <h1 class="text-7xl md:text-9xl font-black uppercase tracking-tighter leading-[0.8] mb-8 italic">
                        RAW <span class="text-white/10 outline-text">POWER</span><br>
                        <span class="nitro-gradient-text drop-shadow-[0_0_30px_rgba(184,255,44,0.4)]">UNLEASHED.</span>
                    </h1>
                    
                    <p class="text-nitro-textMuted text-lg font-bold mb-10 max-w-md leading-tight uppercase tracking-tighter opacity-80 border-l-4 border-nitro-accent pl-6">
                        هذا ليس مجرد مكمل غذائي. إنه <span class="text-white">تعديل جيني</span> لأدائك البدني. مصمم للنخبة التي لا تقبل بأقل من الهيمنة المطلقة.
                    </p>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('shop') }}" class="relative group overflow-hidden bg-nitro-accent px-10 py-5 rounded-2xl transition-all duration-300 hover:shadow-[0_0_40px_rgba(184,255,44,0.5)]">
                            <span class="relative z-10 text-black font-black uppercase tracking-widest flex items-center gap-3">
                                Enter Arsenal <i class="fas fa-bolt animate-bounce"></i>
                            </span>
                        </a>
                        <a href="#intel" class="group px-10 py-5 rounded-2xl border border-white/10 hover:border-nitro-accent/50 text-white font-black uppercase tracking-widest transition-all backdrop-blur-sm">
                            Technical Intel
                        </a>
                    </div>
                </div>
                
                <div class="relative reveal delay-300 group">
                    <div class="absolute -inset-10 bg-nitro-accent/5 rounded-full blur-[120px] group-hover:bg-nitro-accent/10 transition-colors"></div>
                    <div class="relative z-10 flex justify-center transform group-hover:scale-105 transition-transform duration-1000">
                         <img src="https://images.unsplash.com/photo-1593095948071-474c5cc2989d?auto=format&fit=crop&w=1200" 
                              class="w-full max-w-md filter contrast-125 brightness-110 drop-shadow-[0_0_80px_rgba(0,0,0,0.8)]" />
                         
                         <div class="absolute top-10 right-0 bg-black/60 backdrop-blur-md border border-white/10 p-4 rounded-xl hidden md:block animate-float">
                             <div class="text-[8px] text-nitro-accent font-black uppercase tracking-[0.2em] mb-1">Purity Grade</div>
                             <div class="text-white font-black text-xl italic tracking-tighter">99.8% RAW</div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="py-32 bg-nitro-dark relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-20 reveal">
                <div>
                    <h2 class="text-5xl font-black uppercase tracking-tighter italic mb-2">Deployed <span class="text-nitro-accent">Units</span></h2>
                    <p class="text-[10px] text-nitro-textMuted font-black uppercase tracking-[0.5em]">Current Combat-Ready Inventory</p>
                </div>
                <div class="h-[1px] flex-grow mx-12 bg-white/5 hidden md:block"></div>
                <a href="{{ route('shop') }}" class="group text-xs font-black uppercase tracking-[0.3em] text-white/40 hover:text-nitro-accent transition-colors">
                    Access Full Perimeter <i class="fas fa-chevron-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($featuredProducts as $product)
                    <div class="nitro-card reveal group relative">
                        <div class="absolute top-6 left-6 z-20 bg-black/40 backdrop-blur-md px-3 py-1 rounded border border-white/5 text-[8px] font-black text-white/40 uppercase">
                            Asset_ID: #00{{ $product->id }}
                        </div>

                        <div class="relative h-96 bg-gradient-to-b from-white/[0.03] to-transparent overflow-hidden flex items-center justify-center p-12 transition-all group-hover:bg-white/[0.05]">
                            <a href="{{ route('product.show', $product->slug) }}" class="relative z-10 w-full h-full">
                                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" 
                                     class="w-full h-full object-contain transform group-hover:scale-110 group-hover:-rotate-6 transition-all duration-700 ease-out" />
                            </a>
                            
                            <div class="absolute inset-x-6 bottom-6 z-30 translate-y-12 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                                <button class="add-to-cart w-full bg-white text-black font-black text-[10px] uppercase tracking-[0.2em] py-5 rounded-2xl shadow-2xl hover:bg-nitro-accent transition-all active:scale-95" data-id="{{ $product->id }}">
                                    Inject to Cart <i class="fas fa-plus ml-2"></i>
                                </button>
                            </div>
                        </div>

                        <div class="p-8 border-t border-white/5 bg-black/20">
                            <div class="flex justify-between items-start mb-6">
                                <h3 class="text-2xl font-black uppercase tracking-tighter group-hover:text-nitro-accent transition-colors leading-none">
                                    <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                                </h3>
                                <span class="text-xl font-black italic text-white tracking-tighter">${{ number_format($product->price, 2) }}</span>
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <div class="flex-grow h-[2px] bg-white/5 relative overflow-hidden">
                                    <div class="absolute inset-y-0 left-0 bg-nitro-accent w-2/3 shadow-[0_0_10px_#b8ff2c]"></div>
                                </div>
                                <span class="text-[8px] font-black text-nitro-accent uppercase tracking-widest">In Stock</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-40 border-2 border-dashed border-white/5 rounded-[3rem] reveal">
                        <i class="fas fa-radar text-5xl text-white/5 mb-6 animate-pulse"></i>
                        <p class="font-black uppercase tracking-[0.5em] text-nitro-textMuted">No Active Assets Found</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="py-24 bg-nitro-accent relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/asfalt-dark.png')] opacity-20"></div>
        <div class="max-w-4xl mx-auto px-4 relative z-10 text-center">
            <h2 class="text-5xl md:text-7xl font-black text-black uppercase tracking-tighter mb-8 leading-none">JOIN THE <span class="italic underline">ELITE OPS</span></h2>
            <p class="text-black font-bold uppercase tracking-widest text-sm mb-12 opacity-80 italic">سجل الآن للحصول على تقارير استخباراتية حصرية وخصم 15% على أول طلب.</p>
            
            <form class="flex flex-col md:flex-row gap-4">
                <input type="email" placeholder="ENTER INTEL EMAIL..." class="flex-grow bg-black/10 border-2 border-black/20 rounded-2xl px-8 py-5 text-black placeholder:text-black/40 font-black focus:outline-none focus:border-black transition-all">
                <button class="bg-black text-white px-12 py-5 rounded-2xl font-black uppercase tracking-widest hover:scale-105 transition-all shadow-xl">
                    Commission Me
                </button>
            </form>
        </div>
    </div>

    <div id="toast" class="fixed bottom-10 right-10 z-[1000] translate-x-80 opacity-0 transition-all duration-500">
        <div class="bg-black/90 backdrop-blur-2xl border-l-4 border-nitro-accent p-6 flex items-center gap-6 shadow-[0_30px_60px_rgba(0,0,0,0.5)]">
            <div class="w-12 h-12 rounded-full bg-nitro-accent/10 flex items-center justify-center">
                <i class="fas fa-check text-nitro-accent text-xl"></i>
            </div>
            <div>
                <h5 class="text-white font-black uppercase tracking-widest text-xs">Logistics Confirmed</h5>
                <p class="text-nitro-accent text-[9px] font-bold uppercase tracking-[0.4em]">Asset Securely Locked in Cart</p>
            </div>
        </div>
    </div>

    <style>
        @keyframes scanline {
            0% { top: -10%; }
            100% { top: 110%; }
        }
        .animate-scanline {
            animation: scanline 8s linear infinite;
        }
        .outline-text {
            -webkit-text-stroke: 1px rgba(255,255,255,0.1);
        }
    </style>

    <script>
        $(document).ready(function() {
            $('.add-to-cart').click(function(e) {
                e.preventDefault();
                const btn = $(this);
                const productId = btn.data('id');
                const originalText = btn.html();
                
                btn.prop('disabled', true).html('<i class="fas fa-sync fa-spin"></i> SYNCING...');

                $.ajax({
                    url: "{{ route('cart.add') }}",
                    method: 'POST',
                    data: { _token: "{{ csrf_token() }}", product_id: productId, quantity: 1 },
                    success: function() {
                        btn.html('<i class="fas fa-check"></i> SYNCED').addClass('bg-nitro-accent');
                        $('#toast').removeClass('translate-x-80 opacity-0');
                        
                        setTimeout(() => {
                            $('#toast').addClass('translate-x-80 opacity-0');
                            btn.prop('disabled', false).html(originalText).removeClass('bg-nitro-accent');
                        }, 3000);
                    }
                });
            });
        });
    </script>
</x-public-layout>