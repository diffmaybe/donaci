<x-layouts.app :title="'Status Donasi ' . $donation->invoice_number . ' — Donaci'">
    <div class="max-w-2xl mx-auto py-2 sm:py-4 px-1 sm:px-4">
        <div class="bg-white rounded-2xl sm:rounded-3xl border-2 border-slate-200 overflow-hidden shadow-sm p-4 sm:p-6 md:p-10">
            
            <!-- HEADER STATUS -->
            <div class="text-center mb-8 border-b border-slate-200 pb-6">
                @if(file_exists(public_path('images/logo-yakesma.png')))
                    <div class="flex justify-center mb-5">
                        <img src="{{ asset('images/logo-yakesma.png') }}" alt="Logo YAKESMA" class="h-11 sm:h-12 w-auto object-contain">
                    </div>
                @endif
                <span class="text-xs md:text-sm font-bold text-slate-500 uppercase tracking-widest block mb-2">
                    Nomor Transaksi: {{ $donation->invoice_number }}
                </span>

                @if($donation->payment_status === 'paid')
                    <div class="inline-flex items-center space-x-2 bg-emerald-100 border border-emerald-300 text-emerald-900 px-5 py-2.5 rounded-full text-lg font-extrabold mb-3">
                        <span>✓</span>
                        <span>DONASI BERHASIL DITERIMA</span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                        Terima Kasih, {{ $donation->display_donor_name }}!
                    </h1>
                    <p class="text-base md:text-lg text-slate-600 mt-2">
                        Donasi Anda untuk program <strong>{{ $donation->campaign->title }}</strong> telah kami terima secara sah.
                    </p>
                @elseif($donation->payment_status === 'pending')
                    <div class="inline-flex items-center space-x-2 bg-amber-100 border border-amber-300 text-amber-900 px-5 py-2.5 rounded-full text-lg font-extrabold mb-3">
                        <span class="animate-pulse">●</span>
                        <span>MENUNGGU PEMBAYARAN</span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                        Instruksi Pembayaran Donasi
                    </h1>
                    <p class="text-base text-slate-600 mt-1">
                        Silakan selesaikan pembayaran sebelum batas waktu berakhir.
                    </p>
                @else
                    <div class="inline-flex items-center space-x-2 bg-rose-100 border border-rose-300 text-rose-900 px-5 py-2.5 rounded-full text-lg font-extrabold mb-3">
                        <span>✕</span>
                        <span>PEMBAYARAN KEDALUWARSA / GAGAL</span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                        Waktu Pembayaran Telah Habis
                    </h1>
                @endif
            </div>

            <!-- JIKA STATUS: PAID -->
            @if($donation->payment_status === 'paid')
                <div class="space-y-6">
                    <div class="bg-emerald-50 border-2 border-emerald-300 rounded-2xl p-6 text-center">
                        <div class="text-sm font-semibold text-emerald-800 uppercase">Total Donasi Tersalurkan:</div>
                        <div class="text-3xl md:text-4xl font-extrabold text-emerald-950 mt-1">
                            Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-emerald-700 mt-1">
                            (Donasi Murni: Rp {{ number_format($donation->donation_amount, 0, ',', '.') }} + Biaya Layanan: Rp {{ number_format($donation->fee_amount, 0, ',', '.') }})
                        </div>
                    </div>

                    <!-- TOMBOL UNDUH KUITANSI PDF RESMI -->
                    <div class="text-center pt-2">
                        <a href="{{ route('donation.receipt.download', $donation->invoice_number) }}" 
                           class="inline-flex items-center justify-center space-x-2 w-full py-4 px-6 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xl rounded-2xl shadow transition">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Unduh Kuitansi Resmi (PDF)</span>
                        </a>
                        <p class="text-xs text-slate-500 mt-2">
                            Salinan kuitansi juga telah dikirimkan ke email: <strong>{{ $donation->donor_email }}</strong>
                        </p>
                    </div>
                </div>

            <!-- JIKA STATUS: PENDING -->
            @elseif($donation->payment_status === 'pending')
                <div class="space-y-6">
                    <!-- NOMINAL BESAR & PEMISAHAN KODE UNIK -->
                    <div class="bg-slate-50 border-2 border-slate-300 rounded-2xl p-5 sm:p-6 text-center">
                        <div class="text-xs sm:text-sm font-semibold text-slate-600 uppercase tracking-wider">
                            Total yang Harus Ditransfer:
                        </div>
                        <div class="text-3xl sm:text-4xl font-black text-emerald-800 font-mono tracking-tight mt-1 select-all">
                            Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                        </div>

                        @if($donation->unique_code > 0)
                            <!-- PEMISAHAN TERPISAH: NOMINAL DONASI & KODE UNIK -->
                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-md mx-auto">
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-2xs">
                                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                        Nominal Donasi Murni
                                    </div>
                                    <div class="text-lg sm:text-xl font-black text-slate-900 mt-1">
                                        Rp {{ number_format($donation->donation_amount, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="bg-amber-50 p-3.5 rounded-xl border-2 border-amber-300 text-center shadow-2xs">
                                    <div class="text-xs font-bold text-amber-800 uppercase tracking-wider">
                                        Kode Unik Transaksi
                                    </div>
                                    <div class="text-lg sm:text-xl font-black text-amber-900 font-mono mt-1">
                                        +{{ $donation->unique_code }}
                                    </div>
                                </div>
                            </div>

                            <div class="inline-flex items-center gap-1.5 mt-3.5 bg-amber-50 text-amber-900 border border-amber-300 px-3.5 py-1.5 rounded-xl text-xs font-bold text-left sm:text-center">
                                <span class="text-base">⚠️</span>
                                <span>PENTING: Mohon transfer tepat hingga 3 digit terakhir (<strong class="underline font-black">Kode Unik: {{ $donation->unique_code }}</strong>) untuk membedakan transaksi donasi Anda.</span>
                            </div>

                            <!-- Tombol Salin Nominal -->
                            <div class="mt-3.5 flex justify-center" x-data="{ copiedAmount: false }">
                                <button type="button" 
                                        @click="navigator.clipboard.writeText('{{ (int)$donation->total_amount }}'); copiedAmount = true; setTimeout(() => copiedAmount = false, 2500)"
                                        :class="copiedAmount ? 'bg-emerald-700 text-white' : 'bg-white hover:bg-emerald-50 text-emerald-900 border-2 border-emerald-300'"
                                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-1.5 cursor-pointer shadow-xs">
                                    <span x-show="!copiedAmount">📋 Salin Nominal Transfer (Rp {{ number_format($donation->total_amount, 0, ',', '.') }})</span>
                                    <span x-show="copiedAmount" style="display: none;">✓ Nominal Berhasil Disalin!</span>
                                </button>
                            </div>
                        @else
                            <div class="text-xs text-slate-500 mt-1">
                                Harap transfer tepat sesuai nominal di atas
                            </div>
                        @endif
                    </div>

                    <!-- KONTEN KHUSUS TRANSFER MANUAL BSI -->
                    @if($donation->payment_channel === 'MANUAL_BSI')
                        <div class="border-2 border-teal-300 rounded-2xl p-5 sm:p-6 bg-teal-50/60" x-data="{ copied: false }">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-teal-800 text-white font-extrabold text-xs tracking-wider">
                                        {{ $bsiBankName ?? 'Bank Syariah Indonesia (BSI)' }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-bold text-teal-950">
                                        Rekening Resmi Donasi:
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-teal-800 bg-teal-100 px-2.5 py-0.5 rounded-full shrink-0">
                                    🕌 Bebas Biaya Rp 0
                                </span>
                            </div>

                            <!-- Kotak Nomor Rekening BSI -->
                            <div class="bg-white border-2 border-teal-200 rounded-xl p-4 text-center shadow-xs">
                                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">
                                    Nomor Rekening BSI:
                                </div>
                                <div class="text-2xl sm:text-3xl font-black text-slate-900 font-mono tracking-wider sm:tracking-widest select-all break-all leading-tight">
                                    {{ $donation->tripay_pay_code }}
                                </div>
                                <div class="text-xs sm:text-sm font-extrabold text-teal-900 mt-1">
                                    Atas Nama: {{ $bsiAccountName ?? $institutionName }}
                                </div>
                            </div>

                            <!-- Tombol Salin Nomor Rekening BSI -->
                            <button type="button" 
                                    @click="navigator.clipboard.writeText('{{ $donation->tripay_pay_code }}'); copied = true; setTimeout(() => copied = false, 3000)"
                                    :class="copied ? 'bg-teal-700 ring-2 ring-teal-500/30 text-white' : 'bg-teal-800 hover:bg-teal-900 active:bg-teal-950 text-white shadow-sm'"
                                    class="mt-3 w-full py-3.5 px-4 font-extrabold text-base sm:text-lg rounded-xl transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                                <template x-if="!copied">
                                    <span class="inline-flex items-center gap-2">
                                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <span>Salin Nomor Rekening BSI</span>
                                    </span>
                                </template>
                                <template x-if="copied">
                                    <span class="inline-flex items-center gap-2 text-white font-black">
                                        <svg class="w-5 h-5 shrink-0 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>✓ Berhasil Disalin ke Clipboard!</span>
                                    </span>
                                </template>
                            </button>

                            @if(!empty($bsiWhatsappConfirmation))
                                @php
                                    $cleanWa = preg_replace('/[^0-9]/', '', $bsiWhatsappConfirmation);
                                    if (str_starts_with($cleanWa, '0')) {
                                        $cleanWa = '62' . substr($cleanWa, 1);
                                    }
                                    $waMessage = "Assalamu'alaikum Admin Donaci,\n\nSaya telah mentransfer donasi manual via BSI:\n- No. Invoice: " . $donation->invoice_number . "\n- Program: " . $donation->campaign->title . "\n- Nama: " . $donation->donor_name . "\n- Nominal Donasi: Rp " . number_format($donation->donation_amount, 0, ',', '.') . ($donation->unique_code > 0 ? "\n- Kode Unik: " . $donation->unique_code : "") . "\n- Total Ditransfer: Rp " . number_format($donation->total_amount, 0, ',', '.') . "\n\nMohon diverifikasi. Terima kasih.";
                                    $waUrl = "https://wa.me/{$cleanWa}?text=" . rawurlencode($waMessage);
                                @endphp
                                <div class="mt-4 pt-3 border-t border-teal-200">
                                    <a href="{{ $waUrl }}" target="_blank"
                                       class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-extrabold text-base rounded-xl transition flex items-center justify-center gap-2 shadow-sm">
                                        <span>💬</span>
                                        <span>Konfirmasi Bukti Transfer via WhatsApp</span>
                                    </a>
                                    <p class="text-xs text-slate-500 mt-2 text-center">
                                        Setelah melakukan transfer, klik tombol di atas untuk mengirim bukti transfer ke WhatsApp admin yayasan.
                                    </p>
                                </div>
                            @endif
                        </div>

                    <!-- KONTEN KHUSUS QRIS -->
                    @elseif($donation->payment_channel === 'QRIS' && $donation->tripay_qr_url)
                        <div class="border-2 border-slate-200 rounded-2xl p-6 text-center bg-white shadow-sm">
                            <span class="bg-emerald-100 text-emerald-800 font-extrabold text-xs px-3 py-1 rounded-full uppercase">
                                QRIS Standar Bank Indonesia
                            </span>
                            <h3 class="text-xl font-bold text-slate-900 mt-2 mb-4">
                                Scan Kode QR di Bawah Ini:
                            </h3>

                            <div class="inline-block p-4 bg-white border-4 border-slate-900 rounded-2xl shadow-inner">
                                <img src="{{ $donation->tripay_qr_url }}" alt="QRIS Donasi" class="w-64 h-64 mx-auto object-contain">
                            </div>

                            <p class="text-sm md:text-base text-slate-700 mt-4 leading-relaxed max-w-md mx-auto">
                                Buka aplikasi m-Banking (BCA, Mandiri, BRI, BNI) atau E-Wallet (GoPay, OVO, ShopeePay, DANA) Anda, lalu pilih menu <strong>Scan / Bayar QRIS</strong>.
                            </p>
                        </div>

                    <!-- KONTEN KHUSUS VIRTUAL ACCOUNT / MINIMARKET (RESPONSIF RAMAH HP & LANSIA) -->
                    @elseif($donation->tripay_pay_code)
                        <div class="border-2 border-slate-200 rounded-2xl p-4 sm:p-6 bg-slate-50/60" x-data="{ copied: false }">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-800 text-white font-extrabold text-xs tracking-wider">
                                        {{ $donation->payment_channel }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-bold text-slate-700">
                                        Nomor Virtual Account Resmi:
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-emerald-800 bg-emerald-100/90 px-2 py-0.5 rounded-full shrink-0">
                                    ⚡ Otomatis
                                </span>
                            </div>

                            <!-- Kotak Nomor VA: Lebar Penuh & Teks Jelas -->
                            <div class="bg-white border-2 border-slate-300 rounded-xl p-3.5 sm:p-4 text-center shadow-xs">
                                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">
                                    Nomor Pembayaran:
                                </div>
                                <div class="text-2xl sm:text-3xl font-black text-slate-900 font-mono tracking-wider sm:tracking-widest select-all break-all leading-tight">
                                    {{ $donation->tripay_pay_code }}
                                </div>
                            </div>

                            <!-- Tombol Salin Lebar Penuh (Touch-friendly & Tidak Terpotong di Layar HP Manapun) -->
                            <button type="button" 
                                    @click="navigator.clipboard.writeText('{{ $donation->tripay_pay_code }}'); copied = true; setTimeout(() => copied = false, 3000)"
                                    :class="copied ? 'bg-emerald-700 ring-2 ring-emerald-500/30 text-white' : 'bg-emerald-800 hover:bg-emerald-900 active:bg-emerald-950 text-white shadow-sm'"
                                    class="mt-3 w-full py-3.5 px-4 font-extrabold text-base sm:text-lg rounded-xl transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                                <template x-if="!copied">
                                    <span class="inline-flex items-center gap-2">
                                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <span>Salin Nomor Virtual Account</span>
                                    </span>
                                </template>
                                <template x-if="copied">
                                    <span class="inline-flex items-center gap-2 text-white font-black">
                                        <svg class="w-5 h-5 shrink-0 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>✓ Berhasil Disalin ke Clipboard!</span>
                                    </span>
                                </template>
                            </button>

                            <p class="text-xs text-slate-500 mt-2.5 text-center leading-relaxed">
                                Salin nomor di atas lalu tempel pada menu transfer Virtual Account di m-Banking atau ATM Anda.
                            </p>
                        </div>
                    @endif

                    <!-- PETUNJUK LANGKAH-LANGKAH -->
                    <div class="border-t border-slate-200 pt-6">
                        @if($donation->payment_channel === 'MANUAL_BSI')
                            <h4 class="font-bold text-lg text-slate-900 mb-3">Langkah Transfer Manual BSI:</h4>
                            <ol class="list-decimal list-inside space-y-2 text-base text-slate-700">
                                <li>Buka aplikasi <strong>BSI Mobile</strong>, ATM, atau mobile banking bank lain milik Anda.</li>
                                <li>Pilih menu <strong>Transfer Antar Rekening BSI</strong> (atau <strong>Transfer Antar Bank</strong> dengan memilih Bank Syariah Indonesia / Kode 451 jika dari bank lain).</li>
                                <li>Masukkan nomor rekening: <strong>{{ $donation->tripay_pay_code }}</strong> (a.n. {{ $bsiAccountName ?? $institutionName }}).</li>
                                <li>Masukkan nominal transfer tepat sejumlah <strong>Rp {{ number_format($donation->total_amount, 0, ',', '.') }}</strong> tanpa pembulatan.</li>
                                <li>Setelah transfer berhasil, klik tombol <strong>Konfirmasi Bukti Transfer via WhatsApp</strong> di atas. Admin yayasan akan segera memverifikasi donasi Anda.</li>
                            </ol>
                        @else
                            <h4 class="font-bold text-lg text-slate-900 mb-3">Langkah Pembayaran Mudah:</h4>
                            <ol class="list-decimal list-inside space-y-2 text-base text-slate-700">
                                <li>Buka aplikasi perbankan atau dompet digital Anda di smartphone.</li>
                                <li>Pilih menu pembayaran transfer / scan QRIS sesuai metode di atas.</li>
                                <li>Pastikan nama penerima tertera <strong>{{ $institutionName }}</strong>.</li>
                                <li>Setelah pembayaran sukses, halaman ini akan otomatis terverifikasi.</li>
                            </ol>
                        @endif
                    </div>

                    <!-- TOMBOL CEK STATUS / REFRESH -->
                    <div class="pt-4 flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('donation.status', $donation->invoice_number) }}" 
                           class="flex-1 py-3.5 px-4 bg-slate-800 hover:bg-slate-900 text-white font-bold text-center rounded-xl transition">
                            🔄 Cek Status Pembayaran
                        </a>

                        <!-- TOMBOL TESTING MODE: SIMULASI BAYAR SUKSES -->
                        <form action="{{ route('donation.simulate.paid', $donation->invoice_number) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-3.5 px-4 bg-amber-600 hover:bg-amber-700 text-white font-bold text-center rounded-xl transition cursor-pointer"
                                    title="Klik ini untuk mencoba alur pembayaran berhasil pada mode simulasi/pengujian">
                                ⚡ Simulasi Bayar Sukses (Uji Coba)
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- TOMBOL KEMBALI -->
            <div class="border-t border-slate-200 mt-8 pt-6 text-center">
                <a href="{{ route('campaign.show', $donation->campaign->slug) }}" class="text-emerald-800 hover:text-emerald-950 font-bold text-base">
                    ← Kembali ke Halaman Program Donasi
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
