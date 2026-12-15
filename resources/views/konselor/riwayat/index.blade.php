@extends('layouts.konselor')

@section('konselor-content')
<div class="space-y-8 max-w-7xl mx-auto py-6">

    {{-- 1. HEADER & TOMBOL KEMBALI --}}
    <div class="space-y-3">
        <a href="{{ route('konselor.dashboard') }}" 
           class="inline-flex items-center gap-2 text-xs font-semibold text-mauve-dark hover:text-plum transition group">
            <span>Kembali ke Beranda Dashboard</span>
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-plum">Riwayat Sesi Konsultasi</h1>
                <p class="text-xs sm:text-sm text-muted mt-1">Daftar seluruh sesi konsultasi yang terjadwal, sedang berlangsung, maupun telah selesai.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-soft text-mauve-dark border border-line">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg> Privasi Klien Terlindungi (Alias)
                </span>
            </div>
        </div>
    </div>

    {{-- 2. 4 KARTU RINGKASAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Card 1: Total Sesi --}}
        <div class="bg-white rounded-2xl p-6 border border-line flex items-center justify-between">
            <div>
                <span class="text-3xl font-serif font-bold text-plum">{{ $ringkasan['total'] }}</span>
                <p class="text-xs text-muted mt-1">Total sesi</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center font-bold text-xl">
                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
            </div>
        </div>

        {{-- Card 2: Akan Datang --}}
        <div class="bg-white rounded-2xl p-6 border border-line flex items-center justify-between">
            <div>
                <span class="text-3xl font-serif font-bold text-plum">{{ $ringkasan['akan_datang'] }}</span>
                <p class="text-xs text-muted mt-1">Sesi akan datang</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center font-bold text-xl">
                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </div>
        </div>

        {{-- Card 3: Selesai --}}
        <div class="bg-white rounded-2xl p-6 border border-line flex items-center justify-between">
            <div>
                <span class="text-3xl font-serif font-bold text-plum">{{ $ringkasan['selesai'] }}</span>
                <p class="text-xs text-muted mt-1">Sesi selesai</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center font-bold text-xl">
                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            </div>
        </div>

        {{-- Card 4: Total Pesan --}}
        <div class="bg-white rounded-2xl p-6 border border-line flex items-center justify-between">
            <div>
                <span class="text-3xl font-serif font-bold text-plum">{{ $ringkasan['total_pesan'] }}</span>
                <p class="text-xs text-muted mt-1">Total pesan terkirim</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center font-bold text-xl">
                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
        </div>
    </div>

    {{-- 3. FILTER STATUS & PENCARIAN ALIAS --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-line">
        <form method="GET" action="{{ route('konselor.riwayat') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            {{-- Search Bar --}}
            <div class="relative flex-1">
                <input type="text" 
                       name="q" 
                       value="{{ $q }}" 
                       placeholder="Cari berdasarkan alias klien..."
                       class="w-full pl-10 pr-4 py-2.5 bg-page border border-line rounded-2xl text-xs text-plum placeholder-muted focus:outline-none focus:border-mauve focus:ring-1 focus:ring-mauve transition">
                <div class="absolute left-3.5 top-3 text-muted pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            {{-- Status Filter Tabs / Buttons --}}
            <div class="flex items-center flex-wrap gap-1.5">
                @php
                    $statusOptions = [
                        ''            => 'Semua',
                        'berlangsung' => 'Berlangsung',
                        'terjadwal'   => 'Terjadwal',
                        'selesai'     => 'Selesai',
                        'batal'       => 'Batal',
                    ];
                @endphp
                @foreach($statusOptions as $val => $label)
                    <button type="submit" 
                            name="status" 
                            value="{{ $val }}"
                            class="px-3.5 py-2 rounded-full text-xs font-semibold transition {{ ($status === $val || ($val === '' && !$status)) ? 'bg-plum text-white shadow-xs' : 'bg-soft/70 text-muted hover:text-plum hover:bg-soft' }}">
                        {{ $label }}
                    </button>
                @endforeach

                @if($q || $status)
                    <a href="{{ route('konselor.riwayat') }}" 
                       class="px-3 py-2 text-xs font-semibold text-red-600 hover:text-red-700 hover:underline transition">
                        Reset Filter
                    </a>
                @endif
            </div>

        </form>
    </div>

    {{-- 4. DAFTAR KARTU SESI KONSULTASI --}}
    @if($konsultasis->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-line space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mx-auto text-2xl">
                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
            </div>
            <div class="max-w-md mx-auto">
                <h3 class="text-base font-serif font-bold text-plum">Tidak Ada Sesi Konsultasi</h3>
                <p class="text-xs text-muted mt-1">
                    @if($q || $status)
                        Tidak ditemukan sesi yang sesuai dengan filter atau kata kunci pencarian Anda.
                    @else
                        Belum ada sesi konsultasi yang terdaftar di sistem.
                    @endif
                </p>
            </div>
            @if($q || $status)
                <div>
                    <a href="{{ route('konselor.riwayat') }}" class="inline-flex items-center px-4 py-2 bg-plum text-white rounded-full text-xs font-semibold hover:bg-plum-dark transition">
                        Lihat Semua Sesi
                    </a>
                </div>
            @endif
        </div>
    @else
        <div class="space-y-4">
            @foreach($konsultasis as $sesi)
                @php
                    $clientUser = $sesi->pemesanan?->user;
                    // Privasi ketat: hanya tampilkan alias, jika kosong Klien #ID
                    $clientAlias = !empty($clientUser?->alias) ? $clientUser->alias : ('Klien #' . ($clientUser?->id ?? $sesi->id));
                    $jadwal = $sesi->pemesanan?->jadwalKonsultasi;
                    $statusEfektif = $sesi->status_efektif;
                    $isConfirmed = $sesi->pemesanan?->status === 'terkonfirmasi';
                @endphp

                <div class="bg-white rounded-2xl p-6 border border-line hover:border-mauve/40 transition space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-line/50">
                        {{-- Klien & Avatar --}}
                        <div class="flex items-start sm:items-center space-x-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center font-bold text-base flex-shrink-0">
                                {{ strtoupper(substr($clientAlias, 0, 1)) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-base font-serif font-bold text-plum">{{ $clientAlias }}</h3>
                                    <span class="text-[11px] text-muted bg-page px-2 py-0.5 rounded-md border border-line">
                                        ID Sesi #{{ $sesi->id }}
                                    </span>
                                </div>
                                <p class="text-xs text-muted mt-0.5">
                                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg> Konsultasi Chat · {{ $sesi->pesans_count }} pesan percakapan
                                </p>
                            </div>
                        </div>

                        {{-- Badges: Status Efektif & Pembayaran --}}
                        <div class="flex items-center flex-wrap gap-2">
                            {{-- Status Efektif Badge --}}
                            @if($statusEfektif === 'berlangsung')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-300 animate-pulse">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                    Sedang Berlangsung
                                </span>
                            @elseif($statusEfektif === 'selesai')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-soft text-plum border border-line">
                                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Selesai
                                </span>
                            @elseif($statusEfektif === 'batal')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg> Dibatalkan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-soft text-mauve-dark border border-line">
                                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> Terjadwal
                                </span>
                            @endif

                            {{-- Status Pembayaran Badge (Tanpa nominal pembayaran!) --}}
                            @if($isConfirmed || $sesi->pemesanan?->status_pembayaran === 'lunas')
                                <span class="inline-flex items-center px-3 py-1 rounded-xl text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Pembayaran Terkonfirmasi
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-xl text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ ucfirst(str_replace('_', ' ', $sesi->pemesanan?->status ?? 'Menunggu')) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Informasi Waktu & Tombol Aksi --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                        <div class="flex items-center space-x-2 text-xs text-muted">
                            <svg class="w-4 h-4 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>
                                {{ $jadwal ? \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('l, d F Y') : '-' }} ·
                                {{ $jadwal ? \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') . '–' . \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') . ' WIB' : '-' }}
                            </span>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div>
                            @if($statusEfektif === 'berlangsung' && $isConfirmed)
                                <a href="{{ route('konsultasi.chat', $sesi->id) }}" 
                                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-2xl text-xs font-semibold transition">
                                    <span>Masuk Chat</span>
                                    </a>
                            @elseif($statusEfektif === 'selesai')
                                <a href="{{ route('konsultasi.chat', $sesi->id) }}" 
                                   class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-page hover:bg-soft text-plum border border-line rounded-2xl text-xs font-semibold transition">
                                    <span>Lihat Percakapan</span>
                                </a>
                            @elseif($statusEfektif === 'terjadwal')
                                <a href="{{ route('konsultasi.chat', $sesi->id) }}" 
                                   class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-soft hover:bg-line text-muted hover:text-plum border border-line rounded-2xl text-xs font-semibold transition">
                                    <span>Belum dimulai</span>
                                </a>
                            @else
                                <a href="{{ route('konsultasi.chat', $sesi->id) }}" 
                                   class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-page hover:bg-soft text-muted border border-line rounded-2xl text-xs font-semibold transition">
                                    <span>Detail Sesi</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    @if ($statusEfektif === 'selesai')
                        @php
                            $errKes = $errors->getBag('kesimpulan');
                            $adaError = $errKes->any() && (int) session('kesimpulan_id') === $sesi->id;
                        @endphp
                        <div class="pt-4 border-t border-line/50 space-y-3" x-data="{ buka: {{ $adaError ? 'true' : 'false' }} }">
                            @if ((int) session('kesimpulan_ok') === $sesi->id)
                                <div class="text-xs bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-xl px-3 py-2">Kesimpulan sesi berhasil disimpan.</div>
                            @endif

                            @if ($sesi->punyaKesimpulan())
                                <div class="bg-page border border-line rounded-2xl p-4 space-y-2 text-xs text-plum">
                                    <p class="font-bold">Kesimpulan sesi</p>
                                    <p><span class="text-muted">Gambaran kondisi:</span><br>{!! nl2br(e($sesi->gambaran_kondisi)) !!}</p>
                                    <p><span class="text-muted">Kesimpulan:</span><br>{!! nl2br(e($sesi->kesimpulan)) !!}</p>
                                    <p><span class="text-muted">Saran tindak lanjut:</span><br>{!! nl2br(e($sesi->saran_tindak_lanjut)) !!}</p>
                                    <p><span class="text-muted">Rujukan:</span> {{ \App\Models\Konsultasi::RUJUKAN[$sesi->rujukan] ?? '-' }}</p>
                                </div>
                            @endif

                            <button type="button" @click="buka = !buka"
                                    class="inline-flex items-center px-4 py-2 bg-plum hover:bg-plum-dark text-white rounded-2xl text-xs font-semibold transition">
                                {{ $sesi->punyaKesimpulan() ? 'Ubah Kesimpulan' : 'Tulis Kesimpulan' }}
                            </button>

                            <form method="POST" action="{{ route('konselor.riwayat.kesimpulan', $sesi->id) }}" x-show="buka" style="display: none;" class="space-y-3 bg-white border border-line rounded-2xl p-4">
                                @csrf
                                <p class="text-[11px] text-muted">Catatan ini bukan diagnosis medis. Tulis gambaran umum dan saran pendampingan untuk klien.</p>

                                @if ($adaError)
                                    <div class="text-xs bg-rose-50 text-rose-700 border border-rose-200 rounded-xl px-3 py-2">
                                        @foreach ($errKes->all() as $pesan)
                                            <p>{{ $pesan }}</p>
                                        @endforeach
                                    </div>
                                @endif

                                <div>
                                    <label class="block text-xs font-semibold text-plum mb-1">Gambaran kondisi klien</label>
                                    <textarea name="gambaran_kondisi" rows="2" required maxlength="2000"
                                              class="w-full rounded-xl border border-line bg-page px-3 py-2 text-xs text-plum focus:border-mauve focus:ring-mauve">{{ old('gambaran_kondisi', $sesi->gambaran_kondisi) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-plum mb-1">Kesimpulan sesi</label>
                                    <textarea name="kesimpulan" rows="3" required maxlength="3000"
                                              class="w-full rounded-xl border border-line bg-page px-3 py-2 text-xs text-plum focus:border-mauve focus:ring-mauve">{{ old('kesimpulan', $sesi->kesimpulan) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-plum mb-1">Saran tindak lanjut (yang perlu dilakukan klien)</label>
                                    <textarea name="saran_tindak_lanjut" rows="3" required maxlength="3000"
                                              class="w-full rounded-xl border border-line bg-page px-3 py-2 text-xs text-plum focus:border-mauve focus:ring-mauve">{{ old('saran_tindak_lanjut', $sesi->saran_tindak_lanjut) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-plum mb-1">Perlu rujukan?</label>
                                    <select name="rujukan" required class="w-full rounded-xl border border-line bg-page px-3 py-2 text-xs text-plum focus:border-mauve focus:ring-mauve">
                                        @foreach (\App\Models\Konsultasi::RUJUKAN as $nilai => $label)
                                            <option value="{{ $nilai }}" @selected(old('rujukan', $sesi->rujukan ?? 'tidak_perlu') === $nilai)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="px-5 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-2xl text-xs font-semibold transition">Simpan Kesimpulan</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
