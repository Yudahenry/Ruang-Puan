@extends('layouts.app')

@section('header-nav')
@php
    $user = auth()->user();
    $counselorName = $user ? ($user->nama !== 'mclaren' ? $user->nama : 'Dewi L., M.Psi.') : 'Dewi L., M.Psi.';
    $parts = explode(' ', trim($counselorName));
    $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
@endphp
<header class="bg-page/95 backdrop-blur-md sticky top-0 z-40 border-b border-line" x-data="{ mobileMenuOpen: false, profileDropdown: false, notifOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        
        <!-- Brand Logo -->
        <div class="flex items-center space-x-3">
            <a href="{{ route('konselor.dashboard') }}" class="flex items-center space-x-3 group">
                <x-logo />
            </a>
        </div>

        <!-- Center Navigation Menu (Pill style matching design) -->
        <nav class="hidden md:flex items-center space-x-1 bg-soft/60 p-1 rounded-full border border-line">
            <a href="{{ route('konselor.dashboard') }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('konselor.dashboard') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Beranda
            </a>
            <a href="{{ route('konselor.jadwal') }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('konselor.jadwal') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Jadwal
            </a>
            <a href="{{ route('konselor.booking') }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('konselor.booking') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Booking Masuk
            </a>
            <a href="{{ route('konselor.riwayat') }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('konselor.riwayat') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Riwayat
            </a>
            <a href="{{ route('konselor.profil.edit') }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('konselor.profil.*') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Profil Profesional
            </a>
        </nav>

        <!-- Right Side: Notification Bell & Counselor Profile -->
        <div class="flex items-center space-x-3">
            
            <!-- Notification Bell -->
            <div class="relative" @click.away="notifOpen = false">
                <button type="button" @click="notifOpen = !notifOpen" 
                        class="p-2.5 text-muted hover:text-plum hover:bg-soft rounded-full transition relative focus:outline-none"
                        title="Notifikasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <!-- Unread badge dot -->
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-plum rounded-full ring-2 ring-white"></span>
                </button>

                <!-- Notification Dropdown Panel -->
                <div x-show="notifOpen" x-transition.origin.top.right 
                     class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-sm border border-line py-3 z-50 text-xs"
                     style="display: none;">
                    <div class="px-4 py-2 border-b border-line/50 flex items-center justify-between">
                        <span class="font-bold text-plum">Pemberitahuan Terbaru</span>
                        <span class="text-[11px] text-mauve-dark font-semibold bg-soft px-2.5 py-0.5 rounded-xl">3 Baru</span>
                    </div>
                    <div class="divide-y divide-line/40 max-h-72 overflow-y-auto">
                        <div class="p-3.5 hover:bg-page transition flex items-start space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-plum mt-1 flex-shrink-0"></span>
                            <div>
                                <p class="text-plum font-semibold">Booking baru dari bungapagi</p>
                                <p class="text-muted text-[11px] mt-0.5">Sabtu, 24 Okt · 10.00 WIB (Chat 60 menit)</p>
                                <span class="text-[11px] text-muted/80 mt-1 block">20 menit yang lalu</span>
                            </div>
                        </div>
                        <div class="p-3.5 hover:bg-page transition flex items-start space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-plum mt-1 flex-shrink-0"></span>
                            <div>
                                <p class="text-plum font-semibold">Pembayaran yudahenry terkonfirmasi</p>
                                <p class="text-muted text-[11px] mt-0.5">Sesi terjadwal hari ini pukul 15.00 WIB.</p>
                                <span class="text-[11px] text-muted/80 mt-1 block">45 menit yang lalu</span>
                            </div>
                        </div>
                        <div class="p-3.5 hover:bg-page transition flex items-start space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-line mt-1 flex-shrink-0"></span>
                            <div>
                                <p class="text-plum font-medium">Sesi ruangsenja dijadwalkan</p>
                                <p class="text-muted text-[11px] mt-0.5">Hari ini pukul 17.00 WIB.</p>
                                <span class="text-[11px] text-muted/80 mt-1 block">2 jam yang lalu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="w-px h-8 bg-line"></div>

            <!-- Counselor Profile Pill & Dropdown -->
            <div class="relative" @click.away="profileDropdown = false">
                <button type="button" @click="profileDropdown = !profileDropdown"
                        class="flex items-center space-x-2.5 p-1 sm:pr-3 rounded-full hover:bg-soft transition focus:outline-none">
                    <div class="w-9 h-9 rounded-full bg-plum text-white flex items-center justify-center font-bold text-xs overflow-hidden foto-navbar">
                        @if (auth()->user()?->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto profil" class="w-full h-full object-cover">
                        @else
                            {{ $initials ?: 'DL' }}
                        @endif
                    </div>
                    <div class="text-left hidden sm:block">
                        <div class="text-xs font-semibold text-plum leading-tight truncate max-w-[110px]">{{ $counselorName }}</div>
                        <div class="text-[11px] text-muted leading-tight">Profil saya</div>
                    </div>
                    <svg class="w-3.5 h-3.5 text-muted transition-transform duration-200 hidden sm:block" :class="{ 'rotate-180': profileDropdown }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Profile Dropdown Menu -->
                <div x-show="profileDropdown" x-transition.origin.top.right 
                     class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-sm border border-line py-2 z-50 text-xs"
                     style="display: none;">
                    <div class="px-4 py-3 border-b border-line/60">
                        <p class="font-bold text-plum">{{ $counselorName }}</p>
                        <p class="text-muted text-[11px] truncate">{{ $user->email ?? 'konselor@ruangpuan.test' }}</p>
                        @php
                            $navStatusVerif = $user->konselor->status_verifikasi ?? 'menunggu';
                        @endphp
                        @if($navStatusVerif === 'disetujui')
                            <span class="inline-block mt-1.5 px-2.5 py-0.5 bg-soft text-mauve-dark rounded-xl text-[11px] font-semibold">
                                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Konselor Terverifikasi
                            </span>
                        @elseif($navStatusVerif === 'ditolak')
                            <span class="inline-block mt-1.5 px-2.5 py-0.5 bg-rose-100 text-rose-700 rounded-xl text-[11px] font-semibold">
                                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg> Verifikasi Ditolak
                            </span>
                        @else
                            <span class="inline-block mt-1.5 px-2.5 py-0.5 bg-amber-100 text-amber-800 rounded-xl text-[11px] font-semibold">
                                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> Menunggu Verifikasi
                            </span>
                        @endif
                    </div>

                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-plum hover:bg-page transition gap-2.5">
                            <svg class="w-4 h-4 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>Kelola Akun & Dokumen</span>
                        </a>
                        <a href="{{ route('konselor.profil.edit') }}" class="flex items-center px-4 py-2.5 text-plum hover:bg-page transition gap-2.5">
                            <svg class="w-4 h-4 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Profil Profesional</span>
                        </a>
                        <a href="{{ route('konselor.jadwal') }}" class="flex items-center px-4 py-2.5 text-plum hover:bg-page transition gap-2.5">
                            <svg class="w-4 h-4 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Atur Jadwal Praktik</span>
                        </a>
                    </div>

                    <div class="border-t border-line/60 pt-1">
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center px-4 py-2.5 text-rose-600 hover:bg-rose-50 font-semibold transition gap-2.5">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Toggle Button -->
            <div class="md:hidden flex items-center">
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-plum hover:bg-soft rounded-xl transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-white border-b border-line px-6 py-4 space-y-2">
        <a href="{{ route('konselor.dashboard') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('konselor.dashboard') ? 'bg-soft text-plum' : 'text-muted hover:bg-page' }}">
            Beranda
        </a>
        <a href="{{ route('konselor.jadwal') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-medium text-muted hover:bg-page">
            Jadwal Praktik
        </a>
        <a href="{{ route('konselor.booking') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-medium text-muted hover:bg-page">
            Booking Masuk
        </a>
        <a href="{{ route('konselor.riwayat') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-medium text-muted hover:bg-page">
            Riwayat
        </a>
        <a href="{{ route('konselor.profil.edit') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-medium text-muted hover:bg-page">
            Profil Profesional
        </a>
        <div class="pt-3 border-t border-line/60 flex flex-col space-y-2">
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-xs text-plum font-medium">
                Profil & Dokumen STR/SIPP
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-semibold text-red-600">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="min-h-screen text-plum flex flex-col justify-between">
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">
        <!-- Notifikasi Global (Flash Messages) -->
        @if(session('warning'))
            <div class="mb-6 p-4 bg-amber-50 border border-amber-300 text-amber-900 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-3">
                <span class="text-lg shrink-0"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4M12 17h.01"/></svg></span>
                <span>{{ session('warning') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-rose-50 border border-rose-300 text-rose-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-3">
                <span class="text-lg shrink-0"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m4.9 4.9 14.2 14.2"/></svg></span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-300 text-emerald-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-3">
                <span class="text-lg shrink-0"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('konselor-content')
    </main>

    <!-- Footer Konselor Selaras dengan Desain Ruang Puan -->
    <footer class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-8 border-t border-line flex flex-col md:flex-row items-center justify-between text-xs text-muted space-y-4 md:space-y-0 pb-10 mt-12">
        <div class="flex items-center space-x-2.5">
            <x-logo size="sm" :tagline="false" />
        </div>
        <div class="italic text-muted text-center font-serif">
            "Ruang untuk didengar Bekal untuk melangkah."
        </div>
        <div class="flex items-center space-x-6 text-xs text-muted">
            <a href="{{ route('direktori.index') }}" class="hover:text-plum transition">Direktori bantuan</a>
        </div>
    </footer>
</div>
@endsection