<x-public-layout>
    <!-- Cinematic Environment Layer -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(184,255,44,0.05),transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20 filter invert"></div>
        <div class="absolute top-0 right-1/4 w-[1px] h-screen bg-gradient-to-b from-transparent via-nitro-accent/20 to-transparent shadow-[0_0_20px_#B8FF2C] opacity-50"></div>
        <div class="absolute top-0 left-1/4 w-[1px] h-screen bg-gradient-to-b from-transparent via-nitro-accent/10 to-transparent opacity-30"></div>
    </div>

    <div class="pt-40 pb-32 bg-nitro-dark min-h-screen relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Strategic Header -->
            <div class="text-center mb-24 reveal relative">
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[15rem] font-black italic text-white/[0.02] tracking-tighter whitespace-nowrap pointer-events-none select-none">SECTORS</div>
                
                <span class="inline-flex items-center gap-4 px-6 py-2 rounded-full border border-white/10 bg-black/40 backdrop-blur-md text-[10px] font-black uppercase tracking-[0.5em] text-nitro-accent mb-8 shadow-2xl relative z-10">
                    <span class="w-2 h-2 rounded-full bg-nitro-accent animate-ping"></span> Global Deployment Zones
                </span>
                
                <h1 class="text-6xl md:text-8xl font-black uppercase tracking-tighter leading-none italic mb-8 relative z-10">
                    Tactical <br>
                    <span class="nitro-gradient-text drop-shadow-[0_0_40px_rgba(184,255,44,0.3)]">Divisions</span>
                </h1>
                
                <p class="text-nitro-textMuted max-w-2xl mx-auto font-bold uppercase tracking-widest text-xs md:text-sm leading-relaxed border-t border-b border-nitro-accent/20 py-6 relative z-10 backdrop-blur-sm bg-black/20">
                    Navigate our operational sectors. Each category represents a targeted solution for peak biological dominance and maximum combat readiness.
                </p>
            </div>

            <!-- high-end Category Matrix -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 relative z-10">
                @php
                    // Map categories to high-end imagery and icons for the cinematic effect
                    $categoryAssets = [
                        'Protein' => ['image' => 'https://images.unsplash.com/photo-1594882645126-14020914d58d?auto=format&fit=crop&w=800&q=80', 'icon' => 'fa-dna'],
                        'Pre-Workout' => ['image' => 'https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&w=800&q=80', 'icon' => 'fa-bolt'],
                        'Vitamins' => ['image' => 'https://images.unsplash.com/photo-1584017911766-d451b3d0e843?auto=format&fit=crop&w=800&q=80', 'icon' => 'fa-capsules'],
                        'Recovery' => ['image' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=800&q=80', 'icon' => 'fa-heartbeat'],
                        'Accessories' => ['image' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=800&q=80', 'icon' => 'fa-shield-alt'],
                    ];
                @endphp

                @forelse($categories as $category)
                    @php
                        $assetBase = $categoryAssets[$category->name] ?? ['image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=800&q=80', 'icon' => 'fa-box'];
                    @endphp

                    <div class="reveal group cursor-none">
                        <a href="{{ route('shop', ['category' => $category->id]) }}" class="block relative h-[28rem] rounded-[2.5rem] overflow-hidden border border-white/5 bg-black hover:border-nitro-accent/40 transition-all duration-700 hover:-translate-y-4 hover:shadow-[0_40px_80px_rgba(0,0,0,0.8)]">
                            
                            <!-- Background Image with tactical overlay -->
                            <div class="absolute inset-0 z-0 scale-105 group-hover:scale-110 transition-transform duration-[2000ms] ease-out">
                                <img src="{{ $assetBase['image'] }}" alt="{{ $category->name }}" class="w-full h-full object-cover filter grayscale brightness-50 contrast-125 group-hover:brightness-75 group-hover:grayscale-[50%] transition-all duration-1000" />
                                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/80 to-transparent opacity-90 group-hover:opacity-70 transition-opacity duration-700"></div>
                            </div>

                            <!-- Decorative Tech Lines -->
                            <div class="absolute top-0 left-8 w-[2px] h-16 bg-nitro-accent/50 z-20 group-hover:h-32 transition-all duration-1000 shadow-[0_0_15px_#B8FF2C]"></div>

                            <!-- Content -->
                            <div class="relative z-20 h-full p-10 flex flex-col justify-between">
                                <div class="flex justify-between items-start">
                                    <div class="w-16 h-16 rounded-2xl bg-black/60 border border-white/10 backdrop-blur-md flex items-center justify-center text-2xl text-white group-hover:text-nitro-accent group-hover:border-nitro-accent/50 transition-colors shadow-2xl">
                                        <i class="fas {{ $assetBase['icon'] }}"></i>
                                    </div>
                                    <div class="flex flex-col items-end">
                                        <span class="text-[9px] font-black uppercase text-nitro-accent tracking-[0.4em] mb-1 opacity-0 group-hover:opacity-100 transition-opacity duration-500 translate-x-4 group-hover:translate-x-0">View_Sector</span>
                                        <div class="w-8 h-8 rounded-full border border-white/20 flex items-center justify-center text-white/50 group-hover:bg-nitro-accent group-hover:text-black group-hover:border-nitro-accent transition-all duration-500">
                                            <i class="fas fa-arrow-right text-[10px] transform -rotate-45 group-hover:rotate-0 transition-transform duration-500"></i>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex items-center gap-3 mb-4">
                                        <span class="px-3 py-1 bg-white/10 backdrop-blur-md rounded border border-white/10 text-[9px] font-black uppercase tracking-widest text-white group-hover:bg-nitro-accent group-hover:text-black group-hover:border-nitro-accent transition-colors">
                                            {{ str_pad($category->products_count, 2, '0', STR_PAD_LEFT) }} Assets
                                        </span>
                                        <span class="text-[8px] font-black uppercase tracking-[0.5em] text-white/30 group-hover:text-nitro-accent/50 transition-colors">SEC_0{{ $category->id }}</span>
                                    </div>
                                    <h2 class="text-4xl font-black uppercase tracking-tighter italic text-white mb-2 group-hover:text-nitro-accent transition-colors leading-none">
                                        {{ $category->name }}
                                    </h2>
                                    @if($category->description)
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest leading-relaxed line-clamp-2 mt-4 group-hover:text-white/80 transition-colors">
                                            {{ $category->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-span-3 py-40 border border-white/5 rounded-[3rem] text-center bg-black/40 backdrop-blur-sm reveal">
                        <i class="fas fa-satellite-dish text-6xl text-white/10 animate-pulse mb-8"></i>
                        <h3 class="text-white/40 font-black text-xl uppercase tracking-widest">No Sectors Established</h3>
                    </div>
                @endforelse
            </div>
            
            <!-- Global Command Info -->
            <div class="mt-32 pt-20 border-t border-white/5 grid grid-cols-1 md:grid-cols-3 gap-12 reveal relative z-10">
                <div class="text-center md:text-left">
                    <h4 class="text-white font-black uppercase tracking-widest text-sm mb-4">Encrypted Systems</h4>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest leading-relaxed">All sectors operate on 256-bit encryption for secure supply chain management.</p>
                </div>
                <div class="text-center">
                    <h4 class="text-white font-black uppercase tracking-widest text-sm mb-4">Logistics Matrix</h4>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest leading-relaxed">Next-day aerial deployment available for all Priority Class assets.</p>
                </div>
                <div class="text-center md:text-right">
                    <h4 class="text-white font-black uppercase tracking-widest text-sm mb-4">Command Center</h4>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest leading-relaxed">Direct support lines open 24/7 for active combatants.</p>
                </div>
            </div>

        </div>
    </div>
</x-public-layout>
