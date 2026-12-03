@php
    $inisial = collect(preg_split('/\s+/', trim($namaLawan)))->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $statusTeks = $aktif ? 'Sesi berlangsung' : ($berakhir ? 'Sesi selesai' : 'Belum dimulai');
@endphp

<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <a href="{{ $peran === 'konselor' ? route('konselor.riwayat') : route('pengguna.riwayat-konsultasi') }}"
       class="inline-flex items-center gap-1.5 mb-4 text-sm font-semibold text-muted hover:text-plum transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        {{ $peran === 'konselor' ? 'Riwayat sesi' : 'Riwayat konsultasi' }}
    </a>

    <div class="bg-white border border-line rounded-2xl overflow-hidden flex flex-col h-[calc(100vh-14rem)] min-h-[420px]">

        {{-- Header percakapan --}}
        <div class="px-4 sm:px-5 py-3.5 border-b border-line flex items-center gap-3 shrink-0">
            <div class="w-10 h-10 rounded-full bg-plum text-white flex items-center justify-center text-sm font-bold shrink-0" aria-hidden="true">{{ $inisial }}</div>
            <div class="min-w-0 flex-1">
                <h1 class="text-base font-bold text-plum truncate leading-tight">{{ $namaLawan }}</h1>
                <p class="text-xs text-muted mt-0.5 truncate">
                    {{ $konsultasi->waktuMulai()?->translatedFormat('l, d F Y · H:i') }}
                    &ndash; {{ $konsultasi->waktuSelesai()?->format('H:i') }}
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span id="titik-sesi" class="w-2 h-2 rounded-full {{ $aktif ? 'bg-success-600' : 'bg-line-strong' }}"></span>
                <span id="badge-sesi" class="text-xs font-semibold {{ $aktif ? 'text-success-600' : 'text-muted' }}">{{ $statusTeks }}</span>
            </div>
        </div>

        {{-- Daftar pesan --}}
        <div id="kotak-pesan" class="flex-1 overflow-y-auto px-4 sm:px-5 py-4 bg-page flex flex-col gap-1">
            <div id="kosong" class="m-auto text-center max-w-xs py-10">
                <div class="mx-auto mb-3 w-10 h-10 rounded-full bg-sand text-muted flex items-center justify-center">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <p class="text-sm font-semibold text-plum">Belum ada pesan</p>
                <p class="text-xs text-muted mt-1">Percakapan akan muncul di sini saat sesi berlangsung.</p>
            </div>
        </div>

        {{-- Kolom tulis pesan --}}
        <div class="border-t border-line px-3 sm:px-4 py-3 bg-white shrink-0">
            <p id="info-nonaktif" class="text-xs text-muted text-center mb-2 {{ $aktif ? 'hidden' : '' }}">
                @if ($berakhir)
                    Sesi telah berakhir. Percakapan hanya dapat dibaca.
                @else
                    Chat akan aktif pada jam sesi yang dijadwalkan.
                @endif
            </p>

            <form id="form-chat" class="flex items-end gap-2">
                <textarea id="isi" rows="1" maxlength="1000"
                          placeholder="Tulis pesan"
                          aria-label="Tulis pesan"
                          {{ $aktif ? '' : 'disabled' }}
                          class="flex-1 resize-none max-h-32 bg-page border border-line rounded-2xl px-4 py-2.5 text-sm text-plum placeholder-muted/60 focus:outline-none focus:border-mauve focus:ring-1 focus:ring-mauve disabled:bg-soft disabled:cursor-not-allowed"></textarea>
                <button id="tombol-kirim" type="submit" {{ $aktif ? '' : 'disabled' }}
                        aria-label="Kirim pesan"
                        class="w-10 h-10 shrink-0 flex items-center justify-center bg-plum hover:bg-plum-dark text-white rounded-2xl transition disabled:opacity-40 disabled:cursor-not-allowed">
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                </button>
            </form>
        </div>
    </div>

    <p class="mt-3 text-xs text-muted text-center">
        Konsultasi di Ruang Puan adalah pendampingan awal, bukan pengganti layanan medis profesional.
    </p>
</section>

<script>
(function () {
    const urlPesan = @json(route('konsultasi.chat.pesan', $konsultasi->id));
    const urlKirim = @json(route('konsultasi.chat.kirim', $konsultasi->id));
    const csrf     = @json(csrf_token());

    const kotak  = document.getElementById('kotak-pesan');
    const kosong  = document.getElementById('kosong');
    const form    = document.getElementById('form-chat');
    const isi     = document.getElementById('isi');
    const tombol  = document.getElementById('tombol-kirim');
    const info    = document.getElementById('info-nonaktif');
    const badge   = document.getElementById('badge-sesi');

    let terakhir = 0;
    let aktif = @json($aktif);

    let pengirimTerakhir = null;

    function tambahPesan(p) {
        if (kosong) kosong.remove();

        const kunci = (p.mine ? 'saya' : 'lawan') + ':' + (p.nama || '');
        const awalKelompok = kunci !== pengirimTerakhir;
        pengirimTerakhir = kunci;

        const baris = document.createElement('div');
        baris.className = 'flex ' + (p.mine ? 'justify-end' : 'justify-start') + (awalKelompok ? ' mt-3 first:mt-0' : '');

        const gelembung = document.createElement('div');
        gelembung.className = 'max-w-[80%] sm:max-w-[70%] rounded-2xl px-3.5 py-2 ' +
            (p.mine ? 'bg-plum text-white ' + (awalKelompok ? 'rounded-tr-sm' : '')
                    : 'bg-sand text-plum ' + (awalKelompok ? 'rounded-tl-sm' : ''));

        if (!p.mine && awalKelompok) {
            const nama = document.createElement('p');
            nama.className = 'text-xs font-bold mb-0.5 text-mauve-dark';
            nama.textContent = p.nama;
            gelembung.appendChild(nama);
        }

        const teks = document.createElement('p');
        teks.className = 'text-sm whitespace-pre-wrap break-words leading-relaxed';
        teks.textContent = p.isi; // textContent: aman dari XSS

        const waktu = document.createElement('p');
        waktu.className = 'text-[11px] mt-0.5 text-right ' + (p.mine ? 'text-white/70' : 'text-muted');
        waktu.textContent = p.waktu;

        gelembung.append(teks, waktu);
        baris.appendChild(gelembung);
        kotak.appendChild(baris);
    }

    function setAktif(nilai) {
        aktif = nilai;
        isi.disabled = !nilai;
        tombol.disabled = !nilai;
        info.classList.toggle('hidden', nilai);
        const titik = document.getElementById('titik-sesi');
        if (!nilai) {
            info.textContent = 'Sesi telah berakhir. Percakapan hanya dapat dibaca.';
            badge.textContent = 'Sesi selesai';
            badge.className = 'text-xs font-semibold text-muted';
            if (titik) titik.className = 'w-2 h-2 rounded-full bg-line-strong';
        } else {
            badge.textContent = 'Sesi berlangsung';
            badge.className = 'text-xs font-semibold text-success-600';
            if (titik) titik.className = 'w-2 h-2 rounded-full bg-success-600';
        }
    }

    async function ambilPesan() {
        try {
            const res = await fetch(urlPesan + '?after=' + terakhir, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            const dekat = kotak.scrollHeight - kotak.scrollTop - kotak.clientHeight < 80;
            data.pesan.forEach(p => { tambahPesan(p); terakhir = p.id; });
            if (data.pesan.length && dekat) kotak.scrollTop = kotak.scrollHeight;

            if (data.aktif !== aktif) setAktif(data.aktif);
        } catch (e) { /* abaikan, coba lagi di polling berikutnya */ }
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const teks = isi.value.trim();
        if (!teks || !aktif) return;

        tombol.disabled = true;
        try {
            const res = await fetch(urlKirim, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ isi_pesan: teks })
            });
            if (res.ok) {
                isi.value = '';
                sesuaikanTinggi();
                await ambilPesan();
                kotak.scrollTop = kotak.scrollHeight;
            } else if (res.status === 403) {
                setAktif(false);
            }
        } finally {
            if (aktif) tombol.disabled = false;
            isi.focus();
        }
    });

    // kolom tulis ikut membesar sesuai isi
    function sesuaikanTinggi() {
        isi.style.height = 'auto';
        isi.style.height = Math.min(isi.scrollHeight, 128) + 'px';
    }
    isi.addEventListener('input', sesuaikanTinggi);

    // Enter = kirim, Shift+Enter = baris baru
    isi.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    ambilPesan().then(() => { kotak.scrollTop = kotak.scrollHeight; });
    setInterval(ambilPesan, 3000); // polling tiap 3 detik
})();
</script>
