<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <div class="w-2 h-8 bg-nitro-primary animate-pulse"></div>
            <h2 class="font-black text-2xl uppercase tracking-[0.3em] italic text-white logo-glow">
                Strategic <span class="text-nitro-primary">Growth</span> Intel
            </h2>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 reveal">
        
        <div class="lg:col-span-2 nitro-card rounded-[2rem] p-10 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-30 transition-opacity">
                <i class="fas fa-chart-line text-6xl text-nitro-primary"></i>
            </div>
            
            <div class="flex justify-between items-center mb-10 border-b border-white/5 pb-6">
                <div>
                    <h3 class="font-black italic uppercase tracking-[0.2em] text-xs text-nitro-primary mb-1">Revenue Trend</h3>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Real-time 14-Day Tactical Analysis</p>
                </div>
                <div class="flex gap-2">
                    <span class="w-2 h-2 rounded-full bg-nitro-primary animate-ping"></span>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-tighter">Live Sync Active</span>
                </div>
            </div>

            <div class="h-[400px] w-full">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <div class="space-y-8">
            
            <div class="nitro-card rounded-[2rem] p-8 bg-gradient-to-br from-nitro-primary to-[#8ED200] text-black shadow-[0_20px_50px_rgba(184,255,44,0.2)] border-none relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 pointer-events-none">
                    <svg width="100%" height="100%"><rect width="100%" height="100%" fill="url(#grid)" /></svg>
                </div>

                <h3 class="font-black italic uppercase tracking-[0.2em] text-[11px] mb-8 flex items-center gap-2">
                    <i class="fas fa-shield-alt"></i> Tactical Summary
                </h3>
                
                <div class="space-y-6 relative z-10">
                    @foreach([
                        ['label' => 'Growth Rate', 'val' => '+12.4%', 'icon' => 'fa-arrow-trend-up'],
                        ['label' => 'AOV (Avg Order)', 'val' => '$94.50', 'icon' => 'fa-cart-shopping'],
                        ['label' => 'Retention', 'val' => '84%', 'icon' => 'fa-user-check']
                    ] as $stat)
                    <div class="flex justify-between items-end border-b border-black/10 pb-4">
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black uppercase tracking-widest opacity-60">{{ $stat['label'] }}</span>
                            <i class="fas {{ $stat['icon'] }} text-xs mt-1"></i>
                        </div>
                        <span class="font-black text-2xl italic tracking-tighter">{{ $stat['val'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="nitro-card rounded-[2rem] p-8">
                <h3 class="font-black italic uppercase tracking-[0.2em] text-[11px] mb-8 text-white">
                    Regional <span class="text-nitro-primary">Deployment</span>
                </h3>
                
                <div class="space-y-8">
                    @foreach([
                        ['name' => 'Sector Alpha (US)', 'color' => 'var(--nitro-primary)'],
                        ['name' => 'Sector Beta (EU)', 'color' => '#38bdf8'],
                        ['name' => 'Sector Gamma (Global)', 'color' => '#fbbf24']
                    ] as $sector)
                    <div class="group">
                        <div class="flex justify-between text-[10px] font-black uppercase tracking-[0.15em] mb-3 group-hover:text-nitro-primary transition-colors">
                            <span>{{ $sector['name'] }}</span>
                            <span class="opacity-50">{{ rand(20, 50) }}%</span>
                        </div>
                        <div class="w-full h-1.5 bg-white/5 rounded-full overflow-hidden border border-white/5">
                            <div class="h-full rounded-full transition-all duration-1000 ease-out shadow-[0_0_10px_{{ $sector['color'] }}]" 
                                 style="width: 0%; background-color: {{ $sector['color'] }};" 
                                 x-init="setTimeout(() => $el.style.width = '{{ rand(40, 95) }}%', 500)">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            const ctx = document.getElementById('growthChart').getContext('2d');
            
            // Create Gradient for Bars
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, '#B8FF2C');
            gradient.addColorStop(1, 'rgba(184, 255, 44, 0)');

            const data = @json($revenueData ?? []);
            const demoLabels = ['17 MAR', '18 MAR', '19 MAR', '20 MAR', '21 MAR', '22 MAR', '23 MAR', '24 MAR', '25 MAR', '26 MAR', '27 MAR', '28 MAR', '29 MAR', '30 MAR'];
            const demoTotals = [1200, 1500, 1300, 1800, 2200, 2000, 2400, 2800, 3100, 2900, 3500, 4200, 4000, 4500];

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.length > 0 ? data.map(d => d.date).reverse() : demoLabels,
                    datasets: [{
                        label: 'Revenue Intake',
                        data: data.length > 0 ? data.map(d => d.total).reverse() : demoTotals,
                        backgroundColor: gradient,
                        borderRadius: 12,
                        borderWidth: 0,
                        barPercentage: 0.6,
                        hoverBackgroundColor: '#FFFFFF',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#111',
                            titleFont: { family: 'Plus Jakarta Sans', weight: '800' },
                            bodyFont: { family: 'Plus Jakarta Sans' },
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255,255,255,0.03)', drawBorder: false },
                            ticks: { 
                                color: '#475569', 
                                font: { size: 10, weight: '800', family: 'Plus Jakarta Sans' },
                                callback: value => '$' + value
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { 
                                color: '#475569', 
                                font: { size: 9, weight: '800', family: 'Plus Jakarta Sans' } 
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        });
    </script>

    <style>
        @keyframes glow-pulse {
            0% { box-shadow: 0 0 5px rgba(184, 255, 44, 0.2); }
            50% { box-shadow: 0 0 20px rgba(184, 255, 44, 0.4); }
            100% { box-shadow: 0 0 5px rgba(184, 255, 44, 0.2); }
        }
        .nitro-card:hover {
            animation: glow-pulse 2s infinite;
        }
    </style>
</x-app-layout>