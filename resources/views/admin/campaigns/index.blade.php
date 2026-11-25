<x-layouts.admin title="Kelola Program Kampanye — Donaci Admin" headerTitle="Manajemen Program Donasi">
    <div class="space-y-6">
        
        <!-- HEADER & TOMBOL TAMBAH -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Program Kampanye</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola seluruh program penggalangan dana internal yayasan</p>
            </div>
            <div>
                <a href="{{ route('admin.campaigns.create') }}" 
                   class="inline-flex items-center space-x-2 px-5 py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-sm rounded-xl transition shadow">
                    <span class="text-lg leading-none">+</span>
                    <span>Buat Program Baru</span>
                </a>
            </div>
        </div>

        <!-- SUB-NAVIGASI TABS (PROGRAM & KATEGORI) -->
        <div class="flex items-center space-x-2 border-b border-slate-200 pb-3">
            <a href="{{ route('admin.campaigns.index') }}" 
               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-extrabold transition bg-emerald-800 text-white shadow-xs">
                📋 Daftar Program Kampanye
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-extrabold transition bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border border-slate-200">
                🏷 Kategori Program
            </a>
        </div>

        <!-- STATISTIK RINGKAS PROGRAM -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase">Total Seluruh Program</span>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalCampaigns }} Program</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase">Program Sedang Berjalan (Aktif)</span>
                <div class="text-2xl font-extrabold text-emerald-800 mt-1">{{ $activeCampaigns }} Program</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase">Total Dana Terkumpul</span>
                <div class="text-2xl font-extrabold text-emerald-900 mt-1">Rp {{ number_format($totalCollected, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <form action="{{ route('admin.campaigns.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-3 items-end">
                <div>
                    <label for="search" class="block text-xs font-bold text-slate-700 mb-1">Cari Judul Program</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Ketik judul kampanye..."
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                    <select id="category_id" name="category_id" class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl font-medium bg-white focus:ring-2 focus:ring-emerald-700">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                    <select id="status" name="status" class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl font-medium bg-white focus:ring-2 focus:ring-emerald-700">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Tercapai (Completed)</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Ditutup (Closed)</option>
                    </select>
                </div>

                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 py-2 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm rounded-xl transition cursor-pointer">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'category_id', 'status']))
                        <a href="{{ route('admin.campaigns.index') }}" class="py-2 px-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm rounded-xl transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- TABEL DAFTAR KAMPANYE -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="py-4 px-4">Program & Banner</th>
                            <th class="py-4 px-4">Kategori</th>
                            <th class="py-4 px-4">Target & Terkumpul</th>
                            <th class="py-4 px-4 text-center">Donatur</th>
                            <th class="py-4 px-4 text-center">Status</th>
                            <th class="py-4 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($campaigns as $camp)
                            <tr class="hover:bg-slate-50 transition">
                                <!-- Banner & Judul -->
                                <td class="py-4 px-4">
                                    <div class="flex items-center space-x-3.5 max-w-md">
                                        <div class="w-16 h-12 rounded-lg bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                            @if($camp->banner_image)
                                                <img src="{{ $camp->banner_image }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center font-bold text-xs text-slate-400">No Img</div>
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.campaigns.edit', $camp->id) }}" class="font-extrabold text-slate-900 hover:text-emerald-800 line-clamp-2 leading-snug">
                                                {{ $camp->title }}
                                            </a>
                                            <div class="flex items-center space-x-2 mt-1">
                                                @if($camp->is_urgent)
                                                    <span class="text-[10px] bg-rose-100 text-rose-800 font-extrabold px-1.5 py-0.5 rounded">Mendesak</span>
                                                @endif
                                                @if($camp->is_featured)
                                                    <span class="text-[10px] bg-amber-100 text-amber-800 font-extrabold px-1.5 py-0.5 rounded">Unggulan</span>
                                                @endif
                                                <span class="text-[11px] text-slate-400">
                                                    @if($camp->days_left !== null)
                                                        @if($camp->days_left > 0)
                                                            {{ $camp->days_left }} hari lagi
                                                        @else
                                                            <span class="text-rose-600 font-bold">Waktu Habis</span>
                                                        @endif
                                                    @else
                                                        Tanpa batas
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Kategori -->
                                <td class="py-4 px-4 whitespace-nowrap text-xs font-bold text-slate-600">
                                    {{ $camp->category->name }}
                                </td>

                                <!-- Target & Terkumpul -->
                                <td class="py-4 px-4 min-w-[160px]">
                                    <div class="flex justify-between text-xs mb-1 font-bold">
                                        <span class="text-emerald-800">Rp {{ number_format($camp->collected_amount, 0, ',', '.') }}</span>
                                        <span class="text-slate-500">{{ $camp->progress_percentage }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200">
                                        <div class="bg-emerald-700 h-2 rounded-full" style="width: {{ $camp->progress_percentage }}%"></div>
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-1">
                                        Target: Rp {{ number_format($camp->target_amount, 0, ',', '.') }}
                                    </div>
                                </td>

                                <!-- Donatur Count -->
                                <td class="py-4 px-4 text-center font-bold text-slate-700 whitespace-nowrap">
                                    {{ $camp->donor_count }} orang
                                </td>

                                <!-- Status Badge -->
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    @if($camp->status === 'active')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                                    @elseif($camp->status === 'draft')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-700">Draft</span>
                                    @elseif($camp->status === 'completed')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">Tercapai</span>
                                    @elseif($camp->status === 'closed')
                                        @if($camp->isExpired())
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300" title="Ditutup otomatis karena melewati batas waktu">Ditutup (Kedaluwarsa)</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Ditutup</span>
                                        @endif
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <a href="{{ route('admin.campaigns.edit', $camp->id) }}" 
                                           class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg transition"
                                           title="Edit Program">
                                            Edit
                                        </a>

                                        <a href="{{ route('campaign.show', $camp->slug) }}" target="_blank"
                                           class="px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs rounded-lg border border-emerald-200 transition"
                                           title="Pratinjau Halaman">
                                            Lihat ↗
                                        </a>

                                        <form action="{{ route('admin.campaigns.destroy', $camp->id) }}" method="POST" onsubmit="return confirm('{{ $camp->donations_count > 0 ? "Program ini memiliki {$camp->donations_count} riwayat donasi. Demi integritas arsip keuangan, menghapus program ini akan mengubah statusnya menjadi DITUTUP (Closed). Lanjutkan?" : "Apakah Anda yakin ingin menghapus permanen program ini?" }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 text-rose-600 hover:text-rose-800 hover:bg-rose-50 font-bold text-xs rounded-lg transition cursor-pointer" title="{{ $camp->donations_count > 0 ? 'Tutup Program (Aman)' : 'Hapus Permanen' }}">
                                                Tutup
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    Belum ada data program kampanye yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $campaigns->links() }}
            </div>
        </div>

    </div>
</x-layouts.admin>
