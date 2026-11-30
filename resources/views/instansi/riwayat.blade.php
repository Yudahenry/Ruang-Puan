@extends('layouts.instansi')

@section('title', 'Riwayat Penanganan Kasus')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Riwayat &amp; Arsip Penanganan Kasus</h1>
            <p class="text-xs text-gray-500 mt-1">
                Daftar laporan kasus yang telah diselesaikan dengan persetujuan Admin atau ditolak oleh instansi Anda
            </p>
        </div>
        <div>
            <a href="{{ route('instansi.laporan.index') }}" 
               class="inline-flex items-center px-4 py-2 text-xs font-semibold text-[#643B62] bg-[#EEE7F2] rounded-xl hover:bg-[#643B62] hover:text-white transition">
                &larr; Kembali ke Penugasan Aktif
            </a>
        </div>
    </div>

    <!-- Filter Status Riwayat -->
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <span class="text-xs font-bold text-gray-700">Filter Riwayat:</span>
            <a href="{{ route('instansi.riwayat') }}" 
               class="px-3 py-1 rounded-lg text-xs font-semibold {{ !request('status') ? 'bg-[#643B62] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Semua
            </a>
            <a href="{{ route('instansi.riwayat', ['status' => 'selesai']) }}" 
               class="px-3 py-1 rounded-lg text-xs font-semibold {{ request('status') === 'selesai' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                Selesai (Tuntas)
            </a>
            <a href="{{ route('instansi.riwayat', ['status' => 'ditolak']) }}" 
               class="px-3 py-1 rounded-lg text-xs font-semibold {{ request('status') === 'ditolak' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                Ditolak
            </a>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        @if ($riwayats->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-purple-50 text-[#643B62] rounded-2xl flex items-center justify-center mx-auto text-2xl mb-3">
                    🗂️
                </div>
                <h4 class="text-sm font-bold text-gray-700">Belum Ada Riwayat Kasus</h4>
                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">
                    Kasus yang telah selesai atau penugasan yang ditolak akan diarsipkan di halaman ini.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50/70 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-6">Kode &amp; Kasus</th>
                            <th class="py-3.5 px-6">Wilayah Kejadian</th>
                            <th class="py-3.5 px-6">Tanggal Penugasan</th>
                            <th class="py-3.5 px-6">Waktu Selesai / Ditutup</th>
                            <th class="py-3.5 px-6">Status Akhir</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($riwayats as $riwayat)
                            @php
                                $lap = $riwayat->laporan;
                            @endphp
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-gray-900">{{ $lap->kode_laporan }}</div>
                                    <div class="text-xs text-gray-500 line-clamp-1 mt-0.5">{{ $lap->judul }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-600">
                                    <div>{{ $lap->kecamatan->nama ?? '' }}{{ $lap->kecamatan ? ', ' : '' }}{{ $lap->kota->nama ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-500">
                                    {{ $riwayat->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-700">
                                    {{ $riwayat->selesai_at ? $riwayat->selesai_at->format('d M Y, H:i') : ($riwayat->updated_at ? $riwayat->updated_at->format('d M Y, H:i') : '-') }}
                                </td>
                                <td class="py-4 px-6">
                                    @if ($riwayat->status === 'selesai')
                                        <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full border bg-emerald-50 text-emerald-700 border-emerald-200">
                                            Selesai Disetujui
                                        </span>
                                    @else
                                        <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full border bg-rose-50 text-rose-700 border-rose-200">
                                            Penugasan Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('instansi.laporan.show', $riwayat->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-bold text-[#643B62] bg-[#EEE7F2] hover:bg-[#643B62] hover:text-white rounded-lg transition">
                                        Lihat Arsip &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $riwayats->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
