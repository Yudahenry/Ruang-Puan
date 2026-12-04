@extends('layouts.admin')

@section('content')
<div class="max-w-4xl space-y-6">

    <div>
        <a href="{{ route('admin.instansi.index') }}" class="text-xs font-semibold text-mauve-dark hover:text-plum transition flex items-center gap-1.5 mb-2">
            Kembali ke Daftar Instansi
        </a>
        <h1 class="text-2xl font-bold font-serif text-plum">Edit Data Instansi: {{ $instansi->nama }}</h1>
        <p class="text-xs text-muted mt-1">Perbarui profil instansi, akun akses pengelola, atau wilayah cakupan pelayanan.</p>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-800">
            <p class="font-bold mb-1">Periksa isian form berikut:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.instansi.update', $instansi->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Bagian 1: Akun Akses Pengelola --}}
        <div class="bg-white p-6 rounded-2xl border border-line space-y-4">
            <h2 class="text-sm font-bold font-serif text-plum border-b pb-2">1. Akun Login Pengelola Instansi</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold text-plum mb-1">Nama Pengelola / PIC Akun <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_akun" value="{{ old('nama_akun', $instansi->user?->nama) }}" required
                           class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-plum mb-1">Email Login <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $instansi->user?->email) }}" required
                           class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-plum mb-1">Ubah Kata Sandi (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" placeholder="Masukkan kata sandi baru jika ingin mengganti..."
                           class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none text-xs">
                </div>
            </div>
        </div>

        {{-- Bagian 2: Profil Lembaga / Instansi --}}
        <div class="bg-white p-6 rounded-2xl border border-line space-y-4">
            <h2 class="text-sm font-bold font-serif text-plum border-b pb-2">2. Profil Instansi</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold text-plum mb-1">Nama Resmi Instansi <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_instansi" value="{{ old('nama_instansi', $instansi->nama) }}" required
                           class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-plum mb-1">Jenis Instansi <span class="text-rose-500">*</span></label>
                    <select name="jenis" required class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                        <option value="unit_ppa" {{ old('jenis', $instansi->jenis) === 'unit_ppa' ? 'selected' : '' }}>Unit PPA (Kepolisian)</option>
                        <option value="uptd_ppa" {{ old('jenis', $instansi->jenis) === 'uptd_ppa' ? 'selected' : '' }}>UPTD PPA</option>
                        <option value="dinas_pppa" {{ old('jenis', $instansi->jenis) === 'dinas_pppa' ? 'selected' : '' }}>Dinas PPPA</option>
                        <option value="lbh" {{ old('jenis', $instansi->jenis) === 'lbh' ? 'selected' : '' }}>LBH / Bantuan Hukum</option>
                        <option value="rumah_sakit" {{ old('jenis', $instansi->jenis) === 'rumah_sakit' ? 'selected' : '' }}>Rumah Sakit / Faskes Terpadu</option>
                        <option value="lainnya" {{ old('jenis', $instansi->jenis) === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-plum mb-1">Nama Penanggung Jawab / PIC</label>
                    <input type="text" name="nama_pic" value="{{ old('nama_pic', $instansi->nama_pic) }}"
                           class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-plum mb-1">Nomor Telepon / Hotline</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $instansi->no_telepon) }}"
                           class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-plum mb-1">Email Kontak Resmi</label>
                    <input type="email" name="email_kontak" value="{{ old('email_kontak', $instansi->email_kontak) }}"
                           class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-plum mb-1">Jam Operasional / Layanan</label>
                    <input type="text" name="jam_layanan" value="{{ old('jam_layanan', $instansi->jam_layanan) }}"
                           class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-plum mb-1">Alamat Kantor</label>
                    <textarea name="alamat" rows="2"
                              class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">{{ old('alamat', $instansi->alamat) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-plum mb-1">Status Verifikasi Akun <span class="text-rose-500">*</span></label>
                    <select name="status_verifikasi" required class="w-full rounded-xl border border-line-strong p-2.5 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none">
                        <option value="aktif" {{ old('status_verifikasi', $instansi->status_verifikasi) === 'aktif' ? 'selected' : '' }}>Aktif (Dapat langsung menerima penugasan)</option>
                        <option value="menunggu" {{ old('status_verifikasi', $instansi->status_verifikasi) === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="nonaktif" {{ old('status_verifikasi', $instansi->status_verifikasi) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Bagian 3: Cakupan Wilayah Penanganan Kasus --}}
        <div class="bg-white p-6 rounded-2xl border border-line space-y-4">
            <div>
                <h2 class="text-sm font-bold font-serif text-plum">3. Wilayah Cakupan Pelayanan</h2>
                <p class="text-xs text-muted mt-0.5">Pilih kota/kabupaten yang masuk dalam yurisdiksi atau cakupan layanan instansi ini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5 max-h-60 overflow-y-auto p-3 border rounded-xl bg-page text-xs">
                @foreach($kotas as $kota)
                    <label class="flex items-center gap-2 p-1.5 hover:bg-white rounded-xl cursor-pointer">
                        <input type="checkbox" name="cakupan_kota[]" value="{{ $kota->kode }}"
                               {{ in_array($kota->kode, old('cakupan_kota', $selectedKotas)) ? 'checked' : '' }}
                               class="rounded border-line-strong text-mauve-dark focus:ring-mauve">
                        <span class="text-plum">{{ $kota->nama }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.instansi.index') }}" class="px-5 py-2.5 rounded-full border border-line-strong text-plum hover:bg-soft transition text-xs font-semibold">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-full bg-plum hover:bg-plum-dark text-white transition text-xs font-semibold">
                Perbarui Data Instansi
            </button>
        </div>
    </form>

</div>
@endsection
