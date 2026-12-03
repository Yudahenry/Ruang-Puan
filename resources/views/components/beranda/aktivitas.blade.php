@props(['laporanTerbaru', 'konsultasiMendatang'])

{{-- Section: Langkahmu sejauh ini --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    {{-- Header Section --}}
    <div class="flex items-end justify-between mb-6">
        <div>
            <span class="text-[11px] font-semibold text-mauve-dark tracking-[0.15em] ">Ruang Personalmu</span>
            <h2 class="text-2xl sm:text-3xl font-serif font-medium text-plum mt-1">Langkahmu sejauh ini</h2>
        </div>
        <a href="{{ route('pelaporan.riwayat') }}" class="text-xs font-semibold text-mauve-dark hover:text-plum flex items-center space-x-1 transition group">
            <span>Lihat semua riwayat</span>
            <span class="transform group-hover:translate-x-1 transition">&nearr;</span>
        </a>
    </div>

    {{-- Grid 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Kolom 1: Laporan Terbarumu --}}
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-line flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center space-x-2">
                        <div class="w-1.5 h-1.5 rounded-full bg-plum"></div>
                        <span class="text-xs font-semibold text-mauve-dark">Laporan terbarumu</span>
                    </div>
                    @if($laporanTerbaru)
                        @php
                            $statusBadgeClass = match($laporanTerbaru->status) {
                                'selesai' => 'bg-green-100 text-green-700',
                                'diproses' => 'bg-soft text-mauve-dark',
                                'ditolak' => 'bg-red-100 text-red-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <span class="text-[11px] px-3 py-1 rounded-xl font-medium {{ $statusBadgeClass }}">
                            {{ ucfirst($laporanTerbaru->status) }}
                        </span>
                    @endif
                </div>

                @if($laporanTerbaru)
                    <div class="space-y-4">
                        {{-- Kode Pelacakan --}}
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-serif font-bold text-plum">{{ $laporanTerbaru->kode_pelacakan }}</h3>
                            <span class="w-7 h-7 rounded-xl bg-soft flex items-center justify-center text-mauve-dark text-xs">
                                &nearr;
                            </span>
                        </div>

                        {{-- Detail --}}
                        <p class="text-xs text-muted">
                            {{ $laporanTerbaru->anonim ? 'Laporan anonim' : 'Laporan terbuka' }} · Dikirim {{ $laporanTerbaru->created_at->format('d F Y') }}
                        </p>

                        {{-- Step Indicator --}}
                        <div class="pt-3 border-t border-line/50">
                            <div class="flex items-center space-x-6 text-xs">
                                {{-- Step 1: Diterima --}}
                                <div class="flex items-center space-x-1.5">
                                    <div class="w-5 h-5 rounded-full bg-plum flex items-center justify-center text-white">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                    </div>
                                    <span class="text-plum font-medium">Diterima</span>
                                </div>

                                {{-- Step 2: Diverifikasi --}}
                                <div class="flex items-center space-x-1.5">
                                    @if(in_array($laporanTerbaru->status, ['diproses', 'selesai']))
                                        <div class="w-5 h-5 rounded-full bg-plum flex items-center justify-center text-white">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                        </div>
                                        <span class="text-plum font-medium">Diverifikasi</span>
                                    @else
                                        <div class="w-5 h-5 rounded-full bg-line flex items-center justify-center">
                                            <svg class="w-3 h-3 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                        </div>
                                        <span class="text-muted">Diverifikasi</span>
                                    @endif
                                </div>

                                {{-- Step 3: Diproses --}}
                                <div class="flex items-center space-x-1.5">
                                    @if($laporanTerbaru->status === 'selesai')
                                        <div class="w-5 h-5 rounded-full bg-plum flex items-center justify-center text-white">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                        </div>
                                        <span class="text-plum font-medium">Diproses</span>
                                    @else
                                        <div class="w-5 h-5 rounded-full {{ $laporanTerbaru->status === 'diproses' ? 'bg-plum' : 'bg-line' }} flex items-center justify-center">
                                            @if($laporanTerbaru->status === 'diproses')
                                                <div class="w-2 h-2 rounded-full bg-white"></div>
                                            @else
                                                <svg class="w-3 h-3 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                            @endif
                                        </div>
                                        <span class="{{ $laporanTerbaru->status === 'diproses' ? 'text-plum font-medium' : 'text-muted' }}">Diproses</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Info box --}}
                        <div class="bg-page rounded-2xl p-4 mt-2 border border-line/60">
                            <p class="text-xs text-muted leading-relaxed">
                                Tim sedang menindaklanjuti laporanmu. Pembaruan status akan muncul di notifikasi.
                            </p>
                            <p class="text-[11px] text-muted/70 mt-1">Diperbarui hari ini, {{ now()->format('H:i') }} WIB</p>
                        </div>
                    </div>
                @else
                    <div class="text-center py-10 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mx-auto text-xl">
                            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
                        </div>
                        <p class="text-xs text-muted">Belum ada laporan yang dikirimkan.</p>
                        <a href="{{ route('pelaporan.buat') }}" class="inline-flex items-center px-4 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition">
                            Buat laporan pertamamu
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom 2: Konsultasi Mendatang --}}
        <div class="bg-soft/60 rounded-2xl p-6 sm:p-8 border border-line flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center space-x-2">
                        <div class="w-1.5 h-1.5 rounded-full bg-plum"></div>
                        <span class="text-xs font-semibold text-mauve-dark">Konsultasi mendatang</span>
                    </div>
                    @if($konsultasiMendatang)
                        <span class="text-[11px] px-3 py-1 rounded-xl font-medium bg-green-100 text-green-700">Pembayaran dikonfirmasi</span>
                    @endif
                </div>

                @if($konsultasiMendatang && $konsultasiMendatang->jadwalKonsultasi)
                    @php $jadwal = $konsultasiMendatang->jadwalKonsultasi; @endphp
                    <div class="space-y-4">
                        {{-- Nama Konselor with Calendar Badge --}}
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 w-14 h-16 bg-white rounded-2xl border border-line flex flex-col items-center justify-center">
                                <span class="text-[9px] font-semibold text-muted tracking-wide">{{ strtoupper(\Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('M')) }}</span>
                                <span class="text-2xl font-serif font-bold text-plum leading-none">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d') }}</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-base font-serif font-bold text-plum">{{ $jadwal->konselor->user->nama ?? 'Konselor' }}</h4>
                                <div class="flex items-center space-x-2 mt-1">
                                    <span class="text-[11px] text-mauve-dark bg-white px-2.5 py-0.5 rounded-xl border border-line flex items-center space-x-1">
                                        <svg class="w-3 h-3 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>Psikolog terverifikasi</span>
                                    </span>
                                </div>
                                <p class="text-xs text-muted mt-2">
                                    {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('l, d F Y') }} · {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}–{{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }} WIB
                                </p>
                            </div>
                        </div>

                        {{-- Detail row --}}
                        <div class="flex items-center space-x-3 text-[11px] text-muted bg-white rounded-xl p-3 border border-line">
                            <span class="bg-soft text-mauve-dark px-2.5 py-0.5 rounded-md font-medium">Sesi melalui chat</span>
                            <span>·</span>
                            <span>Pengingat 30 menit sebelum sesi</span>
                        </div>

                        {{-- Footer --}}
                        <div class="flex items-center justify-between pt-2">
                            {{-- Perbaikan Tarif Dinamis di sini --}}
                            <span class="text-xs text-muted">
                                {{ $konsultasiMendatang->durasi ?? 60 }} menit · Rp {{ number_format($konsultasiMendatang->total_biaya ?? 0, 0, ',', '.') }}
                            </span>
                            @php
                                $isConfirmed = in_array($konsultasiMendatang->status, ['terkonfirmasi', 'lunas']) || $konsultasiMendatang->status_pembayaran === 'lunas';
                                $sesiKonsultasi = $konsultasiMendatang->konsultasi;
                                if ($isConfirmed && !$sesiKonsultasi && $jadwal) {
                                    $sesiKonsultasi = \App\Models\Konsultasi::firstOrCreate(
                                        ['pemesanan_id' => $konsultasiMendatang->id],
                                        [
                                            'tanggal_konsultasi' => $jadwal->tanggal,
                                            'jam_konsultasi'     => $jadwal->jam_mulai,
                                            'status'             => 'terjadwal',
                                        ]
                                    );
                                }
                            @endphp
                            @if($isConfirmed && $sesiKonsultasi)
                                <a href="{{ route('konsultasi.chat', $sesiKonsultasi->id) }}" 
                                   class="inline-flex items-center space-x-2 px-5 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-2xl text-xs font-semibold transition">
                                    <span>Buka Chat</span>
                                    </a>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="text-center py-10 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white text-mauve-dark flex items-center justify-center mx-auto text-xl border border-line">
                            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </div>
                        <p class="text-xs text-muted">Belum ada jadwal konsultasi mendatang.</p>
                        <a href="{{ route('konsultasi.index') }}" class="inline-flex items-center px-4 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition">
                            Jadwalkan konsultasi
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>