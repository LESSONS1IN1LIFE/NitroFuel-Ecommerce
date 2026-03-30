<x-app-layout>
    <x-slot name="header">
        Admin Inventory Management
    </x-slot>

    <div class="product-card rounded-[2.5rem] p-10 reveal border-white/5 bg-white/[0.02] backdrop-blur-md relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[400px] h-[400px] bg-nitro-accent/5 rounded-full blur-[100px] pointer-events-none"></div>
        
        <div class="flex justify-between items-center mb-10 pb-6 border-b border-white/5 relative z-10">
            <h3 class="font-black italic uppercase tracking-[0.2em] text-xs text-white flex items-center gap-3">
                <i class="fas fa-boxes text-nitro-accent text-lg"></i>
                Logistics & Inventory Control
            </h3>
        </div>

        <div class="overflow-x-auto relative z-10">
            <table class="w-full text-left border-separate border-spacing-y-3">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                        <th class="px-6 pb-4">Asset ID</th>
                        <th class="px-6 pb-4">System Name</th>
                        <th class="px-6 pb-4 text-center">Unit Count</th>
                        <th class="px-6 pb-4 text-center">Status</th>
                        <th class="px-6 pb-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @foreach($products as $product)
                    <tr class="group hover:translate-x-1 transition-all duration-300">
                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] rounded-l-2xl px-6 py-5 border-y border-l border-white/5 transition-all text-[10px] text-gray-400 font-bold tracking-widest">
                            #NFA-{{ 1000 + $product->id }}
                        </td>
                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] px-6 py-5 border-y border-white/5 transition-all font-black uppercase text-white tracking-tight">
                            {{ $product->name }}
                        </td>
                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] px-6 py-5 border-y border-white/5 text-center transition-all">
                            <span class="text-lg font-black italic {{ $product->stock < 10 ? 'text-red-500 animate-pulse' : 'text-nitro-accent' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] px-6 py-5 border-y border-white/5 text-center transition-all">
                            <span class="px-4 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-[0.15em] border {{ $product->stock < 10 ? 'bg-red-500/10 text-red-500 border-red-500/20' : 'bg-nitro-accent/10 text-nitro-accent border-nitro-accent/20' }} shadow-sm">
                                {{ $product->stock < 10 ? 'CRITICAL' : 'STABLE' }}
                            </span>
                        </td>
                        <td class="bg-white/[0.03] group-hover:bg-white/[0.06] rounded-r-2xl px-6 py-5 border-y border-r border-white/5 text-right transition-all">
                            <button class="px-4 py-2 rounded-xl bg-white/5 text-white/50 text-[10px] font-black uppercase hover:bg-nitro-accent hover:text-black hover:shadow-[0_0_15px_rgba(184,255,44,0.3)] transition-all">
                                Update
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-8 relative z-10">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
