<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth transition-all duration-500">
<script>
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
</script>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'NitroFuel') }} | Elevate Your Performance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        :root {
            --nitro-primary: #10B981;
            --nitro-bg: #F8FAFC;
            --nitro-card: #FFFFFF;
            --nitro-text: #0F172A;
            --nitro-border: #E2E8F0;
            --glow: rgba(16, 185, 129, 0.2);
        }
        
        .dark {
            --nitro-primary: #B8FF2C; /* Radioactive Lime */
            --nitro-bg: #050505;
            --nitro-card: #111111;
            --nitro-text: #F8FAFC;
            --nitro-border: #1E1E1E;
            --glow: rgba(184, 255, 44, 0.15);
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--nitro-bg); 
            color: var(--nitro-text);
        }

        /* Glassmorphism Effect */
        .glass-nav {
            background: rgba(var(--nitro-bg), 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--nitro-border);
        }

        /* Neon Glow Text */
        .logo-glow {
            text-shadow: 0 0 15px var(--glow);
        }

        /* Animated Underline for Nav */
        .nav-link {
            position: relative;
            transition: all 0.3s;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--nitro-primary);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }

        /* Smooth Card Elevation */
        .nitro-card {
            background: var(--nitro-card);
            border: 1px solid var(--nitro-border);
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }
        .nitro-card:hover {
            transform: translateY(-10px) scale(1.01);
            border-color: var(--nitro-primary);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--nitro-bg); }
        ::-webkit-scrollbar-thumb { 
            background: var(--nitro-border); 
            border-radius: 10px;
            border: 2px solid var(--nitro-bg);
        }
        ::-webkit-scrollbar-thumb:hover { background: var(--nitro-primary); }

        /* Theme Toggle Animation */
        #theme-toggle i { transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55); }
        #theme-toggle:active i { scale: 0.8; }
    </style>
