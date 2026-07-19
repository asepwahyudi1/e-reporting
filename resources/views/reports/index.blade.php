<x-app-layout>
    <x-slot name="header">
        {{ __('Laporan Kerja') }}
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-8 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
        <div>
            <h3 class="text-lg font-bold text-slate-800">Rekap Laporan Kegiatan Harian</h3>
            <p class="text-sm text-slate-400">Generate, cetak, dan unduh laporan kegiatan harian SPPG Tegaldatar.</p>
        </div>

        <!-- Export Buttons -->
        @if($activities->isNotEmpty())
            <div class="flex gap-2.5">
                <!-- Print Page -->
                <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition-colors shadow-sm">
                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Print</span>
                </button>

                <!-- PDF -->
                <a href="{{ route('reports.pdf', request()->all()) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm transition-colors shadow-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ekspor PDF</span>
                </a>

                <!-- Excel -->
                <a href="{{ route('reports.excel', request()->all()) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition-colors shadow-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ekspor Excel</span>
                </a>
            </div>
        @endif
    </div>

    <!-- Filters Panel -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm mb-8 no-print">
        <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <!-- Start Date -->
            <div>
                <label for="start_date" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tanggal Awal</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm">
            </div>

            <!-- End Date -->
            <div>
                <label for="end_date" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm">
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kategori</label>
                <select id="category" name="category" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach(['Produksi', 'Distribusi', 'Monitoring', 'Rapat', 'Kunjungan', 'Lainnya'] as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Officer -->
            <div>
                <label for="created_by" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Petugas</label>
                <select id="created_by" name="created_by" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm">
                    <option value="">Semua Petugas</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('created_by') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Submit -->
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition-colors shadow-sm">
                    Tampilkan
                </button>
                <a href="{{ route('reports.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-500 font-semibold text-sm hover:bg-slate-50 transition-colors flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Print styling class indicator -->
    <div class="print-only mb-6 hidden">
        <div class="flex justify-between items-center border-b-2 border-slate-900 pb-4">
            <div>
                <h2 class="text-2xl font-bold uppercase tracking-wide">SPPG TEGALDATAR KECAMATAN MANIIS</h2>
                <p class="text-sm">Laporan Kegiatan Harian Kerja Praktik</p>
                <p class="text-xs text-slate-400 mt-1">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Stats summary bar -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm mb-6 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h4 class="text-sm font-semibold text-slate-400">Total Kegiatan Terpilih:</h4>
            <h3 class="text-2xl font-black text-indigo-600 mt-1">{{ $activities->count() }} Kegiatan</h3>
        </div>
        <div class="text-xs text-slate-400 font-semibold">
            Dicetak pada: {{ now()->format('d M Y H:i') }}
        </div>
    </div>

    <!-- Report Table -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Kegiatan</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Lokasi</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Petugas</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($activities as $activity)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 text-sm font-bold text-slate-800 whitespace-nowrap">{{ $activity->activity_date->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-600 border border-indigo-100 uppercase tracking-wider">{{ $activity->category }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <h4 class="text-sm font-bold text-slate-800">{{ $activity->title }}</h4>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2 max-w-md">{{ $activity->description }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">{{ $activity->location }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500">{{ $activity->user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold {{ $activity->status === 'Published' ? 'bg-emerald-500 text-white' : 'bg-slate-400 text-white' }} uppercase">{{ $activity->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                Tidak ada kegiatan dalam periode terpilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Print-only CSS -->
    <style>
        @media print {
            .no-print, aside, header {
                display: none !important;
            }
            .lg\:pl-72 {
                padding-left: 0 !important;
            }
            body {
                background: white !important;
                color: black !important;
            }
            .print-only {
                display: block !important;
            }
            .bg-white {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</x-app-layout>
