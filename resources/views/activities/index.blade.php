<x-app-layout>
    <x-slot name="header">
        {{ __('Kegiatan Harian') }}
    </x-slot>

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between mb-8">
        <div>
            <h3 class="text-lg font-bold text-slate-800">Daftar Kegiatan SPPG Tegaldatar</h3>
            <p class="text-sm text-slate-400">Kelola dan monitor pencatatan kegiatan harian di lokasi.</p>
        </div>
        @can('create', App\Models\Activity::class)
            <a href="{{ route('activities.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-lg shadow-indigo-600/20 transition-all duration-200 hover:scale-[1.02]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Kegiatan</span>
            </a>
        @endcan
    </div>

    <!-- Filters Panel -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm mb-8">
        <form method="GET" action="{{ route('activities.index') }}" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 items-end">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pencarian</label>
                <div class="relative">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari judul, deskripsi, lokasi..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm placeholder-slate-400 transition-colors">
                    <div class="absolute left-3.5 top-3.5 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kategori</label>
                <select id="category" name="category" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm transition-colors">
                    <option value="">Semua Kategori</option>
                    @foreach(['Produksi', 'Distribusi', 'Monitoring', 'Rapat', 'Kunjungan', 'Lainnya'] as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Status</label>
                <select id="status" name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm transition-colors">
                    <option value="">Semua Status</option>
                    <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                    <option value="Published" {{ request('status') === 'Published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>

            <!-- Sort -->
            <div>
                <label for="sort" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Urutan</label>
                <select id="sort" name="sort" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm transition-colors">
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition-colors shadow-sm">
                    Filter
                </button>
                <a href="{{ route('activities.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-500 font-semibold text-sm hover:bg-slate-50 transition-colors flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($activities as $activity)
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow duration-200">
                <div>
                    <!-- Image Header -->
                    <div class="relative h-48 bg-slate-100">
                        @if($activity->images->isNotEmpty())
                            <img src="{{ asset('storage/' . $activity->images->first()->image) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 gap-2">
                                <svg class="h-10 w-10 stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-xs">Tidak ada dokumentasi</span>
                            </div>
                        @endif

                        <!-- Category Badge -->
                        <span class="absolute top-4 left-4 inline-flex px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-md bg-white text-indigo-600 border border-slate-100">
                            {{ $activity->category }}
                        </span>

                        <!-- Status Badge -->
                        <span class="absolute top-4 right-4 inline-flex px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-md {{ $activity->status === 'Published' ? 'bg-emerald-500 text-white' : 'bg-slate-600 text-white' }}">
                            {{ $activity->status }}
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6">
                        <span class="text-xs text-slate-400 font-semibold">{{ $activity->activity_date->format('d F Y') }}</span>
                        <h4 class="text-base font-bold text-slate-800 mt-1 line-clamp-1">{{ $activity->title }}</h4>
                        <p class="text-sm text-slate-500 mt-2 line-clamp-2">{{ $activity->description }}</p>

                        <div class="flex items-center gap-2 mt-4 text-xs text-slate-400">
                            <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="truncate">{{ $activity->location }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card Footer Actions -->
                <div class="px-6 pb-6 pt-2 border-t border-slate-50 flex items-center justify-between">
                    <span class="text-xs text-slate-400 font-medium truncate max-w-[120px]">
                        Petugas: {{ $activity->user->name ?? 'N/A' }}
                    </span>
                    <div class="flex gap-2">
                        <a href="{{ route('activities.show', $activity) }}" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors" title="Detail">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </a>
                        @can('update', $activity)
                            <a href="{{ route('activities.edit', $activity) }}" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors" title="Edit">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                        @endcan
                        @can('delete', $activity)
                            <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg border border-rose-100 text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-100 p-12 text-center shadow-sm flex flex-col items-center justify-center">
                <div class="h-16 w-16 rounded-full bg-indigo-50 text-indigo-500 flex items-center justify-center mb-4">
                    <svg class="h-8 w-8 stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </div>
                <h4 class="font-bold text-slate-800">Kegiatan Tidak Ditemukan</h4>
                <p class="text-sm text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter yang Anda terapkan.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $activities->links() }}
    </div>
</x-app-layout>
