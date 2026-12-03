@extends('layouts.pengguna')

@section('pengguna-content')
@php
$userName = $user->nama ?? auth()->user()->nama ?? 'Pengguna';
$firstWordName = explode(' ', trim($userName))[0];

// Pemetaan warna badge status pemesanan yang harmonis & kontras nyaman
$warnaStatusPemesanan = [
'menunggu_pembayaran' => 'bg-amber-50 text-amber-800 border-amber-200/90 ring-1 ring-amber-500/10',
'menunggu_konfirmasi' => 'bg-amber-50 text-amber-800 border-amber-200/90 ring-1 ring-amber-500/10',
'pending' => 'bg-amber-50 text-amber-800 border-amber-200/90 ring-1 ring-amber-500/10',
'terkonfirmasi' => 'bg-sky-50 text-sky-800 border-sky-200/90 ring-1 ring-sky-500/10',
'terjadwal' => 'bg-sky-50 text-sky-800 border-sky-200/90 ring-1 ring-sky-500/10',
'berlangsung' => 'bg-emerald-50 text-emerald-800 border-emerald-200/90 ring-1 ring-emerald-500/10',
'selesai' => 'bg-soft text-plum border-line ring-1 ring-plum/5',
'batal' => 'bg-rose-50 text-rose-800 border-rose-200/90 ring-1 ring-rose-500/10',
'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200/90 ring-1 ring-rose-500/10',
];

// Pemetaan warna badge status laporan
$warnaStatusLaporan = [
'diterima' => 'bg-sky-50 text-sky-800 border-sky-200/90 ring-1 ring-sky-500/10',
'diverifikasi' => 'bg-indigo-50 text-indigo-800 border-indigo-200/90 ring-1 ring-indigo-500/10',
'diproses' => 'bg-amber-50 text-amber-800 border-amber-200/90 ring-1 ring-amber-500/10',
'diteruskan_ke_lembaga' => 'bg-soft text-plum border-line/90 ring-1 ring-mauve/10',
'diteruskan' => 'bg-soft text-plum border-line/90 ring-1 ring-mauve/10',
'diterima_instansi' => 'bg-blue-50 text-blue-800 border-blue-200/90 ring-1 ring-blue-500/10',
'ditangani' => 'bg-indigo-50 text-indigo-800 border-indigo-200/90 ring-1 ring-indigo-500/10',
'menunggu_verifikasi' => 'bg-amber-50 text-amber-800 border-amber-200/90 ring-1 ring-amber-500/10',
'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200/90 ring-1 ring-emerald-500/10',
'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200/90 ring-1 ring-rose-500/10',
'ditutup' => 'bg-stone-100 text-stone-700 border-stone-200/90 ring-1 ring-stone-400/10',
];
@endphp

