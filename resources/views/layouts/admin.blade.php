<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ruang Puan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|newsreader:400,500,600,400i&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page font-sans antialiased overflow-hidden">
    
    <!-- WRAPPER UTAMA: Mengunci layar penuh setinggi 100vh tanpa scroll luar -->
    <div class="flex h-screen w-screen overflow-hidden">

        <!-- SIDEBAR: Diam di kiri, tingginya full, menu di dalamnya bisa di-scroll kalau panjang -->
        <aside class="w-64 bg-plum text-white flex flex-col h-full shrink-0">
            <!-- Logo / Header Sidebar -->
            <div class="p-5 font-bold text-lg border-b border-white/10 flex items-center justify-between shrink-0">
                <x-logo tone="light" size="sm" :tagline="false" />
                <span class="text-xs bg-white/10 px-2 py-0.5 rounded text-line">ADMIN</span>
            </div>

            <!-- Menu Navigasi -->
            <nav class="flex-1 p-4 space-y-1.5 text-sm overflow-y-auto">
                <p class="text-xs font-semibold text-lilac tracking-wide mb-2">Menu Utama</p>
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 font-semibold' : '' }}">Dashboard</a>
                <a href="{{ route('admin.laporan.index') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('admin.laporan.*') ? 'bg-white/10 font-semibold' : '' }}">Kelola Laporan</a>
                <a href="{{ route('admin.edukasi.index') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('admin.edukasi.*') ? 'bg-white/10 font-semibold' : '' }}">Kelola Edukasi</a>
                <a href="{{ route('admin.direktori.index') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('admin.direktori.*') ? 'bg-white/10 font-semibold' : '' }}">Direktori Layanan</a>
                
                <p class="text-xs font-semibold text-lilac tracking-wide mt-6 mb-2">Persetujuan & Akun</p>
                <a href="{{ route('admin.instansi.index') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('admin.instansi.*') ? 'bg-white/10 font-semibold' : '' }}">Kelola Instansi Mitra</a>
                <a href="{{ route('admin.konselor.index') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('admin.konselor.*') ? 'bg-white/10 font-semibold' : '' }}">Verifikasi Konselor</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition {{ request()->routeIs('admin.users.*') ? 'bg-white/10 font-semibold' : '' }}">Kelola Akun Pengguna</a>
            </nav>

            <!-- Tombol Keluar di Bawah Sidebar -->
            <div class="p-4 border-t border-white/10 shrink-0">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-200 hover:bg-white/10 rounded-xl transition">Keluar</button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA DI KANAN -->
        <div class="flex-1 flex flex-col h-full min-w-0 overflow-hidden bg-page">
            <!-- Header Atas -->
            <header class="bg-white h-16 flex items-center justify-between px-6 border-b shrink-0 z-10">
                <span class="text-sm font-medium text-muted">Panel Administrasi Sistem</span>
                <span class="text-sm font-semibold text-plum">{{ auth()->user()->name ?? 'Admin' }}</span>
            </header>

            <!-- Area Konten Utama (BISA DI-SCROLL KE BAWAH) -->
            <main class="flex-1 overflow-y-auto p-6 space-y-4">
                
                <!-- GLOBAL ALERT: Otomatis muncul di semua halaman admin setelah tindakan apa saja -->
                @if(session('success'))
                    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-3 transition-all">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 font-bold">
                            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <div>
                            <span class="block text-emerald-900 font-bold">Berhasil!</span>
                            <span class="text-emerald-700 font-normal">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-3 transition-all">
                        <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 font-bold">
                            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </div>
                        <div>
                            <span class="block text-rose-900 font-bold">Perhatian!</span>
                            <span class="text-rose-700 font-normal">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
                @yield('admin-content')
            </main>
        </div>

    </div>

    <x-modal-confirm />

</body>
</html>