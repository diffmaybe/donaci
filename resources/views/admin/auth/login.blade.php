<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Donaci</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl p-6 sm:p-8 border border-slate-200">
        
        <div class="text-center mb-6">
            <div class="flex justify-center mb-3">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo-yakesma.png') }}" alt="YAKESMA" class="h-12 sm:h-14 w-auto object-contain hover:opacity-90 transition">
                </a>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">Masuk Akun</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Masuk untuk melihat riwayat donasi atau mengelola sistem
            </p>
        </div>

        @if(session('success'))
            <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-300 rounded-xl text-emerald-800 text-xs sm:text-sm font-semibold flex items-center space-x-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-5 p-3.5 bg-sky-50 border border-sky-300 rounded-xl text-sky-800 text-xs sm:text-sm font-semibold flex items-center space-x-2">
                <span class="text-base shrink-0">ℹ️</span>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-xs sm:text-sm font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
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
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Kata Sandi <span class="text-rose-600">*</span>
                    </label>
                </div>
                <div class="relative">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full pl-4 pr-11 py-3 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 font-medium text-slate-900 text-sm">
                    
                    <!-- 1 TOMBOL REVEAL / HIDE PASSWORD -->
                    <button type="button" 
                            id="toggleLoginPasswordBtn"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-700 transition p-1 cursor-pointer focus:outline-none"
                            title="Tampilkan / Sembunyikan Kata Sandi">
                        <svg id="loginEyeOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="loginEyeClosed" class="w-5 h-5 text-emerald-700 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center space-x-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-emerald-700 rounded border-slate-300">
                    <span class="text-slate-600 font-medium">Ingat Saya</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-sm rounded-xl transition shadow cursor-pointer">
                MASUK SEKARANG →
            </button>

            <!-- TAUTAN REGISTER DONATUR -->
            <div class="text-center pt-2">
                <p class="text-xs text-slate-600 font-medium">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-emerald-700 hover:text-emerald-900 font-extrabold hover:underline">
                        Register disini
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

    <!-- SCRIPT SINGLE REVEAL TOGGLE (VANILLA JS - CEPAT & TANPA ERROR) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggleLoginPasswordBtn');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('loginEyeOpen');
            const eyeClosed = document.getElementById('loginEyeClosed');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    
                    if (isPassword) {
                        eyeOpen.classList.add('hidden');
                        eyeClosed.classList.remove('hidden');
                    } else {
                        eyeOpen.classList.remove('hidden');
                        eyeClosed.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
