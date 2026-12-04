@extends('layouts.pengguna')

@section('pengguna-content')
@php
    $fallbackImages = [
        'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=800',
        'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&q=80&w=800',
        'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=800',
        'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=800'
    ];
    $featured = ($materis->currentPage() == 1 && !$search && !$kategoriId) ? $materis->first() : null;
    $gridMateris = $featured ? $materis->skip(1) : $materis;

    $hitungMenitBaca = function ($teks, $minimal = 3) {
        $jumlahKata = str_word_count(strip_tags((string) $teks));
        return max($minimal, (int) ceil($jumlahKata / 180));
    };

    $kategoriUtamaDefault = [
        'Hak Perempuan',
        'Kesehatan Reproduksi',
        'Pencegahan Kekerasan',
        'Pengembangan Karier',
    ];

    $topikPopulerList = collect($kategoriUtamaDefault)->map(function ($namaKategori) use ($kategoris) {
        $cocok = collect($kategoris ?? [])->first(function ($kat) use ($namaKategori) {
            return strcasecmp(trim((string) ($kat->nama_kategori ?? '')), $namaKategori) === 0;
        });

        return [
            'label' => $cocok->nama_kategori ?? $namaKategori,
            'id' => $cocok->id ?? null,
        ];
    });
@endphp

