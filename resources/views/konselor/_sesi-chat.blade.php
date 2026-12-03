@php
    $sesiChatKonselor = \App\Models\Konsultasi::with([
            'pemesanan.jadwalKonsultasi',
            'pemesanan.user',
        ])
        ->whereHas('pemesanan.jadwalKonsultasi.konselor', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->whereHas('pemesanan', function ($q) {
            $q->whereIn('status', ['terkonfirmasi', 'lunas'])
              ->orWhere('status_pembayaran', 'lunas');
        })
        ->get()
        ->filter(fn ($k) => in_array($k->status_efektif, ['terjadwal', 'berlangsung']))
        ->sortBy(fn ($k) => $k->waktuMulai()?->timestamp ?? PHP_INT_MAX)
        ->take(5);
@endphp

<div class="bg-white rounded-2xl p-6 sm:p-8 border border-line space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center font-bold text-lg">
                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-serif font-bold text-plum">Sesi Chat Konsultasi</h2>
                <p class="text-xs text-muted">Daftar sesi konsultasi aktif dan mendatang yang telah dikonfirmasi.</p>
            </div>
        </div>
        <a href="{{ route('konselor.riwayat') }}" class="text-xs font-semibold text-mauve-dark hover:text-plum transition flex items-center gap-1 group">
            <span>Riwayat sesi</span>
            </a>
    </div>

    @if($sesiChatKonselor->isEmpty())
        <div class="text-center py-8 border border-dashed border-line rounded-2xl bg-page/60">
            <p class="text-xs text-muted">Belum ada sesi chat yang sedang berlangsung atau terjadwal saat ini.</p>
            <a href="{{ route('konselor.riwayat') }}" class="inline-block mt-2 text-xs font-semibold text-mauve-dark hover:underline">
                Lihat semua riwayat sesi
            </a>
        </div>
    @else
        <div class="divide-y divide-line/50">
            @foreach($sesiChatKonselor as $sesi)
                @php
                    $klien = $sesi->pemesanan?->user;
                    // Privasi ketat FR-03: gunakan alias, jika kosong tampilkan Klien #ID
                    $aliasKlien = !empty($klien?->alias) ? $klien->alias : ('Klien #' . ($klien?->id ?? $sesi->id));
                    $jadwal = $sesi->pemesanan?->jadwalKonsultasi;
                    $isBerlangsung = $sesi->status_efektif === 'berlangsung';
                @endphp
                <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start sm:items-center space-x-3.5">
                        <div class="w-11 h-11 rounded-2xl {{ $isBerlangsung ? 'bg-emerald-100 text-emerald-800' : 'bg-soft text-mauve-dark' }} flex items-center justify-center font-bold text-sm flex-shrink-0">
                            {{ strtoupper(substr($aliasKlien, 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-serif font-bold text-plum">{{ $aliasKlien }}</h3>
                                @if($isBerlangsung)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-xl text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Sedang Berlangsung
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-xl text-[11px] font-semibold bg-soft text-mauve-dark border border-line">
                                        Terjadwal
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-muted mt-0.5">
                                {{ $jadwal ? \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('l, d F Y') : '-' }} ·
                                {{ $jadwal ? \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') . '–' . \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') . ' WIB' : '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-end sm:self-center">
                        @if($isBerlangsung)
                            <a href="{{ route('konsultasi.chat', $sesi->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-plum hover:bg-plum-dark text-white rounded-xl text-xs font-semibold transition">
                                <span>Masuk Chat</span>
                                </a>
                        @else
                            <a href="{{ route('konsultasi.chat', $sesi->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-soft hover:bg-line text-muted hover:text-plum border border-line rounded-xl text-xs font-semibold transition">
                                <span>Belum dimulai</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
