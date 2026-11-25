<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel Admin — Donaci' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans flex h-screen h-[100dvh] overflow-hidden" x-data="{ mobileMenuOpen: false }">

    <!-- MOBILE SIDEBAR OVERLAY & DRAWER -->
    <div x-cloak x-show="mobileMenuOpen" 
         class="fixed inset-0 z-50 md:hidden" 
         role="dialog" 
         aria-modal="true"
         @keydown.window.escape="mobileMenuOpen = false">
        
        <!-- Backdrop Blur Overlay -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition-opacity ease-linear duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"
             class="fixed inset-0 bg-slate-950/80 backdrop-blur-xs"></div>

        <div class="fixed inset-0 flex z-50">
            <!-- Drawer Panel -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="relative mr-14 flex w-full max-w-xs flex-1 flex-col bg-slate-900 text-white shadow-2xl">
                 
                <!-- Close Button -->
                <div class="absolute top-0 right-0 -mr-12 pt-4">
                    <button @click="mobileMenuOpen = false" 
                            type="button" 
                            class="ml-1 flex h-10 w-10 items-center justify-center rounded-full text-slate-300 hover:text-white focus:outline-hidden cursor-pointer"
                            aria-label="Tutup menu">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Drawer Header / Logo -->
                <div class="p-5 border-b border-slate-800 flex items-center space-x-3 shrink-0">
                    <img src="{{ asset('images/logo-yakesma.png') }}" alt="YAKESMA" class="h-10 w-auto object-contain">
                    <div>
                        <span class="font-extrabold text-xl tracking-tight block text-white">Donaci</span>
                        <span class="text-xs text-slate-400 font-medium">Panel Pengurus Yayasan</span>
                    </div>
                </div>

                <!-- Drawer Nav Menu -->
                <nav class="flex-1 p-4 space-y-1.5 text-sm font-semibold overflow-y-auto">
                    <a href="{{ route('admin.dashboard') }}" 
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-700 text-white font-bold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Ringkasan Dasbor</span>
                    </a>

                    <!-- Group Program Kampanye (dengan Submenu Kategori) -->
                    <div x-data="{ openCampaignSubmenu: {{ request()->routeIs('admin.campaigns.*') || request()->routeIs('admin.categories.*') ? 'true' : 'false' }} }" class="space-y-1">
                        <button type="button" 
                                @click="openCampaignSubmenu = !openCampaignSubmenu" 
                                class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition cursor-pointer {{ (request()->routeIs('admin.campaigns.*') || request()->routeIs('admin.categories.*')) ? 'bg-slate-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                <span>Program Kampanye</span>
                            </div>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="openCampaignSubmenu ? 'rotate-180 text-emerald-400' : 'text-slate-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        
                        <div x-show="openCampaignSubmenu" x-collapse x-transition class="pl-11 pr-2 py-1 space-y-1">
                            <a href="{{ route('admin.campaigns.index') }}" 
                               @click="mobileMenuOpen = false"
                               class="block py-2 px-3 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.campaigns.index') ? 'bg-emerald-700 text-white font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                                Daftar Program
                            </a>
                            <a href="{{ route('admin.categories.index') }}" 
                               @click="mobileMenuOpen = false"
                               class="block py-2 px-3 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-700 text-white font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                                Kategori Program
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('admin.donations.index') }}" 
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.donations.*') ? 'bg-emerald-700 text-white font-bold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Transaksi Donasi</span>
                    </a>

                    <a href="{{ route('admin.sliders.index') }}" 
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.sliders.*') ? 'bg-emerald-700 text-white font-bold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Banner Slider</span>
                    </a>

                    <a href="{{ route('admin.settings.index') }}" 
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-700 text-white font-bold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Pengaturan Sistem</span>
                    </a>

                    <div class="pt-6 pb-2 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        Akses Luar
                    </div>

                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Lihat Website Donasi ↗</span>
                    </a>
                </nav>

                <!-- Drawer User Profile & Logout -->
                <div class="p-4 border-t border-slate-800 shrink-0">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2.5 overflow-hidden">
                            <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold text-emerald-400 shrink-0">
                                {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                                <div class="text-[10px] text-slate-400 capitalize">{{ auth()->user()->role ?? 'Pengurus' }}</div>
                            </div>
                        </div>

                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" title="Keluar" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-slate-800 rounded-lg transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- DESKTOP SIDEBAR (FIXED / DIEM DI KIRI SAAT KONTEN DI-SCROLL) -->
    <aside class="w-64 bg-slate-900 text-white flex-col shrink-0 h-full hidden md:flex border-r border-slate-800 select-none z-30">
        <!-- Logo -->
        <div class="p-6 border-b border-slate-800 flex items-center space-x-3 shrink-0">
            <img src="{{ asset('images/logo-yakesma.png') }}" alt="YAKESMA" class="h-10 w-auto object-contain">
            <div>
                <span class="font-extrabold text-xl tracking-tight block text-white">Donaci</span>
                <span class="text-xs text-slate-400 font-medium">Panel Pengurus Yayasan</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 p-4 space-y-1.5 text-sm font-semibold overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-700 text-white font-bold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Ringkasan Dasbor</span>
            </a>

            <!-- Group Program Kampanye (dengan Submenu Kategori) -->
            <div x-data="{ openCampaignSubmenuDesktop: {{ request()->routeIs('admin.campaigns.*') || request()->routeIs('admin.categories.*') ? 'true' : 'false' }} }" class="space-y-1">
                <button type="button" 
                        @click="openCampaignSubmenuDesktop = !openCampaignSubmenuDesktop" 
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition cursor-pointer {{ (request()->routeIs('admin.campaigns.*') || request()->routeIs('admin.categories.*')) ? 'bg-slate-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <span>Program Kampanye</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="openCampaignSubmenuDesktop ? 'rotate-180 text-emerald-400' : 'text-slate-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                
                <div x-show="openCampaignSubmenuDesktop" x-collapse x-transition class="pl-11 pr-2 py-1 space-y-1">
                    <a href="{{ route('admin.campaigns.index') }}" 
                       class="block py-2 px-3 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.campaigns.index') ? 'bg-emerald-700 text-white font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                        Daftar Program
                    </a>
                    <a href="{{ route('admin.categories.index') }}" 
                       class="block py-2 px-3 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-700 text-white font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                        Kategori Program
                    </a>
                </div>
            </div>

            <a href="{{ route('admin.donations.index') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.donations.*') ? 'bg-emerald-700 text-white font-bold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Transaksi Donasi</span>
            </a>

            <a href="{{ route('admin.sliders.index') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.sliders.*') ? 'bg-emerald-700 text-white font-bold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Banner Slider</span>
            </a>

            <a href="{{ route('admin.settings.index') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-700 text-white font-bold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Pengaturan Sistem</span>
            </a>

            <div class="pt-6 pb-2 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">
                Akses Luar
            </div>

            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Lihat Website Donasi ↗</span>
            </a>
        </nav>

        <!-- User Profile & Logout -->
        <div class="p-4 border-t border-slate-800 shrink-0">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2.5 overflow-hidden">
                    <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold text-emerald-400 shrink-0">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="text-[10px] text-slate-400 capitalize">{{ auth()->user()->role ?? 'Pengurus' }}</div>
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-slate-800 rounded-lg transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA (SCROLLABLE AREA) -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-y-auto">
        <!-- Topbar Mobile & Breadcrumbs -->
        <header class="bg-white border-b border-slate-200 py-3.5 px-4 md:px-6 flex items-center justify-between sticky top-0 z-20 shadow-xs shrink-0">
            <div class="flex items-center space-x-2 md:space-x-3">
                <!-- Hamburger Button for Mobile -->
                <button @click="mobileMenuOpen = true" 
                        type="button" 
                        class="p-2 -ml-1 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-hidden md:hidden transition cursor-pointer"
                        aria-label="Buka Menu Navigasi">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-base sm:text-lg text-slate-900 md:hidden flex items-center space-x-2">
                    <img src="{{ asset('images/logo-yakesma.png') }}" alt="YAKESMA" class="h-6 w-auto object-contain">
                    <span>Donaci</span>
                </a>
                
                <span class="text-sm font-semibold text-slate-500 hidden md:inline">
                    {{ $headerTitle ?? 'Panel Pengelolaan' }}
                </span>
            </div>

            <div class="flex items-center space-x-2 md:space-x-3">
                <span class="inline-flex items-center px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[11px] sm:text-xs font-semibold bg-emerald-100 text-emerald-800">
                    ● Sistem Online
                </span>
                <div class="text-sm font-bold text-slate-700 hidden sm:inline">
                    {{ auth()->user()->name ?? 'Admin' }}
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center space-x-1 sm:space-x-1.5 px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-xl text-xs md:text-sm font-extrabold text-rose-700 bg-rose-50 hover:bg-rose-100 active:bg-rose-200 border border-rose-200 transition shadow-xs cursor-pointer"
                            title="Keluar dari Panel Admin">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- ALERTS & CONTENT -->
        <main class="p-4 md:p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-2 border-emerald-300 rounded-xl text-emerald-900 flex items-start space-x-3">
                    <svg class="w-6 h-6 text-emerald-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm md:text-base font-bold">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50 border-2 border-rose-300 rounded-xl text-rose-900 flex items-start space-x-3">
                    <svg class="w-6 h-6 text-rose-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div class="text-sm md:text-base font-bold">{{ session('error') }}</div>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>