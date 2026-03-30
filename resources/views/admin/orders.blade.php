<x-app-layout>
    <x-slot name="header">
        Admin Deployment Intelligence
    </x-slot>

    <div class="product-card rounded-2xl p-8 reveal">
        <div class="flex justify-between items-center mb-8 border-b border-nitro-gray pb-4">
            <h3 class="font-black italic uppercase tracking-widest text-sm">Deployment Log</h3>
            <div class="flex gap-4">
                <input type="text" placeholder="Search mission ID... " class="bg-nitro-dark border border-nitro-gray rounded-lg px-4 py-2 text-[10px] font-black uppercase focus:border-nitro-accent outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-nitro-textMuted border-b border-nitro-gray">
                        <th class="pb-4">Deployment ID</th>
                        <th class="pb-4">Operative</th>
                        <th class="pb-4">Amount</th>
                        <th class="pb-4">Coordinates</th>
                        <th class="pb-4">Status</th>
                        <th class="pb-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @forelse($orders as $order)
                    <tr class="border-b border-nitro-gray/50 hover:bg-nitro-accent/5 transition-colors group">
                        <td class="py-5 font-black italic text-nitro-accent">#{{ $order->id }}</td>
                        <td class="py-5">
                            <div class="font-black uppercase tracking-tight text-nitro-text">{{ $order->user->name }}</div>
                            <div class="text-[9px] text-nitro-textMuted font-bold">{{ $order->user->email }}</div>
                        </td>
                        <td class="py-5 font-black italic">${{ number_format($order->total_amount, 2) }}</td>
                        <td class="py-5 text-[10px] text-nitro-textMuted font-bold uppercase truncate max-w-[150px]">{{ $order->address }}</td>
                        <td class="py-5">
                            <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-yellow-500/20 text-yellow-500">{{ $order->status }}</span>
                        </td>
                        <td class="py-5 text-right">
                            <button class="w-8 h-8 rounded-lg bg-nitro-gray flex items-center justify-center text-nitro-text hover:bg-nitro-accent hover:text-black transition-all">
                                <i class="fas fa-search text-[10px]"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-20 text-center text-nitro-textMuted font-black uppercase tracking-[0.3em] text-[10px]">No active deployments found. Keep the armory ready.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>
