<x-layouts.admin :title="'Edit Program ' . $campaign->title . ' — Donaci Admin'" headerTitle="Edit Program Kampanye">
    <div class="max-w-4xl space-y-6">
        
        <!-- BACK LINK -->
        <div>
            <a href="{{ route('admin.campaigns.index') }}" class="text-sm font-bold text-slate-600 hover:text-slate-900 inline-flex items-center space-x-1">
                <span>← Kembali ke Daftar Program</span>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 md:p-8">
            <div class="border-b border-slate-100 pb-4 mb-6">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Program: {{ $campaign->title }}</h1>
                <p class="text-sm text-slate-500 mt-1">Perbarui rincian informasi dan target dana program</p>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
                    <strong class="font-bold block mb-1">Mohon periksa kembali formulir:</strong>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.campaigns.update', $campaign->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- JUDUL & KATEGORI -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Judul Program Donasi <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $campaign->title) }}" 
                               required 
                               class="w-full px-4 py-3 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700 text-slate-900">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="category_id" class="block text-sm font-bold text-slate-800">
                                Kategori Program <span class="text-rose-600">*</span>
                            </label>
                            <a href="{{ route('admin.categories.index') }}" target="_blank" class="text-xs text-emerald-700 hover:text-emerald-800 font-bold hover:underline">
                                + Kelola Kategori
                            </a>
                        </div>
                        <select id="category_id" name="category_id" required class="w-full px-4 py-3 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700 bg-white text-slate-900">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $campaign->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- TARGET DANA & TANGGAL -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="target_amount" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Target Dana (Rp) <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-sm">Rp</span>
                            <input type="number" 
                                   id="target_amount" 
                                   name="target_amount" 
                                   value="{{ old('target_amount', (int)$campaign->target_amount) }}" 
                                   min="100000" 
                                   step="50000" 
                                   required 
                                   class="w-full pl-10 pr-4 py-3 border border-slate-300 rounded-xl font-extrabold focus:ring-2 focus:ring-emerald-700 text-slate-900">
                        </div>
                    </div>

                    <div>
                        <label for="start_date" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Tanggal Mulai <span class="text-rose-600">*</span>
                        </label>
                        <input type="date" 
                               id="start_date" 
                               name="start_date" 
                               value="{{ old('start_date', $campaign->start_date ? $campaign->start_date->format('Y-m-d') : '') }}" 
                               required 
                               class="w-full px-4 py-3 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700 bg-white text-slate-900">
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-bold text-slate-800 mb-1.5">
                            Tanggal Selesai <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="date" 
                               id="end_date" 
                               name="end_date" 
                               value="{{ old('end_date', $campaign->end_date ? $campaign->end_date->format('Y-m-d') : '') }}" 
                               class="w-full px-4 py-3 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700 bg-white text-slate-900">
                        <p class="text-[11px] text-slate-500 mt-1 leading-normal">
                            Kosongkan jika tanpa batas waktu. Jika tanggal ini lewat, sistem akan <strong>otomatis menutup donasi</strong>.
                        </p>
                    </div>
                </div>

                <!-- RINGKASAN SINGKAT -->
                <div>
                    <label for="short_description" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Ringkasan Singkat <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="short_description" 
                              name="short_description" 
                              rows="2" 
                              maxlength="500" 
                              required 
                              class="w-full px-4 py-3 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700 text-slate-900">{{ old('short_description', $campaign->short_description) }}</textarea>
                </div>

                <!-- CERITA & LATAR BELAKANG LENGKAP -->
                <div x-data="{
                    imagePreviews: [],
                    previewFiles(event) {
                        this.imagePreviews = [];
                        const files = event.target.files;
                        if (files) {
                            for (let i = 0; i < files.length; i++) {
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    this.imagePreviews.push({
                                        url: e.target.result,
                                        name: files[i].name
                                    });
                                };
                                reader.readAsDataURL(files[i]);
                            }
                        }
                    }
                }" class="space-y-3">
                    <label for="story_content" class="block text-sm font-bold text-slate-800">
                        Cerita & Latar Belakang Lengkap Program <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="story_content" 
                              name="story_content" 
                              rows="8" 
                              required 
                              class="w-full px-4 py-3 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700 text-slate-900">{{ old('story_content', $campaign->story_content) }}</textarea>

                    <!-- KELOLA GAMBAR DOKUMENTASI LATAR BELAKANG -->
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5">
                            <div>
                                <label for="story_images" class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                                    📷 Foto / Dokumentasi Latar Belakang Program
                                </label>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Unggah foto kondisi lapangan atau penerima manfaat (Bisa pilih banyak foto sekaligus, Maks. 2MB per foto)
                                </p>
                            </div>
                            <span class="text-[11px] font-semibold text-emerald-800 bg-emerald-100 px-2.5 py-0.5 rounded-lg self-start sm:self-auto">
                                Tampil di Kisah Lengkap
                            </span>
                        </div>

                        <!-- FOTO YANG SUDAH ADA -->
                        @if(!empty($campaign->story_images) && is_array($campaign->story_images) && count($campaign->story_images) > 0)
                            <div class="bg-white p-3 rounded-xl border border-slate-200">
                                <span class="text-xs font-bold text-slate-700 block mb-2">
                                    Foto Dokumentasi Saat Ini (Centang untuk menghapus):
                                </span>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    @foreach($campaign->story_images as $idx => $img)
                                        <div class="relative group rounded-xl overflow-hidden border border-slate-200 aspect-video bg-slate-100 shadow-2xs">
                                            <img src="{{ $img }}" class="w-full h-full object-cover">
                                            <label class="absolute inset-x-0 bottom-0 bg-slate-900/85 p-1 text-[11px] text-white flex items-center justify-center gap-1 cursor-pointer hover:bg-rose-700 transition">
                                                <input type="checkbox" name="remove_story_images[]" value="{{ $img }}" class="w-3.5 h-3.5 text-rose-600 rounded">
                                                <span>Hapus Foto</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- INPUT TAMBAH FOTO BARU -->
                        <div>
                            <label for="story_images" class="block text-xs font-semibold text-slate-700 mb-1">
                                Tambah Foto Baru:
                            </label>
                            <input type="file" 
                                   id="story_images" 
                                   name="story_images[]" 
                                   accept="image/jpeg,image/png,image/jpg,image/webp" 
                                   multiple 
                                   @change="previewFiles"
                                   class="w-full p-2.5 border border-slate-300 rounded-xl text-sm bg-white file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                        </div>

                        <!-- Preview Gambar Baru yang Dipilih -->
                        <div x-show="imagePreviews.length > 0" class="pt-2">
                            <span class="text-xs font-bold text-slate-700 block mb-2">
                                Pratinjau Foto Baru yang Dipilih (<span x-text="imagePreviews.length"></span> Foto):
                            </span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <template x-for="(img, idx) in imagePreviews" :key="idx">
                                    <div class="relative rounded-xl overflow-hidden border border-slate-200 bg-white aspect-video shadow-2xs">
                                        <img :src="img.url" class="w-full h-full object-cover">
                                        <div class="absolute inset-x-0 bottom-0 bg-slate-900/70 p-1 text-[10px] text-white truncate text-center" x-text="img.name"></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BANNER SAMPUL -->
                <div class="border-t border-slate-100 pt-5">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-3">Foto Sampul Program</h3>
                    
                    @if($campaign->banner_image)
                        <div class="mb-4 flex items-center space-x-4 p-3 bg-slate-50 rounded-xl border border-slate-200">
                            <img src="{{ $campaign->banner_image }}" alt="" class="w-24 h-16 object-cover rounded-lg">
                            <div class="text-xs text-slate-600">
                                <span class="font-bold block text-slate-800">Foto Sampul Saat Ini</span>
                                <span>Unggah berkas baru atau masukkan tautan URL baru di bawah jika ingin mengganti.</span>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="banner_image" class="block text-xs font-bold text-slate-700 mb-1">
                                Ganti Berkas Foto (JPG, PNG, WebP)
                            </label>
                            <input type="file" 
                                   id="banner_image" 
                                   name="banner_image" 
                                   accept="image/*"
                                   class="w-full p-2.5 border border-slate-300 rounded-xl text-sm file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                        </div>

                        <div>
                            <label for="banner_image_url" class="block text-xs font-bold text-slate-700 mb-1">
                                Atau Tautan URL Gambar
                            </label>
                            <input type="url" 
                                   id="banner_image_url" 
                                   name="banner_image_url" 
                                   value="{{ old('banner_image_url', str_starts_with($campaign->banner_image, 'http') ? $campaign->banner_image : '') }}"
                                   placeholder="https://..."
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-700">
                        </div>
                    </div>
                </div>

                <!-- OPSI TAMBAHAN & STATUS -->
                <div class="border-t border-slate-100 pt-5 grid grid-cols-1 sm:grid-cols-3 gap-5 items-center">
                    <div class="flex items-center space-x-2.5">
                        <input type="checkbox" 
                               id="is_urgent" 
                               name="is_urgent" 
                               value="1" 
                               {{ old('is_urgent', $campaign->is_urgent) ? 'checked' : '' }} 
                               class="w-5 h-5 text-rose-600 rounded border-slate-300 focus:ring-rose-500 cursor-pointer">
                        <label for="is_urgent" class="text-sm font-bold text-slate-800 cursor-pointer select-none">
                            Tandai Program Mendesak
                        </label>
                    </div>

                    <div class="flex items-center space-x-2.5">
                        <input type="checkbox" 
                               id="is_featured" 
                               name="is_featured" 
                               value="1" 
                               {{ old('is_featured', $campaign->is_featured) ? 'checked' : '' }} 
                               class="w-5 h-5 text-amber-600 rounded border-slate-300 focus:ring-amber-500 cursor-pointer">
                        <label for="is_featured" class="text-sm font-bold text-slate-800 cursor-pointer select-none">
                            Tampilkan di Unggulan Depan
                        </label>
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status Program</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm font-bold bg-white text-slate-800 focus:ring-2 focus:ring-emerald-700">
                            <option value="active" {{ old('status', $campaign->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="draft" {{ old('status', $campaign->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="completed" {{ old('status', $campaign->status) === 'completed' ? 'selected' : '' }}>Tercapai (Completed)</option>
                            <option value="closed" {{ old('status', $campaign->status) === 'closed' ? 'selected' : '' }}>Ditutup (Closed)</option>
                        </select>
                    </div>
                </div>

                <!-- SUBMIT BUTTON -->
                <div class="border-t border-slate-200 pt-6 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.campaigns.index') }}" class="px-5 py-3 border border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-100 transition text-sm">
                        Batal
                    </a>
                    <button type="submit" class="px-7 py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold rounded-xl transition shadow text-base cursor-pointer">
                        Simpan Perubahan →
                    </button>
                </div>
            </form>
        </div>

        <!-- ZONA BAHAYA / HAPUS PROGRAM -->
        <div class="bg-rose-50/70 border border-rose-200 rounded-2xl p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-base font-extrabold text-rose-900">Hapus Program Kampanye</h3>
                    <p class="text-xs text-rose-700 mt-1 max-w-xl leading-relaxed">
                        @if($campaign->donations()->count() > 0)
                            Program ini sudah memiliki data transaksi donasi masuk. Jika dihapus, sistem akan mengamankan data keuangan dengan otomatis mengubah status menjadi <strong>Ditutup (Closed)</strong>.
                        @else
                            Program ini belum memiliki transaksi donasi. Program dan berkas gambar sampul akan dihapus permanen dari basis data.
                        @endif
                    </p>
                </div>
                <div>
                    <form action="{{ route('admin.campaigns.destroy', $campaign->id) }}" method="POST" onsubmit="return confirm('{{ $campaign->donations()->count() > 0 ? "Program ini memiliki riwayat donasi. Menghapus program ini akan mengubah statusnya menjadi DITUTUP (Closed) demi menjaga arsip laporan keuangan. Lanjutkan?" : "Apakah Anda yakin ingin menghapus permanen program ini?" }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-xl transition shadow cursor-pointer">
                            Hapus Program Ini
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-layouts.admin>
