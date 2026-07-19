<x-app-layout>
    <x-slot name="header">
        {{ __('Edit Kegiatan') }}
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-8">
        <a href="{{ route('activities.show', $activity) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Detail</span>
        </a>
        <h3 class="text-xl font-bold text-slate-800 mt-2">Perbarui Catatan Kegiatan</h3>
        <p class="text-sm text-slate-400">Sesuaikan informasi detail dan atur ulang foto dokumentasi bila diperlukan.</p>
    </div>

    <!-- Form Area -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 sm:p-10 shadow-sm max-w-4xl">
        <form method="POST" action="{{ route('activities.update', $activity) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-bold text-slate-700 mb-2">Judul Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $activity->title) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm @error('title') border-rose-500 @enderror">
                    @error('title')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-bold text-slate-700 mb-2">Kategori Kegiatan <span class="text-rose-500">*</span></label>
                    <select id="category" name="category" required class="w-full px-3 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm @error('category') border-rose-500 @enderror">
                        @foreach(['Produksi', 'Distribusi', 'Monitoring', 'Rapat', 'Kunjungan', 'Lainnya'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $activity->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date -->
                <div>
                    <label for="activity_date" class="block text-sm font-bold text-slate-700 mb-2">Tanggal Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="date" id="activity_date" name="activity_date" value="{{ old('activity_date', $activity->activity_date->format('Y-m-d')) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm @error('activity_date') border-rose-500 @enderror">
                    @error('activity_date')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div>
                    <label for="location" class="block text-sm font-bold text-slate-700 mb-2">Lokasi Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" id="location" name="location" value="{{ old('location', $activity->location) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm @error('location') border-rose-500 @enderror">
                    @error('location')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-bold text-slate-700 mb-2">Status Publikasi <span class="text-rose-500">*</span></label>
                    <select id="status" name="status" required class="w-full px-3 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm @error('status') border-rose-500 @enderror">
                        <option value="Draft" {{ old('status', $activity->status) === 'Draft' ? 'selected' : '' }}>Draft (Simpan Internal)</option>
                        <option value="Published" {{ old('status', $activity->status) === 'Published' ? 'selected' : '' }}>Published (Publikasikan)</option>
                    </select>
                    @error('status')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Kegiatan <span class="text-rose-500">*</span></label>
                <textarea id="description" name="description" rows="5" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm @error('description') border-rose-500 @enderror">{{ old('description', $activity->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Manage Existing Images -->
            @if($activity->images->isNotEmpty())
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Dokumentasi Saat Ini (Centang untuk menghapus)</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                        @foreach($activity->images as $img)
                            <div class="relative group h-24 rounded-xl border border-slate-100 overflow-hidden shadow-sm">
                                <img src="{{ asset('storage/' . $img->image) }}" class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center">
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer text-white text-xs font-semibold">
                                        <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="rounded text-rose-600 focus:ring-rose-500 h-4 w-4 bg-white/20 border-white/40">
                                        <span>Hapus</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Dynamic New Image Upload -->
            <div x-data="imageUploader()">
                <label class="block text-sm font-bold text-slate-700 mb-2">Unggah Foto Baru (Maks 10 foto gabungan)</label>
                
                <!-- Dropzone Area -->
                <div class="relative border-2 border-dashed border-slate-200 hover:border-indigo-500 rounded-2xl p-8 flex flex-col items-center justify-center bg-slate-50/50 hover:bg-slate-50 transition-colors cursor-pointer group">
                    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" @change="previewImages($event)" class="absolute inset-0 opacity-0 cursor-pointer">
                    <div class="h-12 w-12 rounded-xl bg-white border border-slate-100 text-slate-400 group-hover:text-indigo-600 flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform duration-200 mb-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-600">Seret & taruh foto di sini atau klik untuk memilih</p>
                </div>
                @error('images')
                    <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                @enderror

                <!-- Image Preview Grid -->
                <template x-if="previews.length > 0">
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 mt-6">
                        <template x-for="(file, index) in previews" :key="index">
                            <div class="relative group h-24 rounded-xl border border-slate-155 overflow-hidden shadow-sm">
                                <img :src="file.url" class="h-full w-full object-cover">
                                <button type="button" @click="removeImage(index)" class="absolute top-1 right-1 p-1 bg-rose-600 text-white rounded-lg shadow-md hover:bg-rose-700 transition-colors">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Submit buttons -->
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('activities.show', $activity) }}" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-sm transition-colors">
                    Batalkan
                </a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-lg shadow-indigo-600/20 transition-all duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Alpine helper -->
    <script>
        function imageUploader() {
            return {
                previews: [],
                previewImages(event) {
                    const files = event.target.files;
                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.previews.push({
                                url: e.target.result,
                                name: file.name
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                },
                removeImage(index) {
                    this.previews.splice(index, 1);
                }
            }
        }
    </script>
</x-app-layout>
