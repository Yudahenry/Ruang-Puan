@extends('layouts.admin')

@section('content')
<div class="max-w-4xl space-y-6">

    <div>
        <a href="{{ route('admin.instansi.index') }}" class="text-xs font-semibold text-purple-700 hover:text-purple-900 transition flex items-center gap-1.5 mb-2">
            <span>&larr;</span> Kembali ke Daftar Instansi
        </a>
        <h1 class="text-2xl font-bold font-serif text-[#3E293F]">Tambah Instansi Mitra Baru</h1>
        <p class="text-xs text-gray-500 mt-1">Buat akun akses login dan profil instansi rujukan beserta wilayah cakupannya.</p>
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

    <form action="{{ route('admin.instansi.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Bagian 1: Akun Akses Pengelola --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-2xs space-y-4">
            <h2 class="text-sm font-bold font-serif text-[#3E293F] border-b pb-2">1. Akun Login Pengelola Instansi</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nama Pengelola / PIC Akun <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_akun" value="{{ old('nama_akun') }}" required
                           placeholder="Contoh: Petugas Piket UPTD PPA"
                           class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Email Login <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="uptd.ppa@instansi.go.id"
                           class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Kata Sandi Awal (Opsional)</label>
                    <input type="text" name="password" value="{{ old('password') }}"
                           placeholder="Kosongkan untuk kata sandi default: Instansi123#"
                           class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none font-mono text-xs">
                    <p class="text-[11px] text-gray-400 mt-1">Jika dikosongkan, kata sandi bawaan adalah <code>Instansi123#</code>.</p>
                </div>
            </div>
        </div>

        {{-- Bagian 2: Profil Lembaga / Instansi --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-2xs space-y-4">
            <h2 class="text-sm font-bold font-serif text-[#3E293F] border-b pb-2">2. Profil Instansi</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nama Resmi Instansi <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_instansi" value="{{ old('nama_instansi') }}" required
                           placeholder="Contoh: UPTD PPA Kota Bandung"
                           class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Jenis Instansi <span class="text-rose-500">*</span></label>
                    <select name="jenis" required class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                        <option value="unit_ppa" {{ old('jenis') === 'unit_ppa' ? 'selected' : '' }}>Unit PPA (Kepolisian)</option>
                        <option value="uptd_ppa" {{ old('jenis') === 'uptd_ppa' ? 'selected' : '' }}>UPTD PPA</option>
                        <option value="dinas_pppa" {{ old('jenis') === 'dinas_pppa' ? 'selected' : '' }}>Dinas PPPA</option>
                        <option value="lbh" {{ old('jenis') === 'lbh' ? 'selected' : '' }}>LBH / Bantuan Hukum</option>
                        <option value="rumah_sakit" {{ old('jenis') === 'rumah_sakit' ? 'selected' : '' }}>Rumah Sakit / Faskes Terpadu</option>
                        <option value="lainnya" {{ old('jenis') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nama Penanggung Jawab / PIC</label>
                    <input type="text" name="nama_pic" value="{{ old('nama_pic') }}"
                           placeholder="Nama pejabat atau konselor pendamping"
                           class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nomor Telepon / Hotline</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}"
                           placeholder="021-xxxxxx / 0812xxxxxx"
                           class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Email Kontak Resmi</label>
                    <input type="email" name="email_kontak" value="{{ old('email_kontak') }}"
                           placeholder="kontak@instansi.go.id"
                           class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Jam Operasional / Layanan</label>
                    <input type="text" name="jam_layanan" value="{{ old('jam_layanan', 'Senin - Jumat 08.00 - 16.00 WIB') }}"
                           class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Alamat Kantor</label>
                    <textarea name="alamat" rows="2" placeholder="Alamat lengkap instansi..."
                              class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">{{ old('alamat') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Status Verifikasi Akun <span class="text-rose-500">*</span></label>
                    <select name="status_verifikasi" required class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                        <option value="aktif" {{ old('status_verifikasi', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif (Dapat langsung menerima penugasan)</option>
                        <option value="menunggu" {{ old('status_verifikasi') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="nonaktif" {{ old('status_verifikasi') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Bagian 3: Cakupan Wilayah Penanganan Kasus --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-2xs space-y-4">
            <div>
                <h2 class="text-sm font-bold font-serif text-[#3E293F]">3. Wilayah Cakupan Pelayanan</h2>
                <p class="text-xs text-gray-500 mt-0.5">Pilih kota/kabupaten yang masuk dalam yurisdiksi atau cakupan layanan instansi ini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5 max-h-60 overflow-y-auto p-3 border rounded-xl bg-gray-50 text-xs">
                @foreach($kotas as $kota)
                    <label class="flex items-center gap-2 p-1.5 hover:bg-white rounded-lg cursor-pointer">
                        <input type="checkbox" name="cakupan_kota[]" value="{{ $kota->kode }}"
                               {{ in_array($kota->kode, old('cakupan_kota', [])) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#643B62] focus:ring-[#643B62]">
                        <span class="text-gray-700">{{ $kota->nama }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.instansi.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition text-xs font-semibold">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#643B62] hover:bg-[#51294F] text-white transition text-xs font-semibold shadow-sm">
                Simpan & Daftarkan Instansi
            </button>
        </div>
    </form>

</div>
@endsection