<div class="space-y-10 pb-16">

    <!-- Hero Banner Header (Full Styled Container) -->
    <div class="relative rounded-3xl bg-gradient-to-br from-[#3E293F] via-[#643B62] to-[#4A2B4C] text-white p-8 sm:p-14 text-center max-w-7xl mx-auto shadow-xl overflow-hidden">
        <div class="absolute -right-16 -bottom-16 w-72 h-72 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-16 -top-16 w-72 h-72 bg-[#EEE7F2]/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-8 right-12 hidden md:block w-24 h-24 rounded-full border border-white/15 pointer-events-none"></div>

        <div class="relative z-10 max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-md text-white text-[11px] font-bold tracking-widest uppercase mb-4 border border-white/20 shadow-inner">
                📖 Bekal Untuk Bertumbuh &amp; Berdaya
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-serif font-bold mb-4 tracking-tight">
                Pusat Edukasi &amp; Literasi
            </h1>
            <p class="text-xs sm:text-sm text-[#EEE7F2]/95 leading-relaxed max-w-xl mx-auto">
                Pelajari hak-hak perlindungan, panduan kesehatan mental, pencegahan kekerasan, serta artikel inspiratif secara komprehensif.
            </p>

            <!-- Search Bar Modern -->
            <form method="GET" action="{{ route('edukasi.index') }}" class="mt-8 flex flex-col sm:flex-row gap-2.5 bg-white p-2 rounded-2xl border border-white/20 shadow-lg max-w-xl mx-auto">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-[#746B77]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text"
                           name="search"
                           value="{{ $search ?? '' }}"
                           placeholder="Cari artikel, panduan, atau topik edukasi..."
                           class="w-full rounded-xl border-0 bg-transparent focus:ring-0 pl-11 pr-4 py-2.5 text-xs sm:text-sm text-[#3E293F] placeholder-[#746B77]/65 focus:outline-none">
                </div>
                @if($kategoriId)
                    <input type="hidden" name="kategori" value="{{ $kategoriId }}">
                @endif
                <button type="submit" class="px-6 py-3 bg-[#643B62] hover:bg-[#3E293F] text-white rounded-xl text-xs font-semibold shadow-sm transition active:scale-[0.98] cursor-pointer">
                    Cari Materi
                </button>
            </form>

            <!-- Topik Cepat (Sinkron dengan 4 Kategori Utama) -->
            <div class="mt-5 flex flex-wrap items-center justify-center gap-2 text-[11px]">
                <span class="text-white/75">Topik populer:</span>
                @foreach($topikPopulerList as $topik)
                    @php
                        $isAktifTopik = !empty($topik['id']) && (string) $kategoriId === (string) $topik['id'];
                        $tautanTopik = !empty($topik['id'])
                            ? route('edukasi.index', array_merge(request()->except(['kategori', 'search', 'page']), ['kategori' => $topik['id']]))
                            : route('edukasi.index', array_merge(request()->except(['kategori', 'search', 'page']), ['search' => $topik['label']]));
                    @endphp
                    <a href="{{ $tautanTopik }}"
                       class="px-3 py-1 rounded-full border transition {{ $isAktifTopik ? 'bg-white text-[#3E293F] border-white font-semibold shadow-2xs' : 'bg-white/10 hover:bg-white/20 border-white/15 text-white/95' }}">
                        {{ $topik['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Kategori Filter Pills -->
    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-[#EEE7F2]/60 border border-[#DCD5DD] p-3 sm:px-4 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center justify-start overflow-x-auto gap-2 pb-1 sm:pb-0">
                <a href="{{ route('edukasi.index', array_merge(request()->except('kategori'), ['kategori' => null])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-all duration-200 {{ is_null($kategoriId) ? 'bg-[#3E293F] text-white shadow-sm' : 'bg-white text-[#746B77] border border-[#DCD5DD] hover:text-[#3E293F] hover:bg-[#EEE7F2]' }}">
                    Semua Materi
                </a>
                @foreach($kategoris as $kat)
                    <a href="{{ route('edukasi.index', array_merge(request()->except('kategori'), ['kategori' => $kat->id])) }}"
                       class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-all duration-200 {{ $kategoriId == $kat->id ? 'bg-[#3E293F] text-white shadow-sm' : 'bg-white text-[#746B77] border border-[#DCD5DD] hover:text-[#3E293F] hover:bg-[#EEE7F2]' }}">
                        {{ $kat->nama_kategori }} <span class="opacity-75">({{ $kat->materi_edukasis_count }})</span>
                    </a>
                @endforeach
            </div>

            <div class="flex items-center justify-between sm:justify-end gap-3 text-[11px] text-[#746B77] px-1">
                <span>Menampilkan <strong class="text-[#3E293F]">{{ method_exists($materis, 'total') ? $materis->total() : $materis->count() }}</strong> materi</span>
                @if($search || $kategoriId)
                    <a href="{{ route('edukasi.index') }}" class="font-semibold text-[#643B62] hover:text-[#3E293F] underline underline-offset-4">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content Section -->
    @if($materis->isEmpty())
        <div class="max-w-xl mx-auto px-4">
            <div class="text-center py-16 bg-white rounded-3xl border border-[#DCD5DD] shadow-sm p-8">
                <div class="w-16 h-16 rounded-2xl bg-[#EEE7F2] text-[#643B62] flex items-center justify-center mx-auto text-2xl mb-4 shadow-inner">
                    🔍
                </div>
                <h3 class="font-serif font-bold text-[#3E293F] text-lg">Tidak ada materi ditemukan</h3>
                <p class="text-xs sm:text-sm text-[#746B77] mt-1.5 mb-6 max-w-sm mx-auto leading-relaxed">
                    Coba gunakan kata kunci lain atau pilih kategori yang berbeda untuk menemukan bacaan yang sesuai.
                </p>
                <a href="{{ route('edukasi.index') }}" class="inline-flex items-center px-5 py-2.5 bg-[#643B62] text-white rounded-xl text-xs font-semibold hover:bg-[#3E293F] transition shadow-sm">
                    Reset Pencarian
                </a>
            </div>
        </div>
    @else
        <!-- Kontainer Berlatar Belakang Lembut -->
        <div class="bg-[#FCFAF8] border-y border-[#DCD5DD] py-12 px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- Featured Article -->
            @if($featured)
                @php
                    $featuredMenit = $hitungMenitBaca($featured->isi ?? '', 5);
                @endphp
                <div class="max-w-7xl mx-auto">
                    <div class="group bg-white rounded-3xl shadow-sm border border-[#DCD5DD] overflow-hidden grid grid-cols-1 lg:grid-cols-12 lg:min-h-[320px] hover:shadow-md transition-all duration-300">
                        <div class="lg:col-span-5 relative bg-[#EEE7F2] h-[240px] lg:h-auto overflow-hidden">
                            <img src="{{ $featured->file_url ?? $fallbackImages[0] }}"
                                 alt="{{ $featured->judul }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                 onerror="this.src='{{ $fallbackImages[0] }}'">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#3E293F]/45 via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="px-3.5 py-1.5 rounded-full bg-[#3E293F]/90 backdrop-blur-md text-white font-bold text-[10px] tracking-wider uppercase shadow-sm">
                                    ⭐ Artikel Unggulan
                                </span>
                            </div>
                        </div>
                        <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5 text-xs text-[#746B77] mb-3">
                                    <span class="font-bold uppercase tracking-wider text-[#643B62] bg-[#EEE7F2] px-3 py-1 rounded-md text-[10px]">
                                        {{ $featured->kategoriEdukasi->nama_kategori ?? 'Edukasi' }}
                                    </span>
                                    @if(!empty($featured->jenis_konten))
                                        <span class="px-2.5 py-0.5 rounded-md bg-[#FCFAF8] border border-[#DCD5DD] text-[10px] font-semibold text-[#3E293F]">
                                            {{ $featured->jenis_konten }}
                                        </span>
                                    @endif
                                    <span>&middot;</span>
                                    <span>{{ $featured->tanggal_posting ? \Carbon\Carbon::parse($featured->tanggal_posting)->format('d M Y') : $featured->created_at->format('d M Y') }}</span>
                                </div>
                                <h2 class="text-xl sm:text-2xl lg:text-[26px] font-serif font-bold text-[#3E293F] mb-3 leading-snug break-words group-hover:text-[#643B62] transition">
                                    <a href="{{ route('edukasi.show', $featured->id) }}">{{ $featured->judul }}</a>
                                </h2>
                                <p class="text-xs sm:text-sm text-[#746B77] line-clamp-3 leading-relaxed break-words mb-4">
                                    {{ Str::limit(strip_tags($featured->isi), 190) }}
                                </p>
                            </div>
                            <div class="pt-4 border-t border-[#DCD5DD]/60 flex items-center justify-between gap-4">
                                <span class="text-xs font-medium text-[#746B77]">⏱️ {{ $featuredMenit }} menit baca</span>
                                <a href="{{ route('edukasi.show', $featured->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#643B62] hover:bg-[#3E293F] text-white rounded-xl text-xs font-semibold shadow-sm transition">
                                    Baca Selengkapnya &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Grid Materi Lainnya -->
            <div class="max-w-7xl mx-auto">
                @if($featured)
                    <div class="flex items-center justify-between mb-6 mt-4">
                        <h3 class="text-lg sm:text-xl font-serif font-bold text-[#3E293F]">Materi &amp; Panduan Lainnya</h3>
                        <span class="text-xs text-[#746B77]">Jelajahi bacaan pilihan</span>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($gridMateris as $index => $materi)
                        @php
                            $menitBaca = $hitungMenitBaca($materi->isi ?? '', 3);
                        @endphp
                        <div class="group bg-white rounded-3xl shadow-sm border border-[#DCD5DD] hover:border-[#643B62]/40 overflow-hidden flex flex-col justify-between hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                            <div>
                                {{-- Thumbnail Image --}}
                                <div class="h-48 bg-[#EEE7F2] relative overflow-hidden">
                                    <img src="{{ $materi->file_url ?? $fallbackImages[($index + 1) % count($fallbackImages)] }}"
                                         alt="{{ $materi->judul }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                         onerror="this.src='{{ $fallbackImages[0] }}'">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                                    <span class="absolute bottom-3 left-4 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md text-[#643B62] font-semibold text-[10px] tracking-wider uppercase shadow-xs">
                                        {{ $materi->kategoriEdukasi->nama_kategori ?? 'Edukasi' }}
                                    </span>
                                </div>

                                {{-- Card Body --}}
                                <div class="p-6">
                                    <div class="flex items-center justify-between text-[11px] text-[#746B77] mb-2.5">
                                        <span class="uppercase tracking-wider font-bold text-[10px] text-[#643B62] bg-[#EEE7F2] px-2.5 py-0.5 rounded-md">
                                            {{ $materi->jenis_konten ?? 'Artikel' }}
                                        </span>
                                        <span>{{ $materi->tanggal_posting ? \Carbon\Carbon::parse($materi->tanggal_posting)->format('d M Y') : $materi->created_at->format('d M Y') }}</span>
                                    </div>

                                    <h3 class="text-base sm:text-[17px] font-serif font-bold text-[#3E293F] mb-2.5 leading-snug group-hover:text-[#643B62] transition line-clamp-2">
                                        <a href="{{ route('edukasi.show', $materi->id) }}">{{ $materi->judul }}</a>
                                    </h3>

                                    <p class="text-xs text-[#746B77] line-clamp-3 leading-relaxed">
                                        {{ Str::limit(strip_tags($materi->isi), 115) }}
                                    </p>
                                </div>
                            </div>

                            {{-- Card Footer --}}
                            <div class="px-6 pb-6 pt-0">
                                <div class="pt-4 border-t border-[#DCD5DD]/60 flex items-center justify-between">
                                    <span class="text-[11px] font-medium text-[#746B77]">📖 {{ $menitBaca }} mnt baca</span>
                                    <a href="{{ route('edukasi.show', $materi->id) }}"
                                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#643B62] group-hover:text-[#3E293F] transition">
                                        <span>Baca</span>
                                        <span class="w-7 h-7 rounded-full bg-[#EEE7F2] text-[#643B62] flex items-center justify-center group-hover:bg-[#3E293F] group-hover:text-white transition shadow-2xs">
                                            &nearr;
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pagination Links -->
            @if(method_exists($materis, 'links') && $materis->hasPages())
                <div class="mt-10 flex justify-center">
                    {{ $materis->withQueryString()->links() }}
                </div>
            @endif

        </div>
    @endif

    <!-- Banner Tambahan di Bawah -->
    <div class="max-w-7xl mx-auto px-4">
        <div class="rounded-3xl bg-gradient-to-r from-[#EEE7F2] via-[#F5EFF8] to-[#EEE7F2] border border-[#DCD5DD] p-8 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="space-y-1.5 text-center sm:text-left max-w-xl">
                <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-[#643B62]">Dukungan Privat</span>
                <h4 class="font-serif font-bold text-lg sm:text-xl text-[#3E293F]">Butuh Pendampingan Lebih Lanjut?</h4>
                <p class="text-xs sm:text-sm text-[#746B77] leading-relaxed">
                    Jika Anda atau seseorang yang Anda kenal membutuhkan ruang cerita yang aman dan privat, konselor kami siap mendengarkan.
                </p>
            </div>
            <a href="{{ route('konsultasi.index') }}" class="px-6 py-3.5 bg-[#643B62] hover:bg-[#3E293F] text-white font-semibold rounded-2xl text-xs transition shadow-sm whitespace-nowrap">
                Jadwalkan Konsultasi &rarr;
            </a>
        </div>
    </div>

</div>
@endsection