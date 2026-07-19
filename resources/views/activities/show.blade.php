<x-app-layout>
    <x-slot name="header">
        {{ __('Detail Kegiatan') }}
    </x-slot>

    <!-- Header Navigation Back -->
    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between mb-8">
        <a href="{{ route('activities.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar</span>
        </a>
        
        <!-- Actions (Edit/Delete) -->
        <div class="flex gap-2">
            @can('update', $activity)
                <a href="{{ route('activities.edit', $activity) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition-colors shadow-sm">
                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    <span>Edit Kegiatan</span>
                </a>
            @endcan
            @can('delete', $activity)
                <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-50 border border-rose-100 hover:bg-rose-100 text-rose-600 font-semibold text-sm transition-colors shadow-sm">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Hapus</span>
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <!-- Main Detail Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Content Cards -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Main Details Card -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 sm:p-8 shadow-sm">
                <!-- Title & Meta Header -->
                <div class="flex flex-wrap items-center gap-3 mb-6">
                    <span class="inline-flex px-3 py-1 rounded-xl text-xs font-bold uppercase tracking-wider bg-indigo-50 text-indigo-600 border border-indigo-100">
                        {{ $activity->category }}
                    </span>
                    <span class="inline-flex px-3 py-1 rounded-xl text-xs font-bold uppercase tracking-wider {{ $activity->status === 'Published' ? 'bg-emerald-500 text-white' : 'bg-slate-600 text-white' }}">
                        {{ $activity->status }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight leading-tight">
                    {{ $activity->title }}
                </h1>

                <div class="mt-6 flex flex-wrap gap-6 text-slate-500 border-y border-slate-100 py-4 my-6">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-sm font-semibold text-slate-600">{{ $activity->activity_date->format('d F Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="text-sm font-semibold text-slate-600">{{ $activity->location }}</span>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">Deskripsi Kegiatan</h3>
                    <p class="text-slate-600 text-base leading-relaxed whitespace-pre-line">
                        {{ $activity->description }}
                    </p>
                </div>
            </div>

            <!-- Image Gallery Carousel Container (Alpine.js) -->
            @if($activity->images->isNotEmpty())
                <div x-data="{ 
                        activeSlide: 0, 
                        images: {{ json_encode($activity->images->map(fn($img) => asset('storage/' . $img->image))->toArray()) }},
                        lightboxOpen: false
                    }" 
                    class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Dokumentasi Kegiatan</h3>

                    <!-- Large view -->
                    <div class="relative h-96 rounded-xl overflow-hidden bg-slate-100">
                        <img :src="images[activeSlide]" @click="lightboxOpen = true" class="w-full h-full object-cover cursor-zoom-in transition-all duration-300">
                        
                        <!-- Left/Right controls -->
                        <div class="absolute inset-0 flex items-center justify-between p-4 opacity-0 hover:opacity-100 transition-opacity duration-200">
                            <button @click="activeSlide = activeSlide === 0 ? images.length - 1 : activeSlide - 1" class="h-10 w-10 rounded-full bg-slate-900/60 hover:bg-slate-900/80 text-white flex items-center justify-center shadow">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button @click="activeSlide = activeSlide === images.length - 1 ? 0 : activeSlide + 1" class="h-10 w-10 rounded-full bg-slate-900/60 hover:bg-slate-900/80 text-white flex items-center justify-center shadow">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Thumbnails list -->
                    <div class="flex gap-3 overflow-x-auto mt-4 pb-2">
                        <template x-for="(img, idx) in images" :key="idx">
                            <button @click="activeSlide = idx" class="h-16 w-24 shrink-0 rounded-lg overflow-hidden border-2 transition-all duration-150" :class="activeSlide === idx ? 'border-indigo-600 scale-[1.03] shadow-md' : 'border-transparent opacity-60 hover:opacity-100'">
                                <img :src="img" class="h-full w-full object-cover">
                            </button>
                        </template>
                    </div>

                    <!-- Lightbox full screen modal -->
                    <div x-show="lightboxOpen" class="fixed inset-0 z-50 bg-black/90 flex flex-col justify-between p-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                        <div class="flex justify-end">
                            <button @click="lightboxOpen = false" class="p-2 text-white hover:text-slate-300">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="flex-1 flex items-center justify-center p-4">
                            <img :src="images[activeSlide]" class="max-h-[80vh] max-w-full rounded-lg object-contain shadow-2xl">
                        </div>
                        <div class="flex justify-center gap-6 mb-4">
                            <button @click="activeSlide = activeSlide === 0 ? images.length - 1 : activeSlide - 1" class="h-12 w-12 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <span class="text-white text-sm font-semibold flex items-center" x-text="`${activeSlide + 1} / ${images.length}`"></span>
                            <button @click="activeSlide = activeSlide === images.length - 1 ? 0 : activeSlide + 1" class="h-12 w-12 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Author Card -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Petugas Penanggung Jawab</h3>
                
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-indigo-600 font-bold uppercase">
                        {{ substr($activity->user->name ?? 'N', 0, 2) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">{{ $activity->user->name ?? 'N/A' }}</h4>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $activity->user->email ?? 'N/A' }}</p>
                    </div>
                </div>
                
                <div class="mt-6 pt-4 border-t border-slate-100 space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400 font-medium">Peran Pengguna:</span>
                        <span class="font-bold text-slate-700 capitalize">{{ $activity->user->role ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400 font-medium">Status Akun:</span>
                        <span class="font-bold text-emerald-500 uppercase">Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Creation details -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider">Metadata Pencatatan</h3>
                
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Dibuat Pada:</span>
                        <span class="font-bold text-slate-600">{{ $activity->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Terakhir Diperbarui:</span>
                        <span class="font-bold text-slate-600">{{ $activity->updated_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
