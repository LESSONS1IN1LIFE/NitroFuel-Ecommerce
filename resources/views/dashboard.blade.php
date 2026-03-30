<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <div class="w-2 h-8 bg-nitro-primary rounded-full animate-pulse"></div>
            <h2 class="text-3xl font-black uppercase tracking-[0.3em] italic text-white">
                {{ __('Control Center') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        @if(in_array(auth()->user()->role, ['Admin', 'Owner']))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12 reveal">
                <div class="nitro-card bg-white/[0.02] border border-white/5 rounded-[2rem] p-8 group hover:border-nitro-primary/30 transition-all duration-500">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-nitro-primary/10 rounded-2xl text-nitro-primary border border-nitro-primary/20 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chart-line text-xl"></i>
                        </div>
                        <span class="text-[10px] font-black text-nitro-primary bg-nitro-primary/10 px-3 py-1 rounded-full uppercase tracking-widest">+12.5%</span>
                    </div>
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.2em] mb-1 italic">Gross Revenue</p>
                    <h3 class="text-4xl font-black text-white italic tracking-tighter group-hover:text-nitro-primary transition-colors">
                        ${{ number_format(145890.50, 2) }}
                    </h3>
                </div>

                <div class="nitro-card bg-white/[0.02] border border-white/5 rounded-[2rem] p-8 group hover:border-blue-500/30 transition-all duration-500">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-blue-500/10 rounded-2xl text-blue-500 border border-blue-500/20 group-hover:scale-110 transition-transform">
                            <i class="fas fa-box-open text-xl"></i>
                        </div>
                        <span class="text-[10px] font-black text-blue-500 bg-blue-500/10 px-3 py-1 rounded-full uppercase tracking-widest">Active</span>
                    </div>
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.2em] mb-1 italic">Active Deployments</p>
                    <h3 class="text-4xl font-black text-white italic tracking-tighter group-hover:text-blue-500 transition-colors">245</h3>
                </div>

                <div class="nitro-card bg-white/[0.02] border border-white/5 rounded-[2rem] p-8 group hover:border-purple-500/30 transition-all duration-500">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-purple-500/10 rounded-2xl text-purple-500 border border-purple-500/20 group-hover:scale-110 transition-transform">
                            <i class="fas fa-users-rays text-xl"></i>
                        </div>
                        <span class="text-[10px] font-black text-purple-500 bg-purple-500/10 px-3 py-1 rounded-full uppercase tracking-widest">Growth</span>
                    </div>
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.2em] mb-1 italic">Operative Count</p>
                    <h3 class="text-4xl font-black text-white italic tracking-tighter group-hover:text-purple-500 transition-colors">12,490</h3>
                </div>

                <div class="nitro-card bg-white/[0.02] border border-white/5 rounded-[2rem] p-8 group hover:border-red-500/30 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-red-500/5 blur-[40px] -mr-10 -mt-10"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-red-500/10 rounded-2xl text-red-500 border border-red-500/20 group-hover:animate-bounce">
                            <i class="fas fa-triangle-exclamation text-xl"></i>
                        </div>
                        <span class="text-[10px] font-black text-red-500 bg-red-500/10 px-3 py-1 rounded-full uppercase tracking-widest italic animate-pulse">Critical</span>
                    </div>
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.2em] mb-1 italic">Arsenal Depletion</p>
                    <h3 class="text-4xl font-black text-white italic tracking-tighter group-hover:text-red-500 transition-colors">12</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 reveal delay-200">
                <div class="lg:col-span-2 nitro-card bg-white/[0.02] border border-white/5 rounded-[2.5rem] p-10 relative overflow-hidden">
                    <div class="flex justify-between items-center mb-10">
                        <h3 class="text-sm font-black uppercase tracking-[0.3em] text-white italic">Operational Performance</h3>
                        <div class="flex gap-2">
                            <div class="w-3 h-3 bg-nitro-primary rounded-full"></div>
                            <div class="w-3 h-3 bg-white/10 rounded-full"></div>
                        </div>
                    </div>
                    <div class="h-80 w-full">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <div class="nitro-card bg-white/[0.02] border border-white/5 rounded-[2.5rem] p-10">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-sm font-black uppercase tracking-[0.3em] text-white italic">Recent Orders</h3>
                        <a href="#" class="text-[9px] font-black text-nitro-primary border-b border-nitro-primary/30 hover:border-nitro-primary uppercase tracking-widest transition-all">Export Intel</a>
                    </div>
                    
                    <div class="space-y-6">
                        @for($i=1; $i<=5; $i++)
                            <div class="flex items-center justify-between p-4 rounded-2xl bg-white/[0.02] border border-transparent hover:border-white/10 hover:bg-white/[0.05] transition-all cursor-pointer group">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-black border border-white/10 flex items-center justify-center font-black text-[10px] text-gray-500 group-hover:text-nitro-primary transition-colors">
                                        #{{ 1000 + $i }}
                                    </div>
                                    <div>
                                        <p class="font-black text-xs text-white uppercase tracking-wider group-hover:translate-x-1 transition-transform italic">Operative_Jane_Doe</p>
                                        <p class="text-[9px] text-gray-500 uppercase font-bold tracking-widest">Deployed 2m ago</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-black text-xs text-nitro-primary italic">${{ number_format(rand(50, 300), 2) }}</p>
                                    <span class="text-[8px] font-black uppercase tracking-tighter text-yellow-500/80">Pending_Auth</span>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12 reveal">
                <div class="nitro-card bg-white/[0.02] border border-nitro-primary/20 rounded-[2rem] p-8 relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 text-nitro-primary/5 text-8xl italic font-black">ORD</div>
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.3em] mb-2 italic">Deployments Authorized</p>
                    <h3 class="text-5xl font-black text-white italic">{{ $orders->count() }}</h3>
                </div>

                <div class="nitro-card bg-white/[0.02] border border-blue-500/20 rounded-[2rem] p-8 relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 text-blue-500/5 text-8xl italic font-black">USD</div>
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.3em] mb-2 italic">Lifetime Investment</p>
                    <h3 class="text-5xl font-black text-white italic">${{ number_format($orders->sum('total_amount'), 2) }}</h3>
                </div>

                <div class="nitro-card bg-nitro-primary rounded-[2rem] p-8 group cursor-default shadow-[0_20px_50px_rgba(184,255,44,0.1)]">
                    <div class="flex justify-between items-center mb-2">
                        <p class="text-[10px] text-black uppercase font-black tracking-[0.3em] italic">Access Status</p>
                        <i class="fas fa-shield-halved text-black animate-pulse"></i>
                    </div>
                    <h3 class="text-5xl font-black text-black italic">ELITE</h3>
                </div>
            </div>

            <div class="nitro-card bg-white/[0.02] border border-white/5 rounded-[3rem] p-12 reveal delay-300">
                <div class="flex items-center gap-4 mb-10 border-b border-white/5 pb-8 italic">
                    <i class="fas fa-history text-nitro-primary"></i>
                    <h3 class="text-sm font-black uppercase tracking-[0.4em] text-white">Deployment Log History</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-gray-500 text-[10px] uppercase font-black tracking-[0.3em]">
                                <th class="pb-6 px-4">Identification</th>
                                <th class="pb-6 px-4">Timestamp</th>
                                <th class="pb-6 px-4">Capital Flow</th>
                                <th class="pb-6 px-4">Deployment Status</th>
                                <th class="pb-6 px-4 text-right">Intel</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs">
                            @forelse($orders as $order)
                                <tr class="group border-b border-white/5 hover:bg-white/[0.02] transition-colors">
                                    <td class="py-6 px-4 font-black italic text-nitro-primary tracking-widest">#NF-{{ 1000 + $order->id }}</td>
                                    <td class="py-6 px-4 text-gray-400 font-bold uppercase tracking-wider">{{ $order->created_at->format('M d, Y / H:i') }}</td>
                                    <td class="py-6 px-4 font-black text-white italic tracking-tighter">${{ number_format($order->total_amount, 2) }}</td>
                                    <td class="py-6 px-4">
                                        <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-nitro-primary/10 text-nitro-primary border border-nitro-primary/20">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="py-6 px-4 text-right">
                                        <button class="bg-black border border-white/10 w-10 h-10 rounded-xl text-white hover:bg-nitro-primary hover:text-black hover:border-nitro-primary transition-all duration-300 group-hover:-translate-x-2">
                                            <i class="fas fa-arrow-right text-[10px]"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-32 text-center">
                                        <div class="flex flex-col items-center opacity-30">
                                            <i class="fas fa-box-open text-6xl mb-6"></i>
                                            <p class="font-black uppercase tracking-[0.5em] text-[10px]">No Strategic Data Found</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            let gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(184, 255, 44, 0.2)');
            gradient.addColorStop(1, 'rgba(184, 255, 44, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
                    datasets: [{
                        data: [65000, 59000, 80000, 81000, 56000, 95000, 110000, 105000, 130000, 125000, 140000, 145890],
                        borderColor: '#B8FF2C',
                        backgroundColor: gradient,
                        borderWidth: 4,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#B8FF2C',
                        pointHoverBorderColor: '#000',
                        pointHoverBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            grid: { color: 'rgba(255,255,255,0.03)', drawBorder: false },
                            ticks: { color: '#444', font: { weight: 'bold', size: 10 } }
                        },
                        x: { grid: { display: false }, ticks: { color: '#444', font: { weight: 'bold', size: 10 } } }
                    }
                }
            });
        });
    </script>
</x-app-layout>