</head>
<body class="antialiased selection:bg-nitro-primary selection:text-black">

    <div class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 overflow-hidden">
        <div class="absolute -top-[10%] -right-[10%] w-[40%] h-[40%] bg-nitro-primary/5 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute -bottom-[10%] -left-[10%] w-[30%] h-[30%] bg-nitro-primary/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative z-10 min-h-screen flex flex-col">
        <nav id="navbar" class="fixed w-full z-50 top-0 glass-nav transition-all duration-500 py-4">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex justify-between items-center h-14">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-nitro-primary text-black flex items-center justify-center shadow-lg shadow-nitro-primary/20 group-hover:rotate-[10deg] transition-all duration-300">
                            <i class="fas fa-bolt text-xl"></i>
                        </div>
                        <span class="font-extrabold text-2xl tracking-tighter italic uppercase">
                            NITRO<span class="text-nitro-primary logo-glow">FUEL</span>
                        </span>
                    </a>

                    <div class="hidden lg:flex items-center space-x-10">
                        @foreach(['Home' => '/', 'Shop' => '/shop', 'Categories' => '/categories', 'About' => '/about'] as $label => $link)
                            <a href="{{ $link }}" class="nav-link text-[11px] font-black uppercase tracking-[0.2em] opacity-70 hover:opacity-100 transition-opacity">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <button id="theme-toggle" class="w-11 h-11 flex items-center justify-center rounded-2xl bg-white/5 border border-white/10 hover:border-nitro-primary/50 transition-all group">
                            <i id="theme-toggle-icon" class="fas fa-moon text-lg"></i>
                        </button>
                        
                        <a href="{{ route('cart.index') }}" class="relative w-11 h-11 flex items-center justify-center rounded-2xl bg-white/5 border border-white/10 hover:border-nitro-primary/50 transition-all group">
                            <i class="fas fa-shopping-bag text-lg group-hover:shake"></i>
                            <span class="absolute -top-1 -right-1 bg-nitro-primary text-black text-[9px] font-black rounded-full h-5 w-5 flex items-center justify-center border-2 border-nitro-bg">
                                {{ $cartCount ?? 0 }}
                            </span>
                        </a>
                        
                        <div class="h-8 w-[1px] bg-white/10 mx-2"></div>

                        @auth
                            <a href="{{ route('dashboard') }}" class="w-11 h-11 rounded-2xl border border-white/10 overflow-hidden hover:border-nitro-primary transition-all">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=10B981&color=fff" alt="Avatar">
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-xs font-bold uppercase tracking-widest opacity-70 hover:opacity-100 transition-all">Login</a>
                            <a href="{{ route('register') }}" class="bg-nitro-primary hover:shadow-[0_0_20px_rgba(184,255,44,0.4)] text-black text-[10px] font-black py-3 px-6 rounded-xl transition-all hover:-translate-y-1 uppercase tracking-[0.15em]">
                                Join Elite
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-grow pt-24">
            <div class="animate__animated animate__fadeIn">
                {{ $slot }}
            </div>
        </main>
        
        <footer class="mt-20 border-t border-white/5 bg-black/20 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-6 py-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <div class="lg:col-span-5">
                        <span class="font-black text-3xl tracking-tighter italic uppercase block mb-6">
                            NITRO<span class="text-nitro-primary">FUEL</span>
                        </span>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-md mb-8">
                            We don't just sell supplements; we engineer results. Join the thousands of athletes pushing the boundaries of human potential with NitroFuel technology.
                        </p>
                        <div class="flex gap-4">
                            @foreach(['instagram', 'twitter', 'tiktok', 'youtube'] as $social)
                                <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center hover:bg-nitro-primary hover:text-black transition-all">
                                    <i class="fab fa-{{ $social }}"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="lg:col-span-7 grid grid-cols-2 md:grid-cols-3 gap-8">
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-[0.2em] text-nitro-primary mb-6">Performance</h4>
                            <ul class="space-y-4 text-sm text-gray-500">
                                <li><a href="#" class="hover:text-white transition-colors">Whey Isolate</a></li>
                                <li><a href="#" class="hover:text-white transition-colors">Pre-Workout</a></li>
                                <li><a href="#" class="hover:text-white transition-colors">Amino Acids</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-[0.2em] text-nitro-primary mb-6">Company</h4>
                            <ul class="space-y-4 text-sm text-gray-500">
                                <li><a href="#" class="hover:text-white transition-colors">Our Science</a></li>
                                <li><a href="#" class="hover:text-white transition-colors">Elite Team</a></li>
                                <li><a href="#" class="hover:text-white transition-colors">Sustainability</a></li>
                            </ul>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <h4 class="text-xs font-black uppercase tracking-[0.2em] text-nitro-primary mb-6">Newsletter</h4>
                            <div class="relative">
                                <input type="email" placeholder="Email" class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-sm focus:border-nitro-primary outline-none transition-all">
                                <button class="absolute right-2 top-2 w-8 h-8 bg-nitro-primary rounded-lg text-black text-xs">
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-t border-white/5 mt-16 pt-8 flex flex-col md:row justify-between items-center gap-4 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-600">
                    <p>&copy; {{ date('Y') }} NitroFuel Systems. Terminal 1.0</p>
                    <div class="flex gap-8">
                        <a href="#" class="hover:text-white">Privacy Policy</a>
                        <a href="#" class="hover:text-white">Terms of Protocol</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    
    <script>
        $(document).ready(function() {
            // Smart Navbar
            $(window).scroll(function() {
                if ($(this).scrollTop() > 30) {
                    $('#navbar').addClass('py-2 shadow-2xl').removeClass('py-4');
                } else {
                    $('#navbar').addClass('py-4').removeClass('py-2 shadow-2xl');
                }
            });
            
            // Refined Theme Toggle
            const themeBtn = $('#theme-toggle');
            const icon = $('#theme-toggle-icon');

            function updateIcon(isDark) {
                if (isDark) {
                    icon.removeClass('fa-moon').addClass('fa-sun').css('transform', 'rotate(180deg)');
                } else {
                    icon.removeClass('fa-sun').addClass('fa-moon').css('transform', 'rotate(0deg)');
                }
            }

            updateIcon($('html').hasClass('dark'));

            themeBtn.on('click', function() {
                const isDark = $('html').toggleClass('dark').hasClass('dark');
                localStorage.theme = isDark ? 'dark' : 'light';
                updateIcon(isDark);
            });
        });
    </script>
</body>
</html>