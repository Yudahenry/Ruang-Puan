@extends('layouts.instansi')

@section('title', 'Profil Instansi Mitra')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Halaman -->
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Profil Mitra Instansi</h1>
        <p class="text-xs text-gray-500 mt-1">
            Informasi identitas instansi dan data kontak PIC operasional penanganan kasus
        </p>
    </div>

    <!-- Informasi Akun & Wilayah Cakupan (Read-only System Info) -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-2">
            Identitas Resmi Instansi
        </h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <span class="text-gray-400 block text-[11px]">Nama Instansi:</span>
                <span class="font-bold text-gray-800 text-sm">{{ $instansi->nama }}</span>
            </div>
            <div>
                <span class="text-gray-400 block text-[11px]">Jenis Instansi / Layanan:</span>
                <span class="font-bold text-gray-800">{{ $instansi->jenis_label }}</span>
            </div>
            <div>
                <span class="text-gray-400 block text-[11px]">Status Kemitraan:</span>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 mt-0.5">
                    {{ ucfirst($instansi->status_verifikasi) }}
                </span>
            </div>
            <div>
                <span class="text-gray-400 block text-[11px]">Akun Login / Username:</span>
                <span class="font-mono text-gray-700">{{ $user->email }}</span>
            </div>
        </div>

        <div class="pt-2 border-t border-gray-100">
            <span class="text-gray-400 block text-[11px] mb-1.5">Wilayah Cakupan Penanganan Resmi:</span>
            <div class="flex flex-wrap gap-1.5">
                @forelse ($instansi->wilayahCakupan as $cakup)
                    <span class="inline-flex items-center bg-[#EEE7F2] text-[#643B62] px-2.5 py-1 rounded-lg text-xs font-semibold">
                        📍 {{ ucfirst($cakup->level) }}: {{ $cakup->nama_wilayah }}
                    </span>
                @empty
                    <span class="text-xs text-gray-400 italic">Belum ada wilayah cakupan yang dikonfigurasi oleh Admin.</span>
                @endforelse
            </div>
            <p class="text-[11px] text-gray-400 mt-2">
                * Perubahan nama instansi dan wilayah cakupan yurisdiksi hanya dapat dilakukan melalui Administrator Ruang Puan.
            </p>
        </div>
    </div>

    <!-- Form Edit Kontak & PIC Operasional -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs">
        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-2 mb-4">
            Pengaturan Kontak &amp; Penanggung Jawab (PIC)
        </h2>

        <form action="{{ route('instansi.profil.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama PIC / Penanggung Jawab <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_pic" value="{{ old('nama_pic', $instansi->nama_pic) }}" required
                           class="w-full text-xs rounded-xl border-gray-200 focus:border-[#643B62] focus:ring focus:ring-purple-100 py-2.5 px-3">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Telepon / WhatsApp PIC <span class="text-rose-500">*</span></label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $instansi->no_telepon) }}" required
                           class="w-full text-xs rounded-xl border-gray-200 focus:border-[#643B62] focus:ring focus:ring-purple-100 py-2.5 px-3">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email Kontak Resmi <span class="text-rose-500">*</span></label>
                    <input type="email" name="email_kontak" value="{{ old('email_kontak', $instansi->email_kontak) }}" required
                           class="w-full text-xs rounded-xl border-gray-200 focus:border-[#643B62] focus:ring focus:ring-purple-100 py-2.5 px-3">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jam Operasional / Layanan</label>
                    <input type="text" name="jam_layanan" value="{{ old('jam_layanan', $instansi->jam_layanan) }}" placeholder="Contoh: 24 Jam atau Senin - Jumat 08.00 - 16.00 WIB"
                           class="w-full text-xs rounded-xl border-gray-200 focus:border-[#643B62] focus:ring focus:ring-purple-100 py-2.5 px-3">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Kantor / Posko Penanganan <span class="text-rose-500">*</span></label>
                <textarea name="alamat" rows="3" required
                          class="w-full text-xs rounded-xl border-gray-200 focus:border-[#643B62] focus:ring focus:ring-purple-100 p-3">{{ old('alamat', $instansi->alamat) }}</textarea>
            </div>

            <div class="pt-3 border-t border-gray-100 text-right">
                <button type="submit" class="px-5 py-2.5 bg-[#643B62] hover:bg-[#4A2649] text-white text-xs font-bold rounded-xl shadow-xs transition">
                    Simpan Perubahan Kontak
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
