<x-app-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Kegiatan -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 p-6 text-white shadow-xl shadow-indigo-500/10">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-indigo-100">Total Kegiatan</p>
                    <h3 class="text-3xl font-extrabold mt-1 tracking-tight">{{ $totalActivities }}</h3>
                </div>
            </div>
        </div>

        <!-- Kegiatan Hari Ini -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 p-6 text-white shadow-xl shadow-emerald-500/10">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-emerald-100">Kegiatan Hari Ini</p>
                    <h3 class="text-3xl font-extrabold mt-1 tracking-tight">{{ $todayActivities }}</h3>
                </div>
            </div>
        </div>

        <!-- Kegiatan Bulan Ini -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 p-6 text-white shadow-xl shadow-amber-500/10">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-amber-100">Kegiatan Bulan Ini</p>
                    <h3 class="text-3xl font-extrabold mt-1 tracking-tight">{{ $monthActivities }}</h3>
                </div>
            </div>
        </div>

        <!-- Jumlah Petugas -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-500 to-violet-600 p-6 text-white shadow-xl shadow-violet-500/10">
            <div class="absolute -right-4 -bottom-4 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur-md">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-violet-100">Jumlah Petugas</p>
                    <h3 class="text-3xl font-extrabold mt-1 tracking-tight">{{ $totalOfficers }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Feed Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
        <!-- Monthly Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <h3 class="text-base font-bold text-slate-800 mb-4">Grafik Aktivitas Bulanan ({{ now()->year }})</h3>
            <div class="relative h-80">
                <canvas id="monthlyActivityChart"></canvas>
            </div>
        </div>

        <!-- Recent Activities Feed -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-bold text-slate-800">Aktivitas Terbaru</h3>
                <a href="{{ route('activities.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">Lihat Semua</a>
            </div>
            <div class="flex-1 space-y-4 overflow-y-auto max-h-80 pr-1">
                @forelse($recentActivities as $activity)
                    <div class="flex gap-4 p-3 rounded-xl hover:bg-slate-50 transition-colors duration-150 border border-slate-50/50 hover:border-slate-100">
                        <div class="h-10 w-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                            @if($activity->category === 'Produksi')
                                <span class="text-indigo-600 font-bold text-xs">PR</span>
                            @elseif($activity->category === 'Distribusi')
                                <span class="text-emerald-600 font-bold text-xs">DI</span>
                            @elseif($activity->category === 'Monitoring')
                                <span class="text-amber-600 font-bold text-xs">MO</span>
                            @else
                                <span class="text-slate-600 font-bold text-xs">LA</span>
                            @endif
                        </div>
                        <div class="overflow-hidden flex-1">
                            <h4 class="text-sm font-bold text-slate-800 truncate">{{ $activity->title }}</h4>
                            <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $activity->location }}</p>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-[10px] text-slate-400 font-semibold">{{ $activity->activity_date->format('d M Y') }}</span>
                                <span class="text-[10px] text-indigo-600 font-bold truncate">Oleh: {{ $activity->user->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="h-full flex flex-col items-center justify-center text-slate-400 py-10">
                        <svg class="h-10 w-10 mb-2 stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <p class="text-xs font-semibold">Belum ada kegiatan terbaru</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Chart JS Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('monthlyActivityChart').getContext('2d');
            
            // Create nice gradient for Chart
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(79, 70, 229, 0.4)');
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        label: 'Jumlah Kegiatan',
                        data: {!! json_encode($chartData) !!},
                        borderColor: '#4f46e5',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4f46e5',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f9'
                            },
                            ticks: {
                                font: {
                                    family: 'Outfit'
                                },
                                stepSize: 1
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: 'Outfit'
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
