<x-public-layout>
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#B8FF2C 0.5px, transparent 0.5px); background-size: 24px 24px;"></div>
        <div class="absolute top-1/4 -right-20 w-[500px] h-[500px] bg-nitro-accent/10 blur-[150px] rounded-full animate-pulse"></div>
        <div class="absolute -bottom-20 -left-20 w-[400px] h-[400px] bg-blue-500/5 blur-[120px] rounded-full"></div>
    </div>

    <div class="pt-32 pb-24 bg-nitro-dark relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <nav class="flex items-center text-[9px] uppercase font-black tracking-[0.5em] text-nitro-textMuted mb-16 reveal">
                <a href="/" class="hover:text-nitro-accent transition-all duration-300">HQ_BASE</a>
                <span class="mx-4 text-white/10">//</span>
                <a href="/shop" class="hover:text-nitro-accent transition-all duration-300">ARSENAL_STOCK</a>
                <span class="mx-4 text-nitro-accent">//</span>
                <span class="text-white bg-white/5 px-3 py-1 rounded border border-white/10 shadow-[0_0_15px_rgba(255,255,255,0.05)]">{{ $product->name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 xl:gap-24">
                
                <div class="lg:col-span-7 reveal">
                    <div class="relative group cursor-none" id="product-lens">
                        <div class="absolute inset-0 z-20 pointer-events-none">
                            <div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-nitro-accent/30"></div>
                            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-nitro-accent/30"></div>
                            <div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-nitro-accent/30"></div>
                            <div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-nitro-accent/30"></div>
                            <div class="absolute top-0 left-0 w-full h-[1px] bg-nitro-accent/40 shadow-[0_0_15px_#B8FF2C] animate-[scan_4s_ease-in-out_infinite]"></div>
                        </div>
                        
                        <div class="relative z-10 bg-white/[0.02] border border-white/10 rounded-[3rem] p-12 lg:p-20 overflow-hidden flex items-center justify-center transition-all duration-700 group-hover:border-nitro-accent/20">
                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-auto max-w-md object-contain drop-shadow-[0_40px_70px_rgba(184,255,44,0.3)] transform group-hover:scale-105 transition-all duration-700" />
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-4 gap-4 mt-8">
                        @for($i=0; $i<4; $i++)
                            <button class="bg-black/40 border border-white/5 rounded-2xl p-4 hover:border-nitro-accent/40 transition-all group">
                                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" class="w-full h-12 object-contain opacity-30 group-hover:opacity-100 transition-opacity" />
                            </button>
                        @endfor
                    </div>
                </div>

                <div class="lg:col-span-5 reveal delay-200">
                    <div class="sticky top-32">
                        <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-nitro-accent text-black text-[9px] font-black uppercase tracking-widest mb-8 shadow-[0_10px_30px_rgba(184,255,44,0.3)]">
                            <i class="fas fa-shield-alt animate-pulse"></i> Authentic Tactical Asset
                        </div>
                        
                        <h1 class="text-6xl xl:text-7xl font-black uppercase tracking-tighter mb-6 leading-none italic">
                            <span class="text-white group-hover:text-nitro-accent transition-colors">{{ $product->name }}</span>
                        </h1>

                        <div class="flex items-center gap-6 mb-10 pb-8 border-b border-white/5">
                            <div class="text-5xl font-black text-nitro-accent tracking-tighter italic">
                                ${{ number_format($product->price, 2) }}
                            </div>
                            <div class="text-[10px] font-bold text-gray-500 uppercase leading-tight tracking-[0.2em]">
                                Unit Cost<br><span class="text-white/40">Secure Transaction</span>
                            </div>
                        </div>

                        <p class="text-gray-400 text-sm leading-relaxed mb-12 font-medium italic border-l-2 border-nitro-accent/20 pl-6">
                            "{{ $product->description }}"
                        </p>

                        <div class="space-y-10 mb-12">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="text-[9px] font-black uppercase tracking-[0.4em] text-white/30 mb-4 block">Unit Count</label>
                                    <div class="flex items-center bg-black/50 border border-white/10 rounded-2xl p-1">
                                        <button class="qty-btn w-10 h-10 rounded-xl hover:bg-nitro-accent hover:text-black transition-all text-white" data-action="minus"><i class="fas fa-minus"></i></button>
                                        <input type="number" value="1" min="1" id="main-qty" class="w-full bg-transparent text-center font-black text-lg text-white border-none focus:ring-0">
                                        <button class="qty-btn w-10 h-10 rounded-xl hover:bg-nitro-accent hover:text-black transition-all text-white" data-action="plus"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-[9px] font-black uppercase tracking-[0.4em] text-white/30 mb-4 block">Grade Status</label>
                                    <div class="h-12 flex items-center justify-center bg-white/5 border border-white/10 rounded-2xl text-[10px] font-black text-nitro-accent px-4 italic">
                                        MIL-SPEC-99
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <button class="add-to-cart flex-grow bg-nitro-accent text-black font-black uppercase tracking-[0.2em] text-xs py-6 rounded-2xl shadow-[0_20px_40px_rgba(184,255,44,0.2)] hover:scale-[1.02] active:scale-95 transition-all" data-id="{{ $product->id }}">
                                    <span>Initiate Transfer <i class="fas fa-arrow-right ml-2"></i></span>
                                </button>
                                <button class="w-20 h-20 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-white/20 hover:text-red-500 hover:border-red-500/40 transition-all">
                                    <i class="far fa-heart text-2xl"></i>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/[0.02] p-4 rounded-2xl border border-white/5">
                                <span class="text-[8px] text-gray-500 uppercase font-black block mb-1">Availability</span>
                                <span class="text-[10px] text-white font-bold uppercase tracking-widest">In Stock [48]</span>
                            </div>
                            <div class="bg-white/[0.02] p-4 rounded-2xl border border-white/5">
                                <span class="text-[8px] text-gray-500 uppercase font-black block mb-1">Shipping</span>
                                <span class="text-[10px] text-white font-bold uppercase tracking-widest">Global Deploy</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-40 border-t border-white/5 pt-20">
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    @php 
                        $specs = [
                            ['icon' => 'fa-vial', 'title' => 'Chemical Composition', 'desc' => 'Pure grade compounds with zero synthetic fillers or spiking agents.'],
                            ['icon' => 'fa-bolt', 'title' => 'Bio-Activation', 'desc' => 'Engineered for rapid metabolic uptake and sustained performance.'],
                            ['icon' => 'fa-lock', 'title' => 'Storage Protocol', 'desc' => 'Keep in light-shielded environment between 15-22 degrees Celsius.']
                        ];
                    @endphp
                    @foreach($specs as $spec)
                    <div class="relative group">
                        <div class="absolute -inset-4 bg-nitro-accent opacity-0 group-hover:opacity-[0.03] rounded-3xl transition-opacity"></div>
                        <i class="fas {{ $spec['icon'] }} text-nitro-accent text-2xl mb-6"></i>
                        <h4 class="text-white font-black uppercase text-sm tracking-widest mb-4">{{ $spec['title'] }}</h4>
                        <p class="text-gray-500 text-xs leading-relaxed uppercase font-bold tracking-wider">{{ $spec['desc'] }}</p>
                    </div>
                    @endforeach
                 </div>
            </div>
        </div>
    </div>

    <div id="toast" class="fixed bottom-12 right-12 z-[100] transform translate-y-40 opacity-0 transition-all duration-500 pointer-events-none">
        <div class="bg-nitro-accent text-black font-black px-10 py-6 rounded-2xl flex items-center gap-4 shadow-2xl">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="uppercase tracking-widest text-sm">Transfer Successful: Asset Relocated</span>
        </div>
    </div>

    <style>
        @keyframes scan {
            0% { top: 0%; opacity: 0; }
            20% { opacity: 1; }
            80% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    </style>

    <script>
        $(document).ready(function() {
            $('.qty-btn').click(function() {
                let input = $('#main-qty');
                let val = parseInt(input.val());
                if($(this).data('action') === 'plus') input.val(val + 1);
                else if(val > 1) input.val(val - 1);
            });

            $('.add-to-cart').click(function() {
                const btn = $(this);
                const original = btn.html();
                btn.prop('disabled', true).addClass('opacity-50').find('span').html('SYNCHRONIZING...');

                $.ajax({
                    url: "{{ route('cart.add') }}",
                    method: 'POST',
                    data: { _token: "{{ csrf_token() }}", product_id: btn.data('id'), quantity: $('#main-qty').val() },
                    success: function() {
                        $('#toast').removeClass('translate-y-40 opacity-0');
                        setTimeout(() => {
                            $('#toast').addClass('translate-y-40 opacity-0');
                            btn.prop('disabled', false).removeClass('opacity-50').html(original);
                        }, 3000);
                    }
                });
            });
        });
    </script>
</x-public-layout>