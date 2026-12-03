@extends('layouts.pengguna')

@section('pengguna-content')
@php
    $langkah    = \App\Models\Laporan::LANGKAH;
    $statusNormalized = match ($laporan->status) {
        'diterima_instansi', 'diteruskan_ke_lembaga' => 'diteruskan',
        'diproses', 'menunggu_verifikasi' => 'ditangani',
        default => $laporan->status,
    };
    $idx        = array_search($statusNormalized, $langkah, true);
    $ditutup    = in_array($laporan->status, ['ditutup', 'ditolak'], true);
    $tanggapans = $laporan->tanggapanLaporans;

    $titik = [
        'diterima'              => 'bg-sky-500',
        'diverifikasi'          => 'bg-indigo-500',
        'diproses'              => 'bg-amber-500',
        'diteruskan_ke_lembaga' => 'bg-violet-500',
        'diteruskan'            => 'bg-plum',
        'diterima_instansi'     => 'bg-blue-500',
        'ditangani'             => 'bg-indigo-500',
        'menunggu_verifikasi'   => 'bg-amber-500',
        'selesai'               => 'bg-emerald-500',
        'ditolak'               => 'bg-rose-500',
        'ditutup'               => 'bg-muted',
    ];

    $ikonCentang = '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';

    $ikonFile = function ($tipe) {
        $tipe = strtolower((string) $tipe);
        if (str_contains($tipe, 'image'))  return '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21"/></svg>';
        if (str_contains($tipe, 'pdf'))    return '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4M10 9H8M16 13H8M16 17H8"/></svg>';
        if (str_contains($tipe, 'audio'))  return '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>';
        if (str_contains($tipe, 'video'))  return '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>';
        return '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>';
    };
