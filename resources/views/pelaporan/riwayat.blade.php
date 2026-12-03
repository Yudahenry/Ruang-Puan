@extends('layouts.pengguna')

@section('pengguna-content')
@php
    $aksen = [
        'diterima'              => 'border-l-sky-400',
        'diverifikasi'          => 'border-l-indigo-400',
        'diproses'              => 'border-l-amber-400',
        'diteruskan_ke_lembaga' => 'border-l-violet-400',
        'diteruskan'            => 'border-l-mauve',
        'diterima_instansi'     => 'border-l-blue-400',
        'ditangani'             => 'border-l-indigo-500',
        'menunggu_verifikasi'   => 'border-l-amber-500',
        'selesai'               => 'border-l-emerald-500',
        'ditolak'               => 'border-l-rose-400',
        'ditutup'               => 'border-l-muted',
    ];
@endphp

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <a href="{{ route('pengguna.dashboard') }}"
       class="inline-flex items-center gap-1 text-sm font-semibold text-muted hover:text-plum transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        Dashboard
    </a>

    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
        <div>
            <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-plum leading-tight">Riwayat <span class="font-editorial italic font-medium text-mauve-dark">laporan</span></h1>
            <p class="mt-3 max-w-xl text-muted leading-relaxed">Daftar laporan yang pernah Anda ajukan beserta statusnya.</p>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            <a href="{{ route('pelaporan.cek') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-line-strong text-plum hover:bg-sand text-sm font-semibold transition">
                Cek status
            </a>
            <a href="{{ route('pelaporan.buat') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold transition">
                Buat laporan baru
            </a>
        </div>
    </header>

    {{-- Ringkasan --}}
    <dl class="grid grid-cols-3 divide-x divide-line border-y border-line">
        @foreach ([['Total laporan', $ringkasan['total']], ['Sedang berjalan', $ringkasan['aktif']], ['Selesai / ditutup', $ringkasan['selesai']]] as [$label, $nilai])
            <div class="py-5 px-3 sm:px-6 first:pl-0">
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="mt-1 text-3xl sm:text-4xl font-bold text-plum tabular-nums tracking-tight">{{ str_pad((string) $nilai, 2, '0', STR_PAD_LEFT) }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Filter dan pencarian --}}
    <form method="GET" action="{{ route('pelaporan.riwayat') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-muted pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode pelacakan (contoh: RP-ABC123)"
                   class="w-full bg-white border border-line rounded-full pl-11 pr-4 py-2.5 text-sm text-plum placeholder-muted/60 focus:outline-none focus:border-mauve focus:ring-1 focus:ring-mauve">
        </div>
        <select name="status"
                class="sm:w-56 bg-white border border-line rounded-full px-4 py-2.5 text-sm text-plum focus:outline-none focus:border-mauve focus:ring-1 focus:ring-mauve">
            <option value="">Semua status</option>
            @foreach (\App\Models\Laporan::STATUS_LIST as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ \App\Models\Laporan::labelStatus($s) }}</option>
            @endforeach
        </select>
        <button type="submit"
                class="px-6 py-2.5 rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold transition">
            Terapkan
        </button>
        @if ($q !== '' || $status)
            <a href="{{ route('pelaporan.riwayat') }}"
               class="px-3 py-2.5 text-sm font-semibold text-muted hover:text-plum text-center flex items-center justify-center">Reset</a>
        @endif
    </form>

    {{-- Daftar --}}
    @if ($laporans->isEmpty())
        <div class="py-16 text-center">
            <div class="w-14 h-14 mx-auto rounded-full bg-sand text-mauve-dark flex items-center justify-center text-2xl mb-4"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg></div>
            @if ($q !== '' || $status)
                <h3 class="text-lg font-bold font-serif text-plum">Tidak ada laporan yang cocok</h3>
                <p class="text-xs text-muted font-light mt-2">Coba ubah kata kunci atau filter status.</p>
            @else
                <h3 class="text-lg font-bold font-serif text-plum">Belum ada laporan</h3>
                <p class="text-xs text-muted font-light mt-2 max-w-sm mx-auto leading-relaxed">
                    Laporan yang Anda kirim, termasuk yang anonim, akan muncul di sini beserta perkembangan statusnya.
                </p>
                <a href="{{ route('pelaporan.buat') }}"
                   class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition">
                    Buat laporan pertamamu
                </a>
            @endif
        </div>
    @else
        <div class="space-y-4">
            @foreach ($laporans as $laporan)
                <div class="bg-white border border-line rounded-2xl hover:border-line-strong transition p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono font-bold text-plum text-sm">{{ $laporan->kode_pelacakan }}</span>
                                <span class="inline-flex px-2 py-0.5 rounded-xl bg-soft border border-line text-[11px] font-semibold text-mauve-dark">
                                    {{ $laporan->anonim ? 'Anonim' : 'Bernama' }}
                                </span>
                            </div>
                            <p class="text-base font-bold font-serif text-plum mt-1">{{ $laporan->jenisKasusLabel() }}</p>
                            <p class="text-xs text-muted mt-1">
                                Dikirim {{ $laporan->created_at?->translatedFormat('d F Y, H:i') }}
                                &middot; {{ $laporan->buktiLaporans()->count() }} berkas bukti
                            </p>
                            <p class="text-xs text-muted mt-0.5 truncate max-w-xl">
                                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg> {{ $laporan->lokasi_lengkap }}
                            </p>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3">
                            @include('pelaporan._badge', ['status' => $laporan->status])
                            <a href="{{ route('pelaporan.lacak', $laporan->kode_pelacakan) }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-plum hover:bg-plum-dark text-white rounded-xl text-xs font-semibold transition group">
                                <span>Lacak / Detail</span>
                                </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $laporans->links() }}</div>
    @endif

</section>
@endsection