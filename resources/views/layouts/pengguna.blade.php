@extends('layouts.app')

@section('header-nav')
@php
    $user = auth()->user();
    $userName = $user ? $user->nama : 'Tamu';
    $parts = explode(' ', trim($userName));
    $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
@endphp
<header class="bg-page/95 backdrop-blur-md sticky top-0 z-40 border-b border-line" x-data="{ mobileMenuOpen: false, profileDropdown: false, notifOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        
        <!-- Brand Logo -->
        <div class="flex items-center space-x-3">
            <a href="{{ route('pengguna.dashboard') }}" class="flex items-center space-x-3 group">
                <x-logo />
            </a>
        </div>

        <!-- Center Navigation Menu (Pill style) -->
        <nav class="hidden md:flex items-center space-x-1 bg-soft/60 p-1 rounded-full border border-line">
            <a href="{{ route('pengguna.dashboard') }}" 
               class="px-5 py-2 rounded-full text-xs font-semibold transition-all duration-200 {{ request()->routeIs('pengguna.dashboard') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Beranda
            </a>
            <a href="{{ route('pelaporan.riwayat') }}" 
               class="px-5 py-2 rounded-full text-xs font-semibold transition-all duration-200 {{ request()->routeIs('pelaporan.*') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Pelaporan
            </a>
            <a href="{{ route('edukasi.index') }}" 
               class="px-5 py-2 rounded-full text-xs font-semibold transition-all duration-200 {{ request()->routeIs('edukasi.*') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Edukasi
            </a>
            <a href="{{ route('konsultasi.index') }}" 
               class="px-5 py-2 rounded-full text-xs font-semibold transition-all duration-200 {{ request()->routeIs('konsultasi.*') ? 'bg-white text-plum font-medium shadow-xs' : 'text-muted hover:text-plum hover:bg-white/60' }}">
                Konsultasi
            </a>
        </nav>

        <!-- Right Side: Notification Bell & User Profile -->
        <div class="flex items-center space-x-3">
            
            @auth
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
                        <span class="text-[11px] text-mauve-dark font-semibold bg-soft px-2.5 py-0.5 rounded-xl">Baru</span>
                    </div>
                    <div class="p-4 text-center text-muted">
                        Belum ada notifikasi baru.
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="w-px h-8 bg-line"></div>

            <!-- User Profile Pill & Dropdown -->
            <div class="relative" @click.away="profileDropdown = false">
                <button type="button" @click="profileDropdown = !profileDropdown"
                        class="flex items-center space-x-2.5 p-1 sm:pr-3 rounded-full hover:bg-soft transition focus:outline-none">
                    <div class="w-9 h-9 rounded-full bg-plum text-white flex items-center justify-center font-bold text-xs overflow-hidden foto-navbar">
                        @if (auth()->user()?->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto profil" class="w-full h-full object-cover">
                        @else
                            {{ $initials ?: 'YU' }}
                        @endif
                    </div>
                    <div class="text-left hidden sm:block">
                        <div class="text-xs font-semibold text-plum leading-tight truncate max-w-[110px]">{{ $userName }}</div>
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
                        <p class="font-bold text-plum">{{ $userName }}</p>
                        <p class="text-muted text-[11px] truncate">{{ $user->email ?? 'pengguna@ruangpuan.test' }}</p>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 bg-soft text-mauve-dark rounded-xl text-[11px] font-semibold">
                            Pengguna Ruang Puan
                        </span>
                    </div>

                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-plum hover:bg-page transition gap-2.5">
                            <svg class="w-4 h-4 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>Kelola Profil Akun</span>
                        </a>
                        <a href="{{ route('pelaporan.riwayat') }}" class="flex items-center px-4 py-2.5 text-plum hover:bg-page transition gap-2.5">
                            <svg class="w-4 h-4 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Riwayat Laporan</span>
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
            @else
            <a id="tombol-masuk-tamu" href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-plum hover:bg-plum-dark text-white font-semibold text-xs transition">Masuk</a>
            @endauth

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
        <a href="{{ route('pengguna.dashboard') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('pengguna.dashboard') ? 'bg-soft text-plum' : 'text-muted hover:bg-page' }}">
            Beranda
        </a>
        <a href="{{ route('pelaporan.riwayat') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-medium text-muted hover:bg-page">
            Pelaporan
        </a>
        <a href="{{ route('edukasi.index') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-semibold text-muted hover:bg-page">
            Edukasi
        </a>
        <a href="{{ route('konsultasi.index') }}" class="block px-4 py-2.5 rounded-2xl text-xs font-semibold text-muted hover:bg-page">
            Konsultasi
        </a>
        <div class="pt-3 border-t border-line/60 flex flex-col space-y-2">
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-xs text-plum font-medium">
                Kelola Profil Akun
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
        
        <!-- POP-UP NOTIFIKASI GLOBAL (Toast Sukses / Error) -->
        <div class="max-w-xl mx-auto mb-4">
            <x-toast />
        </div>

        @yield('pengguna-content')
    </main>

    <!-- Footer Pengguna -->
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