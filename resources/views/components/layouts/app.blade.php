<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Donaci - Platform Donasi Lembaga' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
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
            background-color: #F1F5F9;
            color: #0F172A;
            -webkit-tap-highlight-color: transparent;
        }
        input, select, textarea, button {
            touch-action: manipulation;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased selection:bg-emerald-200 selection:text-emerald-900">
    
    <!-- APP CONTAINER (ALA KITABISA: TAMPILAN MOBILE APP FRAME TETAP DI DESKTOP) -->
    <div class="w-full max-w-[480px] min-h-screen mx-auto bg-white shadow-2xl border-x border-slate-200/80 flex flex-col relative">
        
        <!-- HEADER / NAVBAR -->
        <header class="bg-white border-b border-slate-100 sticky top-0 z-30 shadow-xs">
            <div class="px-4 py-3 flex items-center justify-between gap-2">
                <a href="{{ route('home') }}" class="flex items-center group py-0.5">
                    <img src="{{ asset('images/logo-yakesma.png') }}" alt="YAKESMA" class="h-9 sm:h-10 w-auto object-contain shrink-0">
                </a>

                <div class="flex items-center space-x-2 shrink-0">
                    @auth
                        @if(auth()->user()->role === 'donatur')
                            <a href="{{ route('donor.dashboard') }}" class="flex items-center space-x-1.5 px-3 py-1.5 text-xs font-bold text-emerald-900 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-full transition shadow-2xs">
                                <span class="w-5 h-5 rounded-full bg-emerald-700 text-white flex items-center justify-center text-[10px] font-black">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="truncate max-w-[90px]">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            </a>
                        @else
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-1 px-3 py-1.5 text-xs font-extrabold text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-300 rounded-full transition shadow-2xs">
                                <span>⚡ Panel</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 text-xs font-extrabold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/70 rounded-full transition whitespace-nowrap shadow-2xs">
                            Masuk / Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="flex-grow w-full px-3.5 py-4">
            @if(session('success'))
                <div class="mb-5 p-3.5 bg-emerald-50 border-2 border-emerald-400 rounded-2xl text-emerald-900 flex items-start space-x-2.5 shadow-xs">
                    <svg class="w-5 h-5 text-emerald-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-xs sm:text-sm font-bold">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>

        <!-- FOOTER RESMI LEMBAGA (ALA MOBILE APP) -->
        <footer class="bg-slate-50 border-t border-slate-200 mt-6 py-8 px-4 text-slate-600 text-xs">
            <div class="space-y-6">
                <div>
                    <div class="flex items-center space-x-2 mb-2">
                        <img src="{{ asset('images/logo-yakesma.png') }}" alt="{{ \App\Models\Setting::get('institution_name', 'YAKESMA') }}" class="h-7 w-auto object-contain">
                        <span class="text-sm font-extrabold text-slate-900">{{ \App\Models\Setting::get('institution_name', 'Laznas Yakesma Riau') }}</span>
                    </div>
                    <p class="text-slate-500 text-xs leading-relaxed">
                        Sistem Penghimpunan Donasi Daring Mandiri Lembaga. Setiap rupiah donasi Anda disalurkan secara amanah, transparan, dan dapat dipertanggungjawabkan.
                    </p>
                </div>

                <div class="border-t border-slate-200/80 pt-4">
                    <h4 class="font-bold text-slate-900 text-xs mb-1.5">Legalitas & Kantor</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        SK Kemenkumham: AHU-0012938.AH.01.04.Tahun 2024<br>
                        Alamat: {{ \App\Models\Setting::get('institution_address', 'Jl. Tapah No.20, Tengkerang Bar., Marpoyan Damai, Kota Pekanbaru, Riau 28124') }}<br>
                        WhatsApp: {{ \App\Models\Setting::get('institution_phone', '08115444405') }}<br>
                        @if(\App\Models\Setting::get('institution_email'))
                            Email: {{ \App\Models\Setting::get('institution_email') }}
                        @endif
                    </p>
                </div>

                <div class="border-t border-slate-200/80 pt-4">
                    <h4 class="font-bold text-slate-900 text-xs mb-1.5">Keamanan Pembayaran</h4>
                    <p class="text-xs text-slate-500 leading-relaxed mb-2.5">
                        Transaksi diproses secara terenkripsi dan otomatis melalui gerbang pembayaran <strong>Tripay</strong> & <strong>BSI</strong>.
                    </p>
                    <div class="inline-flex items-center space-x-1.5 bg-white border border-slate-200 px-2.5 py-1 rounded-md text-[11px] font-bold text-slate-700">
                        <span>🔒 SSL 256-Bit Encrypted</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200 mt-6 pt-4 text-center text-[11px] text-slate-400">
                &copy; {{ date('Y') }} {{ \App\Models\Setting::get('institution_name', 'Donaci Peduli Sesama') }}. Hak Cipta Dilindungi Undang-Undang.
                <span class="mx-1">•</span>
                <a href="{{ route('admin.login') }}" class="text-slate-400 hover:text-slate-600 hover:underline">Akses Pengurus</a>
            </div>
        </footer>

    </div>

    <!-- Helper Global Salin ke Clipboard -->
    <script>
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
                console.warn('Fallback copy error:', err);
                return false;
            }
        }
    </script>

    @livewireScripts
</body>
</html>