<div class="space-y-12 pb-16">

    {{-- 1. HERO --}}
    <section class="grid lg:grid-cols-12 gap-8 lg:gap-14 items-center pt-2 lg:pt-6">
        <div class="lg:col-span-7">
            <p class="text-xs font-bold tracking-[0.14em] uppercase text-mauve-dark">Ruang aman untuk didengar</p>
            <h1 class="mt-4 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-plum leading-[1.05]">
                Ada ruang<br><span class="font-editorial italic font-medium text-mauve-dark">untukmu.</span>
            </h1>
            <p class="mt-5 max-w-xl text-base text-muted leading-relaxed">
                Tempat untuk bercerita, memperoleh pendampingan, dan memahami hak atas perlindungan.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('pelaporan.buat') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold transition">
                    Mulai bercerita
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </a>
                <a href="#layanan"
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

    {{-- 2. LAYANAN --}}
    <section id="layanan" class="scroll-mt-24">
        <h2 class="text-lg font-bold text-plum mb-4">Layanan Ruang Puan</h2>
        <div class="border-y border-line divide-y divide-line">
            <a href="{{ route('pelaporan.buat') }}" class="group grid grid-cols-12 items-center gap-4 py-6 px-2 -mx-2 hover:bg-soft transition">
                <span class="col-span-2 sm:col-span-1 text-sm font-semibold text-muted tabular-nums">01</span>
                <div class="col-span-9 sm:col-span-10">
                    <p class="text-sm font-semibold text-mauve-dark">Pelaporan</p>
                    <h3 class="mt-0.5 text-xl sm:text-2xl font-bold text-plum tracking-tight">Buat laporan secara aman.</h3>
                </div>
                <span class="col-span-1 flex justify-end text-muted group-hover:text-plum transition"><svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
            </a>
            <a href="{{ route('konsultasi.index') }}" class="group grid grid-cols-12 items-center gap-4 py-6 px-2 -mx-2 hover:bg-soft transition">
                <span class="col-span-2 sm:col-span-1 text-sm font-semibold text-muted tabular-nums">02</span>
                <div class="col-span-9 sm:col-span-10">
                    <p class="text-sm font-semibold text-mauve-dark">Konsultasi</p>
                    <h3 class="mt-0.5 text-xl sm:text-2xl font-bold text-plum tracking-tight">Temukan pendamping profesional.</h3>
                </div>
                <span class="col-span-1 flex justify-end text-muted group-hover:text-plum transition"><svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
            </a>
            <a href="{{ route('edukasi.index') }}" class="group grid grid-cols-12 items-center gap-4 py-6 px-2 -mx-2 hover:bg-soft transition">
                <span class="col-span-2 sm:col-span-1 text-sm font-semibold text-muted tabular-nums">03</span>
                <div class="col-span-9 sm:col-span-10">
                    <p class="text-sm font-semibold text-mauve-dark">Edukasi</p>
                    <h3 class="mt-0.5 text-xl sm:text-2xl font-bold text-plum tracking-tight">Kenali hak dan perlindungan.</h3>
                </div>
                <span class="col-span-1 flex justify-end text-muted group-hover:text-plum transition"><svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
            </a>
        </div>
    </section>

    {{-- 3. AKTIVITAS AKUN --}}
    <section>
        <h2 class="text-lg font-bold text-plum mb-4">Aktivitas akun</h2>
        <dl class="grid grid-cols-2 lg:grid-cols-4 bg-white border border-line rounded-2xl divide-line divide-x divide-y lg:divide-y-0 overflow-hidden">
            <div class="p-5 sm:p-6">
                <dt class="text-sm text-muted">Konsultasi aktif</dt>
                <dd class="mt-3 text-4xl font-bold text-plum tabular-nums tracking-tight">{{ str_pad((string) ($konsultasiAktif ?? 0), 2, '0', STR_PAD_LEFT) }}</dd>
                <p class="mt-1 text-xs text-muted">Dari {{ $totalKonsultasi ?? 0 }} sesi dipesan</p>
            </div>
            <div class="p-5 sm:p-6 !border-t-0">
                <dt class="text-sm text-muted">Laporan diproses</dt>
                <dd class="mt-3 text-4xl font-bold text-plum tabular-nums tracking-tight">{{ str_pad((string) ($laporanAktif ?? 0), 2, '0', STR_PAD_LEFT) }}</dd>
                <p class="mt-1 text-xs text-muted">Dari {{ $totalLaporan ?? 0 }} laporan diajukan</p>
            </div>
            <div class="p-5 sm:p-6">
                <dt class="text-sm text-muted">Laporan selesai</dt>
                <dd class="mt-3 text-4xl font-bold text-plum tabular-nums tracking-tight">{{ str_pad((string) ($laporanSelesai ?? 0), 2, '0', STR_PAD_LEFT) }}</dd>
                <p class="mt-1 text-xs text-muted">Penanganan tuntas</p>
            </div>
            <div class="p-5 sm:p-6">
                <dt class="text-sm text-muted">Tagihan menunggu</dt>
                <dd class="mt-3 text-4xl font-bold text-plum tabular-nums tracking-tight">{{ str_pad((string) ($tagihanMenunggu ?? 0), 2, '0', STR_PAD_LEFT) }}</dd>
                <p class="mt-1 text-xs text-muted">{{ $tagihanLunas ?? 0 }} sudah lunas</p>
            </div>
        </dl>
    </section>

    <!-- ================================================================= -->
    <!-- 4. LANGKAHMU SEJAUH INI (2 KOLOM DINAMIS DENGAN KEDALAMAN TINGGI) -->
    <!-- ================================================================= -->
    <section>
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-plum mt-0.5">Langkahmu Sejauh Ini</h2>
            </div>
            <div class="flex items-center space-x-3 text-xs">
                <a href="{{ route('pelaporan.riwayat') }}" class="font-semibold text-mauve-dark hover:text-plum transition flex items-center space-x-1 group">
                    <span>Semua Laporan</span>
                    </a>
                <span class="text-line">&bull;</span>
                <a href="{{ route('pengguna.riwayat-konsultasi') }}" class="font-semibold text-mauve-dark hover:text-plum transition flex items-center space-x-1 group">
                    <span>Semua Konsultasi</span>
                    </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- ------------------------------------------------------------- -->
            <!-- KOLOM KIRI: LAPORAN TERBARUMU                                 -->
            <!-- ------------------------------------------------------------- -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-line flex flex-col justify-between transition-shadow duration-200">
                <div>
                    {{-- Header Kartu --}}
                    <div class="flex items-center justify-between mb-5 pb-4 border-b border-line/60">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-plum"></span>
                            <span class="text-xs font-bold text-plum tracking-wide">Laporan Terbarumu</span>
                        </div>
                        @if($laporanTerbaru)
                        @php
                        $badgeClass = $warnaStatusLaporan[$laporanTerbaru->status] ?? 'bg-amber-50 text-amber-800 border-amber-200/90 ring-1 ring-amber-500/10';
                        @endphp
                        <span class="text-[11px] px-3 py-1 rounded-xl font-semibold border {{ $badgeClass }}">
                            {{ $laporanTerbaru->statusLabel() ?? ucfirst($laporanTerbaru->status) }}
                        </span>
                        @endif
                    </div>

                    @if($laporanTerbaru)
                    <div class="space-y-5">
                        {{-- Kode Pelacakan --}}
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-[11px] text-muted font-bold tracking-wide block">Kode Pelacakan</span>
                                <h3 class="text-xl sm:text-2xl font-serif font-bold text-plum tracking-tight tabular-nums mt-0.5">
                                    {{ $laporanTerbaru->kode_pelacakan }}
                                </h3>
                            </div>
                            <a href="{{ route('pelaporan.lacak', $laporanTerbaru->kode_pelacakan) }}"
                                class="px-3.5 py-1.5 bg-soft hover:bg-plum text-mauve-dark hover:text-white rounded-xl text-xs font-semibold transition-all duration-200 flex items-center space-x-1.5 group"
                                title="Buka rincian pelacakan laporan">
                                <span>Lacak</span>
                                <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>

                        {{-- Informasi Kasus & Sifat Laporan --}}
                        <div class="bg-page p-4 rounded-2xl border border-line/80 text-xs space-y-2">
                            <div class="flex items-center justify-between text-muted">
                                <span>Kategori Kasus:</span>
                                <span class="font-semibold text-plum">{{ $laporanTerbaru->jenisKasusLabel() ?? ucfirst($laporanTerbaru->jenis_kasus) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-muted">
                                <span>Sifat Laporan:</span>
                                <span class="font-semibold text-plum inline-flex items-center gap-1.5">
                                    @if($laporanTerbaru->anonim)
                                    <svg class="w-3.5 h-3.5 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    <span>Anonim Terlindungi</span>
                                    @else
                                    <svg class="w-3.5 h-3.5 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>Laporan Terbuka</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-muted">
                                <span>Tanggal Diajukan:</span>
                                <span class="font-semibold text-plum tabular-nums">{{ $laporanTerbaru->created_at?->translatedFormat('d F Y, H:i') ?? '-' }} WIB</span>
                            </div>
                        </div>

                        {{-- Stepper Progress Alur Penanganan Kasus --}}
                        <div class="pt-2">
                            <span class="text-[11px] font-bold text-muted tracking-wide block mb-3">Progres Penanganan:</span>
                            @php
                            $currentStatus = $laporanTerbaru->status;
                            $stepDiterima = true;
                            $stepVerif = in_array($currentStatus, ['diverifikasi', 'diproses', 'diteruskan_ke_lembaga', 'selesai']);
                            $stepProses = in_array($currentStatus, ['diproses', 'diteruskan_ke_lembaga', 'selesai']);
                            $stepSelesai = ($currentStatus === 'selesai');
                            @endphp

                            <div class="grid grid-cols-4 gap-2 text-center text-[11px]">
                                <div class="flex flex-col items-center">
                                    <div class="w-7 h-7 rounded-full bg-plum text-white flex items-center justify-center font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span class="font-semibold text-plum mt-1.5">Diterima</span>
                                </div>
                                <div class="flex flex-col items-center">
                                    <div class="w-7 h-7 rounded-full {{ $stepVerif ? 'bg-plum text-white shadow-xs' : 'bg-line text-muted' }} flex items-center justify-center font-bold">
                                        @if($stepVerif)\n <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        @else
                                        <span class="tabular-nums">2</span>
                                        @endif
                                    </div>
                                    <span class="{{ $stepVerif ? 'font-semibold text-plum' : 'text-muted' }} mt-1.5">Verifikasi</span>
                                </div>
                                <div class="flex flex-col items-center">
                                    <div class="w-7 h-7 rounded-full {{ $stepProses ? 'bg-plum text-white shadow-xs' : 'bg-line text-muted' }} flex items-center justify-center font-bold">
                                        @if($stepProses)\n <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        @else
                                        <span class="tabular-nums">3</span>
                                        @endif
                                    </div>
                                    <span class="{{ $stepProses ? 'font-semibold text-plum' : 'text-muted' }} mt-1.5">Proses</span>
                                </div>
                                <div class="flex flex-col items-center">
                                    <div class="w-7 h-7 rounded-full {{ $stepSelesai ? 'bg-emerald-600 text-white shadow-xs' : 'bg-line text-muted' }} flex items-center justify-center font-bold">
                                        @if($stepSelesai)\n <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        @else
                                        <span class="tabular-nums">4</span>
                                        @endif
                                    </div>
                                    <span class="{{ $stepSelesai ? 'font-semibold text-emerald-700' : 'text-muted' }} mt-1.5">Selesai</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    {{-- Empty State: Laporan Bersih & Informatif --}}
                    <div class="text-center py-10 px-4 space-y-3">
                        <div class="w-16 h-16 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h4 class="font-serif font-bold text-base text-plum">Belum Ada Laporan Kasus</h4>
                        <p class="text-xs text-muted max-w-sm mx-auto leading-relaxed">
                            Jika kamu atau orang terdekat mengalami kekerasan atau membutuhkan bantuan hukum, kamu dapat mengirimkan laporan secara aman.
                        </p>
                        <div class="pt-3">
                            <a href="{{ route('pelaporan.buat') }}"
                                class="inline-flex items-center space-x-2 px-5 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition-all duration-200">
                                <span>+ Buat Laporan Pertama</span>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                @if($laporanTerbaru)
                <div class="pt-4 mt-5 border-t border-line/60 flex items-center justify-between text-xs text-muted">
                    <span class="truncate max-w-[220px]">Ringkasan: {{ Str::limit($laporanTerbaru->kronologi, 35) }}</span>
                    <a href="{{ route('pelaporan.lacak', $laporanTerbaru->kode_pelacakan) }}" class="font-semibold text-mauve-dark hover:text-plum flex items-center space-x-1 transition shrink-0">
                        <span>Detail Status</span>
                        </a>
                </div>
                @endif
            </div>

            <!-- ------------------------------------------------------------- -->
            <!-- KOLOM KANAN: KONSULTASI MENDATANG / TERDEKAT                  -->
            <!-- ------------------------------------------------------------- -->
            <div class="bg-soft/50 rounded-2xl p-6 sm:p-8 border border-line flex flex-col justify-between transition-shadow duration-200">
                <div>
                    {{-- Header Kartu --}}
                    <div class="flex items-center justify-between mb-5 pb-4 border-b border-line/60">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-plum"></span>
                            <span class="text-xs font-bold text-plum tracking-wide">Konsultasi Terdekat</span>
                        </div>
                        @if($konsultasiMendatang)
                        @php
                        $statusBayar = $konsultasiMendatang->status_pembayaran;
                        $isLunas = in_array($konsultasiMendatang->status, ['terkonfirmasi', 'lunas']) || $statusBayar === 'lunas';
                        @endphp
                        <span class="text-[11px] px-3 py-1 rounded-xl font-semibold border {{ $isLunas ? 'bg-emerald-50 text-emerald-800 border-emerald-200/90 ring-1 ring-emerald-500/10' : 'bg-amber-50 text-amber-800 border-amber-200/90 ring-1 ring-amber-500/10' }}">
                            {{ $isLunas ? 'Terkonfirmasi & Lunas' : 'Menunggu Pembayaran' }}
                        </span>
                        @endif
                    </div>

                    @if($konsultasiMendatang && $konsultasiMendatang->jadwalKonsultasi)
                    @php
                    $jadwal = $konsultasiMendatang->jadwalKonsultasi;
                    $konselorUser = $jadwal->konselor?->user;
                    $tglCarbon = \Carbon\Carbon::parse($jadwal->tanggal);
                    $isConfirmed = in_array($konsultasiMendatang->status, ['terkonfirmasi', 'lunas']) || $konsultasiMendatang->status_pembayaran === 'lunas';
                    $sesiKonsultasi = $konsultasiMendatang->konsultasi;
                    @endphp

                    <div class="space-y-4">
                        {{-- Detail Konselor & Badge Tanggal Presisi --}}
                        <div class="flex items-start space-x-4">
                            <div class="shrink-0 w-16 h-18 bg-white rounded-2xl border border-line flex flex-col items-center justify-center">
                                <span class="text-[11px] font-bold text-muted tracking-wide">{{ strtoupper($tglCarbon->translatedFormat('M')) }}</span>
                                <span class="text-2xl font-serif font-bold text-plum tabular-nums leading-none my-0.5">{{ $tglCarbon->format('d') }}</span>
                                <span class="text-[9px] text-muted font-medium">{{ $tglCarbon->translatedFormat('D') }}</span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h4 class="text-base font-serif font-bold text-plum truncate">
                                    {{ $konselorUser->nama ?? 'Psikolog Ruang Puan' }}
                                </h4>
                                <p class="text-xs text-muted mt-0.5 truncate">
                                    {{ $jadwal->konselor?->gelar ?? 'Psikolog Klinis Terverifikasi' }}
                                </p>
                                <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white rounded-xl border border-line font-medium text-plum">
                                        <svg class="w-3.5 h-3.5 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="tabular-nums">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }} WIB</span>
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 bg-white rounded-xl border border-line font-semibold text-mauve-dark tabular-nums">
                                        Rp {{ number_format($konsultasiMendatang->total_biaya ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Petunjuk Sesi & ID Transaksi --}}
                        <div class="bg-white/80 p-4 rounded-2xl border border-line text-xs space-y-1.5">
                            <div class="flex items-center justify-between text-muted">
                                <span>Metode Konsultasi:</span>
                                <span class="font-semibold text-plum inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span>Chat Privat Interaktif</span>
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-muted">
                                <span>No. Booking:</span>
                                <span class="font-semibold text-plum tabular-nums font-mono text-[11px]">#RP-{{ str_pad($konsultasiMendatang->id, 5, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                    </div>
                    @else
                    {{-- Empty State: Jadwal Kosong --}}
                    <div class="text-center py-10 px-4 space-y-3">
                        <div class="w-16 h-16 rounded-2xl bg-white text-mauve-dark flex items-center justify-center mx-auto border border-line">
                            <svg class="w-8 h-8 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h4 class="font-serif font-bold text-base text-plum">Belum Ada Jadwal Mendatang</h4>
                        <p class="text-xs text-muted max-w-sm mx-auto leading-relaxed">
                            Butuh ruang untuk bercerita atau berkonsultasi dengan profesional? Jadwalkan sesi bersama psikolog klinis yang siap mendengarkanmu.
                        </p>
                        <div class="pt-3">
                            <a href="{{ route('konsultasi.index') }}"
                                class="inline-flex items-center space-x-2 px-5 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition-all duration-200">
                                <span>+ Jadwalkan Sesi Konsultasi</span>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                @if($konsultasiMendatang)
                <div class="pt-4 mt-5 border-t border-line/60 flex items-center justify-between">
                    <a href="{{ route('pengguna.riwayat-konsultasi.invoice', $konsultasiMendatang->id) }}"
                        class="text-xs font-semibold text-muted hover:text-plum transition inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-muted\" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Unduh Bukti/Invoice</span>
                    </a>

                    @if($isConfirmed && $sesiKonsultasi)
                    <a href="{{ route('konsultasi.chat', $sesiKonsultasi->id) }}"
                        class="inline-flex items-center space-x-2 px-5 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-2xl text-xs font-semibold transition-all duration-200 group">
                        <span>Masuk ke Ruang Chat</span>
                        </a>
                    @elseif(!$isConfirmed)
                    <a href="{{ route('konsultasi.tagihan', $konsultasiMendatang->id) }}"
                        class="inline-flex items-center space-x-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-2xl text-xs font-semibold transition-all duration-200 group">
                        <span>Bayar Sekarang</span>
                        </a>
                    @endif
                </div>
                @endif
            </div>

        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 5. DAFTAR RIWAYAT KONSULTASI / BOOKING TERBARU                    -->
    <!-- ================================================================= -->
    <section class="bg-white rounded-2xl p-6 sm:p-8 border border-line">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-4 border-b border-line/60">
            <div>
                <span class="text-[11px] sm:text-[11px] font-bold text-mauve-dark tracking-wide ">Catatan Aktivitas</span>
                <h3 class="text-xl sm:text-2xl font-serif font-bold text-plum">Riwayat Sesi Terakhir</h3>
                <p class="text-xs text-muted mt-0.5">Daftar pemesanan dan jadwal sesi yang pernah kamu buat.</p>
            </div>
            <a href="{{ route('pengguna.riwayat-konsultasi') }}"
                class="inline-flex items-center space-x-2 px-4 py-2 bg-soft hover:bg-plum text-mauve-dark hover:text-white rounded-xl text-xs font-semibold transition-all duration-200 self-start sm:self-auto group">
                <span>Lihat Seluruh Riwayat</span>
                </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-line text-muted text-[11px] tracking-wide bg-page">
                        <th class="py-3.5 px-4 font-semibold rounded-l-2xl">ID & Tanggal</th>
                        <th class="py-3.5 px-4 font-semibold">Konselor & Jam</th>
                        <th class="py-3.5 px-4 font-semibold">Total Tarif</th>
                        <th class="py-3.5 px-4 font-semibold">Status Sesi</th>
                        <th class="py-3.5 px-4 font-semibold">Pembayaran</th>
                        <th class="py-3.5 px-4 font-semibold text-right rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/50">
                    @forelse($riwayatPemesanan as $pemesanan)
                    @php
                    $jadwal = $pemesanan->jadwalKonsultasi;
                    $namaKonselor = $jadwal?->konselor?->user?->nama ?? 'Konselor Ruang Puan';
                    $badgeBooking = $warnaStatusPemesanan[$pemesanan->status] ?? 'bg-stone-50 text-stone-700 border-stone-200';
                    $isLunas = ($pemesanan->status_pembayaran === 'lunas' || in_array($pemesanan->status, ['terkonfirmasi', 'lunas']));
                    @endphp
                    <tr class="hover:bg-page transition-colors duration-150">
                        {{-- ID & Tanggal --}}
                        <td class="py-4 px-4 font-medium text-plum">
                            <div class="font-bold tabular-nums font-mono">#RP-{{ str_pad($pemesanan->id, 5, '0', STR_PAD_LEFT) }}</div>
                            <div class="text-[11px] text-muted tabular-nums mt-0.5">
                                {{ $jadwal?->tanggal ? \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') : $pemesanan->created_at?->format('d/m/Y') }}
                            </div>
                        </td>

                        {{-- Konselor & Jam --}}
                        <td class="py-4 px-4">
                            <div class="font-semibold text-plum">{{ $namaKonselor }}</div>
                            <div class="text-[11px] text-muted tabular-nums mt-0.5">
                                {{ $jadwal ? \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') . ' WIB' : '-' }}
                            </div>
                        </td>

                        {{-- Biaya --}}
                        <td class="py-4 px-4 font-semibold text-plum tabular-nums">
                            Rp {{ number_format($pemesanan->total_biaya ?? 0, 0, ',', '.') }}
                        </td>

                        {{-- Status Sesi --}}
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-xl text-[11px] font-semibold border {{ $badgeBooking }}">
                                {{ ucfirst(str_replace('_', ' ', $pemesanan->status)) }}
                            </span>
                        </td>

                        {{-- Status Pembayaran --}}
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-xl text-[11px] font-semibold border {{ $isLunas ? 'bg-emerald-50 text-emerald-800 border-emerald-200/90 ring-1 ring-emerald-500/10' : 'bg-amber-50 text-amber-800 border-amber-200/90 ring-1 ring-amber-500/10' }}">
                                {{ $isLunas ? 'Lunas' : 'Menunggu' }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="py-4 px-4 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('pengguna.riwayat-konsultasi.invoice', $pemesanan->id) }}"
                                class="px-3 py-1.5 bg-soft hover:bg-line text-plum rounded-xl text-xs font-semibold transition inline-block">
                                Invoice
                            </a>

                            @if($isLunas && $pemesanan->konsultasi)
                            <a href="{{ route('konsultasi.chat', $pemesanan->konsultasi->id) }}"
                                class="px-3 py-1.5 bg-plum hover:bg-plum-dark text-white rounded-xl text-xs font-semibold transition inline-block">
                                Chat
                            </a>
                            @elseif(!$isLunas && !in_array($pemesanan->status, ['batal', 'ditolak']))
                            <a href="{{ route('konsultasi.tagihan', $pemesanan->id) }}"
                                class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-semibold transition inline-block">
                                Bayar
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-muted">
                            <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mx-auto mb-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </div>
                            <div class="text-sm font-semibold text-plum">Belum Ada Riwayat Konsultasi</div>
                            <p class="text-xs text-muted mt-0.5">Booking konsultasi pertamamu dengan jadwal yang fleksibel.</p>
                            <a href="{{ route('konsultasi.index') }}" class="text-xs text-mauve-dark font-semibold hover:text-plum mt-2 inline-flex items-center gap-1">
                                <span>Pilih jadwal konselor</span>
                                </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 6. EDUKASI TERBARU: GRID VISUAL DENGAN RASIO PRESISI              -->
    <!-- ================================================================= -->
    <section>
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-plum mt-0.5">Sedikit Belajar, Lebih Berdaya</h2>
            </div>
            <a href="{{ route('edukasi.index') }}" class="text-xs font-semibold text-mauve-dark hover:text-plum flex items-center space-x-1 transition group">
                <span>Jelajahi Semua Materi</span>
                </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($materiEdukasis as $index => $materi)
            <a href="{{ route('edukasi.show', $materi->id) }}"
                class="group bg-white rounded-2xl overflow-hidden transition-all duration-300 border border-line flex flex-col justify-between transform hover:-translate-y-1">
                <div>
                    {{-- Thumbnail Container --}}
                    <div class="h-44 bg-soft relative overflow-hidden">
                        <x-materi-gambar :materi="$materi" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                        <div class="absolute top-3 left-3">
                            <span class="text-[9px] font-bold text-mauve-dark bg-white/95 backdrop-blur-md px-3 py-1 rounded-xl tracking-wide border border-white/40">
                                {{ $materi->kategoriEdukasi?->nama_kategori ?? 'Edukasi' }}
                            </span>
                        </div>
                    </div>

                    {{-- Konten Artikel --}}
                    <div class="p-5">
                        <h3 class="font-bold text-plum text-sm font-serif line-clamp-2 group-hover:text-mauve-dark transition-colors duration-200 leading-snug">
                            {{ $materi->judul }}
                        </h3>
                        <p class="text-[11px] text-muted mt-2 line-clamp-2 font-light leading-relaxed">
                            {{ Str::limit(strip_tags($materi->isi), 80) }}
                        </p>
                    </div>
                </div>

                {{-- Footer Kartu --}}
                <div class="px-5 pb-5 pt-2 flex items-center justify-between text-xs text-muted border-t border-line/50">
                    <span class="text-[11px] tabular-nums">{{ $materi->created_at?->diffForHumans() ?? 'Baru' }}</span>
                    <div class="w-8 h-8 rounded-full bg-soft text-mauve-dark flex items-center justify-center group-hover:bg-plum group-hover:text-white transition-all duration-300">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full bg-white rounded-2xl p-10 border border-line text-center text-muted">
                <p class="text-xs">Belum ada materi edukasi yang dipublikasikan.</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 7. DIREKTORI BANTUAN & PUSAT PENDAMPINGAN HUKUM/SOSIAL            -->
    <!-- ================================================================= -->
    <section>
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            {{-- Banner Kiri: Temukan Bantuan di Sekitarmu (3/5) --}}
            <div class="lg:col-span-3 bg-plum rounded-2xl p-7 lg:p-9 text-white flex flex-col justify-between relative overflow-hidden">
                <div class="relative z-10 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-white shrink-0 backdrop-blur-md">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-serif font-bold">Temukan Lembaga Pendampingan</h3>
                        <p class="text-xs text-soft/85 font-light leading-relaxed max-w-md mt-1">
                            Cari pos penanganan terdekat, UPTD PPA daerah, LBH bantuan hukum, atau shelter rumah aman yang terdaftar resmi.
                        </p>
                    </div>

                    {{-- Form Filter Direktori Dinamis --}}
                    <form action="{{ route('direktori.index') }}" method="GET" class="pt-2">
                        <div class="flex flex-col sm:flex-row items-stretch gap-3">
                            <div class="flex-1">
                                <select name="wilayah" class="w-full bg-plum/90 border border-white/20 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:ring-2 focus:ring-white/40">
                                    <option value="" class="text-plum">Semua Wilayah</option>
                                    @foreach($wilayahList ?? [] as $wilayah)
                                    <option value="{{ $wilayah }}" class="text-plum">{{ $wilayah }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1">
                                <select name="jenis" class="w-full bg-plum/90 border border-white/20 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:ring-2 focus:ring-white/40">
                                    <option value="" class="text-plum">Jenis Layanan</option>
                                    @foreach($layananList ?? [] as $layanan)
                                    <option value="{{ $layanan }}" class="text-plum">{{ ucfirst(str_replace('_', ' ', $layanan)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-white hover:bg-soft text-mauve-dark rounded-xl text-xs font-semibold transition flex items-center justify-center space-x-1.5 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <span>Cari</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Banner Kanan: Jejak Langkah & Riwayat Lengkap (2/5) --}}
            <div class="lg:col-span-2 bg-white rounded-2xl p-7 lg:p-9 flex flex-col justify-between border border-line relative overflow-hidden">
                <div class="space-y-3 relative z-10">
                    <div class="w-12 h-12 rounded-2xl bg-soft flex items-center justify-center text-mauve-dark shrink-0">
                        <svg class="w-6 h-6 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-serif font-bold text-plum">Jejak Langkahmu</h3>
                        <p class="text-xs text-muted font-light leading-relaxed mt-1">
                            Tinjau riwayat laporan pengaduan, dokumen berkas, sesi chat bersama psikolog, dan tagihan invoice dalam satu akun aman.
                        </p>
                    </div>
                </div>

                <div class="pt-6 relative z-10 flex flex-wrap gap-2.5">
                    <a href="{{ route('pelaporan.riwayat') }}"
                        class="inline-flex items-center space-x-2 px-4 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition group">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Riwayat Laporan</span>
                        </a>
                    <a href="{{ route('pengguna.riwayat-konsultasi') }}"
                        class="inline-flex items-center space-x-2 px-4 py-2.5 bg-soft hover:bg-line text-plum rounded-xl text-xs font-semibold transition group">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Riwayat Konsultasi</span>
                        </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 8. CATATAN PENTING & PRIVASI: AMAN, TENANG, PROFESIONAL           -->
    <!-- ================================================================= -->
    <div class="bg-soft/80 border border-line rounded-2xl p-6 sm:p-7 flex items-start space-x-4">
        <div class="w-10 h-10 rounded-2xl bg-plum/10 text-mauve-dark flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
        </div>
        <div class="leading-relaxed font-light text-xs space-y-1.5 flex-1">
            <p class="text-plum">
                <strong class="font-bold">Kerahasiaan & Keamanan Data Pengguna:</strong> Seluruh identitas sensitif seperti nomor telepon dan kontak darurat, disimpan secara terenkripsi di dalam basis data.
            </p>
            <p class="text-muted">
                Layanan konsultasi melalui chat merupakan pendampingan awal psikologis dan edukasi hukum. Jika kamu menghadapi situasi ancaman bahaya fisik langsung atau darurat medis, segera hubungi pihak kepolisian (110) atau layanan SAPA 129 Kementerian PPPA.
            </p>
        </div>
    </div>

</div>
@endsection