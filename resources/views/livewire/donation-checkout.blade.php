<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-7">
    <!-- Header Formulir: Bersih & Minimalis -->
    <div class="mb-5 pb-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Formulir Donasi</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5 truncate max-w-md sm:max-w-xl">
                Program: <span class="font-semibold text-slate-700">{{ $campaign->title }}</span>
            </p>
        </div>
    </div>

    @if($errorMessage)
        <div class="mb-5 p-3.5 bg-rose-50 border border-rose-300 rounded-xl text-rose-800 flex items-center space-x-2.5 text-sm font-semibold">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>{{ $errorMessage }}</div>
        </div>
    @endif

    <form wire:submit.prevent="submitDonation" class="space-y-5">
        <!-- LANGKAH 1: PILIH NOMINAL DONASI -->
        <div>
            <label class="block text-base sm:text-lg font-bold text-slate-900 mb-2.5">
                1. Pilih Nominal Donasi <span class="text-rose-600">*</span>
            </label>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-2.5">
                @foreach($presetAmounts as $preset)
                    <button type="button" 
                            wire:click="selectPresetAmount({{ $preset }})"
                            class="py-2.5 px-3 rounded-xl border text-center transition-all duration-150 flex items-center justify-center cursor-pointer {{ $amount == $preset && empty($customAmount) ? 'border-emerald-600 bg-emerald-50 text-emerald-950 font-black ring-1 ring-emerald-500/30' : 'border-slate-200 hover:border-emerald-400 bg-white text-slate-800 font-bold hover:bg-slate-50' }}">
                        <span class="text-base font-extrabold tracking-tight">
                            Rp {{ number_format($preset, 0, ',', '.') }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Input Nominal Lainnya -->
            <div class="mt-2.5">
                <div class="relative rounded-xl">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <span class="text-sm font-bold text-slate-400">Rp</span>
                    </div>
                    <input type="number" 
                           id="customAmount" 
                           wire:model.live.debounce.300ms="customAmount" 
                           placeholder="Nominal lainnya (min. 10.000)"
                           min="10000"
                           step="1000"
                           class="block w-full pl-11 pr-4 py-2.5 text-base font-bold text-slate-900 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 placeholder-slate-400 bg-white" />
                </div>
                @error('amount')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- LANGKAH 2: DATA DIRI DONATUR -->
        <div class="border-t border-slate-100 pt-5">
            <label class="block text-base sm:text-lg font-bold text-slate-900 mb-2.5">
                2. Data Diri Donatur
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-3.5">
                <!-- Nama Lengkap -->
                <div>
                    <label for="donorName" class="block text-xs font-bold text-slate-700 mb-1">
                        Nama Lengkap <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" 
                           id="donorName" 
                           wire:model="donorName" 
                           placeholder="Nama Anda"
                           class="block w-full px-3 py-2 text-sm font-medium text-slate-900 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 placeholder-slate-400 bg-white" />
                    @error('donorName')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="donorEmail" class="block text-xs font-bold text-slate-700 mb-1">
                        Email <span class="text-rose-600">*</span>
                    </label>
                    <input type="email" 
                           id="donorEmail" 
                           wire:model="donorEmail" 
                           placeholder="email@example.com"
                           class="block w-full px-3 py-2 text-sm font-medium text-slate-900 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 placeholder-slate-400 bg-white" />
                    @error('donorEmail')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor HP / WA -->
                <div>
                    <label for="donorPhone" class="block text-xs font-bold text-slate-700 mb-1">
                        Nomor WhatsApp <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <input type="tel" 
                           id="donorPhone" 
                           wire:model="donorPhone" 
                           placeholder="08123456789"
                           class="block w-full px-3 py-2 text-sm font-medium text-slate-900 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 placeholder-slate-400 bg-white" />
                    @error('donorPhone')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Checkbox Hamba Allah -->
                <div class="flex items-center sm:pt-5">
                    <label for="isAnonymous" class="inline-flex items-center cursor-pointer select-none">
                        <input type="checkbox" 
                               id="isAnonymous" 
                               wire:model.live="isAnonymous"
                               class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500 cursor-pointer">
                        <span class="ml-2 text-xs sm:text-sm font-medium text-slate-700">
                            Donasi sebagai "Hamba Allah" (Anonim)
                        </span>
                    </label>
                </div>

                <!-- Pesan Doa -->
                <div class="sm:col-span-2">
                    <label for="prayerNote" class="block text-xs font-bold text-slate-700 mb-1">
                        Doa atau Dukungan <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea id="prayerNote" 
                              wire:model="prayerNote" 
                              rows="2" 
                              placeholder="Tuliskan doa atau pesan kebaikan..."
                              class="block w-full px-3 py-2 text-sm font-medium text-slate-900 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 placeholder-slate-400 bg-white"></textarea>
                    @error('prayerNote')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- LANGKAH 3: PILIH METODE PEMBAYARAN -->
        <div class="border-t border-slate-100 pt-5" 
             wire:key="payment-step-mode-{{ $paymentMethodMode }}"
             x-data="{
                 activeTab: '{{ $paymentMethodMode === 'manual_bsi' ? 'bsi' : ($paymentMethodMode === 'tripay' ? 'qris' : ($paymentChannel === 'MANUAL_BSI' ? 'bsi' : (in_array($paymentChannel, ['OVO', 'DANA', 'SHOPEEPAY']) ? 'qris' : (in_array($paymentChannel, ['ALFAMART', 'INDOMARET']) ? 'retail' : (str_ends_with($paymentChannel, 'VA') ? 'va' : 'qris'))))) }}'
             }"
             x-init="if ('{{ $paymentMethodMode }}' === 'tripay' && activeTab === 'bsi') { activeTab = 'qris'; }">
            <label class="block text-base sm:text-lg font-bold text-slate-900 mb-2.5">
                3. {{ $paymentMethodMode === 'manual_bsi' ? 'Metode Pembayaran' : 'Pilih Metode Pembayaran' }} <span class="text-rose-600">*</span>
            </label>

            @if($paymentMethodMode === 'manual_bsi')
                <!-- KONTEN MODE HANYA BSI: MINIMALIS & RAPI -->
                <div class="p-4 rounded-xl border border-emerald-500 bg-emerald-50/50">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-9 rounded-lg bg-emerald-800 text-white flex items-center justify-center shrink-0 font-black text-xs">
                                BSI
                            </div>
                            <div>
                                <div class="text-sm sm:text-base font-extrabold text-slate-900">
                                    BSI
                                </div>
                                
                            </div>
                        </div>

                        <span class="text-[11px] font-bold text-emerald-800 bg-emerald-100 px-2.5 py-0.5 rounded-full shrink-0">
                            ✓ Rekening Resmi Terverifikasi
                        </span>
                    </div>

                    
                </div>
            @else
                <!-- TAB PILIHAN METODE -->
                <div class="flex items-center gap-1.5 border-b border-slate-200 pb-2.5 mb-3 overflow-x-auto">
                    @if($paymentMethodMode === 'both')
                        <button type="button" 
                                @click="activeTab = 'bsi'; $wire.selectPaymentChannel('MANUAL_BSI')" 
                                :class="activeTab === 'bsi' ? 'bg-emerald-800 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium'"
                                class="px-3 py-1.5 rounded-lg text-xs sm:text-sm whitespace-nowrap transition cursor-pointer">
                            BSI
                        </button>
                    @endif
                    <button type="button" 
                            @click="activeTab = 'qris'" 
                            :class="activeTab === 'qris' ? 'bg-emerald-800 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium'"
                            class="px-3 py-1.5 rounded-lg text-xs sm:text-sm whitespace-nowrap transition cursor-pointer">
                        QRIS & E-Wallet
                    </button>
                    <button type="button" 
                            @click="activeTab = 'va'" 
                            :class="activeTab === 'va' ? 'bg-emerald-800 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium'"
                            class="px-3 py-1.5 rounded-lg text-xs sm:text-sm whitespace-nowrap transition cursor-pointer">
                        Virtual Account (6 Bank)
                    </button>
                    <button type="button" 
                            @click="activeTab = 'retail'" 
                            :class="activeTab === 'retail' ? 'bg-emerald-800 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium'"
                            class="px-3 py-1.5 rounded-lg text-xs sm:text-sm whitespace-nowrap transition cursor-pointer">
                        Gerai Minimarket
                    </button>
                </div>

                @if($paymentMethodMode === 'both')
                    <!-- BSI MODE BOTH -->
                    <div x-show="activeTab === 'bsi'">
                        <button type="button" 
                                wire:click="selectPaymentChannel('MANUAL_BSI')"
                                class="w-full text-left p-3.5 rounded-xl border transition flex items-center justify-between gap-3 group cursor-pointer {{ $paymentChannel === 'MANUAL_BSI' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                            <div class="flex items-center space-x-3 min-w-0">
                                <div class="w-10 h-9 rounded-lg bg-emerald-800 text-white flex items-center justify-center shrink-0 font-black text-xs">
                                    BSI
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-extrabold text-slate-900">
                                        BSI
                                    </div>              
                                </div>
                            </div>
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 {{ $paymentChannel === 'MANUAL_BSI' ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-slate-300' }}">
                                @if($paymentChannel === 'MANUAL_BSI')
                                    <svg class="w-3 h-3 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </div>
                        </button>
                    </div>
                @endif

                <!-- TAB QRIS & E-WALLET -->
                <div x-show="activeTab === 'qris'" class="space-y-2.5">
                    <!-- QRIS -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('QRIS')"
                            class="w-full text-left p-3 rounded-xl border transition flex items-center justify-between gap-3 group cursor-pointer {{ $paymentChannel === 'QRIS' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="w-10 h-8 rounded-lg bg-rose-600 text-white flex items-center justify-center shrink-0 font-black text-xs">
                                QRIS
                            </div>
                            <div class="min-w-0">
                                <span class="text-sm font-extrabold text-slate-900 block truncate">
                                    QRIS (Semua Bank & Dompet Digital)
                                </span>
                                <span class="text-xs text-slate-500 block truncate">
                                    BCA, Mandiri, BRI, BNI, GoPay, OVO, DANA, ShopeePay
                                </span>
                            </div>
                        </div>
                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 {{ $paymentChannel === 'QRIS' ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-slate-300' }}">
                            @if($paymentChannel === 'QRIS')
                                <svg class="w-3 h-3 stroke-current stroke-3" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </div>
                    </button>

                    <!-- E-Wallets Grid -->
                    <div class="grid grid-cols-3 gap-2">
                        <!-- OVO -->
                        <button type="button" 
                                wire:click="selectPaymentChannel('OVO')"
                                class="p-2.5 rounded-xl border text-center transition flex flex-col items-center justify-center cursor-pointer {{ $paymentChannel === 'OVO' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                            <span class="text-xs font-black text-[#4C3494]">OVO</span>
                        </button>

                        <!-- DANA -->
                        <button type="button" 
                                wire:click="selectPaymentChannel('DANA')"
                                class="p-2.5 rounded-xl border text-center transition flex flex-col items-center justify-center cursor-pointer {{ $paymentChannel === 'DANA' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                            <span class="text-xs font-black text-[#118EEA]">DANA</span>
                        </button>

                        <!-- ShopeePay -->
                        <button type="button" 
                                wire:click="selectPaymentChannel('SHOPEEPAY')"
                                class="p-2.5 rounded-xl border text-center transition flex flex-col items-center justify-center cursor-pointer {{ $paymentChannel === 'SHOPEEPAY' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                            <span class="text-xs font-black text-[#EE4D2D]">ShopeePay</span>
                        </button>
                    </div>
                </div>

                <!-- TAB VIRTUAL ACCOUNT (6 BANK) -->
                <div x-show="activeTab === 'va'" class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <!-- BCA -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('BCAVA')"
                            class="p-2.5 rounded-xl border text-left transition flex items-center justify-between cursor-pointer {{ $paymentChannel === 'BCAVA' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <span class="text-xs font-bold text-slate-800">BCA VA</span>
                        @if($paymentChannel === 'BCAVA')
                            <span class="text-emerald-700 text-xs font-black">✓</span>
                        @endif
                    </button>

                    <!-- Mandiri -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('MANDIRIVA')"
                            class="p-2.5 rounded-xl border text-left transition flex items-center justify-between cursor-pointer {{ $paymentChannel === 'MANDIRIVA' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <span class="text-xs font-bold text-slate-800">Mandiri VA</span>
                        @if($paymentChannel === 'MANDIRIVA')
                            <span class="text-emerald-700 text-xs font-black">✓</span>
                        @endif
                    </button>

                    <!-- BRI -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('BRIVA')"
                            class="p-2.5 rounded-xl border text-left transition flex items-center justify-between cursor-pointer {{ $paymentChannel === 'BRIVA' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <span class="text-xs font-bold text-slate-800">BRI VA</span>
                        @if($paymentChannel === 'BRIVA')
                            <span class="text-emerald-700 text-xs font-black">✓</span>
                        @endif
                    </button>

                    <!-- BNI -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('BNIVA')"
                            class="p-2.5 rounded-xl border text-left transition flex items-center justify-between cursor-pointer {{ $paymentChannel === 'BNIVA' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <span class="text-xs font-bold text-slate-800">BNI VA</span>
                        @if($paymentChannel === 'BNIVA')
                            <span class="text-emerald-700 text-xs font-black">✓</span>
                        @endif
                    </button>

                    <!-- BSI VA -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('BSIVA')"
                            class="p-2.5 rounded-xl border text-left transition flex items-center justify-between cursor-pointer {{ $paymentChannel === 'BSIVA' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <span class="text-xs font-bold text-slate-800">BSI VA</span>
                        @if($paymentChannel === 'BSIVA')
                            <span class="text-emerald-700 text-xs font-black">✓</span>
                        @endif
                    </button>

                    <!-- Permata -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('PERMATAVA')"
                            class="p-2.5 rounded-xl border text-left transition flex items-center justify-between cursor-pointer {{ $paymentChannel === 'PERMATAVA' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <span class="text-xs font-bold text-slate-800">Permata VA</span>
                        @if($paymentChannel === 'PERMATAVA')
                            <span class="text-emerald-700 text-xs font-black">✓</span>
                        @endif
                    </button>
                </div>

                <!-- TAB GERAI MINIMARKET -->
                <div x-show="activeTab === 'retail'" class="grid grid-cols-2 gap-2">
                    <!-- Alfamart -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('ALFAMART')"
                            class="p-3 rounded-xl border text-left transition flex items-center justify-between cursor-pointer {{ $paymentChannel === 'ALFAMART' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <span class="text-xs font-bold text-slate-800">Alfamart / Alfamidi</span>
                        @if($paymentChannel === 'ALFAMART')
                            <span class="text-emerald-700 text-xs font-black">✓</span>
                        @endif
                    </button>

                    <!-- Indomaret -->
                    <button type="button" 
                            wire:click="selectPaymentChannel('INDOMARET')"
                            class="p-3 rounded-xl border text-left transition flex items-center justify-between cursor-pointer {{ $paymentChannel === 'INDOMARET' ? 'border-emerald-600 bg-emerald-50/60 ring-1 ring-emerald-500/30' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                        <span class="text-xs font-bold text-slate-800">Indomaret / Ceriamart</span>
                        @if($paymentChannel === 'INDOMARET')
                            <span class="text-emerald-700 text-xs font-black">✓</span>
                        @endif
                    </button>
                    <p class="text-[11px] text-slate-500 col-span-2 mt-1">
                        * Catatan: Saluran pembayaran gerai minimarket harus telah diaktifkan di dashboard merchant Tripay Anda.
                    </p>
                </div>
            @endif

            @error('paymentChannel')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- RINGKASAN PEMBAYARAN & TOMBOL AKSI: COMPACT & CLEAN -->
        <div class="border-t border-slate-100 pt-5">
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span>Total Pembayaran</span>
                        <span>•</span>
                        <span class="font-semibold text-slate-700">{{ $selectedDetails['channel']['name'] ?? $paymentChannel }}</span>
                    </div>
                    <div class="text-2xl sm:text-3xl font-black text-emerald-950 mt-0.5">
                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                    </div>
                    @if($feeAmount > 0)
                        <div class="text-xs text-slate-500 mt-0.5">
                            Nominal: Rp {{ number_format($amount, 0, ',', '.') }} + Biaya: Rp {{ number_format($feeAmount, 0, ',', '.') }}
                        </div>
                    @endif
                </div>

                <button type="submit" 
                        wire:loading.attr="disabled"
                        class="py-3 px-6 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-base rounded-xl shadow-sm transition flex items-center justify-center space-x-1.5 cursor-pointer disabled:opacity-50 shrink-0">
                    <span wire:loading.remove>Lanjutkan Pembayaran →</span>
                    <span wire:loading class="flex items-center space-x-1.5">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Memproses...</span>
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>
