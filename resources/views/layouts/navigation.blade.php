<nav x-data="{ open: false }" class="glass sticky top-0 z-50 border-b border-white/10 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <div class="relative">
                            <div class="absolute -inset-1 bg-nitro-primary rounded blur opacity-20 group-hover:opacity-60 transition duration-500"></div>
                            <div class="relative w-9 h-9 rounded-lg bg-black flex items-center justify-center font-black text-lg italic text-nitro-primary border border-nitro-primary/30">N</div>
                        </div>
                        <span class="font-extrabold text-xl tracking-tighter italic uppercase hidden md:block">
                            <span class="text-white">NITRO</span><span class="text-nitro-primary logo-glow">FUEL</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="px-4 py-2 rounded-xl transition-all duration-300 hover:bg-nitro-primary/10 hover:text-nitro-primary border-none text-gray-400 font-bold uppercase text-xs tracking-widest">
                        <i class="fas fa-rocket me-2 text-[10px]"></i> {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border border-white/5 rounded-2xl text-sm leading-4 font-bold text-gray-300 bg-white/5 hover:bg-white/10 hover:text-white focus:outline-none transition-all duration-300 btn-nitro">
                                <div class="w-2 h-2 rounded-full bg-nitro-primary me-3 animate-pulse"></div>
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-2 opacity-50">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="glass border-nitro-border rounded-xl overflow-hidden shadow-2xl">
                                <x-dropdown-link :href="route('profile.edit')" class="hover:bg-nitro-primary/10 hover:text-nitro-primary transition-colors py-3">
                                    <i class="fas fa-user-circle me-2"></i> {{ __('Profile') }}
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            class="hover:bg-red-500/10 hover:text-red-500 transition-colors py-3"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-xl text-nitro-primary bg-nitro-primary/5 border border-nitro-primary/20 hover:bg-nitro-primary/20 transition duration-300">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="sm:hidden glass border-t border-white/5 mx-4 mb-4 rounded-3xl overflow-hidden shadow-2xl">
        
        <div class="pt-4 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                class="mx-4 rounded-xl border-none text-gray-300 hover:bg-nitro-primary/10 hover:text-nitro-primary font-bold">
                <i class="fas fa-rocket me-3"></i> {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-6 border-t border-white/5">
            <div class="px-8 mb-4">
                <div class="font-black text-lg text-white tracking-tight">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-nitro-primary/60 uppercase tracking-widest">{{ Auth::user()->email }}</div>
            </div>

            <div class="space-y-1 px-4">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl border-none hover:bg-white/5">
                    <i class="fas fa-user-circle me-3"></i> {{ __('Profile Settings') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            class="rounded-xl border-none text-red-400 hover:bg-red-500/10 hover:text-red-500"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fas fa-power-off me-3"></i> {{ __('Sign Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>