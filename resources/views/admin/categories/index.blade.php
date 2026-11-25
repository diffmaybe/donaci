<x-layouts.admin title="Kelola Kategori Program — Donaci Admin" headerTitle="Manajemen Kategori Program Donasi">
    <div class="space-y-6" x-data="{ 
        showCreateModal: false, 
        showEditModal: false, 
        editId: null, 
        editName: '', 
        editIcon: 'tag', 
        editDescription: '', 
        editActive: true, 
        openEdit(cat) {
            this.editId = cat.id;
            this.editName = cat.name || '';
            this.editIcon = cat.icon || 'tag';
            this.editDescription = cat.description || '';
            this.editActive = Boolean(cat.is_active);
            this.showEditModal = true;
        }
    }">
        
        <!-- HEADER & TOMBOL TAMBAH -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kategori Program Donasi</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola kategori untuk mengelompokkan program penggalangan dana dan kampanye kebaikan</p>
            </div>
            <div>
                <button type="button" 
                        @click="showCreateModal = true"
                        class="inline-flex items-center space-x-2 px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 active:bg-emerald-950 text-white font-bold text-sm rounded-xl transition shadow cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Kategori Baru</span>
                </button>
            </div>
        </div>

        <!-- SUB-NAVIGASI TABS (PROGRAM & KATEGORI) -->
        <div class="flex items-center space-x-2 border-b border-slate-200 pb-3">
            <a href="{{ route('admin.campaigns.index') }}" 
               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-extrabold transition bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border border-slate-200">
                📋 Daftar Program Kampanye
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-extrabold transition bg-emerald-800 text-white shadow-xs">
                🏷 Kategori Program
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border-2 border-emerald-300 rounded-2xl text-emerald-900 flex items-center space-x-3 shadow-xs">
                <span class="text-lg font-bold">✓</span>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-rose-50 border-2 border-rose-300 rounded-2xl text-rose-900 flex items-center space-x-3 shadow-xs">
                <span class="text-lg font-bold">⚠</span>
                <span class="text-sm font-bold">{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-50 border-2 border-rose-300 rounded-2xl text-rose-900 space-y-1 shadow-xs">
                <span class="text-sm font-bold block">Terdapat kesalahan pengisian data:</span>
                <ul class="list-disc list-inside text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- STATS CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Kategori</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $totalCategories }}</div>
                <div class="text-xs text-slate-400 mt-0.5">Semua kategori terdaftar</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori Aktif</div>
                <div class="text-2xl font-black text-emerald-700 mt-1">{{ $activeCategories }}</div>
                <div class="text-xs text-emerald-600 mt-0.5">Muncul di pilihan form & filter</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori Nonaktif</div>
                <div class="text-2xl font-black text-slate-400 mt-1">{{ $totalCategories - $activeCategories }}</div>
                <div class="text-xs text-slate-400 mt-0.5">Disembunyikan sementara</div>
            </div>
        </div>

        <!-- DAFTAR KATEGORI -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="py-4 px-5 w-16 text-center">No</th>
                            <th class="py-4 px-5">Nama Kategori & Slug</th>
                            <th class="py-4 px-5">Deskripsi</th>
                            <th class="py-4 px-5 text-center">Jumlah Program</th>
                            <th class="py-4 px-5 text-center">Status</th>
                            <th class="py-4 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($categories as $index => $category)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-5 text-center font-bold text-slate-400">
                                    {{ $categories->firstItem() + $index }}
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-800 font-bold shrink-0">
                                            @if($category->icon === 'heart')
                                                ♥
                                            @elseif($category->icon === 'academic-cap')
                                                🎓
                                            @elseif($category->icon === 'shield-check')
                                                🛡
                                            @elseif($category->icon === 'banknotes')
                                                💵
                                            @elseif($category->icon === 'exclamation-triangle')
                                                ⚡
                                            @elseif($category->icon === 'building')
                                                🕌
                                            @else
                                                🏷
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-slate-900 text-sm">
                                                {{ $category->name }}
                                            </div>
                                            <div class="text-xs text-slate-400 font-mono mt-0.5">
                                                slug: {{ $category->slug }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-5 text-slate-600 max-w-xs">
                                    <span class="line-clamp-2 text-xs leading-relaxed">
                                        {{ $category->description ?: '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if($category->campaigns_count > 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-blue-50 text-blue-800 border border-blue-200">
                                            {{ $category->campaigns_count }} Program
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                                            0 Program
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if($category->is_active)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            ● Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500">
                                            ○ Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <button type="button" 
                                                @click="openEdit({{ json_encode($category) }})"
                                                class="px-2.5 py-1 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition cursor-pointer"
                                                title="Edit Kategori">
                                            Edit
                                        </button>

                                        @if($category->campaigns_count == 0)
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ addslashes($category->name) }}\'?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="px-2.5 py-1 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition cursor-pointer"
                                                        title="Hapus Kategori">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" 
                                                    disabled
                                                    title="Tidak dapat dihapus karena masih digunakan oleh {{ $category->campaigns_count }} program"
                                                    class="px-2.5 py-1 text-xs font-bold text-slate-400 bg-slate-50 border border-slate-200 rounded-lg cursor-not-allowed opacity-60">
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <div class="text-3xl mb-2">🏷</div>
                                    <div class="text-sm font-bold text-slate-600">Belum ada kategori yang dibuat</div>
                                    <div class="text-xs text-slate-400 mt-1">Klik tombol 'Tambah Kategori Baru' di atas untuk menambahkan kategori program pertama Anda.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($categories->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>

        <!-- MODAL TAMBAH KATEGORI BARU -->
        <div x-cloak x-show="showCreateModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5" role="dialog" aria-modal="true">
            <div x-show="showCreateModal" 
                 x-transition:enter="transition ease-out duration-200" 
                 x-transition:enter-start="opacity-0 scale-95" 
                 x-transition:enter-end="opacity-100 scale-100" 
                 @click.away="showCreateModal = false"
                 class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden">
                
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Tambah Kategori Baru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Buat kategori baru untuk mengelompokkan program donasi</p>
                    </div>
                    <button type="button" @click="showCreateModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form action="{{ route('admin.categories.store') }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Nama Kategori <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               required 
                               placeholder="Contoh: Pendidikan Santri & Tahfidz" 
                               class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-700 bg-white">
                        <p class="text-[11px] text-slate-400 mt-1">Slug URL akan dibuat secara otomatis dari nama kategori.</p>
                    </div>

                    <div>
                        <label for="icon" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Pilihan Ikon
                        </label>
                        <select id="icon" name="icon" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-700 bg-white">
                            <option value="tag">🏷 Tag / Umum</option>
                            <option value="heart">♥ Peduli / Kemanusiaan</option>
                            <option value="academic-cap">🎓 Pendidikan / Beasiswa</option>
                            <option value="shield-check">🛡 Kesehatan & Pengobatan</option>
                            <option value="banknotes">💵 Zakat & Finansial</option>
                            <option value="exclamation-triangle">⚡ Tanggap Bencana & Darurat</option>
                            <option value="building">🕌 Sarana / Masjid</option>
                        </select>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Deskripsi Kategori (Opsional)
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="3" 
                                  placeholder="Jelaskan ringkas mengenai tujuan atau fokus program kategori ini..."
                                  class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm font-medium text-slate-900 focus:ring-2 focus:ring-emerald-700 bg-white"></textarea>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center space-x-2.5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-emerald-700 rounded border-slate-300 focus:ring-emerald-600">
                            <span class="text-sm font-bold text-slate-800">Aktifkan Kategori Langsung</span>
                        </label>
                        <p class="text-[11px] text-slate-400 ml-6 mt-0.5">Kategori aktif dapat langsung dipilih saat membuat atau mengedit program donasi.</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                        <button type="button" @click="showCreateModal = false" class="px-4 py-2 border border-slate-300 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white rounded-xl text-sm font-bold transition shadow cursor-pointer">
                            Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT KATEGORI -->
        <div x-cloak x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5" role="dialog" aria-modal="true">
            <div x-show="showEditModal" 
                 x-transition:enter="transition ease-out duration-200" 
                 x-transition:enter-start="opacity-0 scale-95" 
                 x-transition:enter-end="opacity-100 scale-100" 
                 @click.away="showEditModal = false"
                 class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden">
                
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Edit Kategori Program</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi atau status kategori</p>
                    </div>
                    <button type="button" @click="showEditModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form :action="'{{ url('/admin/categories') }}/' + editId" method="POST" class="p-5 space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="edit_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Nama Kategori <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" 
                               id="edit_name" 
                               name="name" 
                               x-model="editName" 
                               required 
                               class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-700 bg-white">
                    </div>

                    <div>
                        <label for="edit_icon" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Pilihan Ikon
                        </label>
                        <select id="edit_icon" name="icon" x-model="editIcon" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-700 bg-white">
                            <option value="tag">🏷 Tag / Umum</option>
                            <option value="heart">♥ Peduli / Kemanusiaan</option>
                            <option value="academic-cap">🎓 Pendidikan / Beasiswa</option>
                            <option value="shield-check">🛡 Kesehatan & Pengobatan</option>
                            <option value="banknotes">💵 Zakat & Finansial</option>
                            <option value="exclamation-triangle">⚡ Tanggap Bencana & Darurat</option>
                            <option value="building">🕌 Sarana / Masjid</option>
                        </select>
                    </div>

                    <div>
                        <label for="edit_description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Deskripsi Kategori (Opsional)
                        </label>
                        <textarea id="edit_description" 
                                  name="description" 
                                  x-model="editDescription" 
                                  rows="3" 
                                  class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm font-medium text-slate-900 focus:ring-2 focus:ring-emerald-700 bg-white"></textarea>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center space-x-2.5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="editActive" class="w-4 h-4 text-emerald-700 rounded border-slate-300 focus:ring-emerald-600">
                            <span class="text-sm font-bold text-slate-800">Status Aktif</span>
                        </label>
                        <p class="text-[11px] text-slate-400 ml-6 mt-0.5">Nonaktifkan jika tidak ingin kategori ini muncul di opsi pilihan program baru.</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 border border-slate-300 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white rounded-xl text-sm font-bold transition shadow cursor-pointer">
                            Perbarui Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.admin>
