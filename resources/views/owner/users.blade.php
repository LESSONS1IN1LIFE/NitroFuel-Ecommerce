<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-nitro-primary text-[10px] font-black uppercase tracking-[0.4em] mb-1">Human Capital Console</p>
                <h2 class="font-black text-3xl uppercase tracking-tighter italic text-white">
                    Strategic <span class="text-nitro-primary">Operative</span> Management
                </h2>
            </div>
            <div class="flex gap-3">
                <div class="relative">
                    <input type="text" placeholder="Search ID..." class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:border-nitro-primary outline-none w-64 transition-all tracking-widest uppercase font-bold">
                    <i class="fas fa-search absolute right-3 top-3 text-[10px] text-gray-500"></i>
                </div>
                <button class="bg-nitro-primary text-black px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:shadow-[0_0_15px_rgba(184,255,44,0.4)] transition-all active:scale-95">
                    Enlist New
                </button>
            </div>
        </div>
    </x-slot>

    <div class="nitro-card rounded-[2.5rem] p-10 reveal border-white/5 bg-white/[0.02] backdrop-blur-md overflow-hidden relative">
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-nitro-primary/5 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="flex justify-between items-center mb-10 pb-6 border-b border-white/5">
            <h3 class="font-black italic uppercase tracking-[0.2em] text-xs text-white flex items-center gap-2">
                <span class="w-2 h-2 bg-nitro-primary rounded-full animate-pulse"></span>
                Personnel Directory
            </h3>
            <span class="text-[9px] font-black text-gray-500 uppercase tracking-widest italic">Showing {{ $users->count() }} Active Entities</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-3">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                        <th class="px-6 pb-4">Operative Identity</th>
                        <th class="px-6 pb-4">Secure Credential</th>
                        <th class="px-6 pb-4">Clearance Level</th>
                        <th class="px-6 pb-4 text-center">Enlistment Date</th>
                        <th class="px-6 pb-4 text-right">Control</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @foreach($users as $user)
                    <tr class="group hover:translate-x-1 transition-all duration-300">
                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] rounded-l-2xl px-6 py-5 border-y border-l border-white/5 transition-all">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <div class="w-10 h-10 rounded-xl bg-nitro-dark border border-white/10 flex items-center justify-center font-black text-nitro-primary italic text-xs shadow-inner group-hover:border-nitro-primary/50 transition-all">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-500 border-2 border-nitro-dark rounded-full"></div>
                                </div>
                                <div>
                                    <div class="font-black uppercase tracking-tight text-white text-sm">{{ $user->name }}</div>
                                    <div class="text-[8px] text-nitro-primary font-black uppercase tracking-widest mt-0.5">ID: #NF-{{ $user->id + 1000 }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] px-6 py-5 border-y border-white/5 transition-all">
                            <span class="font-bold text-gray-400 group-hover:text-white transition-colors tracking-wide">{{ $user->email }}</span>
                        </td>

                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] px-6 py-5 border-y border-white/5 transition-all">
                            @php
                                $roleClasses = [
                                    'Owner' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                    'Admin' => 'bg-nitro-primary/10 text-nitro-primary border-nitro-primary/20',
                                    'User'  => 'bg-blue-500/10 text-blue-500 border-blue-500/20'
                                ];
                                $currentClass = $roleClasses[$user->role] ?? 'bg-white/5 text-gray-400 border-white/10';
                            @endphp
                            <span class="px-4 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-[0.15em] border {{ $currentClass }} shadow-sm">
                                {{ $user->role }}
                            </span>
                        </td>

                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] px-6 py-5 border-y border-white/5 text-center transition-all">
                            <div class="flex flex-col">
                                <span class="text-white font-black italic">{{ $user->created_at->format('d M Y') }}</span>
                                <span class="text-[8px] text-gray-500 font-bold uppercase tracking-tighter">{{ $user->created_at->diffForHumans() }}</span>
                            </div>
                        </td>

                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] rounded-r-2xl px-6 py-5 border-y border-r border-white/5 text-right transition-all">
                            <div class="flex justify-end gap-2">
                                <button class="w-9 h-9 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-nitro-primary hover:text-black transition-all border border-white/5 hover:border-nitro-primary shadow-lg">
                                    <i class="fas fa-fingerprint text-xs"></i>
                                </button>
                                <button class="w-9 h-9 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-red-500/20 hover:text-red-500 transition-all border border-white/5 hover:border-red-500/50">
                                    <i class="fas fa-user-slash text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-12 pt-8 border-t border-white/5">
            {{ $users->links() }}
        </div>
    </div>

    <style>
        /* تحسين مظهر Pagination في Laravel */
        .pagination { @apply flex gap-2; }
        .page-item .page-link { 
            @apply bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-[10px] font-black uppercase text-gray-500 hover:bg-nitro-primary hover:text-black transition-all;
        }
        .page-item.active .page-link { 
            @apply bg-nitro-primary text-black border-nitro-primary shadow-[0_0_15px_rgba(184,255,44,0.3)];
        }
    </style>
</x-app-layout>