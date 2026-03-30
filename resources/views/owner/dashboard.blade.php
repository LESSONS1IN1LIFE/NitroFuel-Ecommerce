<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-end">
            <div>
                <p class="text-nitro-primary text-[10px] font-black uppercase tracking-[0.4em] mb-1">Top-Level Access</p>
                <h2 class="font-black text-3xl uppercase tracking-tighter italic text-white">
                    Owner <span class="text-nitro-primary logo-glow">Strategic</span> Overview
                </h2>
            </div>
            <div class="hidden md:block">
                <div class="text-right">
                    <p class="text-[9px] text-gray-500 font-black uppercase tracking-widest">System Entropy</p>
                    <p class="text-nitro-primary font-black italic">0.0003% Stable</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12 reveal">
        @foreach([
            ['label' => 'Total Revenue', 'value' => '$' . number_format($stats['total_revenue'], 2), 'color' => 'var(--nitro-primary)', 'icon' => 'fa-vault'],
            ['label' => 'Global Operatives', 'value' => $stats['total_users'], 'color' => '#3b82f6', 'icon' => 'fa-users-rays'],
            ['label' => 'System Admins', 'value' => $stats['total_admins'], 'color' => '#a855f7', 'icon' => 'fa-user-shield'],
            ['label' => 'Operational Status', 'value' => 'DOMINANT', 'color' => '#ef4444', 'icon' => 'fa-satellite-dish']
        ] as $stat)
        <div class="nitro-card rounded-3xl p-6 relative overflow-hidden group border-none bg-white/[0.03] backdrop-blur-md">
            <div class="absolute top-0 left-0 w-1 h-full" style="background-color: {{ $stat['color'] }}"></div>
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-[9px] text-gray-500 uppercase tracking-[0.2em] font-black italic">{{ $stat['label'] }}</p>
                    <i class="fas {{ $stat['icon'] }} text-[10px] opacity-30 group-hover:opacity-100 transition-opacity" style="color: {{ $stat['color'] }}"></i>
                </div>
                <h3 class="text-3xl font-black italic tracking-tighter text-white group-hover:scale-105 transition-transform origin-left">
                    {{ $stat['value'] }}
                </h3>
            </div>
            <div class="absolute -right-4 -bottom-4 w-16 h-16 blur-3xl opacity-20" style="background-color: {{ $stat['color'] }}"></div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 nitro-card rounded-[2.5rem] p-10 reveal delay-100 border-white/5 relative">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h3 class="font-black italic uppercase tracking-[0.2em] text-xs text-white">Revenue Intelligence</h3>
                    <p class="text-[9px] text-nitro-primary font-bold uppercase tracking-widest mt-1 underline decoration-nitro-primary/30">Financial Trajectory Analysis</p>
                </div>
                <a href="{{ route('owner.analytics') }}" class="px-4 py-2 bg-white/5 hover:bg-nitro-primary hover:text-black rounded-xl text-[9px] font-black uppercase tracking-widest transition-all">
                    Full Reports <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
            
            <div class="h-80 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="nitro-card rounded-[2.5rem] p-10 reveal delay-200 border-white/5">
            <div class="flex justify-between items-center mb-10 border-b border-white/5 pb-6">
                <h3 class="font-black italic uppercase tracking-[0.2em] text-xs text-white">Latest Missions</h3>
                <span class="text-[9px] bg-nitro-primary/10 text-nitro-primary px-2 py-1 rounded font-black tracking-tighter animate-pulse">LIVE FEED</span>
            </div>
            
            <div class="space-y-8">
                @foreach($stats['recent_orders'] as $order)
                <div class="flex items-center justify-between group cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center border border-white/10 group-hover:border-nitro-primary/50 transition-all">
                            <i class="fas fa-user text-xs opacity-50 group-hover:text-nitro-primary group-hover:opacity-100"></i>
                        </div>
                        <div>
                            <div class="font-black uppercase tracking-tight text-xs text-white group-hover:text-nitro-primary transition-colors">{{ $order->user->name }}</div>
                            <div class="text-[9px] text-gray-500 font-bold uppercase tracking-widest">{{ $order->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-black italic text-sm text-white group-hover:text-nitro-primary transition-colors">${{ number_format($order->total_amount, 2) }}</div>
                        <div class="text-[8px] font-black uppercase tracking-widest px-2 py-0.5 rounded bg-white/5 border border-white/5 {{ $order->status === 'completed' ? 'text-nitro-primary' : 'text-orange-400' }}">
                            {{ $order->status }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <button class="w-full mt-10 py-4 bg-white/5 border border-white/5 rounded-2xl text-[9px] font-black uppercase tracking-[0.2em] hover:bg-white/10 transition-all">
                Access All Deployments
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            
            // Advanced Gradient for Line
            let lineGradient = ctx.createLinearGradient(0, 0, 0, 400);
            lineGradient.addColorStop(0, 'rgba(184, 255, 44, 0.5)');
            lineGradient.addColorStop(1, 'rgba(184, 255, 44, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['SIGMA-1', 'SIGMA-2', 'SIGMA-3', 'SIGMA-4', 'SIGMA-5', 'SIGMA-6', 'SIGMA-7'],
                    datasets: [{
                        label: 'Gross Intake',
                        data: [14000, 21000, 17000, 29000, 25000, 34000, 31000],
                        borderColor: '#B8FF2C',
                        backgroundColor: lineGradient,
                        borderWidth: 5,
                        fill: true,
                        tension: 0.45,
                        pointRadius: 6,
                        pointBackgroundColor: '#111',
                        pointBorderColor: '#B8FF2C',
                        pointBorderWidth: 2,
                        pointHoverRadius: 9,
                        pointHoverBackgroundColor: '#B8FF2C',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#000',
                            padding: 15,
                            titleFont: { size: 12, weight: '900', family: 'Plus Jakarta Sans' },
                            bodyFont: { size: 14, family: 'Plus Jakarta Sans' },
                            displayColors: false,
                            callbacks: {
                                label: (ctx) => ` $${ctx.parsed.y.toLocaleString()} USD`
                            }
                        }
                    },
                    scales: {
                        y: { 
                            grid: { color: 'rgba(255,255,255,0.03)', drawBorder: false },
                            ticks: { color: '#475569', font: { weight: '800', size: 10 } }
                        },
                        x: { 
                            grid: { display: false },
                            ticks: { color: '#475569', font: { weight: '800', size: 9 } }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>