@endphp

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <a href="{{ route('pelaporan.riwayat') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition group">
        <span>Kembali ke Riwayat Laporan</span>
    </a>

    @if (session('success'))
        <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-5 py-4 text-xs leading-relaxed">
            <span class="text-base"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg></span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Banner kode pelacakan + stepper --}}
    <div class="relative overflow-hidden bg-plum rounded-2xl p-6 sm:p-8 text-white">
        <div class="relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <p class="text-[11px] tracking-wide text-soft/80">Kode Pelacakan</p>
                    <div class="flex flex-wrap items-center gap-3 mt-1">
                        <h1 id="kode" class="text-3xl font-bold font-mono">{{ $laporan->kode_pelacakan }}</h1>
                        <button type="button" id="salin"
                                class="px-3 py-1.5 text-[11px] font-semibold bg-white/10 hover:bg-white/20 border border-white/30 rounded-xl text-white transition">
                            Salin
                        </button>
                    </div>
                    <p class="text-xs text-soft/80 mt-2">
                        {{ $laporan->jenisKasusLabel() }} &middot; Dikirim {{ $laporan->created_at?->translatedFormat('d F Y, H:i') }}
                    </p>
                </div>
                <div class="flex-shrink-0">
                    @include('pelaporan._badge', ['status' => $laporan->status])
                </div>
            </div>

            {{-- Stepper --}}
            @if ($ditutup)
                <div class="mt-6 bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-xs text-white">
                    Laporan ini telah <strong>ditutup</strong>. Lihat tanggapan di bawah untuk keterangannya.
                </div>
            @else
                <ol class="mt-8 grid grid-cols-5">
                    @foreach ($langkah as $i => $s)
                        @php
                            $sudah      = $idx !== false && $i <= $idx;
                            $sekarang   = $idx !== false && $i === $idx;
                            $garisKiri  = $idx !== false && $i <= $idx;
                            $garisKanan = $idx !== false && $i < $idx;
                        @endphp
                        <li class="relative text-center">
                            @if (!$loop->first)
                                <span class="absolute top-5 right-1/2 w-1/2 h-0.5 {{ $garisKiri ? 'bg-white' : 'bg-white/25' }}"></span>
                            @endif
                            @if (!$loop->last)
                                <span class="absolute top-5 left-1/2 w-1/2 h-0.5 {{ $garisKanan ? 'bg-white' : 'bg-white/25' }}"></span>
                            @endif

                            <div class="relative mx-auto w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold border-2
                                {{ $sudah ? 'bg-white text-plum border-white' : 'bg-plum text-white/60 border-white/30' }}
                                {{ $sekarang ? 'ring-4 ring-white/30 animate-pulse' : '' }}">
                                {!! $sudah ? $ikonCentang : $i + 1 !!}
                            </div>
                            <p class="mt-2 text-[11px] sm:text-[11px] leading-tight {{ $sudah ? 'font-semibold text-white' : 'text-white/60' }}">
                                {{ \App\Models\Laporan::labelStatus($s) }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>

    {{-- Detail laporan --}}
    <div class="bg-white border border-line rounded-2xl p-6 space-y-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-soft text-mauve-dark flex items-center justify-center text-lg"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4M10 9H8M16 13H8M16 17H8"/></svg></div>
            <h2 class="text-lg font-serif font-bold text-plum">Detail Laporan</h2>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div class="bg-page border border-line rounded-xl p-4">
                <dt class="text-muted">Mode pelaporan</dt>
                <dd class="font-semibold text-plum mt-1">{{ $laporan->anonim ? 'Anonim' : 'Dengan nama' }}</dd>
            </div>
            <div class="bg-page border border-line rounded-xl p-4">
                <dt class="text-muted">Waktu kejadian</dt>
                <dd class="font-semibold text-plum mt-1">
                    {{ $laporan->waktu_kejadian?->translatedFormat('d F Y, H:i') ?? '-' }}
                </dd>
            </div>
            <div class="bg-page border border-line rounded-xl p-4">
                <dt class="text-muted">Lokasi kejadian</dt>
                <dd class="font-semibold text-plum mt-1">{{ $laporan->lokasi_lengkap }}</dd>
            </div>
        </dl>

        <div>
            <p class="text-xs text-muted mb-2">Kronologi</p>
            <div class="border-l-4 border-mauve/40 pl-4">
                <p class="text-sm text-plum leading-relaxed whitespace-pre-line">{{ $laporan->kronologi }}</p>
            </div>
        </div>

        @if ($laporan->anonim)
            <div class="flex items-start gap-3 text-[11px] text-muted bg-page border border-line rounded-xl px-4 py-3 leading-relaxed">
                <span class="text-base"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                <span>Laporan ini dikirim secara anonim. Identitas Anda tidak ditampilkan kepada admin. Laporan tetap tertaut ke akun Anda agar Anda bisa memantau statusnya.</span>
            </div>
        @endif
    </div>

    {{-- Bukti --}}
    <div class="bg-white border border-line rounded-2xl p-6">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg></div>
            <h2 class="text-lg font-serif font-bold text-plum">Bukti Terlampir</h2>
        </div>

        @forelse ($laporan->buktiLaporans as $b)
            <div class="flex items-center justify-between gap-3 py-3 {{ !$loop->last ? 'border-b border-line' : '' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-page border border-line flex items-center justify-center text-lg flex-shrink-0">
                        {!! $ikonFile($b->tipe_file) !!}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-plum truncate">{{ $b->nama_file }}</p>
                        <p class="text-[11px] text-muted">{{ number_format($b->ukuran_file / 1024, 1) }} KB &middot; {{ $b->tipe_file }}</p>
                    </div>
                </div>
                <a href="{{ route('pelaporan.bukti', $b->id) }}"
                   class="flex-shrink-0 px-4 py-2 bg-plum hover:bg-plum-dark text-white rounded-xl text-xs font-semibold transition">
                    Unduh
                </a>
            </div>
        @empty
            <p class="text-xs text-muted font-light bg-page border border-line rounded-xl px-4 py-3">
                Tidak ada bukti yang dilampirkan.
            </p>
        @endforelse
    </div>

    {{-- Timeline --}}
    <div class="bg-white border border-line rounded-2xl p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-violet-100 text-violet-700 flex items-center justify-center text-lg"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
            <h2 class="text-lg font-serif font-bold text-plum">Perkembangan dan Tanggapan</h2>
        </div>

        <ol class="relative border-l-2 border-line ml-3 space-y-6">
            <li class="ml-6">
                <span class="absolute -left-[9px] w-4 h-4 rounded-full bg-sky-500 border-2 border-white shadow"></span>
                <div class="bg-page border border-line rounded-xl p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-plum">Laporan diterima</p>
                        <p class="text-[11px] text-muted">{{ $laporan->created_at?->translatedFormat('d F Y, H:i') }}</p>
                    </div>
                    <p class="text-xs text-muted mt-1">Laporan Anda sudah masuk ke sistem dan menunggu verifikasi.</p>
                </div>
            </li>

            @foreach ($tanggapans as $t)
                <li class="ml-6">
                    <span class="absolute -left-[9px] w-4 h-4 rounded-full {{ $titik[$t->status_laporan_saat_itu] ?? 'bg-plum' }} border-2 border-white shadow"></span>
                    <div class="bg-white border border-line rounded-xl p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold text-plum">Tim Ruang Puan</p>
                                @include('pelaporan._badge', ['status' => $t->status_laporan_saat_itu])
                            </div>
                            <p class="text-[11px] text-muted">{{ $t->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</p>
                        </div>
                        <p class="text-sm text-plum mt-2 leading-relaxed whitespace-pre-line">{{ $t->isi_tanggapan }}</p>
                    </div>
                </li>
            @endforeach
        </ol>

        @if ($tanggapans->isEmpty())
            <p class="text-xs text-muted font-light mt-5 bg-page border border-line rounded-xl px-4 py-3">
                Belum ada tanggapan dari admin. Status akan diperbarui di halaman ini.
            </p>
        @endif
    </div>

    {{-- Aksi cepat --}}
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('pelaporan.cek') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-soft border border-line text-plum rounded-full text-xs font-semibold transition">
            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg> Cek Kode Lain
        </a>
        <a href="{{ route('pelaporan.riwayat') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition">
            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg> Semua Laporan Saya
        </a>
    </div>

</section>

<script>
    document.getElementById('salin')?.addEventListener('click', function () {
        const kode = document.getElementById('kode').textContent.trim();
        const tombol = this;
        navigator.clipboard.writeText(kode).then(() => {
            tombol.textContent = 'Tersalin ';
            setTimeout(() => tombol.textContent = 'Salin', 1500);
        });
    });
</script>
@endsection