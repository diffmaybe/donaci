<x-layouts.app title="Donaci — Beranda Donasi Lembaga">
    <!-- HERO STATISTIK LEMBAGA: RINGKAS DI MOBILE, MEWAH DI DESKTOP -->
    <div class="bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 rounded-2xl sm:rounded-3xl p-4 sm:p-7 md:p-10 text-white shadow-xl mb-6 sm:mb-8 md:mb-10">
        <div class="max-w-3xl">
            <span class="inline-block bg-emerald-700/80 text-emerald-100 text-[11px] sm:text-xs md:text-sm font-bold px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full uppercase tracking-wider mb-2 sm:mb-3">
                Lembaga Resmi & Terpercaya
            </span>
            <h1 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold tracking-tight leading-snug sm:leading-tight">
                {{ $institutionTagline }}
            </h1>
            <p class="mt-1.5 sm:mt-3 text-xs sm:text-base md:text-xl text-emerald-100/90 leading-relaxed font-normal line-clamp-2 sm:line-clamp-none">
                Setiap donasi Anda langsung disalurkan ke penerima manfaat tanpa potongan biaya perantara aplikasi.
            </p>
        </div>

        <!-- STATISTIK MOBILE (COMPACT & HEMAT RUANG VERTIKAL) -->
        <div class="block sm:hidden mt-3.5 pt-3 border-t border-emerald-700/60">
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-2.5 px-3 border border-white/15 flex items-center justify-between gap-2 mb-2">
                <span class="text-xs text-emerald-200 font-bold uppercase tracking-wider">Total Donasi Terkumpul</span>
                <span class="text-base font-black text-white">Rp {{ number_format($totalCollected, 0, ',', '.') }}</span>
            </div>
            <div class="grid grid-cols-2 gap-2 text-center">
                <div class="bg-white/10 backdrop-blur-md rounded-xl p-2 border border-white/15">
                    <div class="text-[10px] text-emerald-300 font-bold uppercase tracking-wider">Donasi Tersalurkan</div>
                    <div class="text-sm font-black text-white mt-0.5">
                        {{ number_format($totalDonors, 0, ',', '.') }} <span class="text-xs font-semibold text-emerald-200">Kali</span>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-xl p-2 border border-white/15">
                    <div class="text-[10px] text-emerald-300 font-bold uppercase tracking-wider">Program Kebaikan</div>
                    <div class="text-sm font-black text-white mt-0.5">
                        {{ $totalPrograms }} <span class="text-xs font-semibold text-emerald-200">Program</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATISTIK TABLET & DESKTOP (3 KOLOM LEGA & LEBIH BESAR) -->
        <div class="hidden sm:grid sm:grid-cols-3 gap-4 mt-8 pt-8 border-t border-emerald-700/70">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 md:p-5 border border-white/15">
                <div class="text-emerald-300 text-sm font-bold uppercase tracking-wider">Total Donasi Terkumpul</div>
                <div class="text-2xl md:text-3xl font-extrabold text-white mt-1">
                    Rp {{ number_format($totalCollected, 0, ',', '.') }}
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 md:p-5 border border-white/15">
                <div class="text-emerald-300 text-sm font-bold uppercase tracking-wider">Donasi Tersalurkan</div>
                <div class="text-2xl md:text-3xl font-extrabold text-white mt-1">
                    {{ number_format($totalDonors, 0, ',', '.') }} <span class="text-base font-semibold text-emerald-200">Kali</span>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 md:p-5 border border-white/15">
                <div class="text-emerald-300 text-sm font-bold uppercase tracking-wider">Program Kebaikan</div>
                <div class="text-2xl md:text-3xl font-extrabold text-white mt-1">
                    {{ $totalPrograms }} <span class="text-base font-semibold text-emerald-200">Program</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER KATEGORI (HORIZONTAL SCROLLABLE: TOUCH, MOUSE WHEEL & DRAG) -->
    <div class="mb-8" x-data="{
        canScrollLeft: false,
        canScrollRight: true,
        isDown: false,
        startX: 0,
        scrollLeftPos: 0,
        scroll(direction) {
            const container = this.$refs.catScroll;
            const distance = direction === 'left' ? -260 : 260;
            container.scrollBy({ left: distance, behavior: 'smooth' });
        },
        updateScroll() {
            const el = this.$refs.catScroll;
            if (!el) return;
            this.canScrollLeft = el.scrollLeft > 10;
            this.canScrollRight = el.scrollLeft < (el.scrollWidth - el.clientWidth - 10);
        },
        handleWheel(e) {
            const el = this.$refs.catScroll;
            if (!el) return;
            const delta = Math.abs(e.deltaY) > Math.abs(e.deltaX) ? e.deltaY : e.deltaX;
            if (delta === 0) return;

            // Jika masih bisa digulir ke samping, arahkan scroll roda mouse ke horizontal
            const canScroll = (delta > 0 && this.canScrollRight) || (delta < 0 && this.canScrollLeft);
            if (canScroll) {
                e.preventDefault();
                el.scrollLeft += delta;
                this.updateScroll();
            }
        },
        startDrag(e) {
            this.isDown = true;
            this.startX = e.pageX - this.$refs.catScroll.offsetLeft;
            this.scrollLeftPos = this.$refs.catScroll.scrollLeft;
        },
        stopDrag() {
            this.isDown = false;
        },
        doDrag(e) {
            if (!this.isDown) return;
            const x = e.pageX - this.$refs.catScroll.offsetLeft;
            const walk = (x - this.startX) * 1.5;
            this.$refs.catScroll.scrollLeft = this.scrollLeftPos - walk;
            this.updateScroll();
        }
    }" x-init="$nextTick(() => updateScroll())">
        <div class="flex items-center justify-between gap-3 mb-2 sm:mb-3">
            <div>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Pilih Program Donasi
                </h2>
            </div>

            <!-- Tombol Navigasi Panah Kiri & Kanan (Desktop, Tablet & Touch) -->
            <div class="flex items-center gap-1.5 shrink-0">
                @if($selectedCategory)
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition mr-1 border border-slate-200"
                       title="Tampilkan semua program">
                        <span>Reset</span>
                        <span>✕</span>
                    </a>
                @endif
                <button type="button" 
                        @click="scroll('left')" 
                        :disabled="!canScrollLeft"
                        :class="canScrollLeft ? 'bg-white text-slate-800 border-slate-300 hover:bg-slate-100 shadow-xs cursor-pointer' : 'bg-slate-100 text-slate-300 border-slate-200 opacity-40 cursor-not-allowed'"
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border-2 flex items-center justify-center transition shrink-0" 
                        aria-label="Geser ke kiri" title="Geser ke kiri">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 stroke-current stroke-3" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button type="button" 
                        @click="scroll('right')" 
                        :disabled="!canScrollRight"
                        :class="canScrollRight ? 'bg-white text-slate-800 border-slate-300 hover:bg-slate-100 shadow-xs cursor-pointer' : 'bg-slate-100 text-slate-300 border-slate-200 opacity-40 cursor-not-allowed'"
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border-2 flex items-center justify-center transition shrink-0" 
                        aria-label="Geser ke kanan" title="Geser ke kanan">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 stroke-current stroke-3" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Jalur Tombol Kategori: Bisa di-scroll dengan Roda Mouse, Touch, Drag, & Panah -->
        <div class="relative">
            <div x-ref="catScroll" 
                 @wheel="handleWheel($event)"
                 @scroll.passive="updateScroll()"
                 @mousedown="startDrag($event)"
                 @mouseleave="stopDrag()"
                 @mouseup="stopDrag()"
                 @mousemove="doDrag($event)"
                 class="flex items-center gap-2 sm:gap-3 overflow-x-auto scroll-smooth py-1.5 sm:py-2 px-1 snap-x snap-mandatory cursor-grab active:cursor-grabbing select-none"
                 style="-webkit-overflow-scrolling: touch; scrollbar-width: none; -ms-overflow-style: none;">
                
                <a href="{{ route('home') }}" 
                   @if(!$selectedCategory) x-init="$el.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' })" @endif
                   class="shrink-0 snap-start inline-flex items-center gap-1.5 sm:gap-2 px-3.5 py-2 sm:px-5 sm:py-3 rounded-xl sm:rounded-2xl text-xs sm:text-base font-extrabold whitespace-nowrap transition-all duration-200 shadow-xs {{ !$selectedCategory ? 'bg-emerald-800 text-white ring-2 ring-emerald-700/50 shadow-emerald-900/20' : 'bg-white border border-slate-200 sm:border-2 text-slate-700 hover:border-emerald-600 hover:bg-emerald-50/50 hover:text-emerald-900' }}">
                    
                    <span>Semua Kategori</span>
                </a>

                @foreach($categories as $category)
                    <a href="{{ route('home', ['kategori' => $category->slug]) }}" 
                       @if($selectedCategory === $category->slug) x-init="$el.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' })" @endif
                       class="shrink-0 snap-start inline-flex items-center gap-1.5 sm:gap-2 px-3.5 py-2 sm:px-5 sm:py-3 rounded-xl sm:rounded-2xl text-xs sm:text-base font-extrabold whitespace-nowrap transition-all duration-200 shadow-xs {{ $selectedCategory === $category->slug ? 'bg-emerald-800 text-white ring-2 ring-emerald-700/50 shadow-emerald-900/20' : 'bg-white border border-slate-200 sm:border-2 text-slate-700 hover:border-emerald-600 hover:bg-emerald-50/50 hover:text-emerald-900' }}">
                        @if($category->slug === 'peduli-lansia')
                            
                        @elseif($category->slug === 'zakat')
                            
                        @elseif($category->slug === 'kesehatan')
                            
                        @elseif($category->slug === 'pendidikan-yatim')
                            
                        @elseif($category->slug === 'tanggap-bencana')
                            
                        @else
                            
                        @endif
                        <span>{{ $category->name }}</span>
                        @if(isset($category->campaigns_count) && $category->campaigns_count > 0)
                            <span class="text-[10px] sm:text-xs px-1.5 sm:px-2 py-0.5 rounded-full font-bold {{ $selectedCategory === $category->slug ? 'bg-emerald-950/60 text-emerald-100' : 'bg-slate-100 text-slate-600' }}">
                                {{ $category->campaigns_count }}
                            </span>
                        @endif
                    </a>
                @endforeach

                <!-- Spacer di ujung kanan agar pill terakhir tidak mepet pinggir layar saat digeser -->
                <div class="w-6 shrink-0"></div>
            </div>
        </div>
    </div>

    <!-- DAFTAR PROGRAM KAMPANYE -->
    @if($campaigns->isEmpty())
        <div class="bg-white rounded-2xl border-2 border-slate-200 p-10 text-center text-slate-600">
            <p class="text-lg font-semibold">Belum ada program donasi aktif pada kategori ini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @foreach($campaigns as $campaign)
                <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 sm:border-2 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- Foto Program -->
                        <div class="relative aspect-video bg-slate-100 overflow-hidden">
                            @if($campaign->banner_image)
                                <img src="{{ $campaign->banner_image }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-tr from-emerald-100 to-teal-50 text-emerald-800 font-extrabold text-2xl">
                                    {{ $campaign->category->name ?? 'Donaci' }}
                                </div>
                            @endif

                            @if($campaign->is_urgent)
                                <span class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 bg-rose-600 text-white text-[11px] sm:text-xs font-black uppercase tracking-wider px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full shadow">
                                    Mendesak
                                </span>
                            @endif
                        </div>

                        <!-- Konten Ringkas -->
                        <div class="p-4 sm:p-5">
                            <span class="text-[11px] sm:text-xs font-bold text-emerald-800 uppercase tracking-wider">
                                {{ $campaign->category->name }}
                            </span>
                            <h3 class="text-base sm:text-xl font-extrabold text-slate-900 mt-1 line-clamp-2 leading-snug">
                                <a href="{{ route('campaign.show', $campaign->slug) }}" class="hover:text-emerald-800">
                                    {{ $campaign->title }}
                                </a>
                            </h3>
                            <p class="text-slate-600 text-xs sm:text-sm md:text-base mt-1.5 sm:mt-2 line-clamp-2 leading-relaxed">
                                {{ $campaign->short_description }}
                            </p>

                            <!-- Progress Bar -->
                            <div class="mt-3 sm:mt-4">
                                <div class="flex justify-between items-baseline text-xs sm:text-sm mb-1 sm:mb-1.5">
                                    <span class="text-slate-600">Terkumpul:</span>
                                    <span class="font-extrabold text-emerald-800 text-sm sm:text-base">
                                        Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 sm:h-3 overflow-hidden border border-slate-200">
                                    <div class="bg-emerald-700 h-2.5 sm:h-3 rounded-full transition-all duration-500" style="width: {{ $campaign->progress_percentage }}%"></div>
                                </div>
                                <div class="flex justify-between items-center text-[11px] sm:text-xs md:text-sm text-slate-500 mt-1.5 sm:mt-2 font-medium">
                                    <span>Target: Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                                    <span>{{ $campaign->days_left !== null ? $campaign->days_left . ' hari lagi' : 'Tanpa batas' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Bawah -->
                    <div class="p-4 sm:p-5 pt-0">
                        <a href="{{ route('campaign.show', $campaign->slug) }}" 
                           class="block w-full py-2.5 sm:py-3.5 px-4 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-center text-sm sm:text-lg rounded-xl transition duration-150 shadow-xs">
                            Donasi Sekarang →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $campaigns->links() }}
        </div>
    @endif
</x-layouts.app>
