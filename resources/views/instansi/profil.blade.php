@extends('layouts.instansi')

@section('title', 'Profil Instansi Mitra')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Halaman -->
    <div>
        <h1 class="text-2xl font-extrabold text-plum tracking-tight">Profil Mitra Instansi</h1>
        <p class="text-xs text-muted mt-1">
            Informasi identitas instansi dan data kontak PIC operasional penanganan kasus
        </p>
    </div>

    <!-- Informasi Akun & Wilayah Cakupan (Read-only System Info) -->
    <div class="bg-white rounded-2xl border border-soft p-6 space-y-4">
        <h2 class="text-sm font-bold text-plum tracking-wide border-b border-soft pb-2">
            Identitas Resmi Instansi
        </h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <span class="text-muted block text-[11px]">Nama Instansi:</span>
                <span class="font-bold text-plum text-sm">{{ $instansi->nama }}</span>
            </div>
            <div>
                <span class="text-muted block text-[11px]">Jenis Instansi / Layanan:</span>
                <span class="font-bold text-plum">{{ $instansi->jenis_label }}</span>
            </div>
            <div>
                <span class="text-muted block text-[11px]">Status Kemitraan:</span>
                <span class="inline-block px-2.5 py-0.5 rounded-xl text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 mt-0.5">
                    {{ ucfirst($instansi->status_verifikasi) }}
                </span>
            </div>
            <div>
                <span class="text-muted block text-[11px]">Akun Login / Username:</span>
                <span class="font-mono text-plum">{{ $user->email }}</span>
            </div>
        </div>

        <div class="pt-2 border-t border-soft">
            <span class="text-muted block text-[11px] mb-1.5">Wilayah Cakupan Penanganan Resmi:</span>
            <div class="flex flex-wrap gap-1.5">
                @forelse ($instansi->wilayahCakupan as $cakup)
                    <span class="inline-flex items-center bg-soft text-mauve-dark px-2.5 py-1 rounded-xl text-xs font-semibold">
                        <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg> {{ ucfirst($cakup->level) }}: {{ $cakup->nama_wilayah }}
                    </span>
                @empty
                    <span class="text-xs text-muted italic">Belum ada wilayah cakupan yang dikonfigurasi oleh Admin.</span>
                @endforelse
            </div>
            <p class="text-[11px] text-muted mt-2">
                * Perubahan nama instansi dan wilayah cakupan yurisdiksi hanya dapat dilakukan melalui Administrator Ruang Puan.
            </p>
        </div>
    </div>

    <!-- Form Edit Kontak & PIC Operasional -->
    <div class="bg-white rounded-2xl border border-soft p-6">
        <h2 class="text-sm font-bold text-plum tracking-wide border-b border-soft pb-2 mb-4">
            Pengaturan Kontak &amp; Penanggung Jawab (PIC)
        </h2>

        <form action="{{ route('instansi.profil.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-plum mb-1">Nama PIC / Penanggung Jawab <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_pic" value="{{ old('nama_pic', $instansi->nama_pic) }}" required
                           class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft py-2.5 px-3">
                </div>

                <div>
                    <label class="block text-xs font-bold text-plum mb-1">Nomor Telepon / WhatsApp PIC <span class="text-rose-500">*</span></label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $instansi->no_telepon) }}" required
                           class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft py-2.5 px-3">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-plum mb-1">Email Kontak Resmi <span class="text-rose-500">*</span></label>
                    <input type="email" name="email_kontak" value="{{ old('email_kontak', $instansi->email_kontak) }}" required
                           class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft py-2.5 px-3">
                </div>

                <div>
                    <label class="block text-xs font-bold text-plum mb-1">Jam Operasional / Layanan</label>
                    <input type="text" name="jam_layanan" value="{{ old('jam_layanan', $instansi->jam_layanan) }}" placeholder="Contoh: 24 Jam atau Senin - Jumat 08.00 - 16.00 WIB"
                           class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft py-2.5 px-3">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-plum mb-1">Alamat Kantor / Posko Penanganan <span class="text-rose-500">*</span></label>
                <textarea name="alamat" rows="3" required
                          class="w-full text-xs rounded-xl border-line focus:border-mauve focus:ring focus:ring-soft p-3">{{ old('alamat', $instansi->alamat) }}</textarea>
            </div>

            <div class="pt-3 border-t border-soft text-right">
                <button type="submit" class="px-5 py-2.5 bg-plum hover:bg-plum-dark text-white text-xs font-bold rounded-full transition">
                    Simpan Perubahan Kontak
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
