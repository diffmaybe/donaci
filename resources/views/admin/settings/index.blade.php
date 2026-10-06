<x-layouts.admin title="Pengaturan Sistem & Integrasi API — Donaci Admin" headerTitle="Pengaturan Integrasi Gateway & Lembaga">
    <div class="max-w-4xl space-y-6">
        
        <div class="border-b border-slate-200 pb-4">
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pengaturan Sistem & Integrasi Gateway</h1>
            <p class="text-sm text-slate-500 mt-1">Konfigurasi API Mailketing untuk pengiriman email nyata, Tripay, dan profil lembaga</p>
        </div>

        <!-- PERINGATAN STATUS EMAIL MAILKETING -->
        @if($isSimulatedMailketing)
            <div class="p-5 bg-amber-50 border-2 border-amber-300 rounded-2xl text-amber-900 flex items-start space-x-3.5 shadow-xs">
                <svg class="w-7 h-7 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="text-sm">
                    <strong class="font-extrabold text-base block mb-1">Status: Mode Simulasi Email Aktif (Sandbox)</strong>
                    <p class="leading-relaxed">
                        Saat ini Token API Mailketing masih menggunakan nilai bawaan (<code>DEV_MAILKETING_TOKEN</code>). Sistem merekam seluruh email kuitansi di database, tetapi <strong>belum mengirimkan email nyata ke inbox Gmail donatur</strong> agar tidak terjadi error otentikasi.
                    </p>
                    <p class="mt-2 font-bold text-amber-800">
                        👉 Masukkan <strong>Token API Mailketing asli</strong> Anda di formulir bawah ini agar email kuitansi otomatis langsung terkirim ke kotak masuk donatur!
                    </p>
                </div>
            </div>
        @else
            <div class="p-4 bg-emerald-50 border-2 border-emerald-300 rounded-2xl text-emerald-900 flex items-center space-x-3 shadow-xs">
                <svg class="w-6 h-6 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm font-bold">
                    ✓ Token API Mailketing Terisi. Sistem siap mengirimkan email kuitansi resmi ke seluruh donatur.
                </div>
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="p-5 bg-rose-50 border-2 border-rose-300 rounded-2xl text-rose-900 shadow-xs">
                <div class="flex items-center space-x-2 font-black text-base text-rose-800 mb-2">
                    <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Terdapat Kesalahan Pengisian Formulir Pengaturan:</span>
                </div>
                <ul class="list-disc list-inside text-sm space-y-1 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KOTAK TES PENGIRIMAN EMAIL -->
        <div class="bg-white rounded-2xl border-2 border-emerald-200 shadow-xs p-6 bg-gradient-to-r from-white to-emerald-50/40">
            <h2 class="text-base font-extrabold text-emerald-900 uppercase tracking-wider mb-1 flex items-center space-x-2">
                <span>✉</span>
                <span>Uji Coba Pengiriman Email Sekarang</span>
            </h2>
            <p class="text-xs md:text-sm text-slate-600 mb-4">
                Kirim email uji coba ke alamat email Anda untuk memastikan integrasi Mailketing berjalan lancar:
            </p>

            <form action="{{ route('admin.settings.test-email') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="email" 
                       name="test_email" 
                       value="{{ old('test_email', 'pradifgivalen08@gmail.com') }}" 
                       required 
                       placeholder="Masukkan email Anda, contoh: nama@gmail.com"
                       class="flex-1 px-4 py-2.5 text-sm font-semibold border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 bg-white">
                <button type="submit" class="px-5 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-sm rounded-xl transition shadow cursor-pointer whitespace-nowrap">
                    Kirim Email Uji Coba →
                </button>
            </form>
        </div>

        <!-- FORM UTAMA PENGATURAN -->
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. PENGATURAN MAILKETING -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-lg font-extrabold text-slate-900">1. Konfigurasi Gateway Email (Mailketing)</h2>
                    <p class="text-xs text-slate-500">Kredensial dari akun Anda di <a href="https://mailketing.co.id" target="_blank" class="text-emerald-700 underline font-bold">mailketing.co.id</a></p>
                </div>

                <div>
                    <label for="mailketing_api_token" class="block text-sm font-bold text-slate-800 mb-1">
                        Mailketing API Token <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" 
                           id="mailketing_api_token" 
                           name="mailketing_api_token" 
                           value="{{ old('mailketing_api_token', $settings['mailketing_api_token']) }}" 
                           required 
                           placeholder="Contoh: 1a2b3c4d5e6f7g8h9i0j..."
                           class="w-full px-4 py-3 border border-slate-300 rounded-xl font-mono text-sm font-bold focus:ring-2 focus:ring-emerald-700 text-slate-900">
                    <p class="text-xs text-slate-400 mt-1">Dapatkan di menu <em>Settings → API Integrations</em> pada dasbor Mailketing Anda.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="mailketing_sender_email" class="block text-sm font-bold text-slate-800 mb-1">
                            Email Pengirim (Sender Email) <span class="text-rose-600">*</span>
                        </label>
                        <input type="email" 
                               id="mailketing_sender_email" 
                               name="mailketing_sender_email" 
                               value="{{ old('mailketing_sender_email', $settings['mailketing_sender_email']) }}" 
                               required 
                               placeholder="donasi@yayasananda.org"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-700">
                        <p class="text-xs text-slate-400 mt-1">Harus merupakan email/domain yang sudah diverifikasi di Mailketing.</p>
                    </div>

                    <div>
                        <label for="mailketing_list_id" class="block text-sm font-bold text-slate-800 mb-1">
                            Mailketing List ID <span class="text-xs text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="text" 
                               id="mailketing_list_id" 
                               name="mailketing_list_id" 
                               value="{{ old('mailketing_list_id', $settings['mailketing_list_id']) }}" 
                               placeholder="ID List Kontak Mailketing"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-700">
                    </div>
                </div>
           <!-- 2. PENGATURAN PEMILIHAN METODE PEMBAYARAN & TRANSFER MANUAL BSI -->
            <div id="payment-method-section"
                 class="bg-white rounded-2xl border-2 border-slate-200 shadow-xs p-6 space-y-6" 
                 x-data="{ 
                     mode: '{{ old('payment_method_mode', $settings['payment_method_mode'] ?? '') }}',
                     selectMode(val) {
                         this.mode = val;
                         if (typeof syncPaymentModeToDOM === 'function') {
                             syncPaymentModeToDOM(val);
                         }
                     }
                 }">
                
                <!-- Hidden inputs for seamless form submission & synchronization fallback -->
                <input type="hidden" name="payment_method_mode" id="input_payment_method_mode" :value="mode" value="{{ old('payment_method_mode', $settings['payment_method_mode'] ?? '') }}">
                <input type="hidden" name="enable_tripay" id="input_enable_tripay" :value="mode === 'both' || mode === 'tripay' ? '1' : '0'" value="{{ in_array(old('payment_method_mode', $settings['payment_method_mode'] ?? ''), ['both', 'tripay']) ? '1' : '0' }}">
                <input type="hidden" name="enable_manual_bsi" id="input_enable_manual_bsi" :value="mode === 'both' || mode === 'manual_bsi' ? '1' : '0'" value="{{ in_array(old('payment_method_mode', $settings['payment_method_mode'] ?? ''), ['both', 'manual_bsi']) ? '1' : '0' }}">

                <div class="border-b border-slate-100 pb-3">
                    <div class="flex items-center space-x-2">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">💳</span>
                        <h2 class="text-lg font-extrabold text-slate-900">2. Pemilihan Metode Pembayaran Donasi</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Pilih salah satu metode pembayaran yang ingin diaktifkan di form pembayaran donatur. Cukup klik pada kartu yang Anda inginkan (tanda checklist hijau menandakan metode yang aktif).
                    </p>
                </div>

                <!-- BANNER INDIKATOR INTERAKTIF METODE PEMBAYARAN AKTIF -->
                <div id="payment-status-banner"
                     class="p-4 sm:p-5 rounded-2xl border-2 transition-all duration-300 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 {{ ($settings['payment_method_mode'] ?? '') ? 'bg-gradient-to-r from-emerald-50 via-green-50 to-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200' }}"
                     :class="mode ? 'bg-gradient-to-r from-emerald-50 via-green-50 to-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200'">
                    <div class="flex items-center space-x-3.5">
                        <div id="banner-icon-box" 
                             class="w-10 h-10 rounded-xl text-white flex items-center justify-center font-black text-lg shrink-0 shadow-xs transition-colors duration-200 {{ ($settings['payment_method_mode'] ?? '') ? 'bg-emerald-600' : 'bg-slate-400' }}"
                             :class="mode ? 'bg-emerald-600' : 'bg-slate-400'">
                            <span id="banner-icon-check" x-show="mode" style="{{ ($settings['payment_method_mode'] ?? '') ? '' : 'display: none;' }}">✓</span>
                            <span id="banner-icon-wait" x-show="!mode" style="{{ ($settings['payment_method_mode'] ?? '') ? 'display: none;' : '' }}">⏳</span>
                        </div>
                        <div>
                            <span id="banner-title-label" 
                                  class="text-xs font-bold uppercase tracking-wider block transition-colors duration-200 {{ ($settings['payment_method_mode'] ?? '') ? 'text-emerald-800' : 'text-slate-500' }}"
                                  :class="mode ? 'text-emerald-800' : 'text-slate-500'">
                                <span id="banner-label-active" x-show="mode" style="{{ ($settings['payment_method_mode'] ?? '') ? '' : 'display: none;' }}">Metode Pembayaran Yang Sedang Digunakan:</span>
                                <span id="banner-label-idle" x-show="!mode" style="{{ ($settings['payment_method_mode'] ?? '') ? 'display: none;' : '' }}">Status Pemilihan Metode Pembayaran:</span>
                            </span>
                            <span class="font-black text-slate-900 text-base sm:text-lg">
                                <span id="banner-text-both" x-show="mode === 'both'" style="{{ ($settings['payment_method_mode'] ?? '') === 'both' ? '' : 'display: none;' }}">Keduanya Aktif (Tripay Otomatis & Transfer BSI Manual)</span>
                                <span id="banner-text-tripay" x-show="mode === 'tripay'" style="{{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? '' : 'display: none;' }}">Hanya Tripay Otomatis (QRIS, VA Bank, Minimarket)</span>
                                <span id="banner-text-bsi" x-show="mode === 'manual_bsi'" style="{{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? '' : 'display: none;' }}">Hanya Transfer Manual BSI (Bebas Biaya Gateway)</span>
                                <span id="banner-text-empty" x-show="!mode" style="{{ ($settings['payment_method_mode'] ?? '') ? 'display: none;' : '' }}" class="text-amber-800">Belum Ada Metode Yang Dipilih (Klik salah satu kartu di bawah)</span>
                            </span>
                        </div>
                    </div>
                    <div class="self-start sm:self-auto">
                        <span id="banner-badge-active" x-show="mode" style="{{ ($settings['payment_method_mode'] ?? '') ? '' : 'display: none;' }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-white font-black text-xs rounded-xl shadow-xs uppercase tracking-wider bg-emerald-600">
                            <svg class="w-4 h-4 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>✓ Aktif Digunakan</span>
                        </span>
                        <span id="banner-badge-idle" x-show="!mode" style="{{ ($settings['payment_method_mode'] ?? '') ? 'display: none;' : '' }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-amber-800 font-bold text-xs rounded-xl bg-amber-100 border border-amber-300">
                            <span>⚠️ Belum Dipilih</span>
                        </span>
                    </div>
                </div>

                <!-- PILIHAN 3 KARTU INTERAKTIF YANG BISA DIPILIH SALAH SATU OLEH ADMIN -->
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1">
                        Pilih Salah Satu Metode Pembayaran: <span class="text-rose-600">*</span>
                    </label>
                    <p class="text-xs text-slate-500 mb-4">
                        Klik salah satu kartu di bawah ini untuk memilih metode yang diterapkan pada form donatur (checklist hijau akan menandakan metode yang dipilih):
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        
                        <!-- KARTU 1: HANYA TRIPAY GATEWAY -->
                        <div id="card-tripay"
                             role="button"
                             tabindex="0"
                             onclick="choosePaymentCard('tripay')"
                             @click="selectMode('tripay')" 
                             @keydown.enter="selectMode('tripay')"
                             @keydown.space.prevent="selectMode('tripay')"
                             class="relative p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200 flex flex-col justify-between group select-none hover:-translate-y-1 hover:shadow-lg outline-none {{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? 'border-emerald-600 bg-emerald-50/90 ring-4 ring-emerald-500/25 shadow-md' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 shadow-xs' }}"
                             :class="mode === 'tripay' ? 'border-emerald-600 bg-emerald-50/90 ring-4 ring-emerald-500/25 shadow-md' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 shadow-xs'">
                            <input type="radio" 
                                   id="radio-tripay"
                                   name="payment_method_mode_radio" 
                                   value="tripay" 
                                   x-model="mode" 
                                   class="sr-only"
                                   {{ old('payment_method_mode', $settings['payment_method_mode'] ?? '') === 'tripay' ? 'checked' : '' }}>
                            <div>
                                <div class="flex items-start justify-between gap-2.5 mb-3">
                                    <div class="flex items-center space-x-3">
                                        <!-- Custom Radio Checkmark Indicator - WARNA HIJAU KETIKA TERPILIH -->
                                        <div id="check-icon-tripay"
                                             class="w-8 h-8 rounded-full border-2 flex items-center justify-center font-black transition-all shrink-0 {{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? 'border-emerald-600 bg-emerald-600 text-white shadow-md ring-4 ring-emerald-500/25' : 'border-slate-300 bg-white text-transparent group-hover:border-slate-400' }}"
                                             :class="mode === 'tripay' ? 'border-emerald-600 bg-emerald-600 text-white shadow-md ring-4 ring-emerald-500/25' : 'border-slate-300 bg-white text-transparent group-hover:border-slate-400'">
                                            <svg class="w-4 h-4 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <div>
                                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-emerald-950">
                                                Tripay Gateway
                                            </h3>
                                            <span class="text-xs text-slate-500 font-semibold block">
                                                Hanya Otomatis 24 Jam
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Status Badge -->
                                    <div class="shrink-0">
                                        <div id="badge-active-tripay" x-show="mode === 'tripay'" style="{{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? '' : 'display: none;' }}" class="flex items-center gap-1 bg-emerald-600 text-white px-2.5 py-1 rounded-lg text-xs font-black shadow-xs tracking-wider">
                                            <svg class="w-3.5 h-3.5 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span>AKTIF</span>
                                        </div>
                                        <div id="badge-inactive-tripay" x-show="mode !== 'tripay'" style="{{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? 'display: none;' : '' }}" class="flex items-center gap-1 bg-slate-100 text-slate-500 px-2.5 py-1 rounded-lg text-xs font-semibold group-hover:bg-slate-200">
                                            <span>Pilih Ini</span>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                    Form donatur hanya menampilkan Tripay: QRIS (semua bank & e-wallet), Virtual Account (BCA, BRI, BNI, Mandiri, dll), dan Minimarket.
                                </p>

                                <!-- Badges -->
                                <div class="flex flex-wrap gap-1">
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded" :class="mode === 'tripay' ? 'bg-white text-emerald-900 border border-emerald-200 font-bold' : 'bg-slate-100 text-slate-500'">⚡ QRIS</span>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded" :class="mode === 'tripay' ? 'bg-white text-emerald-900 border border-emerald-200 font-bold' : 'bg-slate-100 text-slate-500'">🏦 VA 6 Bank</span>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded" :class="mode === 'tripay' ? 'bg-white text-emerald-900 border border-emerald-200 font-bold' : 'bg-slate-100 text-slate-500'">🏪 Minimarket</span>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs"
                                 :class="mode === 'tripay' ? 'border-emerald-300' : 'border-slate-100'">
                                <span class="font-bold text-xs" :class="mode === 'tripay' ? 'text-emerald-800' : 'text-slate-400'">
                                    <span id="footer-active-tripay" x-show="mode === 'tripay'" style="{{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? '' : 'display: none;' }}" class="flex items-center gap-1 text-emerald-700 font-black">
                                        <svg class="w-3.5 h-3.5 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>✓ Checklist Aktif</span>
                                    </span>
                                    <span id="footer-inactive-tripay" x-show="mode !== 'tripay'" style="{{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? 'display: none;' : '' }}">Klik untuk memilih</span>
                                </span>
                                <span class="text-[11px] font-extrabold" :class="mode === 'tripay' ? 'text-emerald-700' : 'text-slate-400'">
                                    <span id="footer-tag-active-tripay" x-show="mode === 'tripay'" style="{{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? '' : 'display: none;' }}">Terpilih</span>
                                    <span id="footer-tag-inactive-tripay" x-show="mode !== 'tripay'" style="{{ ($settings['payment_method_mode'] ?? '') === 'tripay' ? 'display: none;' : '' }}">Belum</span>
                                </span>
                            </div>
                        </div>

                        <!-- KARTU 2: HANYA MANUAL BSI -->
                        <div id="card-manual_bsi"
                             role="button"
                             tabindex="0"
                             onclick="choosePaymentCard('manual_bsi')"
                             @click="selectMode('manual_bsi')" 
                             @keydown.enter="selectMode('manual_bsi')"
                             @keydown.space.prevent="selectMode('manual_bsi')"
                             class="relative p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200 flex flex-col justify-between group select-none hover:-translate-y-1 hover:shadow-lg outline-none {{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? 'border-emerald-600 bg-emerald-50/90 ring-4 ring-emerald-500/25 shadow-md' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 shadow-xs' }}"
                             :class="mode === 'manual_bsi' ? 'border-emerald-600 bg-emerald-50/90 ring-4 ring-emerald-500/25 shadow-md' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 shadow-xs'">
                            <input type="radio" 
                                   id="radio-manual_bsi"
                                   name="payment_method_mode_radio" 
                                   value="manual_bsi" 
                                   x-model="mode" 
                                   class="sr-only"
                                   {{ old('payment_method_mode', $settings['payment_method_mode'] ?? '') === 'manual_bsi' ? 'checked' : '' }}>
                            <div>
                                <div class="flex items-start justify-between gap-2.5 mb-3">
                                    <div class="flex items-center space-x-3">
                                        <!-- Custom Radio Checkmark Indicator - WARNA HIJAU KETIKA TERPILIH -->
                                        <div id="check-icon-manual_bsi"
                                             class="w-8 h-8 rounded-full border-2 flex items-center justify-center font-black transition-all shrink-0 {{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? 'border-emerald-600 bg-emerald-600 text-white shadow-md ring-4 ring-emerald-500/25' : 'border-slate-300 bg-white text-transparent group-hover:border-slate-400' }}"
                                             :class="mode === 'manual_bsi' ? 'border-emerald-600 bg-emerald-600 text-white shadow-md ring-4 ring-emerald-500/25' : 'border-slate-300 bg-white text-transparent group-hover:border-slate-400'">
                                            <svg class="w-4 h-4 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <div>
                                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-emerald-950">
                                                Transfer Manual BSI
                                            </h3>
                                            <span class="text-xs text-emerald-800 font-semibold block">
                                                Hanya Rekening BSI
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Status Badge -->
                                    <div class="shrink-0">
                                        <div id="badge-active-manual_bsi" x-show="mode === 'manual_bsi'" style="{{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? '' : 'display: none;' }}" class="flex items-center gap-1 bg-emerald-600 text-white px-2.5 py-1 rounded-lg text-xs font-black shadow-xs tracking-wider">
                                            <svg class="w-3.5 h-3.5 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span>AKTIF</span>
                                        </div>
                                        <div id="badge-inactive-manual_bsi" x-show="mode !== 'manual_bsi'" style="{{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? 'display: none;' : '' }}" class="flex items-center gap-1 bg-slate-100 text-slate-500 px-2.5 py-1 rounded-lg text-xs font-semibold group-hover:bg-slate-200">
                                            <span>Pilih Ini</span>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                    Form donatur langsung menampilkan nomor rekening Bank Syariah Indonesia resmi milik yayasan tanpa biaya admin gateway (Rp 0).
                                </p>

                                <!-- Details preview -->
                                <div class="bg-white/95 p-2.5 rounded-xl border border-emerald-200 text-[11px] text-emerald-950 space-y-0.5">
                                    <div><strong>Rekening:</strong> <span class="font-mono font-bold">{{ $settings['bsi_account_number'] }}</span></div>
                                    <div class="truncate"><strong>A.N:</strong> {{ $settings['bsi_account_name'] }}</div>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs"
                                 :class="mode === 'manual_bsi' ? 'border-emerald-300' : 'border-slate-100'">
                                <span class="font-bold text-xs" :class="mode === 'manual_bsi' ? 'text-emerald-800' : 'text-slate-400'">
                                    <span id="footer-active-manual_bsi" x-show="mode === 'manual_bsi'" style="{{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? '' : 'display: none;' }}" class="flex items-center gap-1 text-emerald-700 font-black">
                                        <svg class="w-3.5 h-3.5 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>✓ Checklist Aktif</span>
                                    </span>
                                    <span id="footer-inactive-manual_bsi" x-show="mode !== 'manual_bsi'" style="{{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? 'display: none;' : '' }}">Klik untuk memilih</span>
                                </span>
                                <span class="text-[11px] font-extrabold" :class="mode === 'manual_bsi' ? 'text-emerald-700' : 'text-slate-400'">
                                    <span id="footer-tag-active-manual_bsi" x-show="mode === 'manual_bsi'" style="{{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? '' : 'display: none;' }}">Terpilih</span>
                                    <span id="footer-tag-inactive-manual_bsi" x-show="mode !== 'manual_bsi'" style="{{ ($settings['payment_method_mode'] ?? '') === 'manual_bsi' ? 'display: none;' : '' }}">Belum</span>
                                </span>
                            </div>
                        </div>

                        <!-- KARTU 3: KEDUANYA AKTIF (TRIPAY + MANUAL BSI) -->
                        <div id="card-both"
                             role="button"
                             tabindex="0"
                             onclick="choosePaymentCard('both')"
                             @click="selectMode('both')" 
                             @keydown.enter="selectMode('both')"
                             @keydown.space.prevent="selectMode('both')"
                             class="relative p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200 flex flex-col justify-between group select-none hover:-translate-y-1 hover:shadow-lg outline-none {{ ($settings['payment_method_mode'] ?? '') === 'both' ? 'border-emerald-600 bg-emerald-50/90 ring-4 ring-emerald-500/25 shadow-md' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 shadow-xs' }}"
                             :class="mode === 'both' ? 'border-emerald-600 bg-emerald-50/90 ring-4 ring-emerald-500/25 shadow-md' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 shadow-xs'">
                            <input type="radio" 
                                   id="radio-both"
                                   name="payment_method_mode_radio" 
                                   value="both" 
                                   x-model="mode" 
                                   class="sr-only"
                                   {{ old('payment_method_mode', $settings['payment_method_mode'] ?? '') === 'both' ? 'checked' : '' }}>
                            <div>
                                <div class="flex items-start justify-between gap-2.5 mb-3">
                                    <div class="flex items-center space-x-3">
                                        <!-- Custom Radio Checkmark Indicator - WARNA HIJAU KETIKA TERPILIH -->
                                        <div id="check-icon-both"
                                             class="w-8 h-8 rounded-full border-2 flex items-center justify-center font-black transition-all shrink-0 {{ ($settings['payment_method_mode'] ?? '') === 'both' ? 'border-emerald-600 bg-emerald-600 text-white shadow-md ring-4 ring-emerald-500/25' : 'border-slate-300 bg-white text-transparent group-hover:border-slate-400' }}"
                                             :class="mode === 'both' ? 'border-emerald-600 bg-emerald-600 text-white shadow-md ring-4 ring-emerald-500/25' : 'border-slate-300 bg-white text-transparent group-hover:border-slate-400'">
                                            <svg class="w-4 h-4 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <div>
                                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-emerald-950">
                                                Keduanya Aktif
                                            </h3>
                                            <span class="text-xs text-emerald-800 font-semibold block">
                                                Tripay + Manual BSI
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Status Badge -->
                                    <div class="shrink-0">
                                        <div id="badge-active-both" x-show="mode === 'both'" style="{{ ($settings['payment_method_mode'] ?? '') === 'both' ? '' : 'display: none;' }}" class="flex items-center gap-1 bg-emerald-600 text-white px-2.5 py-1 rounded-lg text-xs font-black shadow-xs tracking-wider">
                                            <svg class="w-3.5 h-3.5 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span>AKTIF</span>
                                        </div>
                                        <div id="badge-inactive-both" x-show="mode !== 'both'" style="{{ ($settings['payment_method_mode'] ?? '') === 'both' ? 'display: none;' : '' }}" class="flex items-center gap-1 bg-slate-100 text-slate-500 px-2.5 py-1 rounded-lg text-xs font-semibold group-hover:bg-slate-200">
                                            <span>Pilih Ini</span>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                    Memberikan kebebasan penuh bagi donatur: donatur dapat memilih bayar instan via Tripay atau transfer manual ke rekening BSI.
                                </p>

                                <!-- Badges -->
                                <div class="flex flex-wrap gap-1">
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-900">⭐ Paling Fleksibel</span>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-white border border-emerald-200 text-emerald-900">Bebas Pilihan</span>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs"
                                 :class="mode === 'both' ? 'border-emerald-300' : 'border-slate-100'">
                                <span class="font-bold text-xs" :class="mode === 'both' ? 'text-emerald-800' : 'text-slate-400'">
                                    <span id="footer-active-both" x-show="mode === 'both'" style="{{ ($settings['payment_method_mode'] ?? '') === 'both' ? '' : 'display: none;' }}" class="flex items-center gap-1 text-emerald-700 font-black">
                                        <svg class="w-3.5 h-3.5 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>✓ Checklist Aktif</span>
                                    </span>
                                    <span id="footer-inactive-both" x-show="mode !== 'both'" style="{{ ($settings['payment_method_mode'] ?? '') === 'both' ? 'display: none;' : '' }}">Klik untuk memilih</span>
                                </span>
                                <span class="text-[11px] font-extrabold" :class="mode === 'both' ? 'text-emerald-700' : 'text-slate-400'">
                                    <span id="footer-tag-active-both" x-show="mode === 'both'" style="{{ ($settings['payment_method_mode'] ?? '') === 'both' ? '' : 'display: none;' }}">Terpilih</span>
                                    <span id="footer-tag-inactive-both" x-show="mode !== 'both'" style="{{ ($settings['payment_method_mode'] ?? '') === 'both' ? 'display: none;' : '' }}">Belum</span>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- RINCIAN DATA REKENING TRANSFER MANUAL BSI -->
                <div id="bsi-details-section"
                     class="border-t border-slate-200 pt-5 space-y-4" 
                     x-show="mode === 'both' || mode === 'manual_bsi'"
                     style="{{ in_array(old('payment_method_mode', $settings['payment_method_mode'] ?? ''), ['both', 'manual_bsi']) ? '' : 'display: none;' }}"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                            Rincian Rekening Bank Syariah Indonesia (BSI) Yayasan:
                        </h3>
                        <span class="text-xs text-emerald-800 font-bold bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                            Bank Syariah Indonesia (Kode: 451)
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="bsi_account_number" class="block text-sm font-bold text-slate-800 mb-1">
                                Nomor Rekening BSI <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" 
                                   id="bsi_account_number" 
                                   name="bsi_account_number" 
                                   value="{{ old('bsi_account_number', $settings['bsi_account_number']) }}" 
                                   placeholder="Contoh: 7123456789"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl font-mono text-base font-bold text-slate-900 focus:ring-2 focus:ring-emerald-700 bg-white">
                        </div>

                        <div>
                            <label for="bsi_account_name" class="block text-sm font-bold text-slate-800 mb-1">
                                Atas Nama Rekening BSI <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" 
                                   id="bsi_account_name" 
                                   name="bsi_account_name" 
                                   value="{{ old('bsi_account_name', $settings['bsi_account_name']) }}" 
                                   placeholder="Contoh: Yayasan Donaci Peduli Ummat"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-700 bg-white">
                        </div>

                        <div>
                            <label for="bsi_bank_name" class="block text-sm font-bold text-slate-800 mb-1">
                                Nama Bank
                            </label>
                            <input type="text" 
                                   id="bsi_bank_name" 
                                   name="bsi_bank_name" 
                                   value="{{ old('bsi_bank_name', $settings['bsi_bank_name']) }}" 
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-700 bg-white">
                        </div>

                        <div>
                            <label for="bsi_whatsapp_confirmation" class="block text-sm font-bold text-slate-800 mb-1">
                                Nomor WhatsApp Konfirmasi Transfer Manual
                            </label>
                            <input type="text" 
                                   id="bsi_whatsapp_confirmation" 
                                   name="bsi_whatsapp_confirmation" 
                                   value="{{ old('bsi_whatsapp_confirmation', $settings['bsi_whatsapp_confirmation']) }}" 
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-700 bg-white">
                            <p class="text-[11px] text-slate-400 mt-1">Donatur dapat mengklik tombol konfirmasi yang langsung terhubung ke nomor WA ini.</p>
                        </div>
                    </div>

                    <div>
                        <label for="bsi_instruction" class="block text-sm font-bold text-slate-800 mb-1">
                            Petunjuk / Pesan untuk Donatur (Manual BSI)
                        </label>
                        <textarea id="bsi_instruction" 
                                  name="bsi_instruction" 
                                  rows="2" 
                                  class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-700 bg-white">{{ old('bsi_instruction', $settings['bsi_instruction']) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- 3. PENGATURAN TRIPAY PAYMENT GATEWAY -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-lg font-extrabold text-slate-900">3. Konfigurasi Gerbang Pembayaran Otomatis (Tripay)</h2>
                    <p class="text-xs text-slate-500">Kredensial dari dasbor <a href="https://tripay.co.id" target="_blank" class="text-emerald-700 underline font-bold">tripay.co.id</a></p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tripay_merchant_code" class="block text-sm font-bold text-slate-800 mb-1">
                            Merchant Code <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" 
                               id="tripay_merchant_code" 
                               name="tripay_merchant_code" 
                               value="{{ old('tripay_merchant_code', $settings['tripay_merchant_code']) }}" 
                               required 
                               placeholder="Contoh: T12345"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-xl font-mono text-sm font-bold focus:ring-2 focus:ring-emerald-700">
                    </div>

                    <div>
                        <label for="tripay_mode" class="block text-sm font-bold text-slate-800 mb-1">
                            Mode Lingkungan <span class="text-rose-600">*</span>
                        </label>
                        <select id="tripay_mode" name="tripay_mode" class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-bold bg-white focus:ring-2 focus:ring-emerald-700">
                            <option value="sandbox" {{ old('tripay_mode', $settings['tripay_mode']) === 'sandbox' ? 'selected' : '' }}>Sandbox (Uji Coba)</option>
                            <option value="production" {{ old('tripay_mode', $settings['tripay_mode']) === 'production' ? 'selected' : '' }}>Production (Live Pembayaran Riil)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="tripay_api_key" class="block text-sm font-bold text-slate-800 mb-1">
                        Tripay API Key <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" 
                           id="tripay_api_key" 
                           name="tripay_api_key" 
                           value="{{ old('tripay_api_key', $settings['tripay_api_key']) }}" 
                           required 
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl font-mono text-sm font-medium focus:ring-2 focus:ring-emerald-700">
                </div>

                <div>
                    <label for="tripay_private_key" class="block text-sm font-bold text-slate-800 mb-1">
                        Tripay Private Key <span class="text-rose-600">*</span>
                    </label>
                    <input type="password" 
                           id="tripay_private_key" 
                           name="tripay_private_key" 
                           value="{{ old('tripay_private_key', $settings['tripay_private_key']) }}" 
                           required 
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl font-mono text-sm font-medium focus:ring-2 focus:ring-emerald-700">
                </div>
            </div>

            <!-- 4. PROFIL LEMBAGA YAYASAN -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-lg font-extrabold text-slate-900">4. Profil & Legalitas Lembaga</h2>
                    <p class="text-xs text-slate-500">Informasi ini dicetak pada kuitansi resmi PDF dan footer website</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="institution_name" class="block text-sm font-bold text-slate-800 mb-1">
                            Nama Resmi Yayasan / Lembaga <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" 
                               id="institution_name" 
                               name="institution_name" 
                               value="{{ old('institution_name', $settings['institution_name']) }}" 
                               required 
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-bold focus:ring-2 focus:ring-emerald-700">
                    </div>

                    <div>
                        <label for="institution_phone" class="block text-sm font-bold text-slate-800 mb-1">
                            Nomor WhatsApp / Kontak Resmi
                        </label>
                        <input type="text" 
                               id="institution_phone" 
                               name="institution_phone" 
                               value="{{ old('institution_phone', $settings['institution_phone']) }}" 
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-700">
                    </div>
                </div>

                <div>
                    <label for="institution_tagline" class="block text-sm font-bold text-slate-800 mb-1">
                        Tagline / Slogan Lembaga
                    </label>
                    <input type="text" 
                           id="institution_tagline" 
                           name="institution_tagline" 
                           value="{{ old('institution_tagline', $settings['institution_tagline']) }}" 
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-700">
                </div>

                <div>
                    <label for="institution_address" class="block text-sm font-bold text-slate-800 mb-1">
                        Alamat Kantor Yayasan
                    </label>
                    <textarea id="institution_address" 
                              name="institution_address" 
                              rows="2" 
                              class="w-full px-4 py-2 text-sm border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-emerald-700">{{ old('institution_address', $settings['institution_address']) }}</textarea>
                </div>
            </div>

            <!-- TOMBOL SIMPAN -->
            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-8 py-3.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-base rounded-xl transition shadow cursor-pointer">
                    Simpan Semua Pengaturan →
                </button>
            </div>
        </form>

        <script>
            function choosePaymentCard(mode) {
                // Update hidden inputs
                const hiddenMode = document.getElementById('input_payment_method_mode');
                if (hiddenMode) hiddenMode.value = mode;

                const hiddenTripay = document.getElementById('input_enable_tripay');
                if (hiddenTripay) hiddenTripay.value = (mode === 'both' || mode === 'tripay') ? '1' : '0';

                const hiddenBsi = document.getElementById('input_enable_manual_bsi');
                if (hiddenBsi) hiddenBsi.value = (mode === 'both' || mode === 'manual_bsi') ? '1' : '0';

                // Sync with Alpine.js if present
                const section = document.getElementById('payment-method-section');
                if (section && window.Alpine) {
                    try {
                        let alpineData = Alpine.$data(section);
                        if (alpineData) {
                            alpineData.mode = mode;
                        }
                    } catch (e) {
                        if (section._x_dataStack && section._x_dataStack.length > 0) {
                            section._x_dataStack[0].mode = mode;
                        }
                    }
                }

                // Sync visual DOM directly for instant reactivity
                syncPaymentModeToDOM(mode);
            }

            function syncPaymentModeToDOM(mode) {
                const modes = ['tripay', 'manual_bsi', 'both'];
                modes.forEach(function(m) {
                    const card = document.getElementById('card-' + m);
                    const radio = document.getElementById('radio-' + m);
                    const checkIcon = document.getElementById('check-icon-' + m);
                    const badgeActive = document.getElementById('badge-active-' + m);
                    const badgeInactive = document.getElementById('badge-inactive-' + m);
                    const footerActive = document.getElementById('footer-active-' + m);
                    const footerInactive = document.getElementById('footer-inactive-' + m);
                    const footerTagActive = document.getElementById('footer-tag-active-' + m);
                    const footerTagInactive = document.getElementById('footer-tag-inactive-' + m);

                    const isSelected = (m === mode);

                    if (radio) radio.checked = isSelected;

                    if (card) {
                        if (isSelected) {
                            card.className = "relative p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200 flex flex-col justify-between group select-none hover:-translate-y-1 hover:shadow-lg outline-none border-emerald-600 bg-emerald-50/90 ring-4 ring-emerald-500/25 shadow-md";
                        } else {
                            card.className = "relative p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200 flex flex-col justify-between group select-none hover:-translate-y-1 hover:shadow-lg outline-none border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 shadow-xs";
                        }
                    }

                    if (checkIcon) {
                        if (isSelected) {
                            checkIcon.className = "w-8 h-8 rounded-full border-2 flex items-center justify-center font-black transition-all shrink-0 border-emerald-600 bg-emerald-600 text-white shadow-md ring-4 ring-emerald-500/25";
                        } else {
                            checkIcon.className = "w-8 h-8 rounded-full border-2 flex items-center justify-center font-black transition-all shrink-0 border-slate-300 bg-white text-transparent group-hover:border-slate-400";
                        }
                    }

                    if (badgeActive) badgeActive.style.display = isSelected ? 'flex' : 'none';
                    if (badgeInactive) badgeInactive.style.display = isSelected ? 'none' : 'flex';
                    if (footerActive) footerActive.style.display = isSelected ? 'flex' : 'none';
                    if (footerInactive) footerInactive.style.display = isSelected ? 'inline' : 'none';
                    if (footerTagActive) footerTagActive.style.display = isSelected ? 'inline' : 'none';
                    if (footerTagInactive) footerTagInactive.style.display = isSelected ? 'inline' : 'none';
                });

                // Update Banner
                const banner = document.getElementById('payment-status-banner');
                const iconBox = document.getElementById('banner-icon-box');
                const iconCheck = document.getElementById('banner-icon-check');
                const iconWait = document.getElementById('banner-icon-wait');
                const labelActive = document.getElementById('banner-label-active');
                const labelIdle = document.getElementById('banner-label-idle');
                const badgeActive = document.getElementById('banner-badge-active');
                const badgeIdle = document.getElementById('banner-badge-idle');

                const textBoth = document.getElementById('banner-text-both');
                const textTripay = document.getElementById('banner-text-tripay');
                const textBsi = document.getElementById('banner-text-bsi');
                const textEmpty = document.getElementById('banner-text-empty');

                if (mode) {
                    if (banner) {
                        banner.className = "p-4 sm:p-5 rounded-2xl border-2 transition-all duration-300 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 bg-gradient-to-r from-emerald-50 via-green-50 to-emerald-50 border-emerald-300";
                    }
                    if (iconBox) {
                        iconBox.className = "w-10 h-10 rounded-xl text-white flex items-center justify-center font-black text-lg shrink-0 shadow-xs transition-colors duration-200 bg-emerald-600";
                    }
                    if (iconCheck) iconCheck.style.display = 'inline';
                    if (iconWait) iconWait.style.display = 'none';
                    if (labelActive) labelActive.style.display = 'inline';
                    if (labelIdle) labelIdle.style.display = 'none';
                    if (badgeActive) badgeActive.style.display = 'inline-flex';
                    if (badgeIdle) badgeIdle.style.display = 'none';

                    if (textBoth) textBoth.style.display = (mode === 'both') ? 'inline' : 'none';
                    if (textTripay) textTripay.style.display = (mode === 'tripay') ? 'inline' : 'none';
                    if (textBsi) textBsi.style.display = (mode === 'manual_bsi') ? 'inline' : 'none';
                    if (textEmpty) textEmpty.style.display = 'none';
                } else {
                    if (banner) {
                        banner.className = "p-4 sm:p-5 rounded-2xl border-2 transition-all duration-300 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 bg-slate-50 border-slate-200";
                    }
                    if (iconBox) {
                        iconBox.className = "w-10 h-10 rounded-xl text-white flex items-center justify-center font-black text-lg shrink-0 shadow-xs transition-colors duration-200 bg-slate-400";
                    }
                    if (iconCheck) iconCheck.style.display = 'none';
                    if (iconWait) iconWait.style.display = 'inline';
                    if (labelActive) labelActive.style.display = 'none';
                    if (labelIdle) labelIdle.style.display = 'inline';
                    if (badgeActive) badgeActive.style.display = 'none';
                    if (badgeIdle) badgeIdle.style.display = 'inline-flex';

                    if (textBoth) textBoth.style.display = 'none';
                    if (textTripay) textTripay.style.display = 'none';
                    if (textBsi) textBsi.style.display = 'none';
                    if (textEmpty) textEmpty.style.display = 'inline';
                }

                // BSI Details
                const bsiSection = document.getElementById('bsi-details-section');
                if (bsiSection) {
                    bsiSection.style.display = (mode === 'both' || mode === 'manual_bsi') ? 'block' : 'none';
                }
            }
        </script>
    </div>
</x-layouts.admin>
