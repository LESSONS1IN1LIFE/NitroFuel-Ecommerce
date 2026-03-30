<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NitroFuel') }} - Dashboard</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <style>
            :root {
                --nitro-primary: #10B981;
                --nitro-bg: #F8FAFC;
                --nitro-card: rgba(255, 255, 255, 0.8);
                --nitro-border: rgba(226, 232, 240, 0.8);
                --nitro-text: #0F172A;
                --nitro-glow: rgba(16, 185, 129, 0.2);
            }
            
            .dark {
                --nitro-primary: #B8FF2C; /* Radioactive Lime */
                --nitro-bg: #030712;
                --nitro-card: rgba(17, 24, 39, 0.7);
                --nitro-border: rgba(255, 255, 255, 0.05);
                --nitro-text: #F9FAFB;
                --nitro-glow: rgba(184, 255, 44, 0.15);
            }

            body { 
                font-family: 'Plus Jakarta Sans', sans-serif; 
                background-color: var(--nitro-bg); 
                color: var(--nitro-text);
                background-image: 
                    radial-gradient(circle at 0% 0%, var(--nitro-glow) 0%, transparent 25%),
                    radial-gradient(circle at 100% 100%, var(--nitro-glow) 0%, transparent 25%);
                background-attachment: fixed;
            }

            /* Glassmorphism Effect */
            .glass {
                background: var(--nitro-card);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid var(--nitro-border);
            }

            /* Custom Floating Animation */
            @keyframes float {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
                100% { transform: translateY(0px); }
            }
            .animate-float { animation: float 4s ease-in-out infinite; }

            /* Neon Glow Button */
            .btn-nitro {
                position: relative;
                overflow: hidden;
                transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            }
            .btn-nitro:hover {
                box-shadow: 0 0 20px var(--nitro-glow);
                transform: scale(1.02);
            }

            /* Sidebar Link Active State */
            .nav-link-active {
                background: linear-gradient(90deg, var(--nitro-glow) 0%, transparent 100%);
                border-left: 3px solid var(--nitro-primary);
                color: var(--nitro-primary) !important;
            }

            /* Smooth Transition for Theme Switch */
            * { transition: background-color 0.3s ease, border-color 0.3s ease; }

            /* Masking for Logo */
            .logo-gradient {
                background: linear-gradient(135deg, #fff 0%, var(--nitro-primary) 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
        </style>

        <script>
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>

    <body class="antialiased selection:bg-nitro-primary selection:text-black">
        <div class="min-h-screen flex relative overflow-hidden">
            
            <aside class="w-72 glass border-r border-nitro-border flex-shrink-0 flex flex-col hidden md:flex z-50 transition-all duration-500">
                <div class="h-20 flex items-center px-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        <div class="relative">
                            <div class="absolute -inset-1 bg-nitro-primary rounded blur opacity-25 group-hover:opacity-75 transition duration-1000"></div>
                            <div class="relative w-10 h-10 rounded-xl bg-black flex items-center justify-center font-black text-xl italic text-nitro-primary border border-nitro-primary/50">N</div>
                        </div>
                        <span class="font-extrabold text-2xl tracking-tighter italic logo-gradient uppercase">NitroFuel</span>
                    </a>
                </div>

                <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em] mb-4">Core Control</p>
                    
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('*dashboard') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                        <i class="fas fa-th-large text-lg"></i>
                        <span class="font-semibold text-sm">Command Center</span>
                    </a>

                    @if(auth()->user()->role === 'Admin' || auth()->user()->role === 'Owner')
                        <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em]">Logistics</div>
                        
                        <a href="{{ route('admin.orders') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.orders') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                            <i class="fas fa-satellite-dish"></i>
                            <span class="font-semibold text-sm">Active Deployments</span>
                        </a>

                        <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em]">Inventory Matrix</div>
                        
                        <a href="{{ route('admin.categories') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.categories') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                            <i class="fas fa-layer-group text-[12px]"></i>
                            <span class="font-semibold text-sm">Sectors (Categories)</span>
                        </a>
                        
                        <a href="{{ route('admin.products') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.products') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                            <i class="fas fa-flask"></i>
                            <span class="font-semibold text-sm">Arsenal (Products)</span>
                        </a>

                        <a href="{{ route('admin.inventory') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.inventory') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                            <i class="fas fa-boxes"></i>
                            <span class="font-semibold text-sm">Stock Control</span>
                        </a>
                    @endif

                    @if(auth()->user()->role === 'Owner')
                        <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em]">Global Command</div>
                        
                        <a href="{{ route('owner.analytics') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('owner.analytics') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                            <i class="fas fa-chart-pie"></i>
                            <span class="font-semibold text-sm">Neural Analytics</span>
                        </a>

                        <a href="{{ route('owner.users') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('owner.users') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                            <i class="fas fa-fingerprint"></i>
                            <span class="font-semibold text-sm">Operatives Directory</span>
                        </a>

                        <a href="{{ route('owner.settings') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('owner.settings') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                            <i class="fas fa-cogs"></i>
                            <span class="font-semibold text-sm">System Protocols</span>
                        </a>
                    @endif
                    
                    <div class="pt-6 pb-2 px-4 text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em]">Personal</div>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('profile.edit') ? 'nav-link-active' : 'text-gray-400 hover:text-nitro-text hover:translate-x-2' }}">
                        <i class="fas fa-user-astronaut"></i>
                        <span class="font-semibold text-sm">Operative Profile</span>
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-4 px-4 py-3 rounded-xl transition-all text-gray-400 hover:text-red-500 hover:bg-red-500/10 hover:translate-x-2">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="font-semibold text-sm">Execute Log_Out</span>
                        </button>
                    </form>
                </nav>

                <div class="p-6">
                    <div class="glass rounded-2xl p-4 border-nitro-primary/20 bg-nitro-primary/5">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full bg-nitro-primary animate-pulse"></div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-nitro-primary">System Online</span>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="flex-1 flex flex-col min-w-0 relative">
                
                <header class="h-20 glass sticky top-0 z-40 flex items-center justify-between px-8 border-b border-nitro-border">
                    <div class="flex items-center gap-4">
                        <div class="md:hidden w-10 h-10 glass rounded-lg flex items-center justify-center">
                            <i class="fas fa-bars"></i>
                        </div>
                        <h2 class="font-extrabold text-xl tracking-tight text-nitro-text uppercase">
                            {{ $header ?? 'Overview' }}
                        </h2>
                    </div>

                    <div class="flex items-center gap-6">
                        <button id="theme-toggle" class="relative w-12 h-12 glass rounded-2xl flex items-center justify-center overflow-hidden group btn-nitro">
                            <i class="fas fa-moon absolute transition-all duration-500 dark:translate-y-12 dark:opacity-0"></i>
                            <i class="fas fa-sun absolute transition-all duration-500 -translate-y-12 opacity-0 dark:translate-y-0 dark:opacity-100 text-nitro-primary"></i>
                        </button>

                        <div class="flex items-center gap-4 pl-6 border-l border-nitro-border">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-bold leading-none">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] font-bold text-nitro-primary uppercase mt-1 tracking-tighter">{{ Auth::user()->role }}</p>
                            </div>
                            <div class="relative group cursor-pointer">
                                <div class="absolute -inset-1 bg-gradient-to-tr from-nitro-primary to-blue-500 rounded-full blur opacity-25 group-hover:opacity-75 transition"></div>
                                <div class="relative w-12 h-12 rounded-full glass border-2 border-nitro-primary/30 flex items-center justify-center font-black text-nitro-primary overflow-hidden">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex-1 overflow-y-auto p-8 relative animate__animated animate__fadeInUp animate__faster">
                    <div class="absolute top-0 right-0 -z-10 w-96 h-96 bg-nitro-primary/5 blur-[120px] rounded-full"></div>
                    
                    <div class="max-w-7xl mx-auto">
                        {{ $slot }}
                    </div>
                </main>

            </div>
        </div>

        <script>
            const themeToggleBtn = document.getElementById('theme-toggle');
            themeToggleBtn.addEventListener('click', function() {
                document.documentElement.classList.toggle('dark');
                const isDark = document.documentElement.classList.contains('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            });

            // Add smooth entrance for cards
            $(document).ready(function() {
                $('.glass-card').addClass('animate__animated animate__fadeInUp');
            });
        </script>
    </body>
</html>