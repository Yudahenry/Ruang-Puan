@extends('layouts.pengguna')

@section('pengguna-content')
<section class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <a href="{{ route('pelaporan.riwayat') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition group">
        <span>Kembali ke Riwayat Laporan</span>
    </a>

    <div class="bg-white border border-line rounded-2xl p-6 sm:p-8">
        <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center text-xl mb-4"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></div>
        <h1 class="text-2xl font-bold font-serif text-plum">Cek Status Laporan</h1>
        <p class="text-xs text-muted mt-2 leading-relaxed">
            Masukkan kode pelacakan yang Anda terima setelah membuat laporan.
        </p>

        <form method="GET" action="{{ route('pelaporan.cek') }}" class="mt-5 space-y-3">
            <input type="text" name="kode" value="{{ $kode }}" placeholder="Contoh: RP-ABC12345" autofocus
                   class="w-full bg-page border border-line rounded-2xl px-4 py-3 text-sm font-mono text-plum focus:outline-none focus:ring-2 focus:ring-mauve/30">

            @if ($tidakDitemukan)
                <p class="text-xs text-rose-700 bg-rose-50 border border-rose-200 rounded-2xl px-4 py-3">
                    Kode <strong>{{ $kode }}</strong> tidak ditemukan di akun Anda. Periksa kembali penulisannya.
                </p>
            @endif

            <button type="submit"
                    class="w-full px-5 py-3 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition">
                Cek Status
            </button>
        </form>
    </div>
</section>
@endsection