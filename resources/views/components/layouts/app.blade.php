<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Donaci - Platform Donasi Lembaga' }}</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js & Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F8FAFC;
            color: #0F172A;
            -webkit-tap-highlight-color: transparent;
        }
        /* Kontras tinggi & garis tepi tegas untuk lansia */
        input, select, textarea, button {
            touch-action: manipulation;
        }
    </style>
</head>
<body x-data="{ 
    fontSize: localStorage.getItem('donaci_font_size') || 'normal',
    setFont(size) {
        this.fontSize = size;
        localStorage.setItem('donaci_font_size', size);
    }
}" :class="{
    'text-[17px]': fontSize === 'normal',
    'text-[19px]': fontSize === 'large',
    'text-[21px]': fontSize === 'extra'
}" class="min-h-screen flex flex-col antialiased selection:bg-emerald-200 selection:text-emerald-900">
    
    <!-- TOP ACCESSIBILITY BAR: PENGATUR UKURAN FONT KHUSUS LANSIA -->
    <aside aria-label="Aksesibilitas Keterbacaan" class="bg-emerald-950 text-white py-2 px-4 sm:px-6 lg:px-8 border-b border-emerald-900">
        <div class="max-w-7xl mx-auto flex items-center justify-between text-xs sm:text-sm gap-2">
            <div class="flex items-center space-x-2 min-w-0">
                <span class="inline-block w-2 h-2 sm:w-2.5 sm:h-2.5 bg-emerald-400 rounded-full animate-pulse shrink-0"></span>
                <span class="font-medium text-emerald-100 truncate text-[11px] sm:text-xs">Lembaga Terverifikasi & Bebas Biaya</span>
            </div>
            
            <!-- Font Scaler -->
            <div class="flex items-center space-x-1 shrink-0">
                <span class="text-emerald-200 mr-1 hidden sm:inline text-xs font-semibold">Ukuran Huruf:</span>
                <button type="button" 
                        @click="setFont('normal')"
                        :class="fontSize === 'normal' ? 'bg-emerald-600 text-white font-bold ring-1 ring-white' : 'bg-emerald-900 text-emerald-300 hover:bg-emerald-800'"
                        class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded text-xs transition cursor-pointer" title="Ukuran Font Standar">
                    A
                </button>
                <button type="button" 
                        @click="setFont('large')"
                        :class="fontSize === 'large' ? 'bg-emerald-600 text-white font-bold ring-1 ring-white' : 'bg-emerald-900 text-emerald-300 hover:bg-emerald-800'"
                        class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded text-xs sm:text-sm transition font-bold cursor-pointer" title="Ukuran Font Besar">
                    A+
                </button>
                <button type="button" 
                        @click="setFont('extra')"
                        :class="fontSize === 'extra' ? 'bg-emerald-600 text-white font-bold ring-1 ring-white' : 'bg-emerald-900 text-emerald-300 hover:bg-emerald-800'"
                        class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded text-xs sm:text-base transition font-extrabold cursor-pointer" title="Ukuran Font Sangat Besar (Untuk Orang Tua)">
                    A++
                </button>
            </div>
        </div>
    </aside>

    <!-- HEADER / NAVBAR -->
    <header class="bg-white border-b-2 border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-3.5 flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="flex items-center space-x-2.5 sm:space-x-3 group min-w-0">
                <div class="w-10 h-10 sm:w-11 sm:h-11 bg-emerald-800 rounded-xl flex items-center justify-center text-white font-extrabold text-xl sm:text-2xl shadow-sm group-hover:bg-emerald-900 transition shrink-0">
                    D
                </div>
                <div class="min-w-0">
                    <span class="block text-lg sm:text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight leading-none group-hover:text-emerald-800 transition">
                        Donaci
                    </span>
                    <span class="block text-[11px] sm:text-xs font-semibold text-slate-500 mt-0.5 tracking-wide truncate max-w-[160px] sm:max-w-xs">
                        {{ \App\Models\Setting::get('institution_name', 'Donaci Peduli Sesama') }}
                    </span>
                </div>
            </a>

            <div class="flex items-center space-x-2 sm:space-x-3 shrink-0">
                <a href="{{ route('home') }}" class="px-3 sm:px-4 py-2 text-sm sm:text-base font-bold text-slate-700 hover:text-emerald-800 rounded-lg hover:bg-slate-100 transition whitespace-nowrap">
                    Semua Program
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8">
        @if(session('success'))
            <div class="mb-6 p-4 md:p-5 bg-emerald-50 border-2 border-emerald-400 rounded-2xl text-emerald-900 flex items-start space-x-3 shadow-sm">
                <svg class="w-7 h-7 text-emerald-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-base md:text-lg font-bold">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- FOOTER RESMI LEMBAGA -->
    <footer class="bg-white border-t-2 border-slate-200 mt-12 py-10 px-4 sm:px-6 lg:px-8 text-slate-600">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-base">
            <div>
                <div class="flex items-center space-x-2 mb-3">
                    <div class="w-8 h-8 bg-emerald-800 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                        D
                    </div>
                    <span class="text-xl font-extrabold text-slate-900">Donaci</span>
                </div>
                <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                    Sistem Penghimpunan Donasi Daring Mandiri Lembaga. Setiap rupiah donasi Anda disalurkan secara amanah, transparan, dan dapat dipertanggungjawabkan.
                </p>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 text-lg mb-3">Legalitas & Kantor</h4>
                <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                    SK Kemenkumham: AHU-0012938.AH.01.04.Tahun 2024<br>
                    Alamat: Gedung Dakwah & Kemanusiaan Lt. 2, Jl. Kebaikan No. 10, Jakarta.<br>
                    WhatsApp: 0812-3456-7890
                </p>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 text-lg mb-3">Keamanan Pembayaran</h4>
                <p class="text-sm md:text-base text-slate-600 leading-relaxed mb-3">
                    Transaksi diproses secara terenkripsi dan otomatis melalui gerbang pembayaran <strong>Tripay</strong>, serta notifikasi resmi via <strong>Mailketing</strong>.
                </p>
                <div class="inline-flex items-center space-x-2 bg-slate-100 px-3 py-1.5 rounded-lg text-xs font-bold text-slate-700">
                    <span>🔒 SSL 256-Bit Encrypted</span>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto border-t border-slate-200 mt-8 pt-6 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} {{ \App\Models\Setting::get('institution_name', 'Donaci Peduli Sesama') }}. Hak Cipta Dilindungi Undang-Undang.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
