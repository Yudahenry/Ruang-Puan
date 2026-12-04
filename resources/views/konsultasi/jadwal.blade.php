@extends('layouts.pengguna')

@section('pengguna-content')
@php
    $userBookedIds = $bookedJadwalIds ?? [];
    if (empty($userBookedIds) && auth()->check() && class_exists(\App\Models\Pemesanan::class)) {
        $userBookedIds = \App\Models\Pemesanan::where('user_id', auth()->id())
            ->whereIn('jadwal_id', ($konselor->jadwalKonsultasis ?? collect())->pluck('id'))
            ->whereNotIn('status', ['batal', 'ditolak', 'dibatalkan', 'gagal'])
            ->pluck('jadwal_id')
            ->map(fn ($id) => (int) $id)
            ->toArray();
    }
@endphp

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl border border-line p-6 sm:p-10">
        
        <!-- Header Profil Konselor -->
        <div class="mb-8 pb-6 border-b border-line/70 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center font-serif font-bold text-xl flex-shrink-0">
                    {{ substr($konselor->user->nama ?? 'K', 0, 1) }}
                </div>
                <div>
                    <span class="text-[11px] tracking-wide font-bold text-mauve-dark bg-soft px-2.5 py-0.5 rounded-xl">
                        {{ is_array($konselor->spesialisasi) ? implode(', ', $konselor->spesialisasi) : ($konselor->spesialisasi ?? 'Psikolog Klinis') }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-serif font-bold text-plum tracking-tight mt-1.5">
                        {{ $konselor->user->nama ?? 'Konselor Profesional' }}
                    </h1>
                </div>
            </div>
            <div>
                <a href="{{ route('konsultasi.index') }}" class="inline-flex items-center text-xs font-semibold text-mauve-dark hover:text-plum transition bg-soft/50 hover:bg-soft px-4 py-2 rounded-xl">Pilih Konselor Lain
                </a>
            </div>
        </div>

        <!-- Form Pemilihan Slot Waktu -->
        @if($konselor->jadwalKonsultasis->isEmpty())
            <div class="text-center py-16 bg-page rounded-2xl border border-line max-w-lg mx-auto p-6">
                <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mx-auto text-xl mb-3">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                </div>
                <h3 class="text-sm font-bold text-plum mb-1">Belum Ada Jadwal Tersedia</h3>
                <p class="text-xs text-muted mb-4">Belum ada slot waktu kosong yang dipublikasikan oleh konselor ini saat ini.</p>
                <a href="{{ route('konsultasi.index') }}" class="inline-flex items-center px-4 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition">
                    Lihat daftar konselor lainnya
                </a>
            </div>
        @else
            <form action="{{ route('konsultasi.store') }}" method="POST" x-data="{ selectedSlot: null }">
                @csrf

                <div class="space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <label class="block text-xs font-bold text-plum tracking-wide">Pilih Slot Waktu Sesi</label>
                            <span class="text-[11px] text-muted">Silakan klik salah satu jadwal di bawah</span>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($konselor->jadwalKonsultasis as $jadwal)
                                @php
                                    $sudahDipesanUser = in_array((int) $jadwal->id, $userBookedIds, true);
                                @endphp

                                @if($sudahDipesanUser)
                                    <div class="relative flex flex-col p-4 rounded-2xl border border-emerald-500 bg-emerald-50/50 select-none">
                                        <div class="flex items-center justify-between gap-2 mb-2">
                                            <span class="text-xs font-bold text-plum">
                                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('l, d M Y') }}
                                            </span>
                                            <span class="w-4 h-4 rounded-full bg-emerald-600 border border-emerald-700 text-white flex items-center justify-center flex-shrink-0">
                                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-1.5 text-xs text-muted mt-1">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="font-medium text-plum">
                                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }} WIB
                                            </span>
                                        </div>
                                        <p class="text-[11px] font-semibold text-emerald-700 mt-2">
                                            <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Anda sudah melakukan pemesanan pada jadwal ini
                                        </p>
                                    </div>
                                @else
                                    <label @click="selectedSlot = '{{ $jadwal->id }}'"
                                           :class="selectedSlot === '{{ $jadwal->id }}' ? 'border-mauve bg-soft/40 ring-1 ring-mauve' : 'border-line bg-page hover:border-muted/50'"
                                           class="relative flex flex-col p-4 rounded-2xl border cursor-pointer transition-all duration-200 group">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-xs font-bold text-plum">
                                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('l, d M Y') }}
                                            </span>
                                            <input type="radio" name="jadwal_id" value="{{ $jadwal->id }}" class="text-mauve-dark accent-mauve focus:ring-mauve w-4 h-4" required>
                                        </div>
                                        <div class="flex items-center gap-1.5 text-xs text-muted mt-1">
                                            <svg class="w-3.5 h-3.5 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="font-medium text-plum">
                                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }} WIB
                                            </span>
                                        </div>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Informasi Biaya & Sesi -->
                    <div class="bg-soft/50 border border-line rounded-2xl p-4 flex items-center justify-between text-xs text-plum">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-mauve-dark flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Durasi sesi konsultasi: <strong>{{ $konselor->durasi_sesi ?? 60 }} menit</strong> (melalui chat privat aman).</span>
                        </div>
                        <span class="font-bold text-mauve-dark">
                            Rp {{ number_format($konselor->tarif ?? $konselor->harga_sesi ?? $konselor->harga ?? 0, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-line/60">
                        <a href="{{ route('konsultasi.index') }}" class="px-5 py-3 bg-soft text-plum rounded-2xl text-xs font-semibold hover:bg-line transition-all">
                            Batal
                        </a>
                        <button type="submit" class="px-7 py-3 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition-all active:scale-[0.98] flex items-center gap-2">
                            <span>Konfirmasi Pemesanan Sesi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection