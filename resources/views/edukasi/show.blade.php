@extends('layouts.pengguna')

@section('pengguna-content')
@php
    $kategoriNama = $materi->kategoriEdukasi->nama_kategori ?? 'Edukasi';
    $jenisKonten = $materi->jenis_konten ?? 'Artikel';
    $tanggalTampil = !empty($materi->tanggal_posting)
        ? \Carbon\Carbon::parse($materi->tanggal_posting)->locale('id')->translatedFormat('l, d F Y')
        : (!empty($materi->created_at) ? $materi->created_at->locale('id')->translatedFormat('l, d F Y') : now()->locale('id')->translatedFormat('l, d F Y'));

    $teksPolos = trim(strip_tags((string) ($materi->isi ?? '')));
    $jumlahKata = $teksPolos !== '' ? str_word_count($teksPolos) : 0;
    $menitBaca = max(1, (int) ceil($jumlahKata / 180));

    $rawLampiran = trim((string) ($materi->file_url ?? ''));
    $lampiranUrl = null;
    if ($rawLampiran !== '') {
        if (preg_match('/^https?:\/\//i', $rawLampiran)) {
            $lampiranUrl = $rawLampiran;
        } elseif (\Illuminate\Support\Str::startsWith($rawLampiran, ['/'])) {
            $lampiranUrl = url($rawLampiran);
        } else {
            $pathBersih = ltrim(preg_replace('#^(public/|storage/)#i', '', $rawLampiran), '/');
            $lampiranUrl = asset('storage/' . $pathBersih);
        }
    }

    $isImageLampiran = false;
    if ($lampiranUrl) {
        $pathLower = strtolower((string) (parse_url($lampiranUrl, PHP_URL_PATH) ?? $lampiranUrl));
        $isImageLampiran = strtolower((string) $jenisKonten) === 'infografis'
            || (bool) preg_match('/\.(jpg|jpeg|png|webp|gif|svg)(\?.*)?$/i', $pathLower);
    }
@endphp

