<x-layouts.admin title="Kelola Transaksi Donasi — Donaci Admin" headerTitle="Manajemen Transaksi Donasi">
    <div class="space-y-6" x-data="{
        // Modal Bukti TF (Pop-up tanpa buat tab baru)
        showProofModal: false,
        proofImageUrl: '',
        proofDonorName: '',
        proofInvoice: '',
        proofUploadedAt: '',
        openProof(url, name, invoice, uploadedAt) {
            this.proofImageUrl = url;
            this.proofDonorName = name;
            this.proofInvoice = invoice;
            this.proofUploadedAt = uploadedAt;
            this.showProofModal = true;
        },

        // Modal Detail Transaksi & Edit Data
        showDetailModal: false,
        detailData: {
            id: null,
            invoice: '',
            campaign: '',
            channel: '',
            date: '',
            name: '',
            email: '',
            phone: '',
            is_anonymous: false,
            prayer_note: '',
            total_amount: 0,
            status: 'pending',
            proof_image: '',
            pdf_url: '',
        },
        openDetail(d) {
            this.detailData = { ...d };
            this.showDetailModal = true;
        }
    }">
        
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

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border-2 border-emerald-300 rounded-2xl text-emerald-900 flex items-center space-x-3 shadow-xs">
                <span class="text-lg font-bold">✓</span>
                <span class="text-sm font-bold">{{ session('success') }}</span>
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
                           placeholder="Nama Donatur / Email / No. Invoice..."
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
                            <th class="py-4 px-4 whitespace-nowrap">Tanggal</th>
                            <th class="py-4 px-4">Donatur</th>
                            <th class="py-4 px-4">Program</th>
                            <th class="py-4 px-4">Kanal</th>
                            <th class="py-4 px-4 text-right">Donasi</th>
                            <th class="py-4 px-4 text-center">Status</th>
                            <th class="py-4 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($donations as $donation)
                            <tr class="hover:bg-slate-50 transition">
                                <!-- Tanggal Transaksi (Kolom Invoice dihapus) -->
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="font-bold text-slate-800 text-xs block">
                                        {{ $donation->created_at->format('d/m/Y') }}
                                    </span>
                                    <span class="text-[11px] text-slate-400">
                                        {{ $donation->created_at->format('H:i') }} WIB
                                    </span>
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
                                            <span>BSI</span>
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-1 bg-slate-100 rounded-lg text-xs font-bold text-slate-700">
                                            {{ $donation->payment_channel }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Donasi (Menggantikan Donasi Murni & Total Tagihan, menampilkan nominal Total Tagihan) -->
                                <td class="py-4 px-4 text-right font-extrabold text-slate-900 whitespace-nowrap text-sm">
                                    Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                                </td>

                                <!-- Status Badge & Pop-up Bukti TF -->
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

                                    <!-- Tombol Bukti TF: Buka Pop-up Langsung (Tidak Buka Tab Baru) -->
                                    @if($donation->proof_image)
                                        <div class="mt-1">
                                            <button type="button" 
                                                    @click="openProof(
                                                        '{{ asset($donation->proof_image) }}', 
                                                        '{{ addslashes($donation->display_donor_name) }}', 
                                                        '{{ $donation->invoice_number }}', 
                                                        '{{ $donation->proof_uploaded_at ? $donation->proof_uploaded_at->translatedFormat('d F Y, H:i') . ' WIB' : 'Waktu tidak tercatat' }}'
                                                    )"
                                                    class="inline-flex items-center gap-1 text-[10px] font-extrabold text-teal-800 bg-teal-50 border border-teal-300 px-2 py-0.5 rounded-full hover:bg-teal-100 transition shadow-2xs cursor-pointer"
                                                    title="Buka pop-up bukti transfer">
                                                <span>📸</span>
                                                <span>Bukti TF</span>
                                            </button>
                                        </div>
                                    @endif
                                </td>

                                <!-- Aksi (Detail Membuka Pop-up & Bisa Edit Data) -->
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <button type="button" 
                                                @click="openDetail({
                                                    id: {{ $donation->id }},
                                                    invoice: '{{ $donation->invoice_number }}',
                                                    campaign: '{{ addslashes($donation->campaign->title) }}',
                                                    channel: '{{ $donation->payment_channel === 'MANUAL_BSI' ? 'BSI' : $donation->payment_channel }}',
                                                    date: '{{ $donation->created_at->format('d/m/Y H:i') }} WIB',
                                                    name: '{{ addslashes($donation->donor_name) }}',
                                                    email: '{{ addslashes($donation->donor_email) }}',
                                                    phone: '{{ addslashes($donation->donor_phone ?? '') }}',
                                                    is_anonymous: {{ $donation->is_anonymous ? 'true' : 'false' }},
                                                    prayer_note: '{{ addslashes(str_replace(["\r", "\n"], ' ', $donation->prayer_note ?? '')) }}',
                                                    total_amount: {{ (int)$donation->total_amount }},
                                                    status: '{{ $donation->payment_status }}',
                                                    proof_image: '{{ $donation->proof_image ? asset($donation->proof_image) : '' }}',
                                                    pdf_url: '{{ $donation->payment_status === 'paid' ? route('donation.receipt.download', $donation->invoice_number) : '' }}'
                                                })"
                                                class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg transition cursor-pointer"
                                                title="Lihat & Edit Detail Transaksi">
                                            Detail
                                        </button>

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
                                <td colspan="7" class="py-12 text-center text-slate-400">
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

        <!-- POP-UP MODAL: BUKTI TRANSFER (SCREENSHOT PREVIEW TANPA TAB BARU) -->
        <div x-show="showProofModal" 
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl relative border border-slate-200"
                 @click.away="showProofModal = false">
                
                <div class="flex items-center justify-between p-4 sm:p-5 border-b border-slate-100 bg-slate-50/70">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                            <span>📸</span>
                            <span>Bukti Transfer Donatur</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            <span class="font-mono text-emerald-800 font-bold" x-text="proofInvoice"></span> • 
                            <span x-text="proofDonorName"></span>
                        </p>
                    </div>
                    <button type="button" @click="showProofModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 cursor-pointer">
                        ✕
                    </button>
                </div>

                <div class="p-4 sm:p-6 text-center bg-slate-900/5">
                    <img :src="proofImageUrl" alt="Bukti Transfer" class="max-h-[65vh] w-auto mx-auto object-contain rounded-2xl border border-slate-200 shadow-md">
                    <p class="text-xs text-slate-500 mt-3" x-show="proofUploadedAt">
                        Waktu Kirim: <span class="font-bold text-slate-700" x-text="proofUploadedAt"></span>
                    </p>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-3">
                    <a :href="proofImageUrl" download class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl transition inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Simpan Foto</span>
                    </a>
                    <button type="button" @click="showProofModal = false" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs rounded-xl transition cursor-pointer">
                        Tutup Pop-up
                    </button>
                </div>
            </div>
        </div>

        <!-- POP-UP MODAL: DETAIL & EDIT DATA DONASI -->
        <div x-show="showDetailModal" 
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="bg-white rounded-3xl max-w-2xl w-full p-5 sm:p-7 shadow-2xl relative border border-slate-200 max-h-[90vh] overflow-y-auto"
                 @click.away="showDetailModal = false">
                
                <!-- Header Modal -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Detail & Edit Transaksi Donasi</h3>
                        <div class="flex items-center gap-2 mt-1 text-xs text-slate-500">
                            <span>No. Invoice: <strong class="font-mono text-emerald-800" x-text="detailData.invoice"></strong></span>
                            <span>•</span>
                            <span x-text="detailData.date"></span>
                        </div>
                    </div>
                    <button type="button" @click="showDetailModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 cursor-pointer">
                        ✕
                    </button>
                </div>

                <!-- Info Program & Kanal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-xs mb-5">
                    <div>
                        <span class="text-slate-500 block">Program Kampanye:</span>
                        <span class="font-extrabold text-slate-900 block mt-0.5" x-text="detailData.campaign"></span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Kanal Pembayaran:</span>
                        <span class="font-bold text-emerald-800 block mt-0.5" x-text="detailData.channel"></span>
                    </div>
                </div>

                <!-- Form Tersembunyi untuk Konfirmasi Transaksi (mark-paid) -->
                <form id="markPaidForm" method="POST" style="display: none;">
                    @csrf
                </form>

                <!-- Form Edit Data Donasi -->
                <form :action="'/admin/donations/' + detailData.id" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Donatur -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Donatur <span class="text-rose-500">*</span></label>
                            <input type="text" 
                                   name="donor_name" 
                                   x-model="detailData.name" 
                                   required 
                                   class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                        </div>

                        <!-- Email Donatur -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Donatur <span class="text-rose-500">*</span></label>
                            <input type="email" 
                                   name="donor_email" 
                                   x-model="detailData.email" 
                                   required 
                                   class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- No. Telepon / WA -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp / HP</label>
                            <input type="text" 
                                   name="donor_phone" 
                                   x-model="detailData.phone" 
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">
                        </div>

                        <!-- Nominal Donasi (Total Tagihan) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Donasi (Rp) <span class="text-rose-500">*</span></label>
                            <input type="number" 
                                   name="total_amount" 
                                   x-model="detailData.total_amount" 
                                   required 
                                   min="1000"
                                   class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-extrabold text-emerald-900 focus:ring-2 focus:ring-emerald-700">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                        <!-- Status Pembayaran -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status Pembayaran <span class="text-rose-500">*</span></label>
                            <select name="payment_status" 
                                    x-model="detailData.status"
                                    class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl font-bold bg-white focus:ring-2 focus:ring-emerald-700">
                                <option value="pending">● Menunggu (Pending)</option>
                                <option value="paid">✓ Lunas (Paid)</option>
                                <option value="expired">✕ Kedaluwarsa (Expired)</option>
                                <option value="failed">✕ Gagal (Failed)</option>
                            </select>
                        </div>

                        <!-- Checkbox Anonim -->
                        <div class="pt-5">
                            <label class="inline-flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="is_anonymous" value="1" :checked="detailData.is_anonymous" class="w-4 h-4 text-emerald-700 rounded border-slate-300 focus:ring-emerald-600">
                                <span class="text-xs font-bold text-slate-700">Donasi Sebagai Hamba Allah (Anonim)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Catatan Doa Donatur -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Doa / Pesan Kebaikan Donatur</label>
                        <textarea name="prayer_note" 
                                  x-model="detailData.prayer_note"
                                  rows="2" 
                                  placeholder="Doa atau harapan donatur..."
                                  class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700"></textarea>
                    </div>

                    <!-- Bukti Transfer Preview jika ada -->
                    <div x-show="detailData.proof_image" class="p-3 bg-teal-50 border border-teal-200 rounded-2xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img :src="detailData.proof_image" alt="Bukti" class="w-12 h-12 object-cover rounded-lg border border-teal-300">
                            <div>
                                <span class="text-xs font-extrabold text-teal-900 block">Bukti Transfer Donatur Tersedia</span>
                                <span class="text-[11px] text-teal-700">Foto screenshot telah dikirimkan donatur</span>
                            </div>
                        </div>
                        <button type="button" 
                                @click="openProof(detailData.proof_image, detailData.name, detailData.invoice, '')"
                                class="px-3 py-1.5 bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                            Perbesar Foto ↗
                        </button>
                    </div>

                    <!-- Tombol Aksi Form -->
                    <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-100">
                        <div x-show="detailData.pdf_url">
                            <a :href="detailData.pdf_url" target="_blank" class="text-xs font-extrabold text-emerald-800 hover:underline inline-flex items-center gap-1">
                                <span>📄 Unduh Kuitansi Resmi (PDF)</span>
                            </a>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto justify-end">
                            <button type="button" @click="showDetailModal = false" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                                Tutup
                            </button>

                            <!-- Tombol Konfirmasi Transaksi jika status belum lunas -->
                            <button type="button" 
                                    x-show="detailData.status !== 'paid'"
                                    @click="if(confirm('Konfirmasi transaksi #' + detailData.invoice + ' menjadi LUNAS? Saldo program akan otomatis bertambah dan kuitansi resmi dikirim ke donatur.')) { const f = document.getElementById('markPaidForm'); f.action = '/admin/donations/' + detailData.id + '/mark-paid'; f.submit(); }"
                                    class="px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-xs rounded-xl transition shadow-xs cursor-pointer flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Konfirmasi Transaksi</span>
                            </button>

                            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition shadow-xs cursor-pointer">
                                Simpan Perubahan Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.admin>
