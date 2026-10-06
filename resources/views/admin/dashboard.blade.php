<x-layouts.admin title="Ringkasan Dasbor — Donaci Admin" headerTitle="Ringkasan & Metrik Pengumpulan Donasi">
    <div class="space-y-8">
        
        <!-- ROW 1: STATS CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Total Terkumpul Sepanjang Masa -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Donasi Lunas</div>
                <div class="text-2xl lg:text-3xl font-extrabold text-emerald-800 mt-2">
                    Rp {{ number_format($totalCollected, 0, ',', '.') }}
                </div>
                <div class="text-xs text-slate-500 mt-1 font-medium">
                    Dari {{ number_format($totalPaidCount, 0, ',', '.') }} transaksi terverifikasi
                </div>
            </div>

            <!-- Bulan Ini -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Bulan Ini ({{ now()->translatedFormat('F Y') }})</div>
                <div class="text-2xl lg:text-3xl font-extrabold text-slate-900 mt-2">
                    Rp {{ number_format($thisMonthCollected, 0, ',', '.') }}
                </div>
                <div class="text-xs text-emerald-600 mt-1 font-semibold">
                    Akumulasi penerimaan bulan berjalan
                </div>
            </div>

            <!-- Hari Ini -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Hari Ini</div>
                <div class="text-2xl lg:text-3xl font-extrabold text-slate-900 mt-2">
                    Rp {{ number_format($todayCollected, 0, ',', '.') }}
                </div>
                <div class="text-xs text-slate-500 mt-1 font-medium">
                    {{ now()->translatedFormat('d F Y') }}
                </div>
            </div>

            <!-- Pending Transactions -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Menunggu Pembayaran</div>
                <div class="text-2xl lg:text-3xl font-extrabold text-amber-600 mt-2">
                    {{ $totalPendingCount }} <span class="text-sm font-semibold text-slate-500">Invoice</span>
                </div>
                <div class="text-xs text-amber-700 mt-1 font-medium">
                    Belum diselesaikan oleh donatur
                </div>
            </div>
        </div>

        <!-- ROW 2: TRANSAKSI TERBARU & PROGRAM TERATAS -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- TRANSAKSI TERBARU (8 Kolom) -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Transaksi Donasi Terbaru</h2>
                        <p class="text-xs text-slate-500 mt-0.5">8 transaksi paling akhir yang masuk ke sistem</p>
                    </div>
                    <a href="{{ route('admin.donations.index') }}" class="text-sm font-bold text-emerald-800 hover:text-emerald-950">
                        Lihat Semua Transaksi →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead class="bg-slate-50 text-slate-500 font-bold text-xs uppercase border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-4">No. Invoice</th>
                                <th class="py-3.5 px-4">Donatur</th>
                                <th class="py-3.5 px-4">Program</th>
                                <th class="py-3.5 px-4">Kanal</th>
                                <th class="py-3.5 px-4 text-right">Nominal</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentDonations as $donation)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3.5 px-4 font-mono font-bold text-xs text-slate-900">
                                        <a href="{{ route('admin.donations.show', $donation->id) }}" class="hover:text-emerald-800">
                                            {{ $donation->invoice_number }}
                                        </a>
                                        <div class="text-[10px] text-slate-400 font-sans mt-0.5">
                                            {{ $donation->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-slate-900">{{ $donation->display_donor_name }}</div>
                                        <div class="text-xs text-slate-500 truncate max-w-[140px]">{{ $donation->donor_email }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs text-slate-700 max-w-[180px] truncate" title="{{ $donation->campaign->title }}">
                                        {{ $donation->campaign->title }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-block px-2 py-0.5 bg-slate-100 rounded text-xs font-bold text-slate-700">
                                            {{ $donation->payment_channel }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-extrabold text-slate-900 whitespace-nowrap">
                                        Rp {{ number_format($donation->donation_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if($donation->payment_status === 'paid')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                Lunas
                                            </span>
                                        @elseif($donation->payment_status === 'pending')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                                Pending
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                                {{ ucfirst($donation->payment_status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <a href="{{ route('admin.donations.show', $donation->id) }}" 
                                           class="text-xs font-bold text-emerald-800 hover:text-emerald-950 bg-emerald-50 px-2.5 py-1.5 rounded-lg border border-emerald-200">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">Belum ada transaksi donasi yang tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PROGRAM TERATAS (4 Kolom) -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
                <h3 class="text-lg font-extrabold text-slate-900 mb-4">Program Paling Aktif</h3>
                <div class="space-y-5">
                    @foreach($topCampaigns as $camp)
                        <div class="border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">
                                {{ $camp->category->name ?? 'Program' }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900 mt-1 line-clamp-2 leading-snug">
                                {{ $camp->title }}
                            </h4>
                            <div class="mt-2.5">
                                <div class="flex justify-between text-xs mb-1 font-semibold">
                                    <span class="text-emerald-800 font-extrabold">Rp {{ number_format($camp->collected_amount, 0, ',', '.') }}</span>
                                    <span class="text-slate-500">{{ $camp->progress_percentage }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="bg-emerald-700 h-2 rounded-full" style="width: {{ $camp->progress_percentage }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</x-layouts.admin>
