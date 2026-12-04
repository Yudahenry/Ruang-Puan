@extends('layouts.instansi')

@section('title', 'Riwayat Penanganan Kasus')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-plum tracking-tight">Riwayat &amp; Arsip Penanganan Kasus</h1>
            <p class="text-xs text-muted mt-1">
                Daftar laporan kasus yang telah diselesaikan dengan persetujuan Admin atau ditolak oleh instansi Anda
            </p>
        </div>
        <div>
            <a href="{{ route('instansi.laporan.index') }}" 
               class="inline-flex items-center px-4 py-2 text-xs font-semibold text-mauve-dark bg-soft rounded-xl hover:bg-plum hover:text-white transition">Kembali ke Penugasan Aktif
            </a>
        </div>
    </div>

    <!-- Filter Status Riwayat -->
    <div class="bg-white p-4 rounded-2xl border border-soft flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <span class="text-xs font-bold text-plum">Filter Riwayat:</span>
            <a href="{{ route('instansi.riwayat') }}" 
               class="px-3 py-1 rounded-full text-xs font-semibold {{ !request('status') ? 'bg-plum text-white' : 'bg-soft text-muted hover:bg-line' }}">
                Semua
            </a>
            <a href="{{ route('instansi.riwayat', ['status' => 'selesai']) }}" 
               class="px-3 py-1 rounded-xl text-xs font-semibold {{ request('status') === 'selesai' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                Selesai (Tuntas)
            </a>
            <a href="{{ route('instansi.riwayat', ['status' => 'ditolak']) }}" 
               class="px-3 py-1 rounded-xl text-xs font-semibold {{ request('status') === 'ditolak' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                Ditolak
            </a>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="bg-white rounded-2xl border border-soft overflow-hidden">
        @if ($riwayats->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-soft text-mauve-dark rounded-2xl flex items-center justify-center mx-auto text-2xl mb-3">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2z"/></svg>
                </div>
                <h4 class="text-sm font-bold text-plum">Belum Ada Riwayat Kasus</h4>
                <p class="text-xs text-muted mt-1 max-w-sm mx-auto">
                    Kasus yang telah selesai atau penugasan yang ditolak akan diarsipkan di halaman ini.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-muted">
                    <thead class="bg-page/70 text-xs font-bold text-muted tracking-wide border-b border-soft">
                        <tr>
                            <th class="py-3.5 px-6">Kode &amp; Kasus</th>
                            <th class="py-3.5 px-6">Wilayah Kejadian</th>
                            <th class="py-3.5 px-6">Tanggal Penugasan</th>
                            <th class="py-3.5 px-6">Waktu Selesai / Ditutup</th>
                            <th class="py-3.5 px-6">Status Akhir</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-soft">
                        @foreach ($riwayats as $riwayat)
                            @php
                                $lap = $riwayat->laporan;
                            @endphp
                            <tr class="hover:bg-page/50 transition">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-plum">{{ $lap->kode_laporan }}</div>
                                    <div class="text-xs text-muted line-clamp-1 mt-0.5">{{ $lap->judul }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs text-muted">
                                    <div>{{ $lap->kecamatan->nama ?? '' }}{{ $lap->kecamatan ? ', ' : '' }}{{ $lap->kota->nama ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs text-muted">
                                    {{ $riwayat->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-6 text-xs text-plum">
                                    {{ $riwayat->selesai_at ? $riwayat->selesai_at->format('d M Y, H:i') : ($riwayat->updated_at ? $riwayat->updated_at->format('d M Y, H:i') : '-') }}
                                </td>
                                <td class="py-4 px-6">
                                    @if ($riwayat->status === 'selesai')
                                        <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-xl border bg-emerald-50 text-emerald-700 border-emerald-200">
                                            Selesai Disetujui
                                        </span>
                                    @else
                                        <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-xl border bg-rose-50 text-rose-700 border-rose-200">
                                            Penugasan Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('instansi.laporan.show', $riwayat->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-bold text-mauve-dark bg-soft hover:bg-plum hover:text-white rounded-xl transition">
                                        Lihat Arsip
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-soft">
                {{ $riwayats->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
