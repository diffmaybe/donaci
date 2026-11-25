<x-layouts.admin :title="'Detail Transaksi ' . $donation->invoice_number . ' — Donaci Admin'" headerTitle="Detail Transaksi Donasi">
    <div class="space-y-6 max-w-5xl">
        
        <!-- BACK & STATUS HEADER -->
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.donations.index') }}" class="text-sm font-bold text-slate-600 hover:text-slate-900 inline-flex items-center space-x-1">
                <span>← Kembali ke Daftar Transaksi</span>
            </a>

            <div>
                @if($donation->payment_status === 'paid')
                    <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                        <span>✓</span>
                        <span>TERVERIFIKASI LUNAS</span>
                    </span>
                @elseif($donation->payment_status === 'pending')
                    <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 border border-amber-300">
                        <span class="animate-pulse">●</span>
                        <span>MENUNGGU PEMBAYARAN</span>
                    </span>
                @else
                    <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800 border border-rose-300">
                        <span>✕</span>
                        <span>{{ strtoupper($donation->payment_status) }}</span>
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- KOLOM KIRI: RINCIAN LENGKAP (8 Kolom) -->
            <div class="lg:col-span-8 space-y-6">
                <!-- KARTU DATA TRANSAKSI -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
                    <div class="flex justify-between items-start border-b border-slate-100 pb-4 mb-4">
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Nomor Invoice</span>
                            <h2 class="text-2xl font-mono font-extrabold text-slate-900 mt-0.5">{{ $donation->invoice_number }}</h2>
                        </div>
                        <div class="text-right text-xs text-slate-500">
                            <div>Dibuat: {{ $donation->created_at->format('d/m/Y H:i:s') }} WIB</div>
                            @if($donation->paid_at)
                                <div class="text-emerald-700 font-bold mt-0.5">Lunas: {{ $donation->paid_at->format('d/m/Y H:i:s') }} WIB</div>
                            @endif
                        </div>
                    </div>

                    <!-- DATA DONATUR -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Nama Donatur Tertera:</span>
                            <span class="font-extrabold text-slate-900 text-base">{{ $donation->donor_name }}</span>
                            @if($donation->is_anonymous)
                                <span class="text-xs bg-slate-200 text-slate-700 px-2 py-0.5 rounded font-bold ml-1">Tampil Publik: Hamba Allah</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Email Penerima Kuitansi:</span>
                            <span class="font-bold text-slate-900">{{ $donation->donor_email }}</span>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">No. WhatsApp / HP:</span>
                            <span class="font-bold text-slate-900">{{ $donation->donor_phone ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Program Donasi:</span>
                            <a href="{{ route('campaign.show', $donation->campaign->slug) }}" target="_blank" class="font-bold text-emerald-800 hover:underline">
                                {{ $donation->campaign->title }} ↗
                            </a>
                        </div>
                    </div>

                    <!-- RINCIAN FINANSIAL -->
                    <div class="border-t border-slate-100 pt-4">
                        <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Rincian Finansial</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between py-1 border-b border-slate-100">
                                <span class="text-slate-600">Nominal Donasi Murni Program:</span>
                                <span class="font-extrabold text-slate-900">Rp {{ number_format($donation->donation_amount, 0, ',', '.') }}</span>
                            </div>
                            @if($donation->unique_code > 0)
                                <div class="flex justify-between py-1 border-b border-slate-100 text-teal-900">
                                    <span class="text-slate-600">Kode Unik Transfer (Pembeda Transaksi):</span>
                                    <span class="font-extrabold text-teal-800">+Rp {{ number_format($donation->unique_code, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if($donation->fee_amount > 0)
                                <div class="flex justify-between py-1 border-b border-slate-100">
                                    <span class="text-slate-600">Biaya Layanan Payment Gateway (Ditanggung Donatur):</span>
                                    <span class="font-bold text-slate-700">Rp {{ number_format($donation->fee_amount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between py-2 text-base font-extrabold text-emerald-900 bg-emerald-50/60 px-3 rounded-lg">
                                <span>TOTAL DIBAYARKAN:</span>
                                <span>Rp {{ number_format($donation->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- DOA DONATUR -->
                    @if($donation->prayer_note)
                        <div class="mt-6 p-4 bg-amber-50/70 border border-amber-200 rounded-xl">
                            <span class="text-xs font-bold text-amber-800 uppercase tracking-wide block">Doa & Niat Kebaikan Donatur:</span>
                            <p class="text-slate-800 italic mt-1 text-sm font-medium">"{{ $donation->prayer_note }}"</p>
                        </div>
                    @endif

                    <!-- RINCIAN TEKNIS PEMBAYARAN -->
                    <div class="mt-6 border-t border-slate-100 pt-4">
                        @if($donation->payment_channel === 'MANUAL_BSI')
                            <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Rincian Rekening BSI</h3>
                            <div class="grid grid-cols-2 gap-3 text-xs bg-teal-50/60 p-3.5 rounded-xl border border-teal-200">
                                <div>
                                    <span class="text-slate-500 block">Metode Pembayaran:</span>
                                    <span class="font-extrabold text-teal-950">Bank Syariah Indonesia (BSI)</span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Nomor Rekening Tujuan:</span>
                                    <span class="font-black font-mono text-slate-900">{{ $donation->tripay_pay_code ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Status Verifikasi:</span>
                                    <span class="font-bold {{ $donation->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                                        {{ $donation->payment_status === 'paid' ? '✓ Telah Diverifikasi Lunas' : '● Menunggu Verifikasi Admin' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Batas Waktu Transfer:</span>
                                    <span class="font-bold text-slate-900">{{ $donation->expired_at ? $donation->expired_at->format('d/m/Y H:i') : '-' }} WIB</span>
                                </div>
                            </div>
                        @else
                            <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Rincian Teknis Gateway (Tripay)</h3>
                            <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 p-3.5 rounded-xl border border-slate-200 font-mono">
                                <div>
                                    <span class="text-slate-400 block font-sans">Kanal Pembayaran:</span>
                                    <span class="font-bold text-slate-900">{{ $donation->payment_channel }} ({{ $donation->payment_method }})</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block font-sans">Referensi Tripay:</span>
                                    <span class="font-bold text-slate-900">{{ $donation->tripay_reference ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block font-sans">Nomor VA / Kode Bayar:</span>
                                    <span class="font-bold text-slate-900">{{ $donation->tripay_pay_code ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block font-sans">Batas Kedaluwarsa:</span>
                                    <span class="font-bold text-slate-900">{{ $donation->expired_at ? $donation->expired_at->format('d/m/Y H:i') : '-' }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- RIWAYAT LOG AUDIT (WEBHOOK & EMAIL) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
                    <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4">Riwayat Log Transaksi & Webhook</h3>

                    @if($donation->paymentLogs->isEmpty() && $donation->emailLogs->isEmpty())
                        <p class="text-xs text-slate-400">Belum ada riwayat aktivitas log untuk transaksi ini.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($donation->paymentLogs as $log)
                                <div class="text-xs p-3 rounded-lg bg-slate-50 border border-slate-200">
                                    <div class="flex justify-between items-center font-bold text-slate-700">
                                        <span>Webhook Tripay: {{ $log->event_type }} (HTTP {{ $log->status_code }})</span>
                                        <span class="text-slate-400 font-normal">{{ $log->created_at->format('d/m/Y H:i:s') }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-1 font-mono break-all">
                                        IP: {{ $log->ip_address }} | Payload: {{ json_encode($log->payload) }}
                                    </div>
                                </div>
                            @endforeach

                            @foreach($donation->emailLogs as $elog)
                                <div class="text-xs p-3 rounded-lg bg-emerald-50/50 border border-emerald-200">
                                    <div class="flex justify-between items-center font-bold text-emerald-900">
                                        <span>Email Mailketing: {{ $elog->email_type }} ({{ strtoupper($elog->delivery_status) }})</span>
                                        <span class="text-slate-400 font-normal">{{ $elog->created_at->format('d/m/Y H:i:s') }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-600 mt-1">
                                        Tujuan: {{ $elog->recipient_email }} | Subjek: {{ $elog->subject }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- KOLOM KANAN: AKSI CEPAT PENGURUS (4 Kolom) -->
            <div class="lg:col-span-4 space-y-5">
                
                <!-- KARTU BUKTI TRANSFER SCREENSHOT (JIKA ADA) -->
                @if($donation->proof_image)
                    <div class="bg-white rounded-2xl border-2 border-emerald-300 shadow-xs p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-black text-emerald-950 uppercase tracking-wider flex items-center gap-1.5">
                                <span>📸</span>
                                <span>Bukti Transfer Donatur</span>
                            </h3>
                            <span class="text-[11px] text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                {{ $donation->proof_uploaded_at ? $donation->proof_uploaded_at->format('d/m/Y H:i') : 'Tersedia' }}
                            </span>
                        </div>
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50 text-center">
                            <a href="{{ asset($donation->proof_image) }}" target="_blank" title="Klik untuk membuka screenshot ukuran penuh">
                                <img src="{{ asset($donation->proof_image) }}" alt="Bukti Transfer {{ $donation->invoice_number }}" class="w-full max-h-72 object-contain mx-auto hover:opacity-90 transition">
                            </a>
                        </div>
                        <div class="text-center pt-1">
                            <a href="{{ asset($donation->proof_image) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-extrabold text-emerald-800 hover:text-emerald-950 underline">
                                <span>Buka Gambar Ukuran Penuh ↗</span>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- KARTU AKSI CEPAT -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Aksi Pengurus</h3>

                    <!-- Cetak PDF (jika lunas) -->
                    @if($donation->payment_status === 'paid')
                        <a href="{{ route('donation.receipt.download', $donation->invoice_number) }}" 
                           class="w-full inline-flex items-center justify-center space-x-2 py-3 px-4 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-sm rounded-xl transition shadow">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Unduh Kuitansi PDF</span>
                        </a>

                        <!-- Kirim Ulang Email Mailketing -->
                        <form action="{{ route('admin.donations.resend-receipt', $donation->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-3 px-4 bg-slate-800 hover:bg-slate-900 text-white font-bold text-sm rounded-xl transition cursor-pointer">
                                ✉ Kirim Ulang Email Kuitansi
                            </button>
                        </form>
                    @endif

                    <!-- Verifikasi Manual (Khusus Pending) -->
                    @if($donation->payment_status === 'pending')
                        <div class="p-4 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900 leading-relaxed">
                            <strong>Konfirmasi Manual:</strong> Gunakan ini jika donatur melakukan transfer manual langsung ke rekening bank yayasan.
                        </div>

                        <form action="{{ route('admin.donations.mark-paid', $donation->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengonfirmasi donasi ini menjadi LUNAS secara manual? Tindakan ini akan mengupdate saldo program dan mengirimkan kuitansi email ke donatur.');">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-3.5 px-4 bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-sm rounded-xl transition cursor-pointer shadow">
                                ✓ Konfirmasi Lunas Manual
                            </button>
                        </form>
                    @endif

                    <!-- Tautan Status Publik -->
                    <a href="{{ route('donation.status', $donation->invoice_number) }}" target="_blank"
                       class="w-full block text-center py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                        Buka Halaman Bayar Publik ↗
                    </a>
                </div>

            </div>

        </div>

    </div>
</x-layouts.admin>