{{-- Reading Progress Bar --}}
<div class="fixed top-0 left-0 right-0 z-40 h-1 bg-transparent pointer-events-none">
    <div id="reading-progress" class="h-full w-0 bg-gradient-to-r from-[#5A3258] via-[#7E4B7B] to-[#3E293F] transition-all duration-100"></div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

    {{-- Breadcrumb / Kembali --}}
    <div class="mb-6 flex items-center justify-between gap-4">
        <a href="{{ route('edukasi.index') }}"
           class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#643B62] hover:text-[#3E293F] bg-white hover:bg-[#F6F0F8] border border-[#DCD5DD] px-4 py-2 rounded-xl transition shadow-2xs">
            <span>&larr;</span>
            <span>Kembali ke Daftar Edukasi</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Kolom Utama Artikel (8 Kolom) --}}
        <article class="lg:col-span-8 bg-white rounded-3xl border border-[#DCD5DD] shadow-sm overflow-hidden">
            <div class="h-1.5 w-full bg-gradient-to-r from-[#3E293F] via-[#643B62] to-[#8D588A]"></div>

            <div class="p-6 sm:p-10 space-y-6">

                {{-- Badge Kategori & Jenis Konten --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3.5 py-1 rounded-full bg-[#EEE7F2] text-[#643B62] text-[11px] font-bold uppercase tracking-wider">
                        {{ $kategoriNama }}
                    </span>
                    <span class="px-3.5 py-1 rounded-full bg-[#F7F3F9] border border-[#DCD5DD] text-[#3E293F] text-[11px] font-semibold uppercase tracking-wider">
                        {{ $jenisKonten }}
                    </span>
                </div>

                {{-- Judul Materi --}}
                <h1 class="text-2xl sm:text-3xl lg:text-[36px] font-serif font-bold text-[#3E293F] leading-[1.2] tracking-tight break-words">
                    {{ $materi->judul }}
                </h1>

                {{-- Bar Penulis, Tanggal & Estimasi Baca --}}
                <div class="p-4 rounded-2xl bg-[#FCFAF8] border border-[#ECE5EE] flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#643B62] to-[#452643] text-white font-serif font-bold text-sm flex items-center justify-center flex-shrink-0 shadow-xs">
                        RP
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-xs sm:text-sm font-bold text-[#3E293F]">Tim Ruang Puan</p>
                        <p class="text-[11px] sm:text-xs text-[#746B77]">
                            {{ $tanggalTampil }} &bull; {{ $menitBaca }} menit baca
                        </p>
                    </div>
                </div>

                {{-- Isi Konten Utama --}}
                <div class="prose prose-sm sm:prose-base max-w-none text-[#3E293F] leading-[1.85] space-y-4 break-words">
                    @if(!empty($materi->isi))
                        {!! $materi->isi !!}
                    @else
                        <p class="text-[#746B77] italic">Belum ada deskripsi teks tambahan pada materi ini.</p>
                    @endif
                </div>

                {{-- Lampiran / Infografis --}}
                @if($lampiranUrl)
                    <div class="pt-4 space-y-4">
                        @if($isImageLampiran)
                            <div class="rounded-2xl border border-[#DCD5DD] bg-[#FCFAF8] p-3 sm:p-4 overflow-hidden">
                                <img src="{{ $lampiranUrl }}"
                                     alt="Lampiran {{ $materi->judul }}"
                                     id="gambar-lampiran-edukasi"
                                     class="w-full max-h-[540px] object-contain rounded-xl mx-auto bg-white">
                                <p id="pesan-lampiran-fallback" class="hidden text-center text-xs text-[#746B77] py-4">
                                    Pratinjau gambar tidak dapat ditampilkan langsung. Silakan klik tombol buka lampiran di bawah.
                                </p>
                            </div>
                        @endif

                        <div class="rounded-2xl bg-[#F8F4FA] border border-[#DCD5DD] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="space-y-0.5">
                                <p class="text-xs font-bold text-[#3E293F]">Lampiran Materi ({{ ucfirst($jenisKonten) }})</p>
                                <p class="text-[11px] text-[#746B77]">Buka file atau infografis lengkap di tab baru atau akses tautan langsung ke perangkat Anda.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <a href="{{ $lampiranUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#5A3258] hover:bg-[#3E293F] text-white text-xs font-semibold shadow-sm transition whitespace-nowrap">
                                    <span>Buka lampiran ({{ strtolower($jenisKonten) }})</span>
                                    <span>&rarr;</span>
                                </a>
                                <a href="{{ $lampiranUrl }}"
                                   download
                                   class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-full bg-white hover:bg-[#F3ECF6] text-[#3E293F] border border-[#DCD5DD] text-xs font-semibold transition whitespace-nowrap">
                                    <span>Akses tautan</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Catatan Informatif --}}
                <div class="pt-5 border-t border-[#DCD5DD]/80">
                    <p class="text-[11px] sm:text-xs text-[#746B77] leading-relaxed">
                        Materi edukasi ini bersifat informatif dan tidak menggantikan bantuan profesional.
                    </p>
                </div>

            </div>
        </article>

        {{-- Sidebar Kanan (4 Kolom) --}}
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-6">

            {{-- Kartu CTA Konsultasi --}}
            <div class="rounded-3xl bg-gradient-to-br from-[#5A3258] via-[#643B62] to-[#422240] text-white p-7 sm:p-8 shadow-md space-y-5">
                <div class="space-y-2.5">
                    <h2 class="text-xl sm:text-2xl font-serif font-bold leading-snug">
                        Butuh pendampingan?
                    </h2>
                    <p class="text-xs sm:text-sm text-purple-100/95 leading-relaxed">
                        Ceritakan kondisimu kepada konselor profesional kami. Rahasia dan tanpa penghakiman.
                    </p>
                </div>

                <a href="{{ route('konsultasi.index') }}"
                   class="block w-full text-center py-3.5 px-5 rounded-2xl bg-white hover:bg-[#F7F2F9] text-[#3E293F] text-xs sm:text-sm font-bold shadow-sm transition">
                    Konsultasi Sekarang
                </a>
            </div>

            {{-- Kartu Ringkasan Bacaan --}}
            <div class="rounded-3xl bg-white border border-[#DCD5DD] p-6 shadow-2xs space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#643B62]">Informasi Materi</h3>
                <div class="space-y-2 text-xs text-[#746B77]">
                    <div class="flex items-center justify-between py-1.5 border-b border-[#F1ECF3]">
                        <span>Kategori</span>
                        <span class="font-semibold text-[#3E293F]">{{ $kategoriNama }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-[#F1ECF3]">
                        <span>Format</span>
                        <span class="font-semibold text-[#3E293F]">{{ ucfirst($jenisKonten) }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-[#F1ECF3]">
                        <span>Estimasi Baca</span>
                        <span class="font-semibold text-[#3E293F]">{{ $menitBaca }} menit</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span>Progres Baca</span>
                        <span id="reading-percent" class="font-semibold text-[#643B62]">0%</span>
                    </div>
                </div>
            </div>

        </aside>

    </div>
</div>

<script>
    (function () {
        const imgLampiran = document.getElementById('gambar-lampiran-edukasi');
        const fallbackLampiran = document.getElementById('pesan-lampiran-fallback');
        if (imgLampiran && fallbackLampiran) {
            imgLampiran.addEventListener('error', function () {
                imgLampiran.classList.add('hidden');
                fallbackLampiran.classList.remove('hidden');
            });
        }

        function updateProgress() {
            const progressEl = document.getElementById('reading-progress');
            const percentEl = document.getElementById('reading-percent');
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const persen = docHeight > 0 ? Math.min(100, Math.max(0, Math.round((scrollTop / docHeight) * 100))) : 0;

            if (progressEl) {
                progressEl.style.width = persen + '%';
            }
            if (percentEl) {
                percentEl.textContent = persen + '%';
            }
        }

        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    })();
</script>
@endsection