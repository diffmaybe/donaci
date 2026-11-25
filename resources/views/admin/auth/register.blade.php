<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun Donatur — Donaci</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800 py-10">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl p-6 sm:p-8 border border-slate-200">
        
        <div class="text-center mb-6">
            <div class="flex justify-center mb-3">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo-yakesma.png') }}" alt="YAKESMA" class="h-12 sm:h-14 w-auto object-contain hover:opacity-90 transition">
                </a>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar Akun Donatur</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Daftarkan akun Anda untuk memantau riwayat dan kuitansi donasi
            </p>
        </div>

        <!-- INFO AKUN LANGSUNG AKTIF -->
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-900 text-xs leading-relaxed flex items-start space-x-2.5">
            <span class="text-base font-bold shrink-0 mt-0.5">🌱</span>
            <div>
                <strong class="font-bold block mb-0.5">Akun Langsung Aktif:</strong>
                Setelah mendaftar, Anda langsung dapat masuk untuk melihat riwayat donasi kebaikan yang pernah Anda salurkan.
            </div>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Nama Lengkap <span class="text-rose-600">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       placeholder="Contoh: Muhammad Ihsan"
                       class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 font-medium text-slate-900 text-sm">
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Alamat Email <span class="text-rose-600">*</span>
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autocomplete="email"
                       placeholder="nama@email.com"
                       class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 font-medium text-slate-900 text-sm">
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    No. HP / WhatsApp <span class="text-rose-600">*</span>
                </label>
                <input type="tel" 
                       id="phone" 
                       name="phone" 
                       value="{{ old('phone') }}" 
                       required 
                       placeholder="Contoh: 081234567890"
                       class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 font-medium text-slate-900 text-sm">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Kata Sandi <span class="text-rose-600">*</span>
                </label>
                <div class="relative">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           autocomplete="new-password"
                           placeholder="Minimal 6 karakter"
                           class="w-full pl-4 pr-11 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 font-medium text-slate-900 text-sm">
                    <button type="button" 
                            id="toggleRegPasswordBtn"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-700 transition p-1 cursor-pointer focus:outline-none"
                            title="Tampilkan / Sembunyikan Kata Sandi">
                        <svg id="regEyeOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="regEyeClosed" class="w-5 h-5 text-emerald-700 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Ulangi Kata Sandi <span class="text-rose-600">*</span>
                </label>
                <div class="relative">
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required 
                           autocomplete="new-password"
                           placeholder="Ketik ulang kata sandi"
                           class="w-full pl-4 pr-11 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 font-medium text-slate-900 text-sm">
                    <button type="button" 
                            id="toggleRegConfirmPasswordBtn"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-700 transition p-1 cursor-pointer focus:outline-none"
                            title="Tampilkan / Sembunyikan Kata Sandi">
                        <svg id="regConfirmEyeOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="regConfirmEyeClosed" class="w-5 h-5 text-emerald-700 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full mt-2 py-3.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-sm rounded-xl transition shadow cursor-pointer">
                DAFTAR SEKARANG →
            </button>

            <div class="text-center pt-2">
                <p class="text-xs text-slate-600 font-medium">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-emerald-700 hover:text-emerald-900 font-extrabold hover:underline">
                        Masuk disini
                    </a>
                </p>
            </div>
        </form>

        <!-- KEMBALI KE BERANDA -->
        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <a href="{{ route('home') }}" class="text-slate-500 hover:text-emerald-800 font-bold transition flex items-center gap-1">
                <span>← Kembali ke Beranda</span>
            </a>
            <span class="text-slate-400">&copy; {{ date('Y') }} Donaci</span>
        </div>

    </div>

    <!-- SCRIPT REVEAL TOGGLE (VANILLA JS SEPERTI DI LOGIN - CEPAT & BEBAS ERROR) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function setupPasswordToggle(btnId, inputId, openIconId, closedIconId) {
                const btn = document.getElementById(btnId);
                const input = document.getElementById(inputId);
                const eyeOpen = document.getElementById(openIconId);
                const eyeClosed = document.getElementById(closedIconId);

                if (btn && input && eyeOpen && eyeClosed) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        const isPassword = input.getAttribute('type') === 'password';
                        input.setAttribute('type', isPassword ? 'text' : 'password');

                        if (isPassword) {
                            eyeOpen.classList.add('hidden');
                            eyeClosed.classList.remove('hidden');
                        } else {
                            eyeOpen.classList.remove('hidden');
                            eyeClosed.classList.add('hidden');
                        }
                    });
                }
            }

            setupPasswordToggle('toggleRegPasswordBtn', 'password', 'regEyeOpen', 'regEyeClosed');
            setupPasswordToggle('toggleRegConfirmPasswordBtn', 'password_confirmation', 'regConfirmEyeOpen', 'regConfirmEyeClosed');
        });
    </script>
</body>
</html>
