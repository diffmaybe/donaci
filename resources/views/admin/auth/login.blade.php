<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Panel Pengurus — Donaci</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl p-8 border border-slate-200">
        <div class="text-center mb-8">
            <div class="w-14 h-14 bg-emerald-800 rounded-2xl flex items-center justify-center text-white text-2xl font-black mx-auto mb-3 shadow">
                D
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">Panel Pengurus Donaci</h1>
            <p class="text-sm text-slate-500 mt-1">Silakan masuk menggunakan akun pengurus resmi yayasan</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-300 rounded-xl text-emerald-800 text-sm font-semibold flex items-center space-x-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Alamat Email</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autocomplete="email"
                       placeholder="nama@email.com"
                       class="w-full px-4 py-3.5 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 font-medium text-slate-900">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full px-4 py-3.5 border-2 border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 font-medium text-slate-900">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-emerald-700 rounded border-slate-300">
                    <span class="text-slate-600 font-medium">Ingat Saya</span>
                </label>
            </div>

            <button type="submit" class="w-full py-4 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-base rounded-xl transition shadow cursor-pointer">
                Masuk ke Panel Pengurus →
            </button>
        </form>

        <div class="mt-8 text-center text-xs text-slate-400 border-t border-slate-100 pt-4">
            &copy; {{ date('Y') }} Donaci — Platform Donasi Internal Lembaga
        </div>
    </div>
</body>
</html>
