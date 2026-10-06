<x-layouts.admin title="Kelola Transaksi Donasi — Donaci Admin" headerTitle="Manajemen Transaksi Donasi">
    <div class="space-y-6">
        
        <!-- HEADER & EKSPOR -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Transaksi Donasi</h1>
                <p class="text-sm text-slate-500 mt-1">Pantau seluruh mutasi dan verifikasi pembayaran dari donatur</p>
            </div>
            <div>
                <a href="{{ route('admin.donations.export', request()->query()) }}" 
                   class="inline-flex items-center space-x-2 px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-sm rounded-xl transition shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ekspor Data ke CSV (Excel)</span>
                </a>
            </div>
        </div>

        <!-- FORM FILTER PENCARIAN -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <form action="{{ route('admin.donations.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 items-end">
                <!-- Search -->
                <div class="lg:col-span-2">
                    <label for="search" class="block text-xs font-bold text-slate-700 mb-1">Cari Transaksi</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="No. Invoice / Nama Donatur / Email..."
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 font-medium">
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status Pembayaran</label>
                    <select id="status" name="status" class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 font-medium bg-white">
                        <option value="">Semua Status</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>✓ Lunas (Paid)</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>● Menunggu (Pending)</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>✕ Kedaluwarsa</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>✕ Gagal</option>
                    </select>
                </div>

                <!-- Program Filter -->
                <div>
                    <label for="campaign_id" class="block text-xs font-bold text-slate-700 mb-1">Program Donasi</label>
                    <select id="campaign_id" name="campaign_id" class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 font-medium bg-white">
                        <option value="">Semua Program</option>
                        @foreach($campaigns as $camp)
                            <option value="{{ $camp->id }}" {{ request('campaign_id') == $camp->id ? 'selected' : '' }}>
                                {{ Str::limit($camp->title, 25) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Action Button -->
                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 py-2 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm rounded-xl transition cursor-pointer">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'status', 'campaign_id', 'date_from', 'date_to']))
                        <a href="{{ route('admin.donations.index') }}" class="py-2 px-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm rounded-xl transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if(request('status') === 'paid' || !request('status'))
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
                    <span>Total Donasi Lunas (Berdasarkan filter saat ini):</span>
                    <span class="text-sm font-extrabold text-emerald-800">
                        Rp {{ number_format($filteredTotal, 0, ',', '.') }}
                    </span>
                </div>
            @endif
        </div>

        <!-- TABEL DATA TRANSAKSI -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="py-4 px-4">Invoice & Tanggal</th>
                            <th class="py-4 px-4">Donatur</th>
                            <th class="py-4 px-4">Program</th>
                            <th class="py-4 px-4">Kanal</th>
                            <th class="py-4 px-4 text-right">Donasi Murni</th>
                            <th class="py-4 px-4 text-right">Total Tagihan</th>
                            <th class="py-4 px-4 text-center">Status</th>
                            <th class="py-4 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($donations as $donation)
                            <tr class="hover:bg-slate-50 transition">
                                <!-- Invoice & Waktu -->
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <a href="{{ route('admin.donations.show', $donation->id) }}" class="font-mono font-bold text-emerald-800 hover:text-emerald-950 text-xs block">
                                        {{ $donation->invoice_number }}
                                    </a>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $donation->created_at->format('d/m/Y H:i') }} WIB
                                    </div>
                                </td>

                                <!-- Donatur -->
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-900 flex items-center space-x-1.5">
                                        <span>{{ $donation->display_donor_name }}</span>
                                        @if($donation->is_anonymous)
                                            <span class="text-[10px] bg-slate-200 text-slate-600 px-1.5 py-0.2 rounded font-semibold">Anonim</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500">{{ $donation->donor_email }}</div>
                                    @if($donation->donor_phone)
                                        <div class="text-[11px] text-slate-400">{{ $donation->donor_phone }}</div>
                                    @endif
                                </td>

                                <!-- Program -->
                                <td class="py-4 px-4 max-w-[200px] truncate text-xs text-slate-700" title="{{ $donation->campaign->title }}">
                                    {{ $donation->campaign->title }}
                                </td>

                                <!-- Kanal Bayar -->
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($donation->payment_channel === 'MANUAL_BSI')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-teal-100 text-teal-800 rounded-lg text-xs font-extrabold border border-teal-200">
                                            <span>🕌</span>
                                            <span>Manual BSI</span>
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-1 bg-slate-100 rounded-lg text-xs font-bold text-slate-700">
                                            {{ $donation->payment_channel }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Nominal Murni -->
                                <td class="py-4 px-4 text-right font-extrabold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($donation->donation_amount, 0, ',', '.') }}
                                </td>

                                <!-- Total Tagihan (+Fee / Kode Unik) -->
                                <td class="py-4 px-4 text-right font-bold text-slate-600 whitespace-nowrap text-xs">
                                    <div class="font-extrabold text-slate-900 text-sm">Rp {{ number_format($donation->total_amount, 0, ',', '.') }}</div>
                                    @if($donation->unique_code > 0)
                                        <span class="inline-block text-[10px] text-teal-800 bg-teal-100 font-extrabold px-1.5 py-0.5 rounded border border-teal-200 mt-0.5">
                                            Kode: {{ $donation->unique_code }}
                                        </span>
                                    @elseif($donation->fee_amount > 0)
                                        <div class="text-[10px] text-slate-400 font-normal">Fee: Rp {{ number_format($donation->fee_amount, 0, ',', '.') }}</div>
                                    @endif
                                </td>

                                <!-- Status Badge -->
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    @if($donation->payment_status === 'paid')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            ✓ Lunas
                                        </span>
                                    @elseif($donation->payment_status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            ● Menunggu
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                            ✕ {{ ucfirst($donation->payment_status) }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <a href="{{ route('admin.donations.show', $donation->id) }}" 
                                           class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg transition"
                                           title="Lihat Detail Transaksi">
                                            Detail
                                        </a>

                                        @if($donation->payment_status === 'paid')
                                            <a href="{{ route('donation.receipt.download', $donation->invoice_number) }}" 
                                               class="px-2 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs rounded-lg border border-emerald-200 transition"
                                               title="Unduh Kuitansi PDF">
                                                PDF
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-slate-400">
                                    Tidak ada data donasi yang sesuai dengan filter pencarian Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $donations->links() }}
            </div>
        </div>

    </div>
</x-layouts.admin>
