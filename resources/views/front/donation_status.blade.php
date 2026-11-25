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
                    @if($donation->proof_image)
                        <div class="inline-flex items-center space-x-2 bg-emerald-100 border border-emerald-300 text-emerald-900 px-5 py-2.5 rounded-full text-base sm:text-lg font-extrabold mb-3">
                            <span>✓</span>
                            <span>BUKTI TRANSFER TERKIRIM</span>
                        </div>
                        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                            Bukti Transfer Berhasil Dikirim!
                        </h1>
                        <p class="text-base text-slate-600 mt-2 max-w-lg mx-auto">
                            Admin yayasan akan segera memeriksa dan memverifikasi donasi Anda.
                        </p>
                    @else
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
                    @endif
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
                        @php
                            $mailToken = \App\Models\Setting::get('mailketing_api_token', 'DEV_MAILKETING_TOKEN');
                            $isSimulatedEmail = empty($mailToken) || $mailToken === 'DEV_MAILKETING_TOKEN' || str_starts_with($mailToken, 'DEV_');
                        @endphp
                        @if($isSimulatedEmail)
                            <div class="mt-3 text-xs bg-amber-50 border border-amber-300 text-amber-900 rounded-xl p-3 text-left">
                                <span class="font-bold block mb-1">ℹ️ Info Simulasi Email (Sandbox):</span>
                                Token Mailketing saat ini masih menggunakan nilai dummy (<code>DEV_MAILKETING_TOKEN</code>), sehingga email dicatat di riwayat database sistem dan tidak dikirim ke internet. Untuk mengirim email nyata ke inbox Gmail donatur, masukkan Token API asli di <strong>Panel Admin &gt; Pengaturan</strong>.
                            </div>
                        @endif
                    </div>
                </div>

            <!-- JIKA STATUS: PENDING -->
            @elseif($donation->payment_status === 'pending')
                
                @if($donation->proof_image)
                    <!-- TAMPILAN KHUSUS SETELAH BUKTI TRANSFER TERKIRIM (CARD TRANSAKSI DIHAPUS) -->
                    <div class="space-y-6">
                        <div class="bg-emerald-50/70 border-2 border-emerald-300 rounded-3xl p-6 sm:p-8 text-center shadow-xs">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-emerald-600 text-white rounded-full flex items-center justify-center text-3xl sm:text-4xl mx-auto shadow-md mb-4">
                                ✓
                            </div>
                            <h3 class="text-xl sm:text-2xl font-black text-emerald-950">
                                Bukti Transfer Berhasil Dikirim!
                            </h3>
                            <p class="text-sm sm:text-base text-emerald-800 mt-2 max-w-md mx-auto leading-relaxed font-medium">
                                Admin yayasan akan segera memeriksa dan memverifikasi donasi Anda.
                            </p>

                            <!-- Rincian Singkat Donasi -->
                            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-200 mt-6 text-left max-w-md mx-auto space-y-2.5 text-xs sm:text-sm shadow-xs">
                                <div class="flex justify-between items-start pb-2 border-b border-slate-100 gap-2">
                                    <span class="text-slate-500 shrink-0">Program:</span>
                                    <span class="font-extrabold text-slate-900 text-right">{{ $donation->campaign->title }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-slate-100">
                                    <span class="text-slate-500">Nama Donatur:</span>
                                    <span class="font-bold text-slate-800">{{ $donation->display_donor_name }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-slate-100">
                                    <span class="text-slate-500">Total Donasi:</span>
                                    <span class="font-black text-emerald-800 text-base">Rp {{ number_format($donation->total_amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500">Waktu Kirim Bukti:</span>
                                    <span class="font-bold text-slate-700">
                                        {{ $donation->proof_uploaded_at ? $donation->proof_uploaded_at->translatedFormat('d F Y, H:i') . ' WIB' : 'Baru saja' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Foto Bukti yang Diunggah -->
                            <div class="mt-6 max-w-xs mx-auto">
                                <span class="text-xs font-bold text-emerald-900 block mb-2">Foto Bukti Transfer:</span>
                                <a href="{{ asset($donation->proof_image) }}" target="_blank" class="block rounded-2xl overflow-hidden border-2 border-emerald-300 shadow-sm group bg-white">
                                    <img src="{{ asset($donation->proof_image) }}" alt="Bukti Transfer" class="w-full h-48 object-cover group-hover:scale-105 transition duration-200">
                                </a>
                                <span class="text-[11px] text-emerald-700 mt-1.5 block">Klik foto untuk melihat ukuran penuh ↗</span>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="pt-2 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('donation.status', $donation->invoice_number) }}" 
                               class="flex-1 py-3.5 px-4 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-center rounded-xl transition shadow cursor-pointer">
                                🔄 Cek Status Verifikasi
                            </a>
                            <a href="{{ route('home') }}" 
                               class="flex-1 py-3.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-center rounded-xl transition">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                @else
                    <!-- CARD TRANSAKSI KETIKA BELUM MENGIRIM BUKTI TRANSFER -->
                    <div class="space-y-6">
                        <!-- NOMINAL BESAR & TOMBOL SALIN (MINIMALIS) -->
                        <div class="bg-slate-50 border-2 border-slate-300 rounded-2xl p-5 sm:p-6 text-center">
                            <div class="text-xs sm:text-sm font-semibold text-slate-600 uppercase tracking-wider">
                                Total yang Harus Ditransfer:
                            </div>
                            <div class="text-3xl sm:text-4xl font-black text-emerald-800 font-mono tracking-tight mt-1 select-all">
                                Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                            </div>

                            <!-- Tombol Salin Nominal Simpel & Minimalis -->
                            <div class="mt-4 flex justify-center" x-data="{ copiedAmount: false }">
                                <button type="button" 
                                        @click="copyToClipboard('{{ (int)$donation->total_amount }}'); copiedAmount = true; setTimeout(() => copiedAmount = false, 2500)"
                                        :class="copiedAmount ? 'bg-emerald-700 text-white' : 'bg-white hover:bg-emerald-50 text-emerald-900 border-2 border-emerald-400 shadow-xs'"
                                        class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 cursor-pointer">
                                    <span x-show="!copiedAmount">📋 Salin Nominal Transfer (Rp {{ number_format($donation->total_amount, 0, ',', '.') }})</span>
                                    <span x-show="copiedAmount" style="display: none;">✓ Nominal Berhasil Disalin!</span>
                                </button>
                            </div>
                        </div>

                        <!-- KONTEN KHUSUS TRANSFER BSI -->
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
                                        @click="copyToClipboard('{{ $donation->tripay_pay_code }}'); copied = true; setTimeout(() => copied = false, 3000)"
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
                            </div>

                        <!-- KONTEN KHUSUS QRIS -->
                        @elseif((in_array($donation->payment_channel, ['QRIS', 'QRIS2']) || !empty($donation->tripay_qr_url)) && $donation->tripay_qr_url)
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

                                @if($donation->tripay_pay_url)
                                    <div class="mt-4 pt-3 border-t border-slate-100">
                                        <a href="{{ $donation->tripay_pay_url }}" target="_blank"
                                           class="inline-flex items-center justify-center gap-2 py-2.5 px-5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm rounded-xl transition shadow-xs">
                                            <span>Buka Halaman Pembayaran QRIS →</span>
                                        </a>
                                    </div>
                                @endif
                            </div>

                        <!-- KONTEN KHUSUS E-WALLET DENGAN URL PEMBAYARAN -->
                        @elseif($donation->tripay_pay_url && empty($donation->tripay_pay_code))
                            <div class="border-2 border-emerald-300 rounded-2xl p-5 sm:p-6 bg-emerald-50/60 text-center">
                                <span class="bg-emerald-100 text-emerald-800 font-extrabold text-xs px-3 py-1 rounded-full uppercase">
                                    Pembayaran {{ $donation->payment_channel }}
                                </span>
                                <h3 class="text-xl font-bold text-slate-900 mt-2 mb-2">
                                    Lanjutkan Pembayaran {{ $donation->payment_channel }}
                                </h3>
                                <p class="text-sm text-slate-600 mb-5 max-w-md mx-auto">
                                    Klik tombol di bawah ini untuk membuka halaman pembayaran resmi dan menyelesaikan donasi Anda.
                                </p>

                                <a href="{{ $donation->tripay_pay_url }}" target="_blank"
                                   class="inline-flex items-center justify-center gap-2 w-full py-4 px-6 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-extrabold text-lg rounded-xl shadow-md transition cursor-pointer">
                                    <span>📱 Buka Pembayaran {{ $donation->payment_channel }}</span>
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>

                        <!-- KONTEN KHUSUS VIRTUAL ACCOUNT -->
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

                                <div class="bg-white border-2 border-slate-300 rounded-xl p-3.5 sm:p-4 text-center shadow-xs">
                                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">
                                        Nomor Pembayaran:
                                    </div>
                                    <div class="text-2xl sm:text-3xl font-black text-slate-900 font-mono tracking-wider sm:tracking-widest select-all break-all leading-tight">
                                        {{ $donation->tripay_pay_code }}
                                    </div>
                                </div>

                                <button type="button" 
                                        @click="copyToClipboard('{{ $donation->tripay_pay_code }}'); copied = true; setTimeout(() => copied = false, 3000)"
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
                            </div>
                        @endif

                        <!-- FITUR UNGGAH SCREENSHOT BUKTI TRANSFER -->
                        <div class="border-2 border-emerald-300 rounded-2xl p-5 sm:p-6 bg-emerald-50/50 shadow-xs">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-8 h-8 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-base shadow-xs shrink-0">
                                    📸
                                </span>
                                <div>
                                    <h4 class="text-base font-extrabold text-slate-900 leading-tight">
                                        Kirim Bukti Transfer (Screenshot)
                                    </h4>
                                    <span class="text-xs text-slate-500 font-medium">Unggah foto atau tangkapan layar bukti transfer Anda</span>
                                </div>
                            </div>

                            <form action="{{ route('donation.proof.upload', $donation->invoice_number) }}" method="POST" enctype="multipart/form-data" class="mt-3.5 space-y-3">
                                @csrf
                                <div class="relative">
                                    <input type="file" 
                                           name="proof_image" 
                                           id="proof_image" 
                                           accept="image/*" 
                                           required
                                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-800 file:text-white hover:file:bg-emerald-900 file:cursor-pointer border border-slate-300 rounded-xl cursor-pointer bg-white focus:outline-none">
                                </div>
                                <button type="submit" 
                                        class="w-full py-3 px-4 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-extrabold text-xs sm:text-sm rounded-xl transition flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                                    <span>📤</span>
                                    <span>Kirim Bukti Transfer Sekarang</span>
                                </button>
                            </form>
                        </div>

                        <!-- PETUNJUK LANGKAH-LANGKAH -->
                        <div class="border-t border-slate-200 pt-6">
                            @if($donation->payment_channel === 'MANUAL_BSI')
                                <h4 class="font-bold text-lg text-slate-900 mb-3">Langkah Transfer BSI:</h4>
                                <ol class="list-decimal list-inside space-y-2 text-base text-slate-700">
                                    <li>Buka aplikasi <strong>BSI Mobile</strong>, ATM, atau mobile banking bank lain milik Anda.</li>
                                    <li>Pilih menu <strong>Transfer Antar Rekening BSI</strong> (atau <strong>Transfer Antar Bank</strong> dengan memilih Bank Syariah Indonesia / Kode 451 jika dari bank lain).</li>
                                    <li>Masukkan nomor rekening: <strong>{{ $donation->tripay_pay_code }}</strong> (a.n. {{ $bsiAccountName ?? $institutionName }}).</li>
                                    <li>Masukkan nominal transfer tepat sejumlah <strong>Rp {{ number_format($donation->total_amount, 0, ',', '.') }}</strong> tanpa pembulatan.</li>
                                    <li>Setelah transfer berhasil, unggah foto bukti transfer Anda pada formulir di atas. Admin yayasan akan segera memverifikasi donasi Anda.</li>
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
            @endif

            <!-- TOMBOL KEMBALI -->
            <div class="border-t border-slate-200 mt-8 pt-6 text-center">
                <a href="{{ route('campaign.show', $donation->campaign->slug) }}" class="text-emerald-800 hover:text-emerald-950 font-bold text-base">
                    ← Kembali ke Halaman Program Donasi
                </a>
            </div>
        </div>
    </div>

    <!-- Script Salin Clipboard Cadangan untuk Layar HP / Non-HTTPS -->
    <script>
        if (typeof window.copyToClipboard !== 'function') {
            window.copyToClipboard = function(text) {
                if (!text && text !== 0) return Promise.resolve(false);
                text = String(text).trim();

                if (navigator.clipboard && window.isSecureContext) {
                    return navigator.clipboard.writeText(text).then(function() {
                        return true;
                    }).catch(function() {
                        return fallbackCopyText(text);
                    });
                } else {
                    return Promise.resolve(fallbackCopyText(text));
                }
            };

            function fallbackCopyText(text) {
                try {
                    var textArea = document.createElement("textarea");
                    textArea.value = text;
                    textArea.style.position = "fixed";
                    textArea.style.top = "0";
                    textArea.style.left = "0";
                    textArea.style.width = "2em";
                    textArea.style.height = "2em";
                    textArea.style.padding = "0";
                    textArea.style.border = "none";
                    textArea.style.outline = "none";
                    textArea.style.boxShadow = "none";
                    textArea.style.background = "transparent";
                    document.body.appendChild(textArea);
                    textArea.focus();
                    textArea.select();
                    textArea.setSelectionRange(0, 99999);
                    var successful = document.execCommand('copy');
                    document.body.removeChild(textArea);
                    return successful;
                } catch (err) {
                    console.warn('Fallback copy failed:', err);
                    return false;
                }
            }
        }
    </script>
</x-layouts.app>
