@extends('layouts.instansi')

@section('title', 'Dashboard Instansi')

@section('content')
<div class="space-y-6">

    <!-- Header Sambutan & Informasi Mitra -->
    <div class="bg-plum rounded-2xl p-6 sm:p-8 text-white flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center space-x-2 bg-white/10 px-3 py-1 rounded-xl text-xs font-semibold tracking-wide text-soft mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Mitra Terverifikasi Aktif</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $instansi->nama }}</h1>
            <p class="text-sm text-line mt-1 max-w-2xl">
                Jenis Layanan: <strong class="text-white">{{ $instansi->jenis_label }}</strong> &bull;
                PIC: <strong class="text-white">{{ $instansi->nama_pic }}</strong> ({{ $instansi->no_telepon }})
            </p>
            <p class="text-xs text-lilac mt-2">
                Wilayah Cakupan:
                @forelse ($instansi->wilayahCakupan as $cakup)
                    <span class="inline-block bg-white/15 px-2 py-0.5 rounded text-[11px] mr-1 mt-1 font-medium">
                        {{ ucfirst($cakup->level) }}: {{ $cakup->nama_wilayah }}
                    </span>
                @empty
                    <span class="italic text-lilac">Belum diatur</span>
                @endforelse
            </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 shrink-0">
            <a href="{{ route('instansi.laporan.index') }}" 
               class="px-4 py-2.5 bg-white text-mauve-dark hover:bg-page font-bold text-sm rounded-xl transition text-center">
                Lihat Semua Penugasan
            </a>
        </div>
    </div>

    <!-- Peringatan Batas Waktu Respons (SLA) -->
    @if ($penugasanMendesak->count() > 0)
        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5">
            <div class="flex items-start space-x-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-base font-bold text-rose-900">Perhatian: Ada Laporan Menunggu Respons Segera!</h3>
                    <p class="text-xs text-rose-700 mt-0.5">
                        Terdapat {{ $penugasanMendesak->count() }} penugasan baru yang mendekati atau telah melewati batas respons {{ config('instansi.batas_respons_jam', 48) }} jam. Harap segera terima atau tolak penugasan.
                    </p>
                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($penugasanMendesak as $urgent)
                            <a href="{{ route('instansi.laporan.show', $urgent->id) }}" class="bg-white p-3 rounded-xl border border-rose-200 hover:border-rose-400 transition block">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-plum">{{ $urgent->laporan->kode_laporan }}</span>
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-xl {{ $urgent->isLewatBatas() ? 'bg-rose-600 text-white' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $urgent->isLewatBatas() ? 'Lewat Batas!' : 'Segera Batas' }}
                                    </span>
                                </div>
                                <p class="text-xs text-muted mt-1 line-clamp-1">{{ $urgent->laporan->judul }}</p>
                                <p class="text-[11px] text-rose-600 font-medium mt-1">
                                    Batas: {{ $urgent->batas_respons_at ? $urgent->batas_respons_at->format('d M Y, H:i') : '-' }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- 4 Kartu Metrik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Kartu 1: Laporan Baru (Menunggu Respons) -->
        <a href="{{ route('instansi.laporan.index', ['status' => 'menunggu']) }}" 
           class="bg-white p-5 rounded-2xl border border-soft hover:border-line transition block group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-muted tracking-wide">Laporan Baru</p>
                    <h3 class="text-3xl font-extrabold text-plum mt-1 group-hover:text-mauve-dark transition">{{ $laporanBaru }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-soft text-mauve-dark flex items-center justify-center text-xl">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                </div>
            </div>
            <p class="text-xs text-muted mt-3 flex items-center justify-between">
                <span>Perlu respon instansi</span>
                <span class="font-semibold text-mauve-dark">Buka</span>
            </p>
        </a>

        <!-- Kartu 2: Sedang Ditangani -->
        <a href="{{ route('instansi.laporan.index', ['status' => 'ditangani']) }}" 
           class="bg-white p-5 rounded-2xl border border-soft hover:border-indigo-200 transition block group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-muted tracking-wide">Sedang Ditangani</p>
                    <h3 class="text-3xl font-extrabold text-plum mt-1 group-hover:text-indigo-600 transition">{{ $sedangDitangani }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94z"/></svg>
                </div>
            </div>
            <p class="text-xs text-muted mt-3 flex items-center justify-between">
                <span>Proses tindakan lapangan</span>
                <span class="font-semibold text-indigo-600">Buka</span>
            </p>
        </a>

        <!-- Kartu 3: Menunggu Verifikasi Admin -->
        <a href="{{ route('instansi.laporan.index', ['status' => 'menunggu_verifikasi']) }}" 
           class="bg-white p-5 rounded-2xl border border-soft hover:border-amber-200 transition block group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-muted tracking-wide">Menunggu Admin</p>
                    <h3 class="text-3xl font-extrabold text-plum mt-1 group-hover:text-amber-600 transition">{{ $menungguVerifikasi }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
            </div>
            <p class="text-xs text-muted mt-3 flex items-center justify-between">
                <span>Bukti ditinjau Admin</span>
                <span class="font-semibold text-amber-600">Buka</span>
            </p>
        </a>

        <!-- Kartu 4: Kasus Selesai -->
        <a href="{{ route('instansi.riwayat', ['status' => 'selesai']) }}" 
           class="bg-white p-5 rounded-2xl border border-soft hover:border-emerald-200 transition block group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-muted tracking-wide">Kasus Selesai</p>
                    <h3 class="text-3xl font-extrabold text-plum mt-1 group-hover:text-emerald-600 transition">{{ $selesai }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </div>
            </div>
            <p class="text-xs text-muted mt-3 flex items-center justify-between">
                <span>Penanganan tuntas disetujui</span>
                <span class="font-semibold text-emerald-600">Buka</span>
            </p>
        </a>
    </div>

    <!-- Tabel / Daftar Penugasan Masuk Terbaru -->
    <div class="bg-white rounded-2xl border border-soft overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-soft flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-plum">Penugasan Terbaru</h2>
                <p class="text-xs text-muted mt-0.5">Daftar laporan kasus terakhir yang diteruskan oleh Admin ke instansi Anda</p>
            </div>
            <a href="{{ route('instansi.laporan.index') }}" class="text-xs font-bold text-mauve-dark hover:underline">
                Lihat Semua
            </a>
        </div>

        @if ($laporanTerbaru->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-soft text-mauve-dark rounded-2xl flex items-center justify-center mx-auto text-2xl mb-3">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2z"/></svg>
                </div>
                <h4 class="text-sm font-bold text-plum">Belum Ada Penugasan Masuk</h4>
                <p class="text-xs text-muted mt-1 max-w-sm mx-auto">
                    Saat Admin meneruskan laporan kasus kekerasan yang relevan dengan wilayah Anda, penugasan akan muncul di sini.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-muted">
                    <thead class="bg-page/70 text-xs font-bold text-muted tracking-wide border-b border-soft">
                        <tr>
                            <th class="py-3.5 px-6">Kode &amp; Judul Kasus</th>
                            <th class="py-3.5 px-6">Kategori</th>
                            <th class="py-3.5 px-6">Lokasi Kejadian</th>
                            <th class="py-3.5 px-6">Batas Waktu</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-soft">
                        @foreach ($laporanTerbaru as $penugasan)
                            @php
                                $lap = $penugasan->laporan;
                            @endphp
                            <tr class="hover:bg-page/50 transition">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-plum">{{ $lap->kode_laporan }}</div>
                                    <div class="text-xs text-muted line-clamp-1 mt-0.5">{{ $lap->judul }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-block bg-soft text-mauve-dark text-xs font-semibold px-2.5 py-0.5 rounded-xl border border-soft">
                                        {{ $lap->jenisKasusLabel() }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-xs text-muted">
                                    <div>{{ $lap->kecamatan->nama ?? '' }}{{ $lap->kecamatan ? ', ' : '' }}{{ $lap->kota->nama ?? '-' }}</div>
                                    <div class="text-[11px] text-muted">{{ $lap->provinsi->nama ?? '' }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs">
                                    @if ($penugasan->status === 'menunggu')
                                        <div class="font-semibold {{ $penugasan->isLewatBatas() ? 'text-rose-600' : 'text-amber-700' }}">
                                            {{ $penugasan->batas_respons_at ? $penugasan->batas_respons_at->format('d M Y, H:i') : '-' }}
                                        </div>
                                        <div class="text-[11px] {{ $penugasan->isLewatBatas() ? 'text-rose-500 font-bold' : 'text-muted' }}">
                                            {{ $penugasan->isLewatBatas() ? 'Lewat batas waktu!' : $penugasan->batas_respons_at->diffForHumans() }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @php
                                        $badgeColor = match ($penugasan->status) {
                                            'menunggu' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            'diterima', 'ditangani' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            'menunggu_verifikasi' => 'bg-soft text-mauve-dark border-line',
                                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            default => 'bg-soft text-plum border-line',
                                        };
                                    @endphp
                                    <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-xl border {{ $badgeColor }}">
                                        {{ $penugasan->status_label }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('instansi.laporan.show', $penugasan->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-bold text-mauve-dark bg-soft hover:bg-plum hover:text-white rounded-xl transition">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
