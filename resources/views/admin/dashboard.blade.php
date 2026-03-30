<x-app-layout>
    <x-slot name="header">
        Admin Command Center
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12 reveal">
        <!-- Stats -->
        <div class="product-card rounded-2xl p-6 border-l-4 border-nitro-accent animate-in fade-in slide-in-from-left duration-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[10px] text-nitro-textMuted uppercase tracking-[0.2em] font-black mb-2">Tactical Products</p>
                    <h3 class="text-4xl font-black italic">{{ $stats['total_products'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-nitro-accent/10 flex items-center justify-center text-nitro-accent shadow-[0_0_20px_rgba(184,255,44,0.1)]">
                    <i class="fas fa-box-open text-xl"></i>
                </div>
            </div>
        </div>

        <div class="product-card rounded-2xl p-6 border-l-4 border-blue-500 animate-in fade-in slide-in-from-left duration-500 delay-75">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[10px] text-nitro-textMuted uppercase tracking-[0.2em] font-black mb-2">Active Deployments</p>
                    <h3 class="text-4xl font-black italic">{{ $stats['total_orders'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-500 shadow-[0_0_20px_rgba(59,130,246,0.1)]">
                    <i class="fas fa-truck-loading text-xl"></i>
                </div>
            </div>
        </div>

        <div class="product-card rounded-2xl p-6 border-l-4 border-purple-500 animate-in fade-in slide-in-from-left duration-500 delay-150">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[10px] text-nitro-textMuted uppercase tracking-[0.2em] font-black mb-2">Verified Soldiers</p>
                    <h3 class="text-4xl font-black italic">{{ $stats['total_customers'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center text-purple-500 shadow-[0_0_20px_rgba(168,85,247,0.1)]">
                    <i class="fas fa-user-shield text-xl"></i>
                </div>
            </div>
        </div>

        <div class="product-card rounded-2xl p-6 border-l-4 border-red-500 animate-in fade-in slide-in-from-left duration-500 delay-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[10px] text-nitro-textMuted uppercase tracking-[0.2em] font-black mb-2">System Integrity</p>
                    <h3 class="text-4xl font-black italic text-red-500">OPTIMAL</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center text-red-500 shadow-[0_0_20px_rgba(239,68,68,0.1)]">
                    <i class="fas fa-microchip text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Orders Table -->
        <div class="lg:col-span-2 product-card rounded-2xl p-8 reveal delay-300">
            <div class="flex justify-between items-center mb-8">
                <h3 class="font-black italic uppercase tracking-widest text-sm">Recent Deployments</h3>
                <a href="{{ route('admin.orders') }}" class="text-[10px] font-black uppercase tracking-widest text-nitro-accent hover:underline">View All Intelligence</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-widest text-nitro-textMuted border-b border-nitro-gray">
                            <th class="pb-4">Deployment ID</th>
                            <th class="pb-4">Operative</th>
                            <th class="pb-4">Investment</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs">
                        @foreach($stats['recent_orders'] as $order)
                        <tr class="border-b border-nitro-gray/50 hover:bg-nitro-accent/5 transition-colors group">
                            <td class="py-5 font-black italic text-nitro-accent">#{{ $order->id }}</td>
                            <td class="py-5">
                                <div class="font-black uppercase tracking-tight text-nitro-text">{{ $order->user->name }}</div>
                                <div class="text-[9px] text-nitro-textMuted font-bold">{{ $order->user->email }}</div>
                            </td>
                            <td class="py-5 font-black italic">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="py-5">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-yellow-500/20 text-yellow-500">{{ $order->status }}</span>
                            </td>
                            <td class="py-5 text-right">
                                <button class="w-8 h-8 rounded-lg bg-nitro-gray flex items-center justify-center text-nitro-text hover:bg-nitro-accent hover:text-black transition-all">
                                    <i class="fas fa-eye text-[10px]"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="space-y-6 reveal delay-400">
            <div class="product-card rounded-2xl p-8">
                <h3 class="font-black italic uppercase tracking-widest text-sm mb-8 border-b border-nitro-gray pb-4">Tactical Actions</h3>
                <div class="grid grid-cols-1 gap-3">
                    <a href="{{ route('admin.products') }}" class="flex items-center gap-4 p-4 rounded-xl bg-nitro-dark border border-nitro-gray hover:border-nitro-accent transition-all group">
                        <div class="w-10 h-10 rounded-lg bg-nitro-accent/10 flex items-center justify-center text-nitro-accent group-hover:bg-nitro-accent group-hover:text-black transition-all">
                            <i class="fas fa-plus"></i>
                        </div>
                        <span class="font-black uppercase tracking-widest text-[10px]">New Arsenal Item</span>
                    </a>
                    <a href="#" class="flex items-center gap-4 p-4 rounded-xl bg-nitro-dark border border-nitro-gray hover:border-nitro-accent transition-all group">
                        <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-all">
                            <i class="fas fa-list"></i>
                        </div>
                        <span class="font-black uppercase tracking-widest text-[10px]">Review Deployments</span>
                    </a>
                </div>
            </div>

            <div class="product-card rounded-2xl p-8 bg-nitro-dark">
                <h3 class="font-black italic uppercase tracking-widest text-sm mb-6">System Load</h3>
                <div class="w-full bg-nitro-gray h-2 rounded-full overflow-hidden mb-4">
                    <div class="bg-nitro-accent h-full w-[12%]" style="box-shadow: 0 0 10px #B8FF2C;"></div>
                </div>
                <div class="flex justify-between text-[9px] font-black uppercase tracking-[0.2em] text-nitro-textMuted">
                    <span>Processing Power</span>
                    <span class="text-nitro-accent">12.4%</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
