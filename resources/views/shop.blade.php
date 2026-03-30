<x-public-layout>
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(184,255,44,0.03),transparent_70%)]"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(rgba(184, 255, 44, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(184, 255, 44, 0.1) 1px, transparent 1px); background-size: 60px 60px;"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-nitro-accent/5 to-transparent h-20 w-full animate-scanline"></div>
    </div>

    <div class="pt-40 pb-24 bg-nitro-dark min-h-screen relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8 reveal">
                <div class="relative">
                    <div class="absolute -left-8 top-0 bottom-0 w-1 bg-nitro-accent shadow-[0_0_15px_rgba(184,255,44,0.5)]"></div>
                    <h2 class="text-white font-black text-6xl tracking-tighter uppercase italic leading-none mb-4">
                        ARSENAL <span class="nitro-gradient-text glow-text">STOCK.</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-nitro-accent opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-nitro-accent"></span>
                        </span>
                        <p class="text-[10px] text-nitro-textMuted font-black uppercase tracking-[0.6em]">
                            SATELLITE LINK: ESTABLISHED // SECTOR_01 // LIVE_FEEDS
                        </p>
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <p class="text-nitro-textMuted text-[10px] font-black uppercase tracking-[0.4em] opacity-40">Tactical Inventory Count</p>
                    <div class="bg-white/5 border border-white/10 px-6 py-3 rounded-full backdrop-blur-md">
                        <span class="text-white font-black italic tracking-tighter text-xl">{{ $products->count() }}</span>
                        <span class="text-nitro-accent text-[10px] font-black uppercase ml-2">Active_Assets</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-16">
                
                <aside class="w-full lg:w-80 flex-shrink-0 reveal">
                    <div class="sticky top-32 space-y-12">
                        
                        <div class="relative group">
                            <label class="text-[10px] font-black uppercase tracking-[0.5em] text-nitro-accent/60 mb-5 block">Target Acquisition</label>
                            <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-black/40 backdrop-blur-xl transition-all group-hover:border-nitro-accent/30 shadow-2xl">
                                <input type="text" placeholder="ENTER CLASSIFICATION..." class="w-full bg-transparent px-8 py-6 text-[12px] font-black text-white focus:outline-none placeholder:text-white/10 italic tracking-widest">
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 flex gap-3 text-white/20">
                                    <i class="fas fa-crosshairs group-focus-within:text-nitro-accent animate-pulse"></i>
                                </div>
                                <div class="absolute bottom-0 left-0 h-[2px] bg-nitro-accent w-0 group-focus-within:w-full transition-all duration-700"></div>
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase tracking-[0.5em] text-nitro-accent/60 mb-5 block">Sector Access</label>
                            <div class="space-y-3">
                                <a href="/shop" class="group flex items-center justify-between px-8 py-5 rounded-2xl border transition-all duration-500 {{ !request('category') ? 'bg-nitro-accent text-black border-nitro-accent shadow-[0_0_30px_rgba(184,255,44,0.3)]' : 'bg-white/5 border-white/5 text-white/40 hover:bg-white/10 hover:border-white/20' }}">
                                    <span class="text-xs font-black uppercase tracking-[0.2em]">All_Sectors</span>
                                    <i class="fas fa-th-large text-[10px] opacity-40 group-hover:rotate-90 transition-transform"></i>
                                </a>
                                @foreach($categories as $category)
                                    <a href="/shop?category={{ $category->id }}" class="group flex items-center justify-between px-8 py-5 rounded-2xl border transition-all duration-500 {{ request('category') == $category->id ? 'bg-nitro-accent text-black border-nitro-accent shadow-[0_10px_30px_rgba(184,255,44,0.3)]' : 'bg-white/5 border-white/5 text-white/40 hover:text-white hover:border-nitro-accent/40' }}">
                                        <span class="text-xs font-black uppercase tracking-[0.2em]">{{ $category->name }}</span>
                                        <span class="text-[9px] font-black opacity-30 italic">SEC_{{ $loop->iteration }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="relative p-1 bg-gradient-to-br from-nitro-accent/40 to-transparent rounded-[2.5rem] overflow-hidden group">
                            <div class="bg-nitro-dark p-8 rounded-[2.4rem] relative overflow-hidden">
                                <div class="relative z-10">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="w-8 h-8 rounded-lg bg-nitro-accent/10 flex items-center justify-center border border-nitro-accent/20">
                                            <i class="fas fa-fingerprint text-nitro-accent text-xs"></i>
                                        </div>
                                        <h5 class="text-white font-black text-[10px] uppercase tracking-widest">Bio-Verification</h5>
                                    </div>
                                    <p class="text-[10px] text-nitro-textMuted uppercase font-bold leading-relaxed mb-6 italic">Protocol 9.8 Alpha: All compounds lab-tested for peak molecular purity.</p>
                                    <div class="flex items-center gap-2 text-nitro-accent text-[8px] font-black uppercase tracking-[0.3em] bg-nitro-accent/5 py-2 px-4 rounded-full border border-nitro-accent/10 inline-block">
                                        <span class="w-1 h-1 rounded-full bg-nitro-accent animate-pulse"></span> Security_Cleared
                                    </div>
                                </div>
                                <i class="fas fa-shield-alt absolute -bottom-6 -right-6 text-8xl text-white/[0.02] -rotate-12 group-hover:scale-110 transition-transform duration-1000"></i>
                            </div>
                        </div>
                    </div>
                </aside>

                <div class="flex-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                        @forelse($products as $product)
                            <div class="group relative bg-black/40 border border-white/5 rounded-[3rem] overflow-hidden transition-all duration-700 hover:border-nitro-accent/40 hover:-translate-y-2 reveal shadow-2xl">
                                <div class="absolute inset-0 bg-gradient-to-t from-nitro-accent/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                
                                <div class="relative h-96 flex items-center justify-center p-12">
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-1000">
                                        <div class="w-48 h-48 bg-nitro-accent/10 blur-[80px] rounded-full"></div>
                                    </div>
                                    
                                    <a href="{{ route('product.show', $product->slug) }}" class="relative z-10 w-full h-full block">
                                        <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" 
                                             class="w-full h-full object-contain transform group-hover:scale-110 group-hover:rotate-2 transition-all duration-700 ease-[cubic-bezier(0.34,1.56,0.64,1)] drop-shadow-[0_30px_50px_rgba(0,0,0,0.6)]" />
                                    </a>

                                    <div class="absolute top-8 left-8 flex flex-col gap-2 z-20">
                                        <div class="bg-black/60 backdrop-blur-md border border-white/10 px-3 py-1 rounded text-[8px] font-black text-white/40 uppercase italic tracking-tighter">
                                            ID: NF_ASSET_{{ $product->id }}
                                        </div>
                                    </div>

                                    <button class="add-to-cart absolute bottom-8 right-8 w-16 h-16 bg-nitro-accent text-black rounded-[1.5rem] flex items-center justify-center shadow-[0_15px_30px_rgba(184,255,44,0.3)] opacity-0 translate-y-8 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500 hover:bg-white hover:scale-110 active:scale-90" data-id="{{ $product->id }}">
                                        <i class="fas fa-plus text-xl"></i>
                                    </button>
                                </div>

                                <div class="p-10 pt-0 relative z-10">
                                    <div class="mb-6">
                                        <div class="text-[9px] font-black text-nitro-accent uppercase tracking-[0.5em] mb-2">{{ $product->category->name }}</div>
                                        <h3 class="text-2xl font-black text-white uppercase tracking-tighter italic leading-none group-hover:text-nitro-accent transition-colors">
                                            <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                                        </h3>
                                    </div>
                                    
                                    <div class="flex justify-between items-center p-5 bg-white/[0.03] border border-white/5 rounded-2xl">
                                        <div>
                                            <div class="text-3xl font-black text-white tracking-tighter italic leading-none">${{ number_format($product->price, 2) }}</div>
                                            <div class="text-[7px] font-bold text-nitro-accent uppercase tracking-widest mt-1">Ready_for_Deployment</div>
                                        </div>
                                        <div class="flex flex-col items-end gap-1">
                                            <div class="flex gap-[2px]">
                                                @for($i=0; $i<5; $i++)
                                                    <div class="w-1 h-3 {{ $i < 4 ? 'bg-nitro-accent shadow-[0_0_5px_#b8ff2c]' : 'bg-white/10' }} rounded-full"></div>
                                                @endfor
                                            </div>
                                            <span class="text-[8px] font-black text-white/20 uppercase tracking-widest">Tier_01</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-60 border-2 border-dashed border-white/5 rounded-[4rem] flex flex-col items-center justify-center text-center backdrop-blur-sm">
                                <div class="relative mb-10">
                                    <i class="fas fa-satellite-dish text-white/5 text-8xl animate-pulse"></i>
                                    <div class="absolute inset-0 bg-nitro-accent/5 blur-3xl rounded-full"></div>
                                </div>
                                <h3 class="text-white/40 font-black uppercase tracking-[0.8em] text-sm mb-4">Signal Lost in Sector</h3>
                                <p class="text-[10px] text-gray-600 uppercase font-bold tracking-widest italic max-w-xs leading-relaxed">No tactical assets currently detected. Adjust search filters or return to base.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-32 flex items-center justify-center gap-8 reveal">
                        <div class="h-[1px] flex-grow bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
                        <div class="flex gap-4 p-2 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl">
                            <button class="px-6 py-3 rounded-xl hover:bg-white/5 text-white/20 hover:text-white transition-all text-[10px] font-black uppercase tracking-widest italic">Prev</button>
                            <button class="w-12 h-12 rounded-xl bg-nitro-accent text-black font-black shadow-[0_0_20px_rgba(184,255,44,0.4)]">01</button>
                            <button class="w-12 h-12 rounded-xl text-white hover:bg-white/5 transition-all font-black">02</button>
                            <button class="px-6 py-3 rounded-xl hover:bg-white/5 text-white/20 hover:text-white transition-all text-[10px] font-black uppercase tracking-widest italic">Next</button>
                        </div>
                        <div class="h-[1px] flex-grow bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="toast" class="fixed bottom-12 right-12 z-[100] transform translate-y-40 opacity-0 transition-all duration-700 ease-[cubic-bezier(0.175,0.885,0.32,1.275)]">
        <div class="bg-black/90 backdrop-blur-3xl border-l-[6px] border-nitro-accent p-8 shadow-[0_40px_80px_rgba(0,0,0,0.8)] rounded-r-2xl">
            <div class="flex items-center gap-8">
                <div class="relative">
                    <div class="w-14 h-14 bg-nitro-accent/10 rounded-2xl flex items-center justify-center border border-nitro-accent/20">
                        <i class="fas fa-check text-nitro-accent text-2xl"></i>
                    </div>
                    <div class="absolute -top-2 -right-2 w-4 h-4 bg-nitro-accent rounded-full animate-ping"></div>
                </div>
                <div>
                    <p class="text-[10px] font-black text-nitro-accent uppercase tracking-[0.5em] mb-1">Logistics Sync</p>
                    <p class="text-lg text-white font-black uppercase tracking-tighter italic leading-none">Asset Loaded into Cart_Base</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes scanline {
            0% { transform: translateY(-100vh); }
            100% { transform: translateY(100vh); }
        }
        .animate-scanline {
            animation: scanline 10s linear infinite;
        }
        .glow-text {
            text-shadow: 0 0 20px rgba(184, 255, 44, 0.4);
        }
    </style>

    <script>
        $(document).ready(function() {
            $('.add-to-cart').click(function(e) {
                e.preventDefault();
                const btn = $(this);
                const originalIcon = btn.html();
                
                btn.prop('disabled', true).html('<i class="fas fa-sync fa-spin"></i>');

                $.ajax({
                    url: "{{ route('cart.add') }}",
                    method: 'POST',
                    data: { _token: "{{ csrf_token() }}", product_id: btn.data('id'), quantity: 1 },
                    success: function() {
                        $('#toast').removeClass('translate-y-40 opacity-0').addClass('translate-y-0 opacity-100');
                        btn.html('<i class="fas fa-check"></i>').addClass('bg-white text-black');
                        
                        setTimeout(() => {
                            $('#toast').addClass('translate-y-40 opacity-0');
                            btn.prop('disabled', false).html(originalIcon).removeClass('bg-white text-black');
                        }, 3500);
                    }
                });
            });
        });
    </script>
</x-public-layout>