<x-layouts.app :title="'Akun & Riwayat Donasi Saya — Donaci'">
    <div class="space-y-5 pb-10">

        <!-- KARTU PROFIL USER (SIMPEL & BERSIH) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs space-y-3.5">
            <!-- Info Profil & Tombol Keluar -->
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center space-x-3 min-w-0">
                    <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-base flex items-center justify-center shrink-0 border border-emerald-200">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <h1 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">
                                {{ $user->name }}
                            </h1>
                            <span class="px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Donatur
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 truncate mt-0.5">
                            {{ $user->email }} {{ $user->phone ? '• ' . $user->phone : '' }}
                        </p>
                    </div>
                </div>

                <!-- Tombol Logout Minimalis -->
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun?');" class="shrink-0">
                    @csrf
                    <button type="submit" 
                            class="px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition border border-rose-200/80 cursor-pointer flex items-center gap-1"
                            title="Keluar dari akun">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>

            <!-- Ringkasan Statistik Donasi Ringkas & Bersih -->
            <div class="pt-3 border-t border-slate-100 grid grid-cols-3 divide-x divide-slate-100 text-center">
                <div class="px-1">
                    <span class="text-[10px] font-semibold text-slate-400 block">Total Donasi</span>
                    <span class="text-xs sm:text-sm font-extrabold text-emerald-800 block truncate mt-0.5">
                        Rp {{ number_format($totalDonated, 0, ',', '.') }}
                    </span>
                </div>
                <div class="px-1">
                    <span class="text-[10px] font-semibold text-slate-400 block">Program</span>
                    <span class="text-xs sm:text-sm font-extrabold text-slate-800 block mt-0.5">
                        {{ $totalPrograms }} <span class="text-[10px] font-normal text-slate-400">Prog</span>
                    </span>
                </div>
                <div class="px-1">
                    <span class="text-[10px] font-semibold text-slate-400 block">Frekuensi</span>
                    <span class="text-xs sm:text-sm font-extrabold text-slate-800 block mt-0.5">
                        {{ $totalCount }} <span class="text-[10px] font-normal text-slate-400">Kali</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- DAFTAR RIWAYAT DONASI -->
        <div class="space-y-3">
            <div class="flex items-center justify-between px-1">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">
                    Riwayat Donasi Saya
                </h2>
                <a href="{{ route('home') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900">
                    + Donasi Baru
                </a>
            </div>

            @if($donations->count() > 0)
                <div class="space-y-3">
                    @foreach($donations as $donation)
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-2xs space-y-3 hover:border-emerald-300 transition">
                            
                            <!-- Header Donasi: Info Program & Tanggal -->
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold text-emerald-800 uppercase tracking-wider block">
                                        {{ $donation->campaign->category->name ?? 'Program Kebaikan' }}
                                    </span>
                                    <a href="{{ route('campaign.show', $donation->campaign->slug ?? '#') }}" class="font-extrabold text-slate-900 text-xs sm:text-sm hover:text-emerald-700 line-clamp-2 leading-snug">
                                        {{ $donation->campaign->title ?? 'Program Donasi' }}
                                    </a>
                                    <span class="text-[11px] text-slate-400 block mt-0.5">
                                        {{ $donation->created_at->translatedFormat('d M Y, H:i') }} • #{{ $donation->invoice_number }}
                                    </span>
                                </div>

                                <!-- Status Badge -->
                                <div class="shrink-0 text-right">
                                    @if($donation->payment_status === 'paid')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            ✓ Berhasil
                                        </span>
                                    @elseif($donation->payment_status === 'pending')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                                            ⏳ Menunggu
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600 border border-slate-200">
                                            {{ ucfirst($donation->payment_status) }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Footer Donasi: Nominal & Aksi -->
                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-[10px] text-slate-400 block">Nominal Donasi</span>
                                    <span class="text-sm font-black text-slate-900">
                                        Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div>
                                    @if($donation->payment_status === 'pending')
                                        <a href="{{ route('donation.status', $donation->invoice_number) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-emerald-800 hover:bg-emerald-900 text-white rounded-xl text-xs font-bold transition shadow-xs">
                                            <span>Bayar / Bukti TF →</span>
                                        </a>
                                    @elseif($donation->payment_status === 'paid')
                                        <a href="{{ route('donation.receipt.download', $donation->invoice_number) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition border border-slate-200">
                                            <span>📄 Kuitansi</span>
                                        </a>
                                    @else
                                        <a href="{{ route('donation.status', $donation->invoice_number) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-xl text-xs font-semibold transition border border-slate-200">
                                            <span>Detail</span>
                                        </a>
                                    @endif
                                </div>
                            </div>

                        </div>
                    @endforeach

                    <!-- Pagination -->
                    @if($donations->hasPages())
                        <div class="pt-2">
                            {{ $donations->links() }}
                        </div>
                    @endif
                </div>
            @else
                <!-- EMPTY STATE -->
                <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center space-y-3">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center text-2xl mx-auto shadow-2xs">
                        🌱
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900">
                        Belum Ada Riwayat Donasi
                    </h3>
                    <p class="text-xs text-slate-500 max-w-xs mx-auto leading-relaxed">
                        Anda belum memiliki riwayat donasi yang tercatat. Setiap rupiah kebaikan Anda sangat berarti bagi mereka yang membutuhkan.
                    </p>
                    <a href="{{ route('home') }}" class="inline-block mt-2 px-5 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs rounded-xl transition shadow">
                        Salurkan Donasi Pertama →
                    </a>
                </div>
            @endif
        </div>

    </div>
</x-layouts.app>
