@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header Sambutan -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-plum">Dashboard Admin</h2>
        <p class="text-sm text-muted">Selamat datang kembali, {{ auth()->user()->nama ?? auth()->user()->name ?? 'Admin' }}. Pantau statistik dan operasional layanan Ruang Puan di sini.</p>
    </div>

    <!-- Kotak Statistik (Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Card 1: Total Laporan -->
        <div class="bg-white p-6 rounded-xl border border-soft flex items-center justify-between">
            <div>
                <p class="text-sm text-muted font-medium">Total Laporan</p>
                <h3 class="text-2xl font-bold text-plum mt-1">{{ class_exists('\App\Models\Laporan') ? \App\Models\Laporan::count() : 0 }}</h3>
            </div>
            <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                <svg style="width: 24px; height: 24px; min-width: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
        </div>

        <!-- Card 2: Pengguna Terdaftar -->
        <div class="bg-white p-6 rounded-xl border border-soft flex items-center justify-between">
            <div>
                <p class="text-sm text-muted font-medium">Pengguna</p>
                <h3 class="text-2xl font-bold text-plum mt-1">{{ \App\Models\User::where('role', 'pengguna')->count() }}</h3>
            </div>
            <div class="p-3 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                <svg style="width: 24px; height: 24px; min-width: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
        </div>

        <!-- Card 3: Konselor Aktif -->
        <div class="bg-white p-6 rounded-xl border border-soft flex items-center justify-between">
            <div>
                <p class="text-sm text-muted font-medium">Konselor</p>
                <h3 class="text-2xl font-bold text-plum mt-1">{{ \App\Models\User::where('role', 'konselor')->count() }}</h3>
            </div>
            <div class="p-3 bg-soft text-mauve-dark rounded-xl flex items-center justify-center">
                <svg style="width: 24px; height: 24px; min-width: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>

        <!-- Card 4: Mitra Instansi Aktif -->
        <div class="bg-white p-6 rounded-xl border border-soft flex items-center justify-between">
            <div>
                <p class="text-sm text-muted font-medium">Mitra Instansi</p>
                <h3 class="text-2xl font-bold text-plum mt-1">{{ class_exists('\App\Models\Instansi') ? \App\Models\Instansi::where('status_verifikasi', 'aktif')->count() : 0 }}</h3>
            </div>
            <div class="p-3 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center">
                <svg style="width: 24px; height: 24px; min-width: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>
    </div>

    <!-- Kartu Pendapatan -->
    @php
        $bayarBerhasil = fn () => \App\Models\Pembayaran::where('status', 'berhasil')->whereYear('created_at', now()->year);
        $uangTahunIni = $bayarBerhasil()->sum('jumlah');
        $uangBulanIni = $bayarBerhasil()->whereMonth('created_at', now()->month)->sum('jumlah');
        $rupiah = fn ($angka) => 'Rp' . number_format($angka, 0, ',', '.');
    @endphp
    <div id="kartu-pendapatan" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-xl border border-soft">
            <p class="text-sm text-muted font-medium">Komisi Bulan Ini (15%)</p>
            <h3 class="text-2xl font-bold text-plum mt-1">{{ $rupiah($uangBulanIni * 0.15) }}</h3>
        </div>
        <div class="bg-white p-6 rounded-xl border border-soft">
            <p class="text-sm text-muted font-medium">Komisi Tahun Ini (15%)</p>
            <h3 class="text-2xl font-bold text-plum mt-1">{{ $rupiah($uangTahunIni * 0.15) }}</h3>
        </div>
        <div class="bg-white p-6 rounded-xl border border-soft">
            <p class="text-sm text-muted font-medium">Total Transaksi Tahun Ini</p>
            <h3 class="text-2xl font-bold text-plum mt-1">{{ $rupiah($uangTahunIni) }}</h3>
        </div>
    </div>

    <!-- Alert / Prioritas Perhatian Instansi -->
    @php
        $menungguVerifikasiBukti = class_exists('\App\Models\PenugasanLaporan')
            ? \App\Models\PenugasanLaporan::where('status', 'menunggu_verifikasi')->count()
            : 0;
        $belumDiresponsLewatBatas = class_exists('\App\Models\PenugasanLaporan')
            ? \App\Models\PenugasanLaporan::where('status', 'menunggu')->where('batas_respons_at', '<', now())->count()
            : 0;
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Card: Menunggu Verifikasi Bukti -->
        <a href="{{ route('admin.laporan.index', ['status' => 'menunggu_verifikasi']) }}" class="block bg-amber-50/80 border border-amber-200 hover:border-amber-300 p-5 rounded-xl transition">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-amber-100 text-amber-700 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-amber-800 tracking-wide">Perlu Tindakan Admin</span>
                        <h4 class="text-lg font-bold text-plum mt-0.5">Menunggu Verifikasi Bukti</h4>
                        <p class="text-xs text-amber-700 mt-0.5">Instansi telah mengunggah bukti penanganan dan menandai selesai</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-3xl font-extrabold text-amber-900">{{ $menungguVerifikasiBukti }}</span>
                    <span class="block text-xs font-medium text-amber-700">Laporan</span>
                </div>
            </div>
        </a>

        <!-- Card: Belum direspons instansi (lewat batas) -->
        <a href="{{ route('admin.laporan.index', ['status' => 'diteruskan']) }}" class="block bg-rose-50/80 border border-rose-200 hover:border-rose-300 p-5 rounded-xl transition">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-rose-100 text-rose-700 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-rose-800 tracking-wide">Peringatan Keterlambatan</span>
                        <h4 class="text-lg font-bold text-plum mt-0.5">Belum Direspons Instansi</h4>
                        <p class="text-xs text-rose-700 mt-0.5">Melewati batas waktu respons penugasan (SLA lewat)</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-3xl font-extrabold text-rose-900">{{ $belumDiresponsLewatBatas }}</span>
                    <span class="block text-xs font-medium text-rose-700">Penugasan</span>
                </div>
            </div>
        </a>
    </div>

    <!-- Pintasan / Menu Cepat -->
    <div class="bg-white rounded-xl border border-soft p-6 mb-6">
        <h3 class="text-md font-semibold text-plum mb-4">Akses Cepat Pengelolaan</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @if (Route::has('admin.laporan.index'))
            <a href="{{ route('admin.laporan.index') }}" class="p-4 border rounded-xl hover:bg-page transition flex items-center space-x-3">
                <span class="p-2 bg-indigo-100 text-indigo-700 rounded-md font-bold"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg></span>
                <div>
                    <h4 class="text-sm font-semibold text-plum">Kelola Laporan</h4>
                    <p class="text-xs text-muted">Periksa dan ubah status laporan masuk</p>
                </div>
            </a>
            @endif
            @if (Route::has('admin.konselor.index'))
            <a href="{{ route('admin.konselor.index') }}" class="p-4 border rounded-xl hover:bg-page transition flex items-center space-x-3">
                <span class="p-2 bg-soft text-mauve-dark rounded-md font-bold"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></svg></span>
                <div>
                    <h4 class="text-sm font-semibold text-plum">Verifikasi Konselor</h4>
                    <p class="text-xs text-muted">Kelola persetujuan akun konselor</p>
                </div>
            </a>
            @endif
            @if (Route::has('admin.edukasi.index'))
            <a href="{{ route('admin.edukasi.index') }}" class="p-4 border rounded-xl hover:bg-page transition flex items-center space-x-3">
                <span class="p-2 bg-blue-100 text-blue-700 rounded-md font-bold"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span>
                <div>
                    <h4 class="text-sm font-semibold text-plum">Kelola Edukasi</h4>
                    <p class="text-xs text-muted">Tambah materi atau artikel edukasi</p>
                </div>
            </a>
            @endif
        </div>
    </div>

    <!-- GRAFIK / CHART STATISTIK -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Chart 1: Perkembangan Laporan Masuk -->
        <div class="bg-white p-6 rounded-xl border border-soft lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-md font-semibold text-plum">Perkembangan Laporan Masuk</h3>
                <span class="text-xs text-muted bg-soft px-2.5 py-1 rounded-md">Bulanan</span>
            </div>
            <div class="h-64 relative">
                <canvas id="laporanChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Proporsi Pengguna & Konselor -->
        <div class="bg-white p-6 rounded-xl border border-soft">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-md font-semibold text-plum">Proporsi Pengguna</h3>
                <span class="text-xs text-muted bg-soft px-2.5 py-1 rounded-md">Total User</span>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="userChart"></canvas>
            </div>
        </div>

        <!-- Chart 3: Keuangan & Pendapatan Komisi (15%) -->
        <div class="bg-white p-6 rounded-xl border border-soft lg:col-span-3">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-md font-semibold text-plum">Statistik Keuangan & Pendapatan Komisi (15%)</h3>
                    <p class="text-xs text-muted">Pendapatan dari potongan komisi 15% dari total biaya layanan sesi konsultasi</p>
                </div>
                <span class="text-xs text-mauve-dark bg-soft font-semibold px-2.5 py-1 rounded-md">Bisnis Model: Komisi 15%</span>
            </div>
            <div class="h-64 relative">
                <canvas id="keuanganChart"></canvas>
            </div>
        </div>

    </div>
</div>

<!-- Script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    @php
        $kolomNominal = null;
        if (\Illuminate\Support\Facades\Schema::hasTable('konsultasis')) {
            foreach (['harga', 'biaya', 'tarif', 'total_harga', 'total_biaya', 'nominal'] as $kolom) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('konsultasis', $kolom)) {
                    $kolomNominal = $kolom;
                    break;
                }
            }
        }

        $keuanganPerBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $totalSesi = 0;
            if (class_exists('\App\Models\Pembayaran') && \Illuminate\Support\Facades\Schema::hasTable('pembayarans')) {
                $totalSesi = \App\Models\Pembayaran::whereMonth('created_at', $m)
                    ->whereYear('created_at', date('Y'))
                    ->where('status', 'berhasil')
                    ->sum('jumlah');
            } elseif (class_exists('\App\Models\Pemesanan') && \Illuminate\Support\Facades\Schema::hasTable('pemesanans')) {
                $totalSesi = \App\Models\Pemesanan::whereMonth('created_at', $m)
                    ->whereYear('created_at', date('Y'))
                    ->sum('total_biaya');
            } elseif (class_exists('\App\Models\Konsultasi') && $kolomNominal) {
                $totalSesi = \App\Models\Konsultasi::whereMonth('created_at', $m)
                    ->whereYear('created_at', date('Y'))
                    ->sum($kolomNominal);
            }
            $keuanganPerBulan[] = $totalSesi * 0.15;
        }

        $laporanPerBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $laporanPerBulan[] = class_exists('\App\Models\Laporan') ? \App\Models\Laporan::whereMonth('created_at', $m)->whereYear('created_at', date('Y'))->count() : 0;
        }
    @endphp

    const dataLaporanBulanan = @json($laporanPerBulan);
    const dataKeuanganBulanan = @json($keuanganPerBulan);
    
    const jmlPengguna = {{ \App\Models\User::where('role', 'pengguna')->count() }};
    const jmlKonselor = {{ \App\Models\User::where('role', 'konselor')->count() }};

    // 1. Chart Laporan
    const ctxLaporan = document.getElementById('laporanChart').getContext('2d');
    new Chart(ctxLaporan, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Jumlah Laporan',
                data: dataLaporanBulanan,
                borderColor: '#53364B',
                backgroundColor: 'rgba(83,54,75, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    // 2. Chart Proporsi User
    const ctxUser = document.getElementById('userChart').getContext('2d');
    new Chart(ctxUser, {
        type: 'doughnut',
        data: {
            labels: ['Pengguna/Pelapor', 'Konselor'],
            datasets: [{
                data: [jmlPengguna, jmlKonselor],
                backgroundColor: ['#53364B', '#C8B5C5'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 3. Chart Keuangan
    const ctxKeuangan = document.getElementById('keuanganChart').getContext('2d');
    new Chart(ctxKeuangan, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Pendapatan Komisi 15% (Rp)',
                data: dataKeuanganBulanan,
                backgroundColor: '#53364B',
                borderRadius: 6
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { tooltip: { callbacks: { label: (c) => 'Rp' + Number(c.raw).toLocaleString('id-ID') } } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: (v) => 'Rp' + Number(v).toLocaleString('id-ID') }
                }
            }
        }
    });
</script>
@endsection
