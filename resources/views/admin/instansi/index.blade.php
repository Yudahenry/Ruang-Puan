@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold text-purple-600 uppercase tracking-widest">Kemitraan</span>
                <span class="text-gray-300">&bull;</span>
                <span class="text-xs text-gray-500">Rujukan Kasus Terpadu</span>
            </div>
            <h1 class="text-2xl font-bold font-serif text-[#3E293F]">Kelola Instansi Mitra</h1>
            <p class="text-xs text-gray-500 mt-1">Daftar instansi rujukan, kepolisian, UPTD PPA, dinas, dan lembaga bantuan hukum mitra.</p>
        </div>

        <div>
            <a href="{{ route('admin.instansi.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#643B62] hover:bg-[#51294F] text-white rounded-xl text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                <span>Tambah Instansi Baru</span>
            </a>
        </div>
    </div>

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-medium">Total Instansi</span>
            <p class="text-2xl font-bold font-serif text-[#3E293F] mt-1 tabular-nums">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-2xs">
            <span class="text-xs text-emerald-600 font-medium">Instansi Aktif</span>
            <p class="text-2xl font-bold font-serif text-emerald-700 mt-1 tabular-nums">{{ $stats['aktif'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-2xs">
            <span class="text-xs text-amber-600 font-medium">Menunggu Verifikasi</span>
            <p class="text-2xl font-bold font-serif text-amber-700 mt-1 tabular-nums">{{ $stats['menunggu'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-2xs">
            <span class="text-xs text-rose-600 font-medium">Nonaktif</span>
            <p class="text-2xl font-bold font-serif text-rose-700 mt-1 tabular-nums">{{ $stats['nonaktif'] }}</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-2xs">
        <form method="GET" action="{{ route('admin.instansi.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, PIC..." 
                       class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
            </div>
            <div>
                <select name="jenis" class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                    <option value="">Semua Jenis Instansi</option>
                    <option value="unit_ppa" {{ request('jenis') === 'unit_ppa' ? 'selected' : '' }}>Unit PPA</option>
                    <option value="uptd_ppa" {{ request('jenis') === 'uptd_ppa' ? 'selected' : '' }}>UPTD PPA</option>
                    <option value="dinas_pppa" {{ request('jenis') === 'dinas_pppa' ? 'selected' : '' }}>Dinas PPPA</option>
                    <option value="lbh" {{ request('jenis') === 'lbh' ? 'selected' : '' }}>LBH</option>
                    <option value="rumah_sakit" {{ request('jenis') === 'rumah_sakit' ? 'selected' : '' }}>Rumah Sakit</option>
                    <option value="lainnya" {{ request('jenis') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full px-4 py-2.5 bg-[#643B62] hover:bg-[#51294F] text-white rounded-xl font-semibold transition">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'jenis', 'status']))
                    <a href="{{ route('admin.instansi.index') }}" class="px-3 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition text-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Daftar Instansi --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-700 border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 uppercase text-[10px] tracking-wider font-semibold">
                        <th class="py-3.5 px-4">Instansi & PIC</th>
                        <th class="py-3.5 px-4">Jenis</th>
                        <th class="py-3.5 px-4">Kontak & Akun</th>
                        <th class="py-3.5 px-4">Cakupan Wilayah</th>
                        <th class="py-3.5 px-4 text-center">Penugasan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($instansis as $instansi)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-[#3E293F] text-sm">{{ $instansi->nama }}</p>
                                <p class="text-[11px] text-gray-500 mt-0.5">PIC: <span class="font-medium text-gray-700">{{ $instansi->nama_pic ?: '-' }}</span></p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 border border-purple-200 text-[10px] font-semibold whitespace-nowrap">
                                    {{ $instansi->jenisLabel() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-medium text-gray-800">{{ $instansi->email_kontak ?: $instansi->user?->email }}</p>
                                <p class="text-[11px] text-gray-500 mt-0.5">{{ $instansi->no_telepon ?: '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="text-xs text-gray-700 max-w-xs leading-relaxed">
                                    {{ $instansi->cakupanWilayahRingkasan() }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold tabular-nums text-[#3E293F]">
                                {{ $instansi->penugasans_count }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($instansi->status_verifikasi === 'aktif')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Aktif</span>
                                    </span>
                                @elseif($instansi->status_verifikasi === 'menunggu')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        <span>Menunggu</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-800 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.instansi.edit', $instansi->id) }}" 
                                       class="px-2.5 py-1.5 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-100 transition font-semibold text-xs"
                                       title="Edit Instansi">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.instansi.toggle-status', $instansi->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="px-2.5 py-1.5 rounded-lg border text-xs font-semibold transition {{ $instansi->status_verifikasi === 'aktif' ? 'border-amber-200 text-amber-700 hover:bg-amber-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}"
                                                title="{{ $instansi->status_verifikasi === 'aktif' ? 'Nonaktifkan Instansi' : 'Aktifkan Instansi' }}">
                                            {{ $instansi->status_verifikasi === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.instansi.destroy', $instansi->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus instansi ini beserta akun pengelolanya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1.5 text-rose-600 hover:text-rose-800 transition" title="Hapus Instansi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500">
                                <p class="text-sm font-semibold">Belum ada data instansi mitra.</p>
                                <p class="text-xs text-gray-400 mt-1">Tambahkan instansi baru untuk memulai penugasan rujukan kasus.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($instansis->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $instansis->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
