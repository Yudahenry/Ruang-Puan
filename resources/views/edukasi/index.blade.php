@extends('layouts.pengguna')

@section('pengguna-content')
<div class="space-y-12 pb-16">
    
    <!-- Header halaman -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 lg:pt-8">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-end">
            <div class="lg:col-span-7">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-plum leading-[1.05]">
                    Pusat edukasi<br><span class="font-editorial italic font-medium text-mauve-dark">&amp; literasi.</span>
                </h1>
                <p class="mt-5 max-w-xl text-base text-muted leading-relaxed">
                    Pelajari hak-hak perlindungan, panduan kesehatan mental, pencegahan kekerasan, serta artikel inspiratif secara komprehensif.
                </p>
            </div>
            <form method="GET" action="{{ route('edukasi.index') }}" class="lg:col-span-5 flex items-center gap-2">
                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-muted pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari artikel atau topik"
                           class="w-full bg-white border border-line rounded-full pl-11 pr-4 py-3 text-sm text-plum placeholder-muted/60 focus:outline-none focus:border-mauve focus:ring-1 focus:ring-mauve">
                </div>
                @if($kategoriId)
                    <input type="hidden" name="kategori" value="{{ $kategoriId }}">
                @endif
                <button type="submit" class="px-6 py-3 rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold transition">
                    Cari
                </button>
            </form>
        </div>

        <!-- Kategori -->
        <div class="mt-8 flex flex-wrap items-center gap-2">
            <a href="{{ route('edukasi.index', array_merge(request()->except('kategori'), ['kategori' => null])) }}"
               class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition {{ is_null($kategoriId) ? 'bg-plum text-white' : 'bg-white text-muted border border-line hover:text-plum hover:border-line-strong' }}">
                Semua materi
            </a>
            @foreach($kategoris as $kat)
                <a href="{{ route('edukasi.index', array_merge(request()->except('kategori'), ['kategori' => $kat->id])) }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $kategoriId == $kat->id ? 'bg-plum text-white' : 'bg-white text-muted border border-line hover:text-plum hover:border-line-strong' }}">
                    {{ $kat->nama_kategori }} <span class="opacity-70">({{ $kat->materi_edukasis_count }})</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Main Content Section -->
    @if($materis->isEmpty())
        <div class="text-center py-16 max-w-xl mx-auto px-6">
            <div class="w-16 h-16 rounded-full bg-sand text-mauve-dark flex items-center justify-center mx-auto text-2xl mb-4">
                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <h3 class="font-serif font-bold text-plum text-base">Tidak ada materi ditemukan</h3>
            <p class="text-xs text-muted mt-1.5 mb-6">Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
            <a href="{{ route('edukasi.index') }}" class="inline-flex items-center px-5 py-2.5 bg-plum text-white rounded-full text-xs font-semibold hover:bg-plum-dark transition">
                Reset Pencarian
            </a>
        </div>
    @else
        @php
            $featured = ($materis->currentPage() == 1 && !$search && !$kategoriId) ? $materis->first() : null;
            $gridMateris = $featured ? $materis->skip(1) : $materis;
        @endphp

        <!-- Kontainer Berlatar Belakang Lembut (Mengurangi Ruang Putih Polos) -->
        <div class="py-4 px-4 sm:px-6 lg:px-8 space-y-12">
            
            <!-- Featured Article -->
            @if($featured)
                <div class="max-w-7xl mx-auto">
                    <div class="group bg-white rounded-2xl border border-line overflow-hidden grid grid-cols-1 lg:grid-cols-12 lg:h-[300px] transition-all duration-300">
                        <div class="lg:col-span-5 relative bg-soft h-[240px] lg:h-full overflow-hidden">
                            <x-materi-gambar :materi="$featured" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" />
                            <div class="absolute top-4 left-4">
                                <span class="px-3.5 py-1.5 rounded-xl bg-plum/90 backdrop-blur-md text-white font-bold text-[11px] tracking-wide">
                                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg> Artikel Unggulan
                                </span>
                            </div>
                        </div>
                        <div class="lg:col-span-7 p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-3 text-xs text-muted mb-3">
                                    <span class="font-bold tracking-wide text-mauve-dark bg-soft px-3 py-1 rounded-md text-[11px]">
                                        {{ $featured->kategoriEdukasi->nama_kategori ?? 'Edukasi' }}
                                    </span>
                                    <span>{{ $featured->tanggal_posting ? \Carbon\Carbon::parse($featured->tanggal_posting)->format('d M Y') : $featured->created_at->format('d M Y') }}</span>
                                </div>
                                <h2 class="text-xl sm:text-2xl font-serif font-bold text-plum mb-3 leading-snug break-words group-hover:text-mauve-dark transition">
                                    <a href="{{ route('edukasi.show', $featured->id) }}">{{ $featured->judul }}</a>
                                </h2>
                                <p class="text-xs sm:text-sm text-muted line-clamp-2 leading-relaxed break-words mb-4">
                                    {{ Str::limit(strip_tags($featured->isi), 160) }}
                                </p>
                            </div>
                            <div class="pt-4 border-t border-line/60 flex items-center justify-between">
                                <span class="text-xs font-medium text-muted"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> 5 menit baca</span>
                                <a href="{{ route('edukasi.show', $featured->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-xl text-xs font-semibold transition">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Grid Materi Lainnya -->
            <div class="max-w-7xl mx-auto">
                @if($featured)
                    <h3 class="text-lg font-serif font-bold text-plum mb-6 mt-8">Materi & Panduan Lainnya</h3>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($gridMateris as $index => $materi)
                        <div class="group bg-white rounded-2xl border border-line overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-1">
                            <div>
                                {{-- Thumbnail Image --}}
                                <div class="h-48 bg-soft relative overflow-hidden">
                                    <x-materi-gambar :materi="$materi" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                                    <div class="absolute inset-0 bg-black/20 opacity-50"></div>
                                    <span class="absolute bottom-3 left-4 px-3 py-1 rounded-xl bg-white/95 backdrop-blur-md text-mauve-dark font-semibold text-[11px] tracking-wide shadow-xs">
                                        {{ $materi->kategoriEdukasi->nama_kategori ?? 'Edukasi' }}
                                    </span>
                                </div>

                                {{-- Card Body --}}
                                <div class="p-6">
                                    <div class="flex items-center justify-between text-[11px] text-muted mb-2.5">
                                        <span class="tracking-wide font-bold text-[11px] text-mauve-dark bg-soft px-2.5 py-0.5 rounded-md">{{ $materi->jenis_konten ?? 'Artikel' }}</span>
                                        <span>{{ $materi->tanggal_posting ? \Carbon\Carbon::parse($materi->tanggal_posting)->format('d M Y') : $materi->created_at->format('d M Y') }}</span>
                                    </div>

                                    <h3 class="text-base font-serif font-bold text-plum mb-2.5 leading-snug group-hover:text-mauve-dark transition line-clamp-2">
                                        <a href="{{ route('edukasi.show', $materi->id) }}">{{ $materi->judul }}</a>
                                    </h3>

                                    <p class="text-xs text-muted line-clamp-3 leading-relaxed">
                                        {{ Str::limit(strip_tags($materi->isi), 100) }}
                                    </p>
                                </div>
                            </div>

                            {{-- Card Footer --}}
                            <div class="px-6 pb-6 pt-0">
                                <div class="pt-4 border-t border-line/50 flex items-center justify-between">
                                    <span class="text-[11px] text-muted"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg> 4 min baca</span>
                                    <a href="{{ route('edukasi.show', $materi->id) }}" class="w-8 h-8 rounded-full bg-soft text-mauve-dark flex items-center justify-center group-hover:bg-plum group-hover:text-white transition">
                                        &nearr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pagination Links -->
            <div class="mt-12 flex justify-center">
                {{ $materis->withQueryString()->links() }}
            </div>

        </div>
    @endif

    <!-- Banner Tambahan di Bawah untuk Mengisi Ruang & Memberi Kesan Profesional -->
    <div class="max-w-7xl mx-auto px-4">
        <div class="rounded-2xl bg-soft/70 border border-line p-8 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="space-y-1 text-center sm:text-left">
                <h4 class="font-serif font-bold text-lg text-plum">Butuh Pendampingan Lebih Lanjut?</h4>
                <p class="text-xs text-muted">Jika Anda atau seseorang yang Anda kenal membutuhkan konsultasi privat, konselor kami siap mendengarkan.</p>
            </div>
            <a href="{{ route('konsultasi.index') }}" class="px-6 py-3 bg-plum hover:bg-plum-dark text-white font-semibold rounded-full text-xs transition whitespace-nowrap">
                Jadwalkan Konsultasi
            </a>
        </div>
    </div>

</div>
@endsection