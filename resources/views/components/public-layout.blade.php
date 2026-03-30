<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<script>
    if (localStorage.theme === 'light') {
        document.documentElement.classList.remove('dark');
    } else {
        document.documentElement.classList.add('dark');
        localStorage.theme = 'dark';
    }
</script>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'NitroFuel') }} | Elite Supplements</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--color-nitro-dark) !important; 
            color: var(--color-nitro-text) !important;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        h1, h2, h3, .heading-font {
            font-family: 'Outfit', sans-serif;
        }

        #navbar {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: var(--nav-bg);
            border-bottom: 1px solid var(--color-nitro-gray);
        }

        /* Scanline Overlay for whole background layer */
        .scanlines::before {
            content: "";
            position: fixed;
            top: 0; left: 0; bottom: 0; right: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.1) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.03), rgba(0, 255, 0, 0.01), rgba(0, 0, 255, 0.03));
            z-index: 999;
            background-size: 100% 4px, 6px 100%;
            pointer-events: none;
            opacity: 0.1;
        }
    </style>
</head>
<body class="antialiased text-nitro-text bg-nitro-dark selection:bg-nitro-accent selection:text-black">
    <!-- Navbar -->
    <nav id="navbar" class="fixed w-full z-50 top-0 py-4 bg-nitro-dark/80 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group relative">
                        <div class="absolute inset-0 bg-nitro-accent opacity-0 group-hover:opacity-20 blur-xl transition-opacity animate-pulse"></div>
                        <div class="w-10 h-10 rounded-xl bg-nitro-accent text-black flex items-center justify-center font-black text-2xl italic group-hover:scale-110 group-hover:rotate-6 transition-all duration-500 shadow-[0_0_20px_rgba(184,255,44,0.4)]">N</div>
                        <div class="flex flex-col leading-none">
                            <span class="font-black text-2xl tracking-tighter italic">NITRO<span class="text-nitro-accent">FUEL</span></span>
                            <span class="text-[8px] font-black tracking-[0.5em] uppercase text-nitro-accent opacity-80">Evolution</span>
                        </div>
                    </a>
                </div>

                <!-- Center Nav -->
                <div class="hidden md:flex items-center space-x-12 uppercase text-[10px] font-black tracking-[0.2em]">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-nitro-accent' : 'text-nitro-text/60' }} hover:text-nitro-accent transition-colors">Home</a>
                    <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'text-nitro-accent' : 'text-nitro-text/60' }} hover:text-nitro-accent transition-colors">Arsenal</a>
                    <a href="{{ route('categories') }}" class="{{ request()->routeIs('categories') ? 'text-nitro-accent' : 'text-nitro-text/60' }} hover:text-nitro-accent transition-colors">Categories</a>
                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-nitro-accent' : 'text-nitro-text/60' }} hover:text-nitro-accent transition-colors">Directive</a>
                </div>

                <!-- Right Nav -->
                <div class="hidden md:flex items-center gap-8">
                    <div class="flex items-center gap-6">
                        <button id="theme-toggle" class="text-nitro-text/50 hover:text-nitro-accent transition-colors text-lg"><i class="fas fa-adjust"></i></button>
                        
                        <a href="{{ route('cart.index') }}" class="text-nitro-text/70 hover:text-nitro-accent transition-all relative group flex items-center gap-2">
                            <i class="fas fa-shopping-cart text-lg"></i>
                            @php
                                $cartCount = 0;
                                if (auth()->check()) {
                                    $cartCount = \App\Models\CartItem::whereHas('cart', function($q) {
                                        $q->where('user_id', auth()->id());
                                    })->sum('quantity');
                                } else {
                                    $cartCount = \App\Models\CartItem::whereHas('cart', function($q) {
                                        $q->where('session_id', session()->getId());
                                    })->sum('quantity');
                                }
                            @endphp
                            <span class="bg-nitro-accent text-black text-[9px] font-black rounded h-4 w-4 flex items-center justify-center transition-all group-hover:scale-125">
                                {{ $cartCount }}
                            </span>
                        </a>
                    </div>
                    
                    <div class="h-8 w-[1px] bg-white/10 mx-2"></div>

                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-white/5 border border-white/10 hover:border-nitro-accent/50 text-white text-[10px] font-black py-2.5 px-6 rounded-lg transition-all flex items-center gap-2">
                             <i class="fas fa-user-shield text-nitro-accent"></i> PANEL
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-widest text-nitro-text/60 hover:text-white transition-colors">Log In</a>
                        <a href="{{ route('register') }}" class="bg-nitro-accent text-black text-[10px] font-black py-2.5 px-6 rounded-lg transition-all hover:scale-105 active:scale-95 shadow-[0_0_20px_rgba(184,255,44,0.3)]">RECRUITMENT</a>
                    @endauth
                </div>

                <!-- Mobile Toggle -->
                <button class="md:hidden text-nitro-text text-2xl"><i class="fas fa-bars"></i></button>
            </div>
        </div>
    </nav>

    <!-- Content Slot -->
    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-nitro-light border-t border-white/5 pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-16 mb-20">
                <div class="md:col-span-4">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 mb-8">
                        <div class="w-8 h-8 rounded bg-nitro-accent text-black flex items-center justify-center font-black text-xl italic shadow-[0_0_15px_rgba(184,255,44,0.4)]">N</div>
                        <span class="font-black text-2xl tracking-tighter italic text-white uppercase">Nitro<span class="text-nitro-accent">Fuel</span></span>
                    </a>
                    <p class="text-nitro-textMuted text-sm leading-relaxed mb-10 max-w-sm">Strategic supplementation for the modern combat athlete. Scientifically verified. Environmentally clean. Brutally effective.</p>
                    <div class="flex gap-6">
                        <a href="#" class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-white/50 hover:text-nitro-accent hover:bg-nitro-accent/10 transition-all border border-white/5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-white/50 hover:text-nitro-accent hover:bg-nitro-accent/10 transition-all border border-white/5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-white/50 hover:text-nitro-accent hover:bg-nitro-accent/10 transition-all border border-white/5"><i class="fab fa-discord"></i></a>
                    </div>
                </div>
                
                <div class="md:col-span-2">
                    <h4 class="text-white font-black uppercase text-xs tracking-[0.2em] mb-8 py-2 border-b-2 border-nitro-accent w-fit">Tactical</h4>
                    <ul class="space-y-4 text-xs font-bold uppercase tracking-widest text-nitro-textMuted">
                        <li><a href="#" class="hover:text-nitro-accent transition-colors">Mass Protein</a></li>
                        <li><a href="#" class="hover:text-nitro-accent transition-colors">Pre-Combat</a></li>
                        <li><a href="#" class="hover:text-nitro-accent transition-colors">Hydration</a></li>
                        <li><a href="#" class="hover:text-nitro-accent transition-colors">Vitamins</a></li>
                    </ul>
                </div>
                
                <div class="md:col-span-2">
                    <h4 class="text-white font-black uppercase text-xs tracking-[0.2em] mb-8 py-2 border-b-2 border-nitro-accent w-fit">Intel</h4>
                    <ul class="space-y-4 text-xs font-bold uppercase tracking-widest text-nitro-textMuted">
                        <li><a href="#" class="hover:text-nitro-accent transition-colors">The Directive</a></li>
                        <li><a href="#" class="hover:text-nitro-accent transition-colors">Lab Results</a></li>
                        <li><a href="#" class="hover:text-nitro-accent transition-colors">Ambassadors</a></li>
                        <li><a href="#" class="hover:text-nitro-accent transition-colors">FAQ</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <div class="bg-nitro-dark border border-white/5 rounded-2xl p-8">
                        <h4 class="text-white font-black uppercase text-xs tracking-[0.2em] mb-4">Channel Frequency</h4>
                        <p class="text-nitro-textMuted text-xs mb-6">Join the broadcast for strategic restock intel and drops.</p>
                        <form class="space-y-3">
                            <input type="email" placeholder="ENCRYPTED EMAIL ADDRESS" class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-xs font-bold text-white focus:outline-none focus:border-nitro-accent transition-colors uppercase tracking-widest">
                            <button class="w-full bg-white text-black font-black uppercase tracking-widest py-3 text-xs rounded-lg hover:bg-nitro-accent transition-all shadow-2xl">Broadcast Opt-In</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6 text-[10px] font-black uppercase tracking-[0.3em] text-nitro-textMuted">
                <p>&copy; {{ date('Y') }} NitroFuel Systems. Operational.</p>
                <div class="flex gap-10">
                    <a href="#" class="hover:text-nitro-accent transition-colors">Terms of Ops</a>
                    <a href="#" class="hover:text-nitro-accent transition-colors">Privacy Protocol</a>
                    <a href="#" class="hover:text-nitro-accent transition-colors">Cookie Data</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            // Theme toggle
            $('#theme-toggle').click(function() {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.theme = 'light';
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.theme = 'dark';
                }
            });
        });
    </script>
</body>
</html>
