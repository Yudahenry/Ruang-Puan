<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Mitra Instansi') - Ruang Puan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|newsreader:400,500,600,400i&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Manrope', system-ui, sans-serif; }
    </style>
</head>
<body class="bg-page text-plum antialiased min-h-screen flex flex-col">

    <!-- Topbar Navigasi Instansi -->
    <header class="bg-white border-b border-soft sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Kiri: Brand & Label Instansi -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('instansi.dashboard') }}" class="flex items-center space-x-3">
                        <x-logo size="sm" :tagline="false" />
                        <span class="hidden sm:inline text-xs font-semibold text-mauve-dark border-l border-line pl-3">Portal Mitra Instansi</span>
                    </a>

                    <!-- Navigasi Utama -->
                    <nav class="hidden md:flex items-center space-x-1 pl-4">
                        <a href="{{ route('instansi.dashboard') }}" 
                           class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('instansi.dashboard') ? 'bg-soft text-mauve-dark' : 'text-muted hover:text-mauve-dark hover:bg-page' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('instansi.laporan.index') }}" 
                           class="px-3.5 py-2 rounded-xl text-sm font-semibold transition flex items-center space-x-1.5 {{ request()->routeIs('instansi.laporan.*') ? 'bg-soft text-mauve-dark' : 'text-muted hover:text-mauve-dark hover:bg-page' }}">
                            <span>Penugasan Laporan</span>
                            @php
                                $badgeMenunggu = class_exists('\App\Models\PenugasanLaporan') && auth()->user()->instansi
                                    ? \App\Models\PenugasanLaporan::where('instansi_id', auth()->user()->instansi->id)->where('status', 'menunggu')->count()
                                    : 0;
                            @endphp
                            @if ($badgeMenunggu > 0)
                                <span class="bg-rose-500 text-white text-[11px] font-bold px-1.5 py-0.5 rounded-xl">
                                    {{ $badgeMenunggu }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('instansi.riwayat') }}" 
                           class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('instansi.riwayat') ? 'bg-soft text-mauve-dark' : 'text-muted hover:text-mauve-dark hover:bg-page' }}">
                            Riwayat Penanganan
                        </a>
                    </nav>
                </div>

                <!-- Kanan: Profil Instansi & Logout -->
                <div class="flex items-center space-x-4">
                    <div class="hidden sm:block text-right">
                        <span class="block text-xs font-bold text-plum leading-tight">
                            {{ auth()->user()->instansi->nama ?? auth()->user()->nama ?? auth()->user()->name }}
                        </span>
                        <span class="block text-[11px] text-muted">
                            {{ auth()->user()->instansi->jenis_label ?? 'Mitra Penanganan' }}
                        </span>
                    </div>

                    <a href="{{ route('instansi.profil.edit') }}" 
                       class="p-2 text-muted hover:text-mauve-dark hover:bg-soft/50 rounded-xl transition" title="Profil Instansi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-full transition" title="Keluar">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 mb-4 text-sm text-rose-800 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 text-lg">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-rose-800 rounded-xl bg-rose-50 border border-rose-200">
                <div class="font-bold mb-1 flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <span>Harap perbaiki kesalahan berikut:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700 ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-soft py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-muted">
            <p>&copy; {{ date('Y') }} Ruang Puan. Portal Mitra Penanganan Kekerasan terhadap Perempuan.</p>
            <p class="mt-2 sm:mt-0">Dukungan Penanganan Kasus Terintegrasi &amp; Terlindungi.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
