<x-layouts.app :title="'Formulir Donasi: ' . $campaign->title . ' — Donaci'">
    <div class="max-w-2xl mx-auto pb-16">
        <!-- LINK KEMBALI KE DETAIL PROGRAM -->
        <div class="mb-4">
            <a href="{{ route('campaign.show', $campaign->slug) }}" class="inline-flex items-center text-emerald-800 hover:text-emerald-950 font-bold text-sm sm:text-base space-x-1">
                <span>← Kembali ke Informasi Program</span>
            </a>
        </div>

        <!-- KARTU RINGKASAN MINI PROGRAM -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 flex items-center gap-3.5 shadow-2xs">
            <div class="w-16 h-14 sm:w-20 sm:h-16 rounded-xl overflow-hidden bg-slate-100 shrink-0">
                @if($campaign->banner_image)
                    <img src="{{ $campaign->banner_image }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-emerald-100 text-emerald-800 font-black text-xs">
                        {{ $campaign->category->name ?? 'Donasi' }}
                    </div>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-xs font-bold text-emerald-800 uppercase tracking-wider block">
                    {{ $campaign->category->name }}
                </span>
                <h1 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">
                    {{ $campaign->title }}
                </h1>
                <div class="text-xs text-slate-500 mt-0.5">
                    Terkumpul: <strong class="text-emerald-900">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</strong> dari Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- FORMULIR DONASI LIVEWIRE ATAU PEMBERITAHUAN PROGRAM DITUTUP -->
        @if($campaign->status === 'closed' || $campaign->isExpired())
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 text-center">
                <div class="w-16 h-16 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center text-3xl font-black mx-auto mb-4 border border-rose-200 shadow-xs">
                    ✕
                </div>
                <span class="inline-block bg-rose-100 text-rose-800 text-xs font-black uppercase tracking-wider px-3.5 py-1 rounded-full mb-3">
                    Program Donasi Telah Ditutup
                </span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                    Masa Penggalangan Dana Berakhir
                </h3>
                <p class="text-slate-600 text-sm sm:text-base mt-2 leading-relaxed">
                    @if($campaign->end_date)
                        Batas waktu donasi telah berakhir pada tanggal <strong>{{ $campaign->end_date->translatedFormat('d F Y') }}</strong>.
                    @else
                        Program ini telah resmi ditutup oleh pengurus lembaga.
                    @endif
                    Terima kasih atas segala doa dan donasi kebaikan yang telah disalurkan.
                </p>

                <!-- Ringkasan Capaian Akhir -->
                <div class="mt-6 p-4 sm:p-5 bg-slate-50 border border-slate-200 rounded-2xl text-left space-y-2.5 text-sm">
                    <div class="flex justify-between items-center text-slate-600">
                        <span class="font-medium">Total Dana Terkumpul:</span>
                        <span class="font-extrabold text-emerald-800 text-base">
                            Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center text-slate-600">
                        <span class="font-medium">Total Donatur Berpartisipasi:</span>
                        <span class="font-bold text-slate-900">
                            {{ $campaign->donor_count }} Orang
                        </span>
                    </div>
                    <div class="flex justify-between items-center text-slate-600">
                        <span class="font-medium">Target Program:</span>
                        <span class="font-bold text-slate-700">
                            Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('home') }}" 
                   class="mt-6 block w-full py-4 px-6 bg-emerald-800 hover:bg-emerald-900 active:bg-emerald-950 text-white font-extrabold text-base sm:text-lg text-center rounded-2xl transition shadow-md">
                    ← Pilih Program Donasi Lainnya
                </a>
            </div>
        @else
            @livewire('donation-checkout', ['campaign' => $campaign])
        @endif
    </div>
</x-layouts.app>
