<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'Ruang Puan — Ruang Aman, Edukasi & Konsultasi Pemberdayaan Perempuan' }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|newsreader:400,500,600,400i&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-page text-plum font-sans antialiased min-h-screen flex flex-col selection:bg-lilac selection:text-plum" x-data="{ mobileMenuOpen: false }">

        <!-- Master Header / Navbar slot -->
        @hasSection('header-nav')
            @yield('header-nav')
        @else
            <header class="sticky top-0 z-50 bg-page/95 backdrop-blur-md text-plum border-b border-line">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ url('/') }}" class="group"><x-logo /></a>
                    </div>

                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center space-x-1 bg-sand p-1 rounded-full">
                        <a href="{{ url('/') }}#fitur" class="px-5 py-2 rounded-full text-xs font-semibold hover:bg-sand  text-muted hover:text-plum transition">Layanan</a>
                        <a href="{{ route('edukasi.index') }}" class="px-5 py-2 rounded-full text-xs font-semibold hover:bg-sand  text-muted hover:text-plum transition">Edukasi</a>
                        <a href="{{ route('direktori.index') }}" class="px-5 py-2 rounded-full text-xs font-semibold hover:bg-sand  text-muted hover:text-plum transition">Direktori Layanan</a>
                    </nav>

                    <!-- Auth Buttons / Profile -->
                    <div class="hidden md:flex items-center space-x-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full bg-plum hover:bg-plum-dark text-white font-semibold text-xs transition  border border-line">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-2xl text-xs font-semibold  text-muted hover:text-plum hover:bg-sand transition">Masuk</a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-2xl bg-plum hover:bg-plum-dark text-white font-semibold text-xs transition ">
                                Daftar Akun
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="md:hidden flex items-center">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2.5 rounded-xl  text-muted hover:text-plum hover:bg-sand focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu Dropdown -->
                <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-page border-b border-line px-6 py-4 space-y-2">
                    <a href="{{ url('/') }}#fitur" @click="mobileMenuOpen = false" class="block px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-sand  text-muted hover:text-plum">Layanan</a>
                    <a href="{{ route('edukasi.index') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-sand  text-muted hover:text-plum">Edukasi</a>
                    <a href="{{ route('direktori.index') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-sand  text-muted hover:text-plum">Direktori Layanan</a>
                    <div class="pt-4 border-t border-line flex flex-col space-y-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="w-full text-center px-4 py-3 rounded-2xl bg-plum text-white font-semibold text-xs">Dashboard Saya</a>
                        @else
                            <a href="{{ route('login') }}" class="w-full text-center px-4 py-3 rounded-2xl bg-sand text-plum font-semibold text-xs">Masuk</a>
                            <a href="{{ route('register') }}" class="w-full text-center px-4 py-3 rounded-2xl bg-plum text-white font-semibold text-xs">Daftar Akun</a>
                        @endauth
                    </div>
                </div>
            </header>
        @endif

        <!-- Main Content -->
        <main class="flex-1 @hasSection('header-nav') @else max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 @endif">
            @yield('content')
        </main>

        <!-- Professional Footer -->
        @hasSection('header-nav')
        @else
        <footer class="bg-plum text-soft py-12 mt-auto border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="space-y-3">
                    <x-logo tone="light" size="sm" :tagline="false" />
                    <p class="text-xs text-soft/70 leading-relaxed">
                        Platform web pelaporan, edukasi, dan konsultasi untuk untuk perempuan.
                    </p>
                </div>
                <div>
                    <h6 class="text-xs font-bold tracking-wide text-lilac mb-3">Layanan Utama</h6>
                    <ul class="space-y-2 text-xs text-soft/80">
                        <li><a href="{{ route('pelaporan.buat') }}" class="hover:text-white transition">Buat Laporan Kasus</a></li>
                        <li><a href="{{ route('edukasi.index') }}" class="hover:text-white transition">Pusat Edukasi & Artikel</a></li>
                        <li><a href="{{ route('direktori.index') }}" class="hover:text-white transition">Direktori Lembaga Bantuan</a></li>
                    </ul>
                </div>
                <div>
                    <h6 class="text-xs font-bold tracking-wide text-lilac mb-3">Kontak Darurat</h6>
                    <ul class="space-y-2 text-xs text-soft/80">
                        <li>Hotline SAPA: <span class="font-bold text-white">129</span></li>
                        <li>WhatsApp SAPA: <span class="font-bold text-white">0821-1111-1129</span></li>
                        <li>UPTD PPA DKI: <span class="font-bold text-white">0813-8000-8000</span></li>
                    </ul>
                </div>
                <div>
                    <h6 class="text-xs font-bold tracking-wide text-lilac mb-3">Tentang</h6>
                    <p class="text-xs text-soft/70 leading-relaxed">Ruang Puan memfasilitasi pelaporan dan pemantauan, bukan penanganan kasus langsung.</p>
                </div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 border-t border-white/10 text-center text-xs text-soft/60">
                &copy; {{ date('Y') }} Ruang Puan. Seluruh hak cipta dilindungi undang-undang.
            </div>
        </footer>
        @endif
    </body>
</html>