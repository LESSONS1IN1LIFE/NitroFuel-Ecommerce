<x-public-layout>
    <div class="fixed inset-0 pointer-events-none opacity-20">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-nitro-accent/10 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-500/10 blur-[120px] rounded-full"></div>
    </div>

    <div class="pt-32 pb-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="text-center mb-32 reveal">
            <div class="inline-block px-4 py-1 border border-nitro-accent/30 rounded-full mb-8">
                <span class="text-[9px] font-black uppercase tracking-[0.5em] text-nitro-accent animate-pulse">Established for the Elite</span>
            </div>
            <h1 class="text-7xl md:text-[10rem] font-black uppercase tracking-tighter mb-8 italic leading-[0.8]">
                Built For <br>
                <span class="nitro-gradient-text drop-shadow-[0_0_30px_rgba(184,255,44,0.3)]">Dominance</span>
            </h1>
            <p class="text-nitro-textMuted max-w-3xl mx-auto font-bold text-sm md:text-lg uppercase tracking-[0.2em] leading-relaxed italic border-l-2 border-nitro-accent/50 pl-6">
                NitroFuel was forged in the fire of relentless ambition. We don't just supply supplements; we manufacture the <span class="text-white">tactical raw materials</span> for human limits to be shattered.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center mb-48">
            <div class="reveal delay-100 relative group">
                <div class="absolute -inset-4 border border-white/5 rounded-[3rem] group-hover:border-nitro-accent/20 transition-colors duration-700"></div>
                
                <div class="product-card rounded-[2.5rem] overflow-hidden p-3 relative aspect-[4/5] shadow-2xl">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                         alt="NitroFuel Training" 
                         class="w-full h-full object-cover filter grayscale brightness-75 contrast-125 group-hover:grayscale-0 group-hover:scale-110 transition-all duration-[2000ms] ease-out">
                    
                    <div class="absolute bottom-8 left-8 z-20">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="h-[1px] w-8 bg-nitro-accent"></span>
                            <span class="text-[10px] font-black text-nitro-accent uppercase tracking-widest">Field Protocol 01</span>
                        </div>
                        <h3 class="text-3xl font-black italic text-white uppercase tracking-tighter">Raw Power Only.</h3>
                    </div>
                </div>
            </div>
            
            <div class="reveal delay-200">
                <div class="flex items-center gap-4 mb-8">
                    <span class="text-nitro-accent font-black italic tracking-tighter text-2xl">01 //</span>
                    <h2 class="text-5xl font-black uppercase tracking-tight italic">The <span class="text-nitro-accent">Mission</span></h2>
                </div>
                
                <div class="space-y-8 text-nitro-textMuted font-bold uppercase tracking-wider text-xs leading-[2.2] text-justify">
                    <p class="border-b border-white/5 pb-8">
                        We started in a garage with a single goal: <span class="text-white underline decoration-nitro-accent decoration-2 underline-offset-8">stop settling</span> for under-dosed, proprietary blends that hide the truth. Athletes deserve the tactical advantage of transparency.
                    </p>
                    <p>
                        Every NitroFuel tactical item is rigorously lab-tested, scientifically formulated, and fully disclosed. No proprietary secrets. No fillers. Just <span class="text-nitro-accent italic">pure, unadulterated performance fuel</span> designed for high-stakes output.
                    </p>
                    
                    <div class="pt-10 mt-12 grid grid-cols-2 gap-12 border-t-2 border-nitro-accent/20">
                        <div class="group cursor-crosshair">
                            <h4 class="text-5xl font-black text-nitro-text italic mb-2 group-hover:text-nitro-accent transition-colors tracking-tighter">100%</h4>
                            <span class="text-[9px] text-nitro-accent tracking-[0.3em] uppercase">Transparency</span>
                        </div>
                        <div class="group cursor-crosshair">
                            <h4 class="text-5xl font-black text-nitro-text italic mb-2 group-hover:text-red-500 transition-colors tracking-tighter">0%</h4>
                            <span class="text-[9px] text-red-500 tracking-[0.3em] uppercase">Bullsh*t</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mb-20 reveal">
            <h2 class="text-6xl font-black uppercase tracking-tighter mb-4 italic">The <span class="nitro-gradient-text">Directive</span></h2>
            <p class="text-nitro-textMuted text-[10px] uppercase font-black tracking-[0.6em]">Our immutable operational coding</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-32 reveal delay-200">
            @foreach([
                ['title' => 'Clinical Dosing', 'icon' => 'fa-flask', 'color' => 'text-nitro-accent', 'glow' => 'shadow-nitro-accent/20', 'desc' => 'We use exact, scientifically proven amounts. Less profit margin for us, more results for you.'],
                ['title' => 'Purity Testing', 'icon' => 'fa-microscope', 'color' => 'text-blue-500', 'glow' => 'shadow-blue-500/20', 'desc' => 'Every batch undergoes third-party audits to ensure zero heavy metals before hitting the armory.'],
                ['title' => 'Relentless Gains', 'icon' => 'fa-dumbbell', 'color' => 'text-purple-500', 'glow' => 'shadow-purple-500/20', 'desc' => 'We support those who put in the work. The iron never lies, and neither do our labels.']
            ] as $item)
            <div class="product-card rounded-[2rem] p-12 text-center hover:-translate-y-4 transition-all duration-700 group cursor-default border-white/5 hover:border-white/20">
                <div class="w-20 h-20 bg-black border border-white/5 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-8 transition-all duration-500 group-hover:scale-110 group-hover:rotate-12 {{ $item['color'] }} shadow-2xl {{ $item['glow'] }}">
                    <i class="fas {{ $item['icon'] }}"></i>
                </div>
                <h3 class="font-black italic uppercase tracking-[0.2em] text-xl mb-6">{{ $item['title'] }}</h3>
                <p class="text-[11px] text-nitro-textMuted uppercase font-bold tracking-widest leading-loose">
                    {{ $item['desc'] }}
                </p>
            </div>
            @endforeach
        </div>

        <div class="reveal text-center relative py-24 overflow-hidden rounded-[3rem]">
            <div class="absolute inset-0 bg-nitro-accent group transition-all duration-700">
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
            </div>
            <div class="relative z-10 px-8">
                <h2 class="text-5xl md:text-8xl font-black text-black uppercase italic mb-10 tracking-tighter">Ready To <br> Shatter Limits?</h2>
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-6 bg-black text-white font-black uppercase tracking-[0.4em] text-xs px-20 py-8 rounded-2xl hover:bg-white hover:text-black transition-all transform hover:scale-105 shadow-2xl active:scale-95">
                    Secure Your Fuel NOW <i class="fas fa-bolt text-nitro-accent"></i>
                </a>
            </div>
        </div>
    </div>
</x-public-layout>