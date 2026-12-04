@extends('layouts.konselor')

@section('konselor-content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    {{-- Header Section --}}
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-line mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('konselor.dashboard') }}" class="text-xs font-semibold text-mauve-dark hover:underline mb-3 inline-flex items-center gap-1">Kembali ke Dashboard
            </a>
            <h1 class="text-2xl sm:text-3xl font-serif font-bold text-plum mt-1">
                Chat dengan {{ $konsultasi->pemesanan->user->nama ?? 'Pengguna' }}
            </h1>
            <p class="text-xs text-muted mt-1">
                Konsultasi tanggal <span class="font-medium text-plum">{{ \Carbon\Carbon::parse($konsultasi->tanggal_konsultasi)->translatedFormat('d F Y') }}</span>
            </p>
        </div>
        <div>
            @php
                $statusBadge = match($konsultasi->status) {
                    'selesai' => 'bg-green-100 text-green-700',
                    'batal' => 'bg-red-100 text-red-700',
                    default => 'bg-soft text-mauve-dark',
                };
            @endphp
            <span class="text-xs px-3.5 py-1.5 rounded-xl font-semibold {{ $statusBadge }}">
                Status: {{ ucfirst($konsultasi->status) }}
            </span>
        </div>
    </div>

    {{-- Chat Box Area --}}
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-line mb-6 min-h-[400px] max-h-[600px] overflow-y-auto flex flex-col space-y-4">
        @forelse ($konsultasi->pesans as $pesan)
            @php $isMine = $pesan->pengirim_id == auth()->id(); @endphp
            <div class="flex flex-col max-w-[80%] sm:max-w-[70%] {{ $isMine ? 'ml-auto items-end' : 'mr-auto items-start' }}">
                <span class="text-[11px] text-muted mb-1 px-1 font-medium">
                    {{ $pesan->pengirim->nama ?? 'Pengguna' }}
                </span>
                <div class="p-4 rounded-2xl text-xs sm:text-sm leading-relaxed {{ $isMine ? 'bg-plum text-white rounded-br-xs' : 'bg-soft text-plum rounded-bl-xs' }}">
                    <p class="whitespace-pre-line">{{ $pesan->isi_pesan }}</p>
                </div>
                <span class="text-[11px] text-muted/80 mt-1 px-1">
                    {{ \Carbon\Carbon::parse($pesan->waktu_kirim ?? $pesan->created_at)->format('H:i') }} WIB
                </span>
            </div>
        @empty
            <div class="text-center py-16 my-auto">
                <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mx-auto text-xl mb-3">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <p class="text-xs text-muted">Belum ada pesan dalam sesi konsultasi ini. Mulai percakapan di bawah.</p>
            </div>
        @endforelse
    </div>

    {{-- Form Box atau Status Berakhir --}}
    @if (!in_array($konsultasi->status, ['selesai', 'batal']))
        <div class="bg-white rounded-2xl p-6 border border-line">
            <form action="{{ route('konselor.chat.store', $konsultasi->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <textarea name="isi_pesan" rows="3" placeholder="Tulis balasan untuk pengguna..." required
                              class="w-full rounded-2xl border border-line bg-page focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none px-4 py-3 text-xs sm:text-sm text-plum placeholder-muted/50 transition resize-y">{{ old('isi_pesan') }}</textarea>
                    @error('isi_pesan')
                        <p class="text-xs text-red-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition flex items-center gap-2 active:scale-[0.98]">
                        <span>Kirim Balasan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="bg-soft/60 rounded-2xl p-6 text-center border border-line">
            <p class="text-xs font-medium text-muted">Konsultasi telah berakhir. Anda hanya dapat membaca percakapan di atas.</p>
        </div>
    @endif
</div>
@endsection