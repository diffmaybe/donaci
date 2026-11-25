<div>
    <!-- FITUR PENCARIAN PROGRAM DONASI -->
    <div class="mb-5 sm:mb-7">
        <div class="relative max-w-xl mx-auto">
            <div class="relative flex items-center">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Cari program donasi atau kebaikan..."
                       class="w-full pl-11 pr-10 py-3 bg-white border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 rounded-full text-xs sm:text-sm text-slate-800 placeholder-slate-400 font-medium transition shadow-xs">
                
                @if(!empty($search))
                    <button type="button" 
                            wire:click="$set('search', '')"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer"
                            title="Hapus pencarian">
                        <span class="w-5 h-5 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold">✕</span>
                    </button>
                @endif
            </div>

            <!-- Keterangan Status Filter / Search Aktif -->
            @if(!empty($search) || !empty($selectedCategory))
                <div class="mt-2 flex items-center justify-between text-xs text-slate-600 px-3">
                    <span class="font-medium">
                        Ditemukan <strong class="text-emerald-700">{{ $totalCount }}</strong> program
                        @if(!empty($search))
                            untuk "<span class="text-slate-900 font-bold">{{ $search }}</span>"
                        @endif
                        @if($selectedCategory === 'urgent')
                            kategori <strong class="text-rose-600 font-bold">Mendesak</strong>
                        @endif
                    </span>
                    <button type="button" 
                            wire:click="resetFilters" 
                            class="text-xs font-bold text-rose-600 hover:text-rose-800 transition cursor-pointer">
                        Reset ✕
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- MENU KATEGORI PROGRAM DONASI: ICON CIRCLE SEMPURNA & TITLE SIMPEL (ALA KITABISA) -->
    <div class="mb-6 sm:mb-8 bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-3.5 px-1">
            <h2 class="text-xs sm:text-sm font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-1.5">
                <span>Pilih Program Donasi</span>
            </h2>
            @if(!empty($selectedCategory))
                <button type="button" 
                        wire:click="$set('selectedCategory', '')"
                        class="text-[11px] font-bold text-emerald-700 hover:text-emerald-900 bg-emerald-50 px-2.5 py-0.5 rounded-full transition cursor-pointer">
                    Reset Kategori ✕
                </button>
            @endif
        </div>

        <!-- 2 Baris di HP (Grid 4 Kolom: Baris 1 isi 4, Baris 2 isi 3) - Bersih Tanpa Slide -->
        <div class="grid grid-cols-4 md:grid-cols-7 gap-y-4 gap-x-1.5 sm:gap-x-4 items-start justify-items-center">
            
            <!-- 1. SEMUA PROGRAM -->
            <button type="button"
                    wire:click="selectCategory('')"
                    class="flex flex-col items-center text-center group cursor-pointer w-full transition active:scale-95">
                <div class="flex items-center justify-center transition-all duration-200 {{ empty($selectedCategory) ? 'shadow-md ring-2 ring-emerald-600 ring-offset-2' : 'hover:scale-105' }}"
                     style="width: 48px; height: 48px; min-width: 48px; min-height: 48px; max-width: 48px; max-height: 48px; border-radius: 50% !important; background-color: {{ empty($selectedCategory) ? '#047857' : '#F1F5F9' }}; color: {{ empty($selectedCategory) ? '#FFFFFF' : '#047857' }};">
                    <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                </div>
                <span class="text-[11px] font-semibold mt-1.5 leading-tight text-center line-clamp-1 {{ empty($selectedCategory) ? 'text-emerald-800 font-extrabold' : 'text-slate-700 group-hover:text-emerald-800' }}">
                    Semua
                </span>
            </button>

            <!-- 2. KATEGORI KHUSUS: MENDESAK (URGENT) -->
            <button type="button"
                    wire:click="selectCategory('urgent')"
                    class="flex flex-col items-center text-center group cursor-pointer w-full transition active:scale-95">
                <div class="flex items-center justify-center transition-all duration-200 relative {{ $selectedCategory === 'urgent' ? 'shadow-md ring-2 ring-rose-500 ring-offset-2' : 'hover:scale-105' }}"
                     style="width: 48px; height: 48px; min-width: 48px; min-height: 48px; max-width: 48px; max-height: 48px; border-radius: 50% !important; background-color: {{ $selectedCategory === 'urgent' ? '#E11D48' : '#FFF1F2' }}; color: {{ $selectedCategory === 'urgent' ? '#FFFFFF' : '#E11D48' }}; border: 1px solid {{ $selectedCategory === 'urgent' ? '#E11D48' : '#FECDD3' }};">
                    <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                    @if($urgentCount > 0)
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-rose-600 text-white text-[9px] font-black rounded-full flex items-center justify-center border-2 border-white shadow-xs">
                            {{ $urgentCount }}
                        </span>
                    @endif
                </div>
                <span class="text-[11px] font-semibold mt-1.5 leading-tight text-center line-clamp-1 {{ $selectedCategory === 'urgent' ? 'text-rose-600 font-extrabold' : 'text-slate-700 group-hover:text-rose-600' }}">
                    Mendesak
                </span>
            </button>

            <!-- 3. KATEGORI PROGRAM LAINNYA -->
            @foreach($categories as $cat)
                @php
                    $isActive = $selectedCategory === $cat->slug;
                    // Label bersih ala Kitabisa
                    $shortLabel = match($cat->slug) {
                        'peduli-lansia' => 'Lansia',
                        'zakat' => 'Zakat',
                        'kesehatan' => 'Kesehatan',
                        'pendidikan-yatim' => 'Pendidikan',
                        'tanggap-bencana' => 'Bencana',
                        default => $cat->name
                    };
                @endphp
                <button type="button"
                        wire:click="selectCategory('{{ $cat->slug }}')"
                        class="flex flex-col items-center text-center group cursor-pointer w-full transition active:scale-95">
                    <div class="flex items-center justify-center transition-all duration-200 {{ $isActive ? 'shadow-md ring-2 ring-emerald-600 ring-offset-2' : 'hover:scale-105' }}"
                         style="width: 48px; height: 48px; min-width: 48px; min-height: 48px; max-width: 48px; max-height: 48px; border-radius: 50% !important; background-color: {{ $isActive ? '#047857' : '#F0FDF4' }}; color: {{ $isActive ? '#FFFFFF' : '#047857' }}; border: 1px solid {{ $isActive ? '#047857' : '#DCFCE7' }};">
                        @if($cat->slug === 'peduli-lansia' || $cat->icon === 'heart')
                            <!-- Ikon Peduli Lansia / Hati -->
                            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        @elseif($cat->slug === 'zakat' || $cat->icon === 'banknotes')
                            <!-- Ikon Zakat / Banknotes -->
                            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v8.25m0 0h.75a.75.75 0 01.75.75v.75m0 0h16.5m0 0h.75a.75.75 0 00.75-.75v-.75m0 0V6a.75.75 0 00-.75-.75H21m-18 0h18M6 12a6 6 0 1112 0 6 6 0 01-12 0z" />
                            </svg>
                        @elseif($cat->slug === 'kesehatan' || $cat->icon === 'shield-check')
                            <!-- Ikon Kesehatan / Medis -->
                            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @elseif($cat->slug === 'pendidikan-yatim' || $cat->icon === 'academic-cap')
                            <!-- Ikon Pendidikan Yatim / Toga -->
                            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-5.25 6.557q.508 1.488 1.258 2.875" />
                            </svg>
                        @elseif($cat->slug === 'tanggap-bencana' || $cat->icon === 'exclamation-triangle')
                            <!-- Ikon Tanggap Bencana -->
                            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        @else
                            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                            </svg>
                        @endif
                    </div>
                    <span class="text-[11px] font-semibold mt-1.5 leading-tight text-center line-clamp-1 {{ $isActive ? 'text-emerald-800 font-extrabold' : 'text-slate-700 group-hover:text-emerald-800' }}">
                        {{ $shortLabel }}
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- SEMUA PROGRAM DONASI (2 GRID ALA KITABISA: URGENT SELALU DI ATAS) -->
    <div>
        <div class="flex items-center justify-between mb-3 sm:mb-4 px-1">
            <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <span>Semua Program Donasi</span>
                @if($selectedCategory === 'urgent')
                    <span class="text-[10px] bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full font-bold">Mendesak</span>
                @endif
            </h3>
            <span class="text-[11px] sm:text-xs font-semibold text-slate-500">
                {{ min($campaigns->count(), $totalCount) }} dari {{ $totalCount }} Program
            </span>
        </div>

        @if($campaigns->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200/80 p-8 sm:p-12 text-center text-slate-600 shadow-xs">
                <div class="w-14 h-14 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-400">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="text-base font-extrabold text-slate-800">Program Tidak Ditemukan</h4>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                    @if(!empty($search))
                        Tidak ada program donasi aktif yang cocok dengan kata kunci "{{ $search }}".
                    @elseif($selectedCategory === 'urgent')
                        Saat ini belum ada program donasi dengan status mendesak.
                    @else
                        Belum ada program donasi aktif pada kategori yang dipilih.
                    @endif
                </p>
                <button type="button" 
                        wire:click="resetFilters" 
                        class="mt-4 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition cursor-pointer shadow-xs">
                    Lihat Semua Program
                </button>
            </div>
        @else
            <!-- GRID 2 KOLOM UNTUK SEMUA PROGRAM DONASI (CARD ALA KITABISA) -->
            <div class="grid grid-cols-2 gap-3 sm:gap-5">
                @foreach($campaigns as $campaign)
                    <a href="{{ route('campaign.show', $campaign->slug) }}" 
                       class="bg-white rounded-2xl border {{ $campaign->is_urgent ? 'border-rose-200 shadow-rose-900/5 hover:border-rose-300' : 'border-slate-200/80 hover:border-emerald-300' }} overflow-hidden shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between group cursor-pointer block no-underline text-inherit">
                        <div>
                            <!-- Foto Program -->
                            <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                                @if($campaign->banner_image)
                                    <img src="{{ $campaign->banner_image }}" 
                                         alt="{{ $campaign->title }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-tr from-emerald-100 to-teal-50 text-emerald-800 font-extrabold text-xs sm:text-base">
                                        {{ $campaign->category->name ?? 'Donaci' }}
                                    </div>
                                @endif

                                @if($campaign->is_urgent)
                                    <span class="absolute top-2 left-2 bg-rose-600 text-white text-[9px] sm:text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full shadow-xs flex items-center gap-0.5">
                                        <span>⚡</span>
                                        <span>Mendesak</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Konten Ringkas -->
                            <div class="p-3 sm:p-4">
                                <!-- Verified Institution / Category Badge -->
                                <div class="flex items-center gap-1 text-[10px] sm:text-[11px] font-semibold text-emerald-700 uppercase tracking-wide truncate">
                                    <span class="truncate">{{ $campaign->category->name ?? 'Kebaikan' }}</span>
                                    <svg class="w-3 h-3 text-emerald-600 fill-current shrink-0" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                    </svg>
                                </div>

                                <!-- Judul Program -->
                                <h4 class="text-xs sm:text-sm font-bold text-slate-900 mt-1 line-clamp-2 leading-snug group-hover:text-emerald-700 transition">
                                    {{ $campaign->title }}
                                </h4>

                                <!-- Slim Progress Bar -->
                                <div class="mt-2.5 sm:mt-3">
                                    <div class="w-full bg-slate-100 rounded-full h-1.5 sm:h-2 overflow-hidden">
                                        <div class="{{ $campaign->is_urgent ? 'bg-rose-500' : 'bg-emerald-600' }} h-full rounded-full transition-all duration-500" style="width: {{ min($campaign->progress_percentage, 100) }}%"></div>
                                    </div>

                                    <!-- Kitabisa Stats Grid: Terkumpul vs Sisa Hari -->
                                    <div class="flex justify-between items-end mt-2 pt-0.5">
                                        <div>
                                            <span class="block text-[9px] sm:text-[10px] text-slate-400 font-medium">Terkumpul</span>
                                            <span class="block text-[11px] sm:text-xs md:text-sm font-black {{ $campaign->is_urgent ? 'text-rose-600' : 'text-slate-900' }} leading-tight">
                                                Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <div class="text-right">
                                            <span class="block text-[9px] sm:text-[10px] text-slate-400 font-medium">Sisa hari</span>
                                            <span class="block text-[10px] sm:text-xs font-bold text-slate-600 leading-tight">
                                                {{ $campaign->days_left !== null ? $campaign->days_left . ' hari' : '∞' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Aksi Bawah (Full-Width Donasi ala Kitabisa) -->
                        <div class="p-3 sm:p-4 pt-0">
                            <span class="block w-full py-2 sm:py-2.5 {{ $campaign->is_urgent ? 'bg-rose-600 group-hover:bg-rose-700' : 'bg-emerald-700 group-hover:bg-emerald-800' }} text-white font-bold text-center text-xs sm:text-sm rounded-xl transition duration-150 shadow-xs">
                                Donasi
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- TOMBOL LOAD MORE (MEMUAT 6 PROGRAM LAGI) -->
            @if($hasMore)
                <div class="mt-7 sm:mt-9 text-center">
                    <button type="button" 
                            wire:click="loadMore"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center space-x-2 px-6 sm:px-8 py-3 bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 font-extrabold text-xs sm:text-sm rounded-full shadow-xs hover:shadow-sm transition cursor-pointer">
                        <span wire:loading.remove wire:target="loadMore" class="flex items-center space-x-1.5">
                            <span>Muat Lebih Banyak Program</span>
                            <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </span>
                        <span wire:loading wire:target="loadMore" class="inline-flex items-center space-x-2">
                            <svg class="animate-spin h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-emerald-700">Memuat 6 Program Lagi...</span>
                        </span>
                    </button>
                    <p class="text-[11px] text-slate-400 mt-1.5">
                        Menampilkan {{ min($campaigns->count(), $totalCount) }} dari {{ $totalCount }} program
                    </p>
                </div>
            @else
                <div class="mt-7 text-center text-xs text-slate-400 font-medium">
                    ✓ Semua program donasi aktif telah ditampilkan
                </div>
            @endif
        @endif
    </div>
</div>
