<x-layouts.admin title="Kelola Banner Slider — Donaci Admin" headerTitle="Manajemen Banner Foto Slider">
    <div class="space-y-6" x-data="{ 
        showCreateModal: false, 
        showEditModal: false, 
        editId: null, 
        editTitle: '', 
        editLink: '', 
        editOrder: 0, 
        editActive: true, 
        editImagePreview: '',
        openEdit(slider) {
            this.editId = slider.id;
            this.editTitle = slider.title || '';
            this.editLink = slider.link_url || '';
            this.editOrder = slider.order || 0;
            this.editActive = Boolean(slider.is_active);
            this.editImagePreview = slider.image_url;
            this.showEditModal = true;
        }
    }">
        
        <!-- HEADER & TOMBOL TAMBAH -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Banner Foto Slider Beranda</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola foto-foto promosi atau banner kegiatan yang tampil bergeser di halaman depan (Home)</p>
            </div>
            <div>
                <button type="button" 
                        @click="showCreateModal = true"
                        class="inline-flex items-center space-x-2 px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-sm rounded-xl transition shadow cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Banner Baru</span>
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border-2 border-emerald-300 rounded-2xl text-emerald-900 flex items-center space-x-3 shadow-xs">
                <span class="text-lg font-bold">✓</span>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-50 border-2 border-rose-300 rounded-2xl text-rose-900 space-y-1 shadow-xs">
                <span class="text-sm font-bold block">Terdapat kesalahan:</span>
                <ul class="list-disc list-inside text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- DAFTAR SLIDER -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="py-4 px-4 w-16 text-center">Urutan</th>
                            <th class="py-4 px-4 w-48">Foto Banner</th>
                            <th class="py-4 px-4">Judul & Tautan</th>
                            <th class="py-4 px-4 text-center">Status</th>
                            <th class="py-4 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($sliders as $slider)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-4 text-center font-bold text-slate-500">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 font-mono text-xs">
                                        {{ $slider->order }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="w-40 h-20 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shadow-xs relative group">
                                        <img src="{{ asset($slider->image) }}" alt="{{ $slider->title ?? 'Banner' }}" class="w-full h-full object-cover">
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-extrabold text-slate-900 text-sm">
                                        {{ $slider->title ?: '(Tanpa Judul)' }}
                                    </div>
                                    @if($slider->link_url)
                                        <a href="{{ $slider->link_url }}" target="_blank" class="text-xs text-emerald-700 hover:underline mt-0.5 inline-flex items-center gap-1">
                                            <span>🔗 {{ Str::limit($slider->link_url, 45) }}</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400 mt-0.5 block">Hanya tampilan foto</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @if($slider->is_active)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            ● Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                            ○ Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <button type="button" 
                                                @click="openEdit({
                                                    id: {{ $slider->id }},
                                                    title: '{{ addslashes($slider->title ?? '') }}',
                                                    link_url: '{{ addslashes($slider->link_url ?? '') }}',
                                                    order: {{ $slider->order }},
                                                    is_active: {{ $slider->is_active ? 1 : 0 }},
                                                    image_url: '{{ asset($slider->image) }}'
                                                })"
                                                class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg transition cursor-pointer">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus banner ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-lg transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400">
                                    Belum ada banner slider. Klik tombol <strong>Tambah Banner Baru</strong> di atas untuk mengunggah foto slider pertama Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($sliders->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $sliders->links() }}
                </div>
            @endif
        </div>

        <!-- MODAL TAMBAH BANNER -->
        <div x-show="showCreateModal" 
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-slate-200"
                 @click.away="showCreateModal = false">
                
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <h3 class="text-lg font-extrabold text-slate-900">Tambah Banner Foto Slider</h3>
                    <button type="button" @click="showCreateModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 cursor-pointer">
                        ✕
                    </button>
                </div>

                <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Foto Banner <span class="text-rose-500">*</span></label>
                        <input type="file" 
                               name="image" 
                               required 
                               accept="image/*"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-800 file:text-white hover:file:bg-emerald-900 file:cursor-pointer border border-slate-300 rounded-xl cursor-pointer bg-white">
                        <span class="text-[11px] text-slate-400 mt-1 block">Rekomendasi ukuran gambar: 650 x 350 px (rasio landscape)</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Keterangan (Opsional)</label>
                        <input type="text" 
                               name="title" 
                               placeholder="Contoh: Salurkan Donasi Terbaik untuk Lansia Dhuafa" 
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tautan URL saat Diklik (Opsional)</label>
                        <input type="text" 
                               name="link_url" 
                               placeholder="Contoh: /program/bantu-makanan-bergizi atau https://..." 
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                            <input type="number" 
                                   name="order" 
                                   value="0" 
                                   class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="inline-flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-emerald-700 rounded border-slate-300 focus:ring-emerald-600">
                                <span class="text-xs font-bold text-slate-700">Tampilkan Banner (Aktif)</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end space-x-2 border-t border-slate-100">
                        <button type="button" @click="showCreateModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl transition shadow cursor-pointer">
                            Simpan Banner
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT BANNER -->
        <div x-show="showEditModal" 
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-slate-200"
                 @click.away="showEditModal = false">
                
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <h3 class="text-lg font-extrabold text-slate-900">Edit Banner Foto Slider</h3>
                    <button type="button" @click="showEditModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 cursor-pointer">
                        ✕
                    </button>
                </div>

                <form :action="'/admin/sliders/' + editId" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div x-show="editImagePreview" class="mb-3">
                        <span class="text-xs font-bold text-slate-600 block mb-1">Foto Saat Ini:</span>
                        <img :src="editImagePreview" alt="Preview" class="w-full h-32 object-cover rounded-xl border border-slate-200">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto Banner (Opsional)</label>
                        <input type="file" 
                               name="image" 
                               accept="image/*"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-800 file:text-white hover:file:bg-emerald-900 file:cursor-pointer border border-slate-300 rounded-xl cursor-pointer bg-white">
                        <span class="text-[11px] text-slate-400 mt-1 block">Biarkan kosong jika tidak ingin mengubah foto</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Keterangan (Opsional)</label>
                        <input type="text" 
                               name="title" 
                               x-model="editTitle"
                               placeholder="Contoh: Salurkan Donasi Terbaik untuk Lansia Dhuafa" 
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tautan URL saat Diklik (Opsional)</label>
                        <input type="text" 
                               name="link_url" 
                               x-model="editLink"
                               placeholder="Contoh: /program/bantu-makanan-bergizi atau https://..." 
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                            <input type="number" 
                                   name="order" 
                                   x-model="editOrder"
                                   class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="inline-flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" :checked="editActive" class="w-4 h-4 text-emerald-700 rounded border-slate-300 focus:ring-emerald-600">
                                <span class="text-xs font-bold text-slate-700">Tampilkan Banner (Aktif)</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end space-x-2 border-t border-slate-100">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl transition shadow cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.admin>
