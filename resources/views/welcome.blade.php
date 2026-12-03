<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Ruang Puan — Ruang Aman untuk Didengar, Dukungan untuk Setiap Perempuan</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|newsreader:400,500,600,400i&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-page text-plum font-sans antialiased min-h-screen flex flex-col selection:bg-soft selection:text-plum"
         x-data="{ scrolled: false, mobileMenuOpen: false }"
         @scroll.window="scrolled = (window.pageYOffset > 30)">
        
        <!-- Toast Flash Notifications -->
        @if(session('success'))
            <x-toast type="success" :message="session('success')" />
        @endif
        @if(session('error'))
            <x-toast type="error" :message="session('error')" />
        @endif

        <!-- Floating Dynamic Navbar -->
        <header class="bg-page/95 backdrop-blur-md py-4 border-b border-line sticky top-0 z-50 transition-all duration-300 text-plum">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="group"><x-logo /></a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1.5 bg-sand backdrop-blur-md px-3 py-1.5 rounded-xl border border-line text-xs font-semibold">
                    <a href="#fitur" class="px-4 py-2 rounded-xl text-plum/90 hover:text-plum hover:bg-sand transition-all duration-200">Layanan</a>
                    <a href="{{ route('edukasi.index') }}" class="px-4 py-2 rounded-xl text-plum/90 hover:text-plum hover:bg-sand transition-all duration-200">Edukasi</a>
                    <a href="{{ route('direktori.index') }}" class="px-4 py-2 rounded-xl text-plum/90 hover:text-plum hover:bg-sand transition-all duration-200">Direktori Bantuan</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center space-x-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-full bg-plum text-white hover:bg-plum-dark font-semibold text-xs transition-all duration-200 active:scale-[0.98]">
                            Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-3 rounded-2xl text-xs font-semibold text-plum/90 hover:text-plum hover:bg-sand transition-all duration-200">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-3 rounded-full bg-plum text-white hover:bg-plum-dark font-semibold text-xs transition-all duration-200 active:scale-[0.98]">
                            Daftar Akun
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2.5 rounded-2xl text-plum bg-sand hover:bg-sand transition" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2 scale-98"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                 class="md:hidden bg-page border-b border-line px-6 pt-4 pb-6 space-y-3">
                <a href="#fitur" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-2xl text-xs font-semibold text-plum hover:bg-sand">Layanan</a>
                <a href="{{ route('edukasi.index') }}" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-2xl text-xs font-semibold text-plum hover:bg-sand">Edukasi</a>
                <a href="{{ route('direktori.index') }}" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-2xl text-xs font-semibold text-plum hover:bg-sand">Direktori Bantuan</a>
                <div class="pt-4 border-t border-line flex flex-col space-y-2.5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="w-full text-center px-4 py-3 rounded-full bg-plum text-white font-semibold text-xs">Dashboard Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="w-full text-center px-4 py-3 rounded-2xl bg-sand text-plum font-semibold text-xs">Masuk</a>
                        <a href="{{ route('register') }}" class="w-full text-center px-4 py-3 rounded-full bg-plum text-white font-semibold text-xs">Daftar Akun</a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <!-- Hero Section -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 lg:pt-16 pb-14 lg:pb-20 grid lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                <div class="lg:col-span-7">
                    <p class="text-xs font-bold tracking-[0.14em] uppercase text-mauve-dark">Ruang aman untuk didengar</p>
                    <h1 class="mt-4 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-plum leading-[1.05]">
                        Ada ruang<br><span class="font-editorial italic font-medium text-mauve-dark">untukmu.</span>
                    </h1>
                    <p class="mt-5 max-w-xl text-base text-muted leading-relaxed">
                        Tempat untuk bercerita, memperoleh pendampingan, dan memahami hak atas perlindungan.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold transition">
                            Mulai bercerita
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        </a>
                        <a href="#fitur"
                           class="inline-flex items-center px-5 py-3 rounded-full border border-line-strong text-plum hover:bg-sand text-sm font-semibold transition">
                            Pelajari layanan
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 relative mx-auto w-full max-w-sm sm:max-w-md lg:max-w-none">
            <div class="relative aspect-[4/5] overflow-hidden rounded-t-[999px] rounded-b-[28px] bg-sand">
                <img src="{{ asset('images/hero_ruang.jpg') }}" alt="Dua perempuan berbincang di sebuah ruang kerja yang hangat"
                     class="w-full h-full object-cover object-[50%_45%]">
            </div>
        </div>
            </section>

            <!-- Section Kepercayaan & Statistik Ringkas -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6"
                     x-data="{ show: false }" 
                     x-init="setTimeout(() => show = true, 100)"
                     :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                     class="transition-all duration-500 ease-out">
                    
                    <!-- Kartu Fitur 1 -->
                    <div class="bg-white rounded-2xl p-7 border border-line flex items-start space-x-4 transition-all duration-200">
                        <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center flex-shrink-0 text-xl font-bold">
                            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-plum text-base mb-1">Kerahasiaan terjaga</h4>
                            <p class="text-xs text-muted leading-relaxed">Informasi dan dokumen bukti laporanmu dijaga kerahasiaannya.</p>
                        </div>
                    </div>

                    <!-- Kartu Fitur 2 -->
                    <div class="bg-white rounded-2xl p-7 border border-line flex items-start space-x-4 transition-all duration-200">
                        <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center flex-shrink-0 text-xl font-bold">
                            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></svg>
                        </div>
                        <div>
                            <h4 class="font-serif font-bold text-plum text-base mb-1">Konselor Terverifikasi</h4>
                            <p class="text-xs text-muted leading-relaxed">Psikolog dan konselor memiliki legalitas STR & SIPP profesional.</p>
                        </div>
                    </div>

                    <!-- Kartu Fitur 3 -->
                    <div class="bg-white rounded-2xl p-7 border border-line flex items-start space-x-4 transition-all duration-200">
                        <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center flex-shrink-0 text-xl font-bold">
                            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-serif font-bold text-plum text-base mb-1">Pelaporan Anonim</h4>
                            <p class="text-xs text-muted leading-relaxed">Pilihan perlindungan identitas total bagi pelapor dan penyintas.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 3 Pilar Utama Fitur -->
            <section id="fitur" class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16"
                     x-data="{ show: false }" 
                     x-init="setTimeout(() => show = true, 150)"
                     :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                     class="transition-all duration-500 ease-out">
                
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-4xl font-serif font-bold text-plum tracking-tight">Tiga Pilar Utama Ruang Puan</h2>
                    <p class="text-muted mt-3 text-xs sm:text-sm leading-relaxed">
                        Pendekatan holistik untuk penanganan kasus, edukasi pencegahan kekerasan, serta pemulihan psikologis yang aman.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Kartu 1: Pelaporan -->
                    <div class="bg-white rounded-2xl p-8 sm:p-10 border border-line hover:-translate-y-1.5 transition-all duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="w-16 h-16 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mb-6 group-hover:bg-plum group-hover:text-white transition-colors duration-200 text-2xl font-bold">
                                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
                            </div>
                            <h3 class="text-xl font-serif font-bold text-plum mb-3 tracking-tight">Pelaporan Aman & Tanggap</h3>
                            <p class="text-xs sm:text-sm text-muted leading-relaxed mb-8">
                                Laporkan kasus kekerasan secara bernama maupun anonim. Dilengkapi kode pelacakan transparan dan unggah bukti pendukung.
                            </p>
                        </div>
                        <div class="pt-6 border-t border-line/50">
                            <a href="{{ route('pelaporan.buat') }}" 
                               class="inline-flex items-center space-x-2 text-xs font-bold text-mauve-dark hover:text-plum group-hover:translate-x-1 transition-all duration-200">
                                <span>Buat Laporan Sekarang</span>
                                </a>
                        </div>
                    </div>

                    <!-- Kartu 2: Edukasi -->
                    <div class="bg-white rounded-2xl p-8 sm:p-10 border border-line hover:-translate-y-1.5 transition-all duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="w-16 h-16 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mb-6 group-hover:bg-plum group-hover:text-white transition-colors duration-200 text-2xl font-bold">
                                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            </div>
                            <h3 class="text-xl font-serif font-bold text-plum mb-3 tracking-tight">Pusat Edukasi & Pengetahuan</h3>
                            <p class="text-xs sm:text-sm text-muted leading-relaxed mb-8">
                                Akses materi seputar hak hukum perempuan, kesehatan reproduksi, serta strategi mitigasi risiko kekerasan secara mandiri.
                            </p>
                        </div>
                        <div class="pt-6 border-t border-line/50">
                            <a href="{{ route('edukasi.index') }}" 
                               class="inline-flex items-center space-x-2 text-xs font-bold text-mauve-dark hover:text-plum group-hover:translate-x-1 transition-all duration-200">
                                <span>Jelajahi Artikel Edukasi</span>
                                </a>
                        </div>
                    </div>

                    <!-- Kartu 3: Konsultasi -->
                    <div class="bg-white rounded-2xl p-8 sm:p-10 border border-line hover:-translate-y-1.5 transition-all duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="w-16 h-16 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mb-6 group-hover:bg-plum group-hover:text-white transition-colors duration-200 text-2xl font-bold">
                                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            </div>
                            <h3 class="text-xl font-serif font-bold text-plum mb-3 tracking-tight">Konsultasi Privat Profesional</h3>
                            <p class="text-xs sm:text-sm text-muted leading-relaxed mb-8">
                                Temukan psikolog dan konselor tersertifikasi untuk pendampingan mental berkala melalui sesi chat terjadwal yang aman dan nyaman.
                            </p>
                        </div>
                        <div class="pt-6 border-t border-line/50">
                            <a href="{{ route('konsultasi.index') }}" 
                               class="inline-flex items-center space-x-2 text-xs font-bold text-mauve-dark hover:text-plum group-hover:translate-x-1 transition-all duration-200">
                                <span>Jadwalkan Konsultasi</span>
                                </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-plum text-soft py-16 mt-auto border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                    <!-- Kolom 1 -->
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <x-logo tone="light" size="sm" :tagline="false" />
                        </div>
                        <p class="text-xs text-soft/70 leading-relaxed">
                            Platform pelaporan, edukasi, dan konsultasi untuk perempuan.
                        </p>
                    </div>

                    <!-- Kolom 2 -->
                    <div>
                        <h4 class="text-xs font-bold tracking-wide text-white mb-4">Direktori Layanan Bantuan</h4>
                        <ul class="space-y-2.5 text-xs text-soft/80">
                            <li><a href="{{ route('direktori.index', ['jenis' => 'hotline']) }}" class="hover:text-white hover:underline transition">Hotline Nasional SAPA 129</a></li>
                            <li><a href="{{ route('direktori.index', ['jenis' => 'uptd_ppa']) }}" class="hover:text-white hover:underline transition">UPTD PPA Wilayah</a></li>
                            <li><a href="{{ route('direktori.index', ['jenis' => 'lbh']) }}" class="hover:text-white hover:underline transition">Lembaga Bantuan Hukum (LBH)</a></li>
                            <li><a href="{{ route('direktori.index', ['jenis' => 'rumah_aman']) }}" class="hover:text-white hover:underline transition">Rumah Aman Penyintas</a></li>
                        </ul>
                    </div>

                    <!-- Kolom 3 -->
                    <div>
                        <h4 class="text-xs font-bold tracking-wide text-white mb-4">Kontak Darurat 24 Jam</h4>
                        <ul class="space-y-2.5 text-xs text-soft/80">
                            <li>Telepon Hotline: <span class="font-bold text-white">129</span></li>
                            <li>WhatsApp Hotline: <span class="font-bold text-white">0821-1111-1129</span></li>
                            <li>LBH APIK: <span class="font-bold text-white">021-87793395</span></li>
                        </ul>
                    </div>

                    <!-- Kolom 4 -->
                    <div>
                        <h4 class="text-xs font-bold tracking-wide text-white mb-4">Akses Cepat</h4>
                        <ul class="space-y-2.5 text-xs text-soft/80">
                            <li><a href="{{ route('pelaporan.buat') }}" class="hover:text-white hover:underline transition">Form Laporan Kasus</a></li>
                            <li><a href="{{ route('edukasi.index') }}" class="hover:text-white hover:underline transition">Artikel Edukasi</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white hover:underline transition">Masuk Akun</a></li>
                        </ul>
                    </div>
                </div>

                <div class="pt-8 border-t border-white/10 text-center text-xs text-soft/50">
                    &copy; {{ date('Y') }} Ruang Puan. Hak Cipta Dilindungi. Proyek Digital Responsif Penyintas.
                </div>
            </div>
        </footer>
    </body>
</html>