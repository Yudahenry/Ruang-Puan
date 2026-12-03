@extends('layouts.instansi')

@section('title', 'Daftar Penugasan Kasus')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-plum tracking-tight">Daftar Penugasan Laporan</h1>
            <p class="text-xs text-muted mt-1">
                Laporan dugaan kekerasan yang telah diverifikasi awal oleh Admin dan ditugaskan ke instansi Anda
            </p>
        </div>
        <div>
            <a href="{{ route('instansi.riwayat') }}" 
               class="inline-flex items-center px-4 py-2 text-xs font-semibold text-plum bg-white border border-line-strong rounded-full hover:bg-page transition">
                <svg class="w-4 h-4 mr-1.5 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Arsip / Riwayat Kasus
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-soft">
        <form method="GET" action="{{ route('instansi.laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Filter Status -->
            <div>
                <label class="block text-xs font-bold text-plum mb-1">Status Penugasan</label>
                <select name="status" class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft py-2.5">
                    <option value="">Semua Status Aktif</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Respons</option>
                    <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="ditangani" {{ request('status') === 'ditangani' ? 'selected' : '' }}>Sedang Ditangani</option>
                    <option value="menunggu_verifikasi" {{ request('status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi Admin</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- Filter Jenis Kasus -->
            <div>
                <label class="block text-xs font-bold text-plum mb-1">Jenis Kasus</label>
                <select name="jenis_kasus" class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft py-2.5">
                    <option value="">Semua Jenis Kasus</option>
                    @foreach ($kategoris as $val => $lbl)
                        <option value="{{ $val }}" {{ request('jenis_kasus') == $val ? 'selected' : '' }}>
                            {{ $lbl }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Tanggal Mulai -->
            <div>
                <label class="block text-xs font-bold text-plum mb-1">Tanggal Dari</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" 
                       class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft py-2">
            </div>

            <!-- Filter Tanggal Selesai & Tombol -->
            <div class="flex items-end space-x-2">
                <div class="flex-1">
                    <label class="block text-xs font-bold text-plum mb-1">Tanggal Sampai</label>
                    <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" 
                           class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft py-2">
                </div>
                <button type="submit" class="px-4 py-2.5 bg-plum text-white rounded-full text-xs font-bold hover:bg-plum-dark transition">
                    Filter
                </button>
                @if (request()->hasAny(['status', 'kategori_id', 'tanggal_mulai', 'tanggal_akhir']))
                    <a href="{{ route('instansi.laporan.index') }}" class="px-3 py-2.5 bg-soft text-muted rounded-xl text-xs font-semibold hover:bg-line transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Penugasan -->
    <div class="bg-white rounded-2xl border border-soft overflow-hidden">
        @if ($penugasans->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-soft text-mauve-dark rounded-2xl flex items-center justify-center mx-auto text-2xl mb-3">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </div>
                <h4 class="text-sm font-bold text-plum">Tidak Ada Penugasan yang Ditemukan</h4>
                <p class="text-xs text-muted mt-1 max-w-sm mx-auto">
                    Tidak ada laporan kasus yang cocok dengan kriteria filter saat ini.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-muted">
                    <thead class="bg-page/70 text-xs font-bold text-muted tracking-wide border-b border-soft">
                        <tr>
                            <th class="py-3.5 px-6">Kode Kasus</th>
                            <th class="py-3.5 px-6">Kategori &amp; Judul</th>
                            <th class="py-3.5 px-6">Wilayah Kejadian</th>
                            <th class="py-3.5 px-6">Diteruskan Pada</th>
                            <th class="py-3.5 px-6">Batas SLA</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-soft">
                        @foreach ($penugasans as $penugasan)
                            @php
                                $lap = $penugasan->laporan;
                            @endphp
                            <tr class="hover:bg-page/50 transition">
                                <td class="py-4 px-6">
                                    <span class="font-mono font-bold text-xs bg-soft text-plum px-2 py-1 rounded-md">
                                        {{ $lap->kode_laporan }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-block bg-soft text-mauve-dark text-[11px] font-semibold px-2 py-0.5 rounded border border-soft mb-1">
                                        {{ $lap->jenisKasusLabel() }}
                                    </span>
                                    <div class="text-xs font-bold text-plum line-clamp-1">{{ $lap->judul }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs text-muted">
                                    <div>{{ $lap->kecamatan->nama ?? '' }}{{ $lap->kecamatan ? ', ' : '' }}{{ $lap->kota->nama ?? '-' }}</div>
                                    <div class="text-[11px] text-muted">{{ $lap->provinsi->nama ?? '' }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs text-muted">
                                    {{ $penugasan->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-6 text-xs">
                                    @if ($penugasan->status === 'menunggu')
                                        <div class="font-semibold {{ $penugasan->isLewatBatas() ? 'text-rose-600' : 'text-amber-700' }}">
                                            {{ $penugasan->batas_respons_at ? $penugasan->batas_respons_at->format('d M, H:i') : '-' }}
                                        </div>
                                        <div class="text-[11px] {{ $penugasan->isLewatBatas() ? 'text-rose-600 font-bold' : 'text-muted' }}">
                                            {{ $penugasan->isLewatBatas() ? 'Lewat Batas!' : $penugasan->batas_respons_at->diffForHumans() }}
                                        </div>
                                    @else
                                        <span class="text-muted text-xs">Telah Direspons</span>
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
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-soft">
                {{ $penugasans->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
