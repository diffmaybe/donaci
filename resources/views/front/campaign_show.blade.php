<x-layouts.app :title="$campaign->title . ' — Donaci'">
    <div class="max-w-2xl mx-auto pb-16">
        <!-- LINK KEMBALI KE SEMUA PROGRAM -->
        <div class="mb-4">
            <a href="{{ route('home') }}" class="inline-flex items-center text-emerald-800 hover:text-emerald-950 font-bold text-sm sm:text-base space-x-1">
                <span>← Kembali ke Semua Program</span>
            </a>
        </div>

        <!-- KARTU INFORMASI UTAMA KAMPANYE -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
            <!-- Foto Banner -->
            <div class="aspect-video bg-slate-100 relative">
                @if($campaign->banner_image)
                    <img src="{{ $campaign->banner_image }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-tr from-emerald-100 to-teal-50 text-emerald-800 font-extrabold text-3xl">
                        {{ $campaign->category->name ?? 'Donaci' }}
                    </div>
                @endif

                @if($campaign->is_urgent)
                    <span class="absolute top-4 left-4 bg-rose-600 text-white text-xs font-black uppercase tracking-wider px-3.5 py-1.5 rounded-full shadow">
                        Program Mendesak
                    </span>
                @endif
            </div>

            <!-- Konten Header & Metrik -->
            <div class="p-5 sm:p-7">
                <span class="text-xs sm:text-sm font-extrabold text-emerald-800 uppercase tracking-wider">
                    KATEGORI: {{ strtoupper($campaign->category->name) }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2 leading-tight">
                    {{ $campaign->title }}
                </h1>

                <!-- Box Progress & Metrik -->
                <div class="mt-5 p-4 sm:p-5 bg-slate-50 border border-slate-200/80 rounded-2xl">
                    <div class="flex justify-between items-baseline mb-1.5">
                        <div>
                            <span class="text-[11px] sm:text-xs font-bold text-slate-400 uppercase tracking-wider block">DANA TERKUMPUL</span>
                            <div class="text-2xl sm:text-3xl font-black text-emerald-900 tracking-tight">
                                Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-[11px] sm:text-xs font-bold text-slate-400 uppercase tracking-wider block">TARGET</span>
                            <div class="text-sm sm:text-base font-bold text-slate-700">
                                Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden my-3">
                        <div class="bg-emerald-700 h-3 rounded-full transition-all duration-500" style="width: {{ $campaign->progress_percentage }}%"></div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-1.5 text-xs sm:text-sm font-bold text-slate-700">
                        <span>{{ $campaign->progress_percentage }}% Tercapai</span>
                        <span>{{ $campaign->donor_count }} Donasi Diterima</span>
                    </div>

                    <div class="mt-2 text-xs font-semibold text-slate-500">
                        {{ $campaign->days_left !== null ? $campaign->days_left . ' Hari Tersisa' : 'Tanpa Batas Waktu' }}
                    </div>
                </div>

                <!-- TOMBOL DONASI SEKARANG -->
                @if($campaign->status === 'closed' || $campaign->isExpired())
                    <div class="mt-5 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-center text-rose-800 font-bold text-sm sm:text-base">
                        Masa Penggalangan Dana Program Ini Telah Ditutup
                    </div>
                @else
                    <div class="mt-5">
                        <a href="{{ route('campaign.donate', $campaign->slug) }}" 
                           class="w-full py-4 px-6 bg-emerald-800 hover:bg-emerald-900 active:bg-emerald-950 text-white font-extrabold text-lg sm:text-xl rounded-2xl shadow-lg hover:shadow-xl transition-all duration-150 flex items-center justify-center space-x-2 text-center cursor-pointer">
                            <span>Donasi Sekarang</span>
                            <span>→</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- TAB NAVIGASI: KISAH, PENYALURAN, DOA -->
            <div x-data="{ activeTab: 'cerita' }" class="border-t border-slate-200">
                <div class="flex border-b border-slate-200 bg-slate-50">
                    <button type="button" 
                            @click="activeTab = 'cerita'" 
                            :class="activeTab === 'cerita' ? 'border-emerald-800 text-emerald-900 bg-white font-extrabold border-b-4' : 'text-slate-600 hover:text-slate-900 font-bold'"
                            class="flex-1 py-3.5 sm:py-4 px-2 text-center text-sm sm:text-base transition cursor-pointer">
                        Kisah Lengkap
                    </button>
                    <button type="button" 
                            @click="activeTab = 'penyaluran'" 
                            :class="activeTab === 'penyaluran' ? 'border-emerald-800 text-emerald-900 bg-white font-extrabold border-b-4' : 'text-slate-600 hover:text-slate-900 font-bold'"
                            class="flex-1 py-3.5 sm:py-4 px-2 text-center text-sm sm:text-base transition cursor-pointer relative">
                        Kabar Penyaluran
                        @if($campaign->updates->count() > 0)
                            <span class="ml-1 bg-emerald-800 text-white text-[10px] sm:text-xs font-bold px-1.5 sm:px-2 py-0.5 rounded-full">
                                {{ $campaign->updates->count() }}
                            </span>
                        @endif
                    </button>
                    <button type="button" 
                            @click="activeTab = 'doa'" 
                            :class="activeTab === 'doa' ? 'border-emerald-800 text-emerald-900 bg-white font-extrabold border-b-4' : 'text-slate-600 hover:text-slate-900 font-bold'"
                            class="flex-1 py-3.5 sm:py-4 px-2 text-center text-sm sm:text-base transition cursor-pointer">
                        Doa Donatur
                    </button>
                </div>

                <!-- TAB 1: KISAH -->
                <div x-show="activeTab === 'cerita'" class="p-5 sm:p-7 prose prose-slate max-w-none text-slate-800 text-base sm:text-lg leading-relaxed">
                    {!! nl2br(e($campaign->story_content)) !!}

                    @if(!empty($campaign->story_images) && count($campaign->story_images) > 0)
                        <div class="mt-8 not-prose">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>Dokumentasi Program</span>
                            </h3>
                            <div class="space-y-4">
                                @foreach($campaign->story_images as $image)
                                    <div class="w-full overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-sm">
                                        <img src="{{ $image }}" alt="Dokumentasi {{ $campaign->title }}" class="w-full h-auto max-h-[600px] object-cover rounded-2xl block" loading="lazy">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($campaign->status === 'active' && ! $campaign->isExpired())
                        <div class="mt-8 pt-6 border-t border-slate-200 text-center not-prose">
                            <p class="text-slate-600 font-medium mb-3 text-sm sm:text-base">Mari bersama bantu program ini untuk menebar kebaikan nyata.</p>
                            <a href="{{ route('campaign.donate', $campaign->slug) }}" 
                               class="inline-flex items-center justify-center space-x-2 w-full sm:w-auto px-8 py-3.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-base sm:text-lg rounded-xl shadow-md transition">
                                <span>Donasi Sekarang</span>
                                <span>→</span>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- TAB 2: PENYALURAN (TRANSPARANSI) -->
                <div x-show="activeTab === 'penyaluran'" class="p-5 sm:p-7 space-y-5">
                    @forelse($campaign->updates as $update)
                        <div class="border border-slate-200 rounded-2xl p-4 sm:p-5 bg-slate-50">
                            <div class="flex items-center justify-between text-xs sm:text-sm text-slate-500 mb-2">
                                <span>📅 {{ $update->created_at->translatedFormat('d F Y') }}</span>
                                @if($update->disbursed_amount > 0)
                                    <span class="bg-emerald-100 text-emerald-800 font-extrabold px-2.5 py-0.5 rounded-full text-xs">
                                        Disalurkan: Rp {{ number_format($update->disbursed_amount, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">{{ $update->title }}</h3>
                            <p class="text-slate-700 text-sm sm:text-base leading-relaxed">{{ $update->content }}</p>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-500">
                            <p class="text-base font-semibold">Belum ada laporan penyaluran dana untuk program ini.</p>
                            <p class="text-xs sm:text-sm mt-1">Laporan penyaluran akan dikirimkan otomatis begitu dana disalurkan.</p>
                        </div>
                    @endforelse
                </div>

                <!-- TAB 3: DOA & DUKUNGAN -->
                <div x-show="activeTab === 'doa'" class="p-5 sm:p-7 space-y-3.5">
                    @forelse($campaign->paidDonations as $donation)
                        <div class="border border-slate-200 rounded-xl p-3.5 sm:p-4 bg-slate-50">
                            <div class="flex justify-between items-center text-sm mb-1">
                                <span class="font-extrabold text-slate-900">{{ $donation->display_donor_name }}</span>
                                <span class="text-emerald-800 font-bold text-xs sm:text-sm">Rp {{ number_format($donation->donation_amount, 0, ',', '.') }}</span>
                            </div>
                            @if($donation->prayer_note)
                                <p class="text-slate-700 text-sm italic mt-1">"{{ $donation->prayer_note }}"</p>
                            @endif
                            <div class="text-[11px] text-slate-400 mt-1.5">
                                {{ $donation->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-500">
                            <p class="text-base font-semibold">Jadilah donatur pertama yang memanjatkan doa untuk program ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- STICKY ACTION BAR (SELALU MENGAMBANG DI BAWAH FRAME MOBILE) -->
    @if($campaign->status === 'active' && ! $campaign->isExpired())
        <div class="fixed bottom-0 inset-x-0 z-40 pointer-events-none">
            <div class="max-w-[480px] mx-auto pointer-events-auto bg-white/95 backdrop-blur-md border-t border-slate-200 p-3 shadow-xl border-x border-slate-200/80 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-[10px] text-slate-500 font-bold block uppercase">Terkumpul:</span>
                    <span class="text-sm font-black text-emerald-900 truncate block">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('campaign.donate', $campaign->slug) }}" 
                   class="py-2.5 px-6 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-sm rounded-xl shadow shrink-0">
                    Donasi Sekarang →
                </a>
            </div>
        </div>
    @endif
</x-layouts.app>
