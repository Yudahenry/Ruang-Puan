@extends('layouts.instansi')

@section('title', 'Detail Kasus ' . $laporan->kode_laporan)

@section('content')
<div class="space-y-6">

    <!-- Navigasi Kembali & Status Kasus -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('instansi.laporan.index') }}" 
               class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <div class="flex items-center space-x-2">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight">{{ $laporan->kode_laporan }}</h1>
                    @php
                        $badgeColor = match ($penugasan->status) {
                            'menunggu' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'diterima', 'ditangani' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            'menunggu_verifikasi' => 'bg-purple-100 text-purple-800 border-purple-200',
                            'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-gray-100 text-gray-800 border-gray-200',
                        };
                    @endphp
                    <span class="text-xs font-bold px-3 py-1 rounded-full border {{ $badgeColor }}">
                        {{ $penugasan->status_label }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Diteruskan pada {{ $penugasan->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>

        <!-- Tombol Aksi Cepat jika Status Masih 'Menunggu' -->
        @if ($penugasan->status === 'menunggu')
            <div class="flex items-center space-x-2">
                <form action="{{ route('instansi.laporan.terima', $penugasan->id) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            onclick="return confirm('Apakah Anda yakin menerima penugasan penanganan kasus ini?')"
                            class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        <span>Terima Kasus Ini</span>
                    </button>
                </form>

                <button type="button" 
                        onclick="document.getElementById('modalTolakPenugasan').classList.remove('hidden')"
                        class="px-4 py-2.5 bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 font-bold text-xs rounded-xl transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    <span>Tolak Penugasan</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Alert / Banner Status Khusus -->
    @if ($penugasan->status === 'menunggu_verifikasi')
        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-4 sm:p-5 flex items-start space-x-3">
            <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                ⏳
            </div>
            <div>
                <h4 class="text-sm font-bold text-purple-900">Menunggu Verifikasi Akhir oleh Admin</h4>
                <p class="text-xs text-purple-700 mt-0.5">
                    Instansi Anda telah menandai laporan ini selesai beserta bukti penanganan. Selama menunggu verifikasi dan persetujuan Admin, formulir tindakan penanganan dikunci sementara.
                </p>
            </div>
        </div>
    @elseif ($penugasan->status === 'selesai')
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 sm:p-5 flex items-start space-x-3">
            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                ✅
            </div>
            <div>
                <h4 class="text-sm font-bold text-emerald-900">Penanganan Kasus Tuntas Disetujui</h4>
                <p class="text-xs text-emerald-700 mt-0.5">
                    Admin telah menyetujui bukti penanganan pada {{ $penugasan->selesai_at ? $penugasan->selesai_at->format('d M Y, H:i') : '-' }} WIB. Status laporan telah diperbarui menjadi Selesai pada portal Pengguna dan Admin.
                </p>
            </div>
        </div>
    @elseif ($penugasan->status === 'ditolak')
        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 sm:p-5 flex items-start space-x-3">
            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                ⚠️
            </div>
            <div>
                <h4 class="text-sm font-bold text-rose-900">Penugasan Ditolak</h4>
                <p class="text-xs text-rose-700 mt-0.5">
                    Alasan Penolakan: <strong>{{ $penugasan->alasan_tolak }}</strong>
                </p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Kolom Kiri (2 Kolom): Detail Kasus & Form Tindakan -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Card Informasi Kasus -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs space-y-4">
                <div class="border-b border-gray-100 pb-4">
                    <span class="inline-block bg-purple-50 text-purple-700 text-xs font-semibold px-2.5 py-0.5 rounded-md border border-purple-100 mb-2">
                        Jenis Kasus: {{ $laporan->jenisKasusLabel() }}
                    </span>
                    <h2 class="text-xl font-bold text-gray-900">{{ $laporan->judul }}</h2>
                    <p class="text-xs text-gray-400 mt-1">Tanggal &amp; Waktu Kejadian: {{ $laporan->tanggal_kejadian ? \Carbon\Carbon::parse($laporan->tanggal_kejadian)->format('d F Y, H:i') : '-' }} WIB</p>
                </div>

                <!-- Kronologi Kejadian -->
                <div>
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kronologi Peristiwa</h3>
                    <div class="bg-gray-50 p-4 rounded-xl text-xs sm:text-sm text-gray-700 leading-relaxed whitespace-pre-line border border-gray-100">
                        {{ $laporan->kronologi ?? $laporan->isi_laporan ?? 'Tidak ada rincian kronologi.' }}
                    </div>
                </div>

                <!-- Lokasi Terstruktur Kejadian -->
                <div>
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Lokasi Kejadian Kasus</h3>
                    <div class="bg-[#FCFAF8] p-4 rounded-xl border border-[#EEE7F2] space-y-2 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-gray-600">
                            <div>
                                <span class="text-gray-400 block text-[11px]">Provinsi:</span>
                                <strong class="text-gray-800">{{ $laporan->provinsi->nama ?? '-' }}</strong>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[11px]">Kota/Kabupaten:</span>
                                <strong class="text-gray-800">{{ $laporan->kota->nama ?? '-' }}</strong>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[11px]">Kecamatan:</span>
                                <strong class="text-gray-800">{{ $laporan->kecamatan->nama ?? '-' }}</strong>
                            </div>
                        </div>
                        @if ($laporan->alamat_detail)
                            <div class="pt-2 border-t border-gray-100">
                                <span class="text-gray-400 block text-[11px]">Alamat Detail / Patokan:</span>
                                <span class="text-gray-800">{{ $laporan->alamat_detail }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Card Formulir Update Tindakan & Unggah Bukti -->
            @if (in_array($penugasan->status, ['diterima', 'ditangani', 'menunggu_verifikasi', 'selesai']))
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs space-y-5">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Tindakan Penanganan Lapangan</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Catat hasil penanganan dan lampirkan foto/dokumen berita acara di lokasi</p>
                        </div>
                        @if (in_array($penugasan->status, ['diterima', 'ditangani']))
                            <span class="text-xs font-semibold px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full border border-indigo-100">
                                Form Aktif
                            </span>
                        @else
                            <span class="text-xs font-semibold px-2.5 py-1 bg-gray-100 text-gray-600 rounded-full">
                                Form Terkunci
                            </span>
                        @endif
                    </div>

                    @if (in_array($penugasan->status, ['diterima', 'ditangani']))
                        <form action="{{ route('instansi.laporan.update-penanganan', $penugasan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Tindakan Instansi</label>
                                <textarea name="catatan" rows="4" 
                                          placeholder="Tuliskan langkah-langkah yang telah diambil (mis. pendampingan korban ke RS, visum, mediasi, pengamanan pelaku, asesmen psikologis)..."
                                          class="w-full text-xs sm:text-sm rounded-xl border-gray-200 focus:border-[#643B62] focus:ring focus:ring-purple-100 p-3">{{ old('catatan', $penugasan->catatan_instansi) }}</textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Unggah Foto / Berkas Bukti Penanganan</label>
                                <p class="text-[11px] text-gray-500 mb-2">
                                    Maksimal 5 berkas sekaligus (JPG, PNG, atau PDF, maks. 5 MB/berkas). Metadata EXIF termasuk koordinat GPS otomatis disanitasi secara aman demi privasi.
                                </p>
                                <input type="file" name="bukti[]" multiple accept=".jpg,.jpeg,.png,.pdf" 
                                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EEE7F2] file:text-[#643B62] hover:file:bg-[#643B62] hover:file:text-white transition cursor-pointer border border-gray-200 rounded-xl p-1">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Keterangan Singkat Berkas (Opsional)</label>
                                <input type="text" name="keterangan_bukti" placeholder="Contoh: Foto pendampingan ke UPTD PPA &amp; Surat Tanda Penerimaan Laporan Kepolisian" 
                                       class="w-full text-xs rounded-xl border-gray-200 focus:border-[#643B62] focus:ring focus:ring-purple-100 py-2 px-3">
                            </div>

                            <div class="flex items-center justify-between pt-2">
                                <button type="submit" class="px-5 py-2.5 bg-[#643B62] hover:bg-[#4A2649] text-white text-xs font-bold rounded-xl shadow-xs transition">
                                    Simpan Tindakan &amp; Unggah Bukti
                                </button>

                                <!-- Tombol Tandai Selesai -->
                                @if ($penugasan->buktiPenanganans->count() > 0)
                                    <button type="button" 
                                            onclick="document.getElementById('modalTandaiSelesai').classList.remove('hidden')"
                                            class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center space-x-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        <span>Tandai Selesai</span>
                                    </button>
                                @else
                                    <button type="button" disabled title="Unggah minimal 1 foto/dokumen bukti penanganan terlebih dahulu"
                                            class="px-4 py-2.5 bg-gray-100 text-gray-400 text-xs font-bold rounded-xl cursor-not-allowed">
                                        Tandai Selesai (Butuh Bukti)
                                    </button>
                                @endif
                            </div>
                        </form>
                    @else
                        <!-- Tampilan Readonly jika Form Terkunci -->
                        <div class="space-y-3">
                            <div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Catatan Terakhir Instansi:</span>
                                <div class="bg-gray-50 p-3.5 rounded-xl text-xs text-gray-800 leading-relaxed border border-gray-100 whitespace-pre-line">
                                    {{ $penugasan->catatan_instansi ?: 'Tidak ada catatan tertulis.' }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Galeri Bukti Penanganan yang Telah Diunggah -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Berkas Bukti Penanganan ({{ $buktiList->count() }})</h3>
                        <p class="text-xs text-gray-500">Berkas disimpan secara privat dan hanya dapat diakses oleh instansi dan Admin</p>
                    </div>
                </div>

                @if ($buktiList->isEmpty())
                    <div class="p-8 text-center bg-gray-50/50 rounded-xl border border-dashed border-gray-200">
                        <p class="text-xs text-gray-500">Belum ada berkas bukti penanganan yang diunggah untuk kasus ini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($buktiList as $bukti)
                            @php
                                $isImg = in_array(strtolower(pathinfo($bukti->nama_asli, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png']);
                            @endphp
                            <div class="p-3.5 rounded-xl border border-gray-200 bg-white hover:border-[#643B62] transition flex flex-col justify-between">
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 rounded-lg {{ $isImg ? 'bg-purple-50 text-purple-700' : 'bg-rose-50 text-rose-700' }} flex items-center justify-center shrink-0 font-bold text-xs">
                                        {{ $isImg ? 'IMG' : 'PDF' }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-gray-800 truncate" title="{{ $bukti->nama_asli }}">
                                            {{ $bukti->nama_asli }}
                                        </p>
                                        <p class="text-[11px] text-gray-500 mt-0.5">{{ $bukti->keterangan }}</p>
                                        <div class="mt-2 flex items-center space-x-2">
                                            @php
                                                $statusVerifBadge = match ($bukti->status_verifikasi) {
                                                    'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                    'disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                    'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                    default => 'bg-gray-100 text-gray-700 border-gray-200',
                                                };
                                            @endphp
                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full border {{ $statusVerifBadge }}">
                                                {{ ucfirst($bukti->status_verifikasi) }}
                                            </span>
                                            <span class="text-[10px] text-gray-400">
                                                {{ $bukti->created_at->format('d/m/y H:i') }}
                                            </span>
                                        </div>
                                        @if ($bukti->catatan_admin)
                                            <p class="text-[11px] text-rose-600 mt-1 italic">
                                                Catatan Admin: {{ $bukti->catatan_admin }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-3 pt-2 border-t border-gray-100 text-right">
                                    <a href="{{ route('instansi.bukti.unduh', $bukti->id) }}" 
                                       class="inline-flex items-center text-xs font-bold text-[#643B62] hover:underline">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                        Unduh Berkas
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        <!-- Kolom Kanan (1 Kolom): Privasi Pelapor & Informasi Penugasan -->
        <div class="space-y-6">

            <!-- Card Perlindungan Privasi Pelapor (Kepatuhan UU TPKS & Aturan Ketat) -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-xs space-y-4">
                <div class="flex items-center space-x-2 border-b border-gray-100 pb-3">
                    <span class="text-lg">🔒</span>
                    <h3 class="text-sm font-bold text-gray-900">Data Pelapor &amp; Korban</h3>
                </div>

                @if ($laporan->anonim)
                    <div class="bg-amber-50/70 border border-amber-200 rounded-xl p-4 text-center">
                        <div class="w-10 h-10 bg-amber-100 text-amber-800 rounded-full flex items-center justify-center mx-auto mb-2 text-base">
                            🛡️
                        </div>
                        <h4 class="text-xs font-bold text-amber-900">Identitas Pelapor Dilindungi (Anonim)</h4>
                        <p class="text-[11px] text-amber-700 mt-1 leading-relaxed">
                            Sesuai aturan privasi Ruang Puan dan permohonan pelapor, identitas pribadi (nama, nomor telepon, dan email) dirahasiakan sepenuhnya.
                        </p>
                    </div>
                @else
                    <div class="space-y-3 text-xs">
                        <div>
                            <span class="text-gray-400 block text-[11px]">Nama Pelapor:</span>
                            <span class="font-bold text-gray-800">{{ $laporan->user->nama ?? $laporan->user->name ?? 'Pengguna Ruang Puan' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[11px]">Nomor Kontak / WhatsApp:</span>
                            <span class="font-bold text-gray-800">{{ $laporan->user->no_telepon ?? $laporan->kontak_alternatif ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[11px]">Email Terdaftar:</span>
                            <span class="font-medium text-gray-700">{{ $laporan->user->email ?? '-' }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Card Informasi SLA & Batas Respons -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-xs space-y-3 text-xs">
                <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">Informasi Penugasan</h3>
                
                <div>
                    <span class="text-gray-400 block text-[11px]">Diteruskan Oleh:</span>
                    <span class="font-semibold text-gray-800">{{ $penugasan->diteruskanOleh->name ?? 'Admin Ruang Puan' }}</span>
                </div>

                <div>
                    <span class="text-gray-400 block text-[11px]">Waktu Penugasan:</span>
                    <span class="text-gray-700">{{ $penugasan->created_at->format('d M Y, H:i') }} WIB</span>
                </div>

                <div>
                    <span class="text-gray-400 block text-[11px]">Batas Respons SLA:</span>
                    @if ($penugasan->status === 'menunggu')
                        <span class="font-bold {{ $penugasan->isLewatBatas() ? 'text-rose-600' : 'text-amber-700' }}">
                            {{ $penugasan->batas_respons_at ? $penugasan->batas_respons_at->format('d M Y, H:i') : '-' }} WIB
                            ({{ $penugasan->batas_respons_at ? $penugasan->batas_respons_at->diffForHumans() : '-' }})
                        </span>
                    @else
                        <span class="text-emerald-700 font-semibold">Telah Direspons pada {{ $penugasan->diterima_at ? $penugasan->diterima_at->format('d M Y, H:i') : '-' }}</span>
                    @endif
                </div>

                @if ($penugasan->selesai_at)
                    <div>
                        <span class="text-gray-400 block text-[11px]">Waktu Selesai:</span>
                        <span class="text-emerald-700 font-semibold">{{ $penugasan->selesai_at->format('d M Y, H:i') }} WIB</span>
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>

<!-- Modal Tolak Penugasan -->
<div id="modalTolakPenugasan" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl mx-4">
        <h3 class="text-base font-bold text-gray-900">Konfirmasi Penolakan Penugasan</h3>
        <p class="text-xs text-gray-500 mt-1">
            Jika kasus ini berada di luar kapasitas, yurisdiksi, atau wilayah cakupan instansi Anda, silakan berikan alasan yang jelas agar Admin dapat meneruskannya ke instansi yang lebih tepat.
        </p>

        <form action="{{ route('instansi.laporan.tolak', $penugasan->id) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Penolakan <span class="text-rose-500">*</span></label>
                <textarea name="alasan_tolak" rows="3" required minlength="10" 
                          placeholder="Jelaskan alasan penolakan (mis. Lokasi kejadian berada di luar yurisdiksi wilayah kami)..."
                          class="w-full text-xs rounded-xl border-gray-200 focus:border-rose-500 focus:ring focus:ring-rose-100 p-2.5"></textarea>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-2">
                <button type="button" 
                        onclick="document.getElementById('modalTolakPenugasan').classList.add('hidden')"
                        class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition">
                    Tolak Penugasan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tandai Selesai -->
<div id="modalTandaiSelesai" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl mx-4">
        <h3 class="text-base font-bold text-gray-900">Tandai Penanganan Kasus Selesai</h3>
        <p class="text-xs text-gray-500 mt-1">
            Setelah ditandai selesai, laporan akan dikirim ke antrean verifikasi Admin. Pastikan berkas bukti penanganan yang diunggah sudah lengkap dan akurat.
        </p>

        <form action="{{ route('instansi.laporan.tandai-selesai', $penugasan->id) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Kesimpulan / Hasil Penanganan (Opsional)</label>
                <textarea name="catatan_final" rows="3" 
                          placeholder="Ringkasan hasil akhir penanganan kasus..."
                          class="w-full text-xs rounded-xl border-gray-200 focus:border-[#643B62] focus:ring focus:ring-purple-100 p-2.5">{{ old('catatan_final', $penugasan->catatan_instansi) }}</textarea>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-2">
                <button type="button" 
                        onclick="document.getElementById('modalTandaiSelesai').classList.add('hidden')"
                        class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">
                    Ya, Tandai Selesai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
