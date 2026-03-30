<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NitroFuel') }} - Access</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --nitro-primary: #10B981;
                --nitro-bg: #F8FAFC;
                --nitro-panel: rgba(255, 255, 255, 0.7);
                --nitro-border: rgba(226, 232, 240, 0.8);
            }
            .dark {
                --nitro-primary: #B8FF2C;
                --nitro-bg: #020205;
                --nitro-panel: rgba(10, 10, 15, 0.6);
                --nitro-border: rgba(184, 255, 44, 0.1);
            }

            body { 
                font-family: 'Plus Jakarta Sans', sans-serif; 
                background-color: var(--nitro-bg); 
                overflow: hidden;
            }

            /* Animated Mesh Background */
            .mesh-bg {
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                z-index: -1;
                background: 
                    radial-gradient(at 0% 0%, rgba(184, 255, 44, 0.15) 0px, transparent 50%),
                    radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.1) 0px, transparent 50%),
                    radial-gradient(at 100% 100%, rgba(184, 255, 44, 0.05) 0px, transparent 50%),
                    radial-gradient(at 0% 100%, rgba(16, 185, 129, 0.1) 0px, transparent 50%);
                filter: blur(80px);
                animation: mesh-float 20s ease infinite alternate;
            }

            @keyframes mesh-float {
                0% { transform: scale(1); }
                100% { transform: scale(1.2); }
            }

            /* Glassmorphism Card */
            .nitro-card {
                background: var(--nitro-panel);
                backdrop-filter: blur(25px) saturate(180%);
                -webkit-backdrop-filter: blur(25px) saturate(180%);
                border: 1px solid var(--nitro-border);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            }

            /* Scanline Effect for Cyberpunk feel */
            .nitro-card::before {
                content: " ";
                position: absolute;
                top: 0; left: 0; width: 100%; height: 2px;
                background: linear-gradient(90deg, transparent, var(--nitro-primary), transparent);
                opacity: 0.2;
                animation: scanline 4s linear infinite;
            }

            @keyframes scanline {
                0% { top: 0%; }
                100% { top: 100%; }
            }

            .logo-glow {
                text-shadow: 0 0 20px rgba(184, 255, 44, 0.4);
            }

            .back-link:hover i {
                transform: translateX(-5px);
            }
        </style>
    </head>
    <body class="antialiased selection:bg-nitro-primary selection:text-black">
        <div class="mesh-bg"></div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center p-6 relative">
            
            <div class="mb-10 animate__animated animate__fadeInDown">
                <a href="/" class="flex flex-col items-center gap-4 group">
                    <div class="relative">
                        <div class="absolute -inset-4 border border-nitro-primary/20 rounded-full animate-spin [animation-duration:10s]"></div>
                        <div class="absolute -inset-2 border border-nitro-primary/40 rounded-full animate-spin [animation-duration:5s] direction-reverse"></div>
                        
                        <div class="w-20 h-20 rounded-2xl bg-black border border-nitro-primary/50 flex items-center justify-center font-black text-4xl italic text-nitro-primary group-hover:scale-110 transition-all duration-500 shadow-[0_0_30px_rgba(184,255,44,0.3)]">
                            N
                        </div>
                    </div>
                    <div class="text-center">
                        <span class="block font-black text-4xl tracking-[0.15em] italic text-white logo-glow leading-none">
                            NITRO<span class="text-nitro-primary">FUEL</span>
                        </span>
                        <span class="text-[10px] font-bold text-nitro-primary/60 uppercase tracking-[0.4em] mt-2 block">Authorized Access Only</span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md p-10 nitro-card rounded-[2.5rem] relative overflow-hidden animate__animated animate__zoomIn animate__faster">
                <div class="relative z-10">
                    {{ $slot }}
                </div>
            </div>
            
            <div class="mt-10 animate__animated animate__fadeInUp animate__delay-1s">
                <a href="{{ url('/') }}" class="back-link group text-gray-500 hover:text-nitro-primary transition-all duration-300 flex items-center gap-3 font-bold text-xs uppercase tracking-widest">
                    <i class="fas fa-arrow-left transition-transform duration-300"></i> 
                    Return to Control Center
                </a>
            </div>

            <div class="absolute bottom-10 right-10 opacity-20 pointer-events-none">
                <div class="w-32 h-32 border border-nitro-primary rounded-full animate-ping"></div>
            </div>
        </div>
    </body>
</html>