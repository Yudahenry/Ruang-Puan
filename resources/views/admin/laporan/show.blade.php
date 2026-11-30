@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto pb-16">

    {{-- Header & Tombol Navigasi --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.laporan.index') }}" class="text-xs font-semibold text-purple-700 hover:text-purple-900 transition flex items-center gap-1">
                    <span>&larr;</span> Kembali ke Daftar Laporan
                </a>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold font-serif text-[#3E293F]">Laporan #{{ $laporan->kode_pelacakan }}</h1>
                @include('pelaporan._badge', ['status' => $laporan->status])
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Kategori: <span class="font-semibold text-gray-700">{{ $laporan->jenisKasusLabel() }}</span> &bull; 
                Dibuat: {{ $laporan->created_at?->translatedFormat('d F Y, H:i') }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-xs text-gray-500">ID Laporan: <strong class="text-gray-800 font-mono">#{{ $laporan->id }}</strong></span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- KOLOM KIRI (LEBAR ~ 8 COLS): DETAIL KASUS, BUKTI AWAL & BUKTI INSTANSI --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- 1. INFORMASI UTAMA KASUS & LOKASI TERSTRUKTUR --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs p-6 space-y-5">
                <div class="flex items-center justify-between border-b pb-3">
                    <h2 class="text-sm font-bold font-serif text-[#3E293F] uppercase tracking-wider flex items-center gap-2">
                        <span>📋</span> Informasi Kasus & Lokasi Terstruktur
                    </h2>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $laporan->anonim ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $laporan->anonim ? '🕶️ Laporan Anonim' : '👤 Terbuka' }}
                    </span>
                </div>

                {{-- Detail Pelapor & Tanggal --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                        <span class="text-gray-500 block mb-0.5">Identitas Pelapor:</span>
                        @if($laporan->anonim)
                            <p class="font-bold text-gray-700">Anonim Terlindungi</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">Identitas kontak dirahasiakan oleh sistem.</p>
                        @else
                            <p class="font-bold text-gray-800">{{ $laporan->user?->nama ?: 'Pengguna' }}</p>
                            <p class="text-[11px] text-gray-600 mt-0.5">Email: {{ $laporan->user?->email ?: '-' }}</p>
                            @if($laporan->user?->no_hp)
                                <p class="text-[11px] text-gray-600">No. HP: {{ $laporan->user->no_hp }}</p>
                            @endif
                        @endif
                    </div>

                    <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                        <span class="text-gray-500 block mb-0.5">Waktu Kejadian:</span>
                        <p class="font-bold text-gray-800">
                            {{ $laporan->waktu_kejadian?->translatedFormat('d F Y, H:i') ?: 'Tidak disebutkan pasti' }}
                        </p>
                        <span class="text-[11px] text-gray-500 block mt-1">Ditangani Admin: <strong>{{ $laporan->admin?->user?->nama ?: 'Belum ditugaskan' }}</strong></span>
                    </div>
                </div>

                {{-- Lokasi Terstruktur --}}
                <div class="bg-purple-50/50 p-4 rounded-xl border border-purple-100/80 text-xs space-y-2">
                    <div class="flex items-center gap-2 text-purple-900 font-bold">
                        <svg class="w-4 h-4 text-purple-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Wilayah & Lokasi Kejadian</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                        <div>
                            <span class="text-gray-500 block text-[11px]">Provinsi:</span>
                            <span class="font-semibold text-gray-800">{{ $laporan->provinsi?->nama ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-[11px]">Kota / Kabupaten:</span>
                            <span class="font-semibold text-gray-800">{{ $laporan->kota?->nama ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-[11px]">Kecamatan:</span>
                            <span class="font-semibold text-gray-800">{{ $laporan->kecamatan?->nama ?: '-' }}</span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-purple-100">
                        <span class="text-gray-500 block text-[11px]">Alamat Detail / Tempat Spesifik:</span>
                        <p class="font-medium text-gray-800 mt-0.5 leading-relaxed">
                            {{ $laporan->alamat_detail ?: ($laporan->lokasi_kejadian ?: 'Lokasi tidak disebutkan secara spesifik.') }}
                        </p>
                    </div>
                </div>

                {{-- Kronologi Kejadian --}}
                <div class="space-y-1.5 text-xs">
                    <span class="font-bold text-gray-700 uppercase tracking-wider block">Kronologi Kejadian:</span>
                    <div class="p-4 bg-gray-50 rounded-xl text-gray-800 whitespace-pre-line border border-gray-200 leading-relaxed font-sans">
                        {{ $laporan->kronologi }}
                    </div>
                </div>

                {{-- Berkas Bukti Awal Pelapor --}}
                <div class="space-y-2 text-xs pt-2">
                    <span class="font-bold text-gray-700 uppercase tracking-wider block">Berkas Bukti Awal dari Pelapor ({{ $laporan->buktiLaporans->count() }}):</span>
                    @if($laporan->buktiLaporans->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($laporan->buktiLaporans as $bukti)
                                <div class="flex items-center justify-between p-3 rounded-xl border border-gray-200 bg-gray-50 text-xs">
                                    <div class="truncate max-w-[200px]">
                                        <p class="font-medium text-gray-800 truncate">{{ $bukti->nama_file }}</p>
                                        <p class="text-[10px] text-gray-400">{{ round($bukti->ukuran_file / 1024, 1) }} KB</p>
                                    </div>
                                    <a href="{{ route('pelaporan.bukti', $bukti->id) }}" target="_blank"
                                       class="px-3 py-1.5 bg-[#643B62] text-white rounded-lg text-xs font-semibold hover:bg-[#51294F] transition">
                                        Unduh
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic">Pelapor tidak melampirkan berkas bukti awal.</p>
                    @endif
                </div>
            </div>

            {{-- 2. PANEL BUKTI PENANGANAN DARI INSTANSI (TAHAP 4C) --}}
            @php
                $semuaBuktiPenanganan = $laporan->penugasans->flatMap->buktiPenanganans;
            @endphp
            <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs p-6 space-y-5">
                <div class="flex items-center justify-between border-b pb-3">
                    <h2 class="text-sm font-bold font-serif text-[#3E293F] uppercase tracking-wider flex items-center gap-2">
                        <span>📸</span> Bukti Penanganan di Lapangan dari Instansi
                    </h2>
                    <span class="text-xs font-semibold text-gray-500">
                        Total: {{ $semuaBuktiPenanganan->count() }} berkas
                    </span>
                </div>

                @if($semuaBuktiPenanganan->isNotEmpty())
                    {{-- Galeri Foto & Dokumen --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 text-xs">
                        @foreach($semuaBuktiPenanganan as $b)
                            <div class="p-3 border rounded-xl bg-gray-50/70 space-y-2 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $b->statusBadge() }}">
                                            {{ ucfirst($b->status_verifikasi) }}
                                        </span>
                                        <span class="text-[10px] text-gray-400">{{ $b->created_at?->format('d M H:i') }}</span>
                                    </div>

                                    @if($b->isImage())
                                        <div class="w-full h-32 rounded-lg bg-gray-200 overflow-hidden mb-2 relative group">
                                            <a href="{{ route('admin.laporan.bukti-penanganan', $b->id) }}" target="_blank">
                                                <img src="{{ route('admin.laporan.bukti-penanganan', $b->id) }}" alt="{{ $b->nama_asli }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                            </a>
                                        </div>
                                    @else
                                        <div class="w-full h-24 rounded-lg bg-purple-50 flex items-center justify-center text-purple-700 font-bold text-xs mb-2 border border-purple-100">
                                            📄 Dokumen PDF
                                        </div>
                                    @endif

                                    <p class="font-bold text-gray-800 truncate" title="{{ $b->nama_asli }}">{{ $b->nama_asli }}</p>
                                    @if($b->keterangan)
                                        <p class="text-[11px] text-gray-600 mt-0.5 leading-snug">{{ $b->keterangan }}</p>
                                    @endif
                                    @if($b->catatan_admin)
                                        <p class="text-[10px] text-rose-600 mt-1 bg-rose-50 p-1.5 rounded-lg border border-rose-100">
                                            Catatan Admin: {{ $b->catatan_admin }}
                                        </p>
                                    @endif
                                </div>

                                <div class="pt-2 border-t mt-2 flex items-center justify-between">
                                    <span class="text-[10px] text-gray-400">Instansi: {{ $b->penugasan?->instansi?->nama }}</span>
                                    <a href="{{ route('admin.laporan.bukti-penanganan', $b->id) }}" target="_blank"
                                       class="text-xs font-semibold text-purple-700 hover:text-purple-900 underline">
                                        Lihat
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-6 text-center text-gray-400 text-xs">
                        <p>Belum ada berkas bukti penanganan yang diunggah oleh pihak instansi.</p>
                    </div>
                @endif

                {{-- FORM VERIFIKASI BUKTI OLEH ADMIN (JIKA STATUS MENUNGGU_VERIFIKASI) --}}
                @if($penugasanAktif && $penugasanAktif->status === 'menunggu_verifikasi')
                    <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-5 space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="text-xl">⚠️</span>
                            <div>
                                <h3 class="font-bold text-sm text-amber-900">Pemeriksaan Bukti Penanganan Kasus</h3>
                                <p class="text-xs text-amber-800 mt-0.5">
                                    Instansi <strong>{{ $penugasanAktif->instansi->nama }}</strong> telah menandai kasus ini selesai dan melampirkan berkas bukti di atas. 
                                    Silakan periksa apakah bukti penanganan sudah memadai untuk menutup kasus.
                                </p>
                                @if($penugasanAktif->catatan_instansi)
                                    <div class="mt-2 text-xs bg-white p-3 rounded-xl border border-amber-200 text-gray-700">
                                        <span class="font-semibold text-gray-900">Catatan dari Instansi:</span>
                                        <p class="mt-0.5">{{ $penugasanAktif->catatan_instansi }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            {{-- Tombol Setujui --}}
                            <form action="{{ route('admin.laporan.setujui-bukti', $penugasanAktif->id) }}" method="POST" class="space-y-3 bg-white p-4 rounded-xl border border-emerald-200">
                                @csrf
                                <h4 class="font-bold text-xs text-emerald-800">1. Setujui Penyelesaian</h4>
                                <input type="text" name="catatan" placeholder="Catatan persetujuan admin (opsional)..."
                                       class="w-full text-xs rounded-xl border border-gray-300 p-2 focus:border-emerald-600 focus:outline-none">
                                <button type="submit" 
                                        onclick="return confirm('Setujui bukti penanganan? Status laporan akan resmi diubah menjadi SELESAI.');"
                                        class="w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                                    ✓ Setujui & Tandai Laporan Selesai
                                </button>
                            </form>

                            {{-- Tombol Tolak Bukti --}}
                            <form action="{{ route('admin.laporan.tolak-bukti', $penugasanAktif->id) }}" method="POST" class="space-y-3 bg-white p-4 rounded-xl border border-rose-200">
                                @csrf
                                <h4 class="font-bold text-xs text-rose-800">2. Tolak Bukti / Minta Tindak Lanjut</h4>
                                <textarea name="catatan" required rows="2" placeholder="Tuliskan alasan penolakan & instruksi perbaikan untuk instansi (wajib)..."
                                          class="w-full text-xs rounded-xl border border-gray-300 p-2 focus:border-rose-600 focus:outline-none"></textarea>
                                <button type="submit" 
                                        onclick="return confirm('Tolak bukti penanganan? Penugasan akan dikembalikan ke status Sedang Ditangani.');"
                                        class="w-full px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                                    ✕ Tolak Bukti & Kembalikan ke Ditangani
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            {{-- 3. RIWAYAT TANGGAPAN & TIMELINE --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs p-6 space-y-4">
                <h2 class="text-sm font-bold font-serif text-[#3E293F] uppercase tracking-wider flex items-center gap-2 border-b pb-3">
                    <span>⏱️</span> Riwayat Tanggapan & Tindak Lanjut
                </h2>

                <div class="space-y-3 text-xs">
                    @forelse($laporan->tanggapanLaporans as $tanggapan)
                        <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-100 space-y-1">
                            <div class="flex items-center justify-between text-[11px] text-gray-500">
                                <span class="font-bold text-[#643B62]">{{ $tanggapan->admin?->user?->nama ?: 'Admin Sistem' }}</span>
                                <span>{{ $tanggapan->created_at?->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="text-gray-800 leading-relaxed">{{ $tanggapan->isi_tanggapan }}</p>
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] bg-purple-50 text-purple-700 font-medium">
                                Status saat itu: {{ \App\Models\Laporan::labelStatus($tanggapan->status_laporan_saat_itu) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic">Belum ada catatan tindak lanjut.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN (LEBAR ~ 4 COLS): PANEL TERUSKAN KE INSTANSI & STATUS --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- STATUS SAAT INI --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs p-5 space-y-3">
                <span class="text-xs text-gray-500 font-semibold uppercase tracking-wider block">Status Laporan:</span>
                <div class="flex items-center gap-2">
                    @include('pelaporan._badge', ['status' => $laporan->status])
                </div>

                {{-- Aksi Verifikasi Awal jika masih berstatus 'diterima' --}}
                @if($laporan->status === 'diterima')
                    <div class="pt-3 border-t">
                        <form action="{{ route('admin.laporan.verifikasi-awal', $laporan->id) }}" method="POST" class="space-y-2">
                            @csrf
                            <input type="text" name="catatan" placeholder="Catatan verifikasi (opsional)..."
                                   class="w-full text-xs rounded-xl border border-gray-300 p-2 focus:border-[#643B62] focus:outline-none">
                            <button type="submit" class="w-full px-4 py-2 bg-[#643B62] hover:bg-[#51294F] text-white rounded-xl text-xs font-semibold transition">
                                ✓ Verifikasi Laporan Masuk
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- PANEL REKOMENDASI & TERUSKAN KE INSTANSI (TAHAP 4B) --}}
            @if(!in_array($laporan->status, ['selesai', 'ditutup'], true))
                <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs p-5 space-y-4">
                    <div class="border-b pb-2">
                        <h3 class="font-bold font-serif text-sm text-[#3E293F]">Teruskan ke Instansi Mitra</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Sistem secara otomatis mendeteksi instansi aktif di wilayah kejadian.</p>
                    </div>

                    {{-- Peringatan jika tidak ada instansi yang cocok --}}
                    @if($rekomendasiInstansis->isEmpty())
                        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900 flex items-start gap-2">
                            <span class="text-base shrink-0">⚠️</span>
                            <div>
                                <p class="font-bold">Belum ada instansi untuk wilayah ini</p>
                                <p class="text-[11px] mt-0.5 text-amber-800">
                                    Tidak ada instansi aktif dengan cakupan {{ $laporan->kecamatan?->nama ?: $laporan->kota?->nama ?: 'wilayah ini' }}. Laporan tetap berada dalam penanganan Admin atau Anda dapat memilih instansi mitra lainnya secara manual.
                                </p>
                            </div>
                        </div>
                    @else
                        {{-- Daftar Rekomendasi Otomatis --}}
                        <div class="space-y-2 text-xs">
                            <span class="font-bold text-gray-700 text-[11px] uppercase tracking-wider block">Rekomendasi Otomatis Terdekat:</span>
                            @foreach($rekomendasiInstansis as $rec)
                                <div class="p-2.5 rounded-xl border border-purple-200 bg-purple-50/50 flex items-center justify-between">
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#3E293F] truncate">{{ $rec->nama }}</p>
                                        <span class="text-[10px] text-purple-700 font-semibold">{{ $rec->tingkat_rekomendasi }}</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-white text-[10px] font-semibold text-[#643B62] border border-purple-200 whitespace-nowrap">
                                        {{ $rec->jenisLabel() }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Form Teruskan ke Instansi --}}
                    <form action="{{ route('admin.laporan.teruskan', $laporan->id) }}" method="POST" class="space-y-3 text-xs pt-2">
                        @csrf
                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Pilih Instansi Mitra: <span class="text-rose-500">*</span></label>
                            <select name="instansi_id" required class="w-full rounded-xl border border-gray-300 p-2.5 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] focus:outline-none">
                                <option value="">-- Pilih Instansi Tujuan --</option>
                                @if($rekomendasiInstansis->isNotEmpty())
                                    <optgroup label="🌟 Rekomendasi Sesuai Wilayah">
                                        @foreach($rekomendasiInstansis as $instansi)
                                            <option value="{{ $instansi->id }}">{{ $instansi->nama }} ({{ $instansi->tingkat_rekomendasi }})</option>
                                        @endforeach
                                    </optgroup>
                                @endif

                                @if($instansiLainnya->isNotEmpty())
                                    <optgroup label="🏛️ Instansi Aktif Lainnya">
                                        @foreach($instansiLainnya as $instansi)
                                            <option value="{{ $instansi->id }}">{{ $instansi->nama }} ({{ $instansi->jenisLabel() }})</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Batas Waktu Respons (Jam):</label>
                            <input type="number" name="batas_respons_jam" value="{{ config('instansi.batas_respons_jam', 48) }}" min="1" max="168"
                                   class="w-full rounded-xl border border-gray-300 p-2 focus:border-[#643B62] focus:outline-none">
                            <span class="text-[10px] text-gray-400 mt-0.5 block">Default 48 jam sesuai SOP koordinasi rujukan.</span>
                        </div>

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Catatan / Instruksi Tambahan (Opsional):</label>
                            <textarea name="catatan" rows="2" placeholder="Instruksi khusus dari Admin untuk pihak instansi..."
                                      class="w-full rounded-xl border border-gray-300 p-2 focus:border-[#643B62] focus:outline-none"></textarea>
                        </div>

                        <button type="submit" 
                                onclick="return confirm('Teruskan laporan ini ke instansi terpilih? Status laporan akan diubah menjadi Diteruskan.');"
                                class="w-full px-4 py-2.5 bg-[#643B62] hover:bg-[#51294F] text-white rounded-xl font-semibold shadow-sm transition">
                            &rarr; Teruskan ke Instansi Terpilih
                        </button>
                    </form>
                </div>
            @endif

            {{-- PANEL INFORMASI PENUGASAN AKTIF --}}
            @if($penugasanAktif)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs p-5 space-y-3 text-xs">
                    <span class="font-bold text-gray-700 text-[11px] uppercase tracking-wider block border-b pb-2">Status Penugasan Terakhir:</span>

                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Instansi:</span>
                            <span class="font-bold text-gray-900">{{ $penugasanAktif->instansi->nama }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Status Penugasan:</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $penugasanAktif->badgeClasses() }}">
                                {{ $penugasanAktif->statusLabel() }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Batas Waktu:</span>
                            <span class="font-mono text-gray-800 {{ $penugasanAktif->isLewatBatas() ? 'text-rose-600 font-bold' : '' }}">
                                {{ $penugasanAktif->batas_respons_at?->format('d M H:i') ?: '-' }}
                            </span>
                        </div>
                        @if($penugasanAktif->sisaWaktuRespons())
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-gray-500">Sisa Waktu:</span>
                                <span class="{{ $penugasanAktif->isLewatBatas() ? 'text-rose-600 font-bold' : 'text-purple-700 font-semibold' }}">
                                    {{ $penugasanAktif->sisaWaktuRespons() }}
                                </span>
                            </div>
                        @endif

                        @if($penugasanAktif->alasan_tolak)
                            <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-xl mt-2 text-rose-800">
                                <span class="font-bold block text-[11px]">Alasan Penolakan Instansi:</span>
                                <p class="mt-0.5">{{ $penugasanAktif->alasan_tolak }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
