@extends('layouts.admin')

@section('content')
<div class="p-6 sm:p-8 space-y-6">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-serif font-bold text-plum tracking-tight">Verifikasi Akun Konselor</h1>
            <p class="text-xs sm:text-sm text-muted mt-1">Tinjau profil dan dokumen legalitas (STR & SIPP) calon konselor sebelum menyetujui izin praktik.</p>
        </div>

        <!-- Filter Status Tab -->
        <div class="inline-flex items-center p-1.5 bg-soft/70 rounded-2xl border border-line text-xs font-semibold">
            <a href="{{ route('admin.konselor.index', ['status' => 'menunggu']) }}" 
               class="px-4 py-2 rounded-xl transition-all duration-200 {{ $status === 'menunggu' ? 'bg-plum text-white shadow-sm' : 'text-muted hover:text-plum' }}">
                Menunggu Verifikasi
            </a>
            <a href="{{ route('admin.konselor.index', ['status' => 'disetujui']) }}" 
               class="px-4 py-2 rounded-xl transition-all duration-200 {{ $status === 'disetujui' ? 'bg-plum text-white shadow-sm' : 'text-muted hover:text-plum' }}">
                Disetujui
            </a>
            <a href="{{ route('admin.konselor.index', ['status' => 'ditolak']) }}" 
               class="px-4 py-2 rounded-xl transition-all duration-200 {{ $status === 'ditolak' ? 'bg-plum text-white shadow-sm' : 'text-muted hover:text-plum' }}">
                Ditolak
            </a>
        </div>
    </div>

    <!-- Alert Sukses / Banner Notifikasi Hijau -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-3 transition-all animate-fadeIn">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 font-bold">
                <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            </div>
            <div>
                <span class="block text-emerald-900 font-bold">Berhasil!</span>
                <span class="text-emerald-700 font-normal">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-[#F6DEDC] border border-[#B3261E]/30 text-[#B3261E] rounded-2xl text-xs sm:text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabel Daftar Konselor -->
    <div class="bg-white rounded-2xl border border-line overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-page text-plum border-b border-line text-xs font-bold tracking-wide">
                        <th class="p-4 sm:px-6">Konselor</th>
                        <th class="p-4 sm:px-6">Spesialisasi / Keahlian</th>
                        <th class="p-4 sm:px-6">Kelengkapan Profil</th>
                        <th class="p-4 sm:px-6">Legalitas (STR/SIPP)</th>
                        <th class="p-4 sm:px-6">Dokumen</th>
                        <th class="p-4 sm:px-6">Status Verifikasi</th>
                        <th class="p-4 sm:px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/60">
                    @forelse($konselors as $konselor)
                        @php
                            $kelengkapan = $konselor->kelengkapanProfil();
                            $isLengkap = $kelengkapan['is_lengkap'];
                        @endphp
                        <tr class="hover:bg-page/80 transition-colors duration-150">
                            <!-- Nama & Email -->
                            <td class="p-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center font-bold text-sm shrink-0">
                                        {{ strtoupper(substr($konselor->user->nama ?? 'K', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-plum block leading-tight">{{ $konselor->user->nama ?? '-' }}</span>
                                        <span class="text-[11px] text-muted">{{ $konselor->user->email ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Spesialisasi -->
                            <td class="p-4 sm:px-6 text-xs text-plum">
                                @if(!empty($konselor->spesialisasi))
                                    <span class="inline-block px-2.5 py-1 rounded-xl bg-soft text-mauve-dark text-[11px] font-semibold">
                                        {{ is_array($konselor->spesialisasi) ? implode(', ', $konselor->spesialisasi) : $konselor->spesialisasi }}
                                    </span>
                                @else
                                    <span class="text-muted">{{ $konselor->bidang_keahlian ?? 'Psikolog Klinis' }}</span>
                                @endif
                            </td>

                            <!-- Status Kelengkapan Profil & Kredensial -->
                            <td class="p-4 sm:px-6">
                                @if($isLengkap)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Profil Lengkap (100%)
                                    </span>
                                @else
                                    <div>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-300" 
                                              title="{{ implode(', ', $kelengkapan['missing']) }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Belum Lengkap ({{ $kelengkapan['persentase'] }}%)
                                        </span>
                                        <span class="block text-[11px] text-muted mt-1 font-medium">
                                            {{ count($kelengkapan['missing']) }} data wajib belum terisi
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <!-- Legalitas STR / SIPP -->
                            <td class="p-4 sm:px-6 text-xs text-plum">
                                <div>STR: <span class="font-mono text-muted">{{ $konselor->no_str ?? '-' }}</span></div>
                                <div>SIPP: <span class="font-mono text-muted">{{ $konselor->no_sipp ?? '-' }}</span></div>
                            </td>

                            <!-- Dokumen Bukti Legalitas -->
                            <td class="p-4 sm:px-6">
                                @if($konselor->dokumen_verifikasi)
                                    <a href="{{ asset('storage/' . $konselor->dokumen_verifikasi) }}" target="_blank" 
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-soft hover:bg-line text-mauve-dark rounded-xl text-xs font-semibold transition active:scale-[0.98]">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        <span>Lihat Berkas</span>
                                    </a>
                                @else
                                    <span class="text-xs text-muted italic">Belum unggah</span>
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td class="p-4 sm:px-6">
                                @if($konselor->status_verifikasi === 'disetujui')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Disetujui
                                    </span>
                                @elseif($konselor->status_verifikasi === 'ditolak')
                                    <div>
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-rose-100 text-rose-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Ditolak
                                        </span>
                                        @if($konselor->alasan_penolakan)
                                            <p class="text-[11px] text-rose-600 mt-1 max-w-xs leading-tight">{{ $konselor->alasan_penolakan }}</p>
                                        @endif
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-semibold bg-amber-100 text-amber-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu
                                    </span>
                                @endif
                            </td>

                            <!-- Tombol Aksi -->
                            <td class="p-4 sm:px-6 text-right space-x-2 whitespace-nowrap">
                                <!-- Tombol Modal Detail -->
                                <button type="button" 
                                        onclick="openDetailModal({{ json_encode([
                                            'nama' => $konselor->user->nama ?? '-',
                                            'email' => $konselor->user->email ?? '-',
                                            'no_str' => $konselor->no_str ?? 'Belum diisi',
                                            'no_sipp' => $konselor->no_sipp ?? 'Belum diisi',
                                            'bidang_keahlian' => !empty($konselor->spesialisasi) ? (is_array($konselor->spesialisasi) ? implode(', ', $konselor->spesialisasi) : $konselor->spesialisasi) : ($konselor->bidang_keahlian ?? 'Umum'),
                                            'status_verifikasi' => ucfirst($konselor->status_verifikasi),
                                            'dokumen_url' => $konselor->dokumen_verifikasi ? asset('storage/' . $konselor->dokumen_verifikasi) : null,
                                            'is_lengkap' => $isLengkap,
                                            'persentase' => $kelengkapan['persentase'],
                                            'missing' => array_values($kelengkapan['missing'])
                                        ]) }})"
                                        class="px-3.5 py-1.5 bg-soft hover:bg-line text-plum rounded-xl text-xs font-semibold transition active:scale-[0.98]">
                                    Detail
                                </button>

                                <!-- Tombol Setujui (Terkunci jika profil belum lengkap) -->
                                @if($konselor->status_verifikasi !== 'disetujui')
                                    @if($isLengkap)
                                        <form method="POST" action="{{ route('admin.konselor.verifikasi', $konselor->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menyetujui akun konselor ini?')"
                                                    class="px-3.5 py-1.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition active:scale-[0.98]">
                                                Setujui
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" 
                                                disabled 
                                                title="Tidak dapat disetujui: Profil dan kredensial konselor baru terisi {{ $kelengkapan['persentase'] }}%"
                                                class="px-3.5 py-1.5 bg-line text-muted border border-line-strong rounded-full text-xs font-semibold cursor-not-allowed inline-flex items-center gap-1 opacity-75">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            <span>Setujui</span>
                                        </button>
                                    @endif
                                @endif

                                <!-- Tombol Tolak -->
                                @if($konselor->status_verifikasi !== 'ditolak')
                                    <button type="button"
                                            onclick="openTolakModal('{{ route('admin.konselor.tolak', $konselor->id) }}')"
                                            class="px-3.5 py-1.5 border border-rose-300 text-rose-700 hover:bg-rose-50 rounded-xl text-xs font-semibold transition active:scale-[0.98]">
                                        Tolak
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-muted text-xs sm:text-sm">
                                <div class="w-12 h-12 rounded-2xl bg-soft text-mauve-dark flex items-center justify-center mx-auto text-xl mb-3">
                                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
                                </div>
                                Tidak ada data calon konselor dengan status <span class="font-bold">"{{ $status }}"</span>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($konselors->hasPages())
            <div class="p-4 border-t border-line/60">
                {{ $konselors->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Pop-up Detail Konselor -->
<div id="modalDetailKonselor" class="fixed inset-0 z-50 flex items-center justify-center bg-plum/50 backdrop-blur-xs hidden p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-8 relative max-h-[90vh] overflow-y-auto border border-line">
        <div class="flex justify-between items-center pb-4 border-b border-line/70 mb-5">
            <h3 class="text-lg font-serif font-bold text-plum">Detail Berkas & Profil Konselor</h3>
            <button type="button" onclick="closeDetailModal()" class="text-muted hover:text-plum text-base font-bold p-1"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
        </div>

        <div class="space-y-4 text-xs">
            <div>
                <span class="block font-bold text-plum tracking-wide text-[11px]">Nama Lengkap</span>
                <p id="det-nama" class="mt-1 text-sm text-plum font-semibold">-</p>
            </div>
            <div>
                <span class="block font-bold text-plum tracking-wide text-[11px]">Alamat Email</span>
                <p id="det-email" class="mt-1 text-sm text-muted font-medium">-</p>
            </div>

            <!-- Status Kelengkapan di Modal -->
            <div class="p-3.5 bg-page rounded-2xl border border-line">
                <div class="flex items-center justify-between mb-1">
                    <span class="font-bold text-plum tracking-wide text-[11px]">Kelengkapan Data</span>
                    <span id="det-persentase" class="font-bold text-xs text-mauve-dark">0%</span>
                </div>
                <div id="det-missing-box" class="text-[11px] text-muted mt-1 space-y-1">
                    <!-- Missing items list -->
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="block font-bold text-plum tracking-wide text-[11px]">Nomor STR</span>
                    <p id="det-str" class="mt-1 text-sm font-mono text-plum">-</p>
                </div>
                <div>
                    <span class="block font-bold text-plum tracking-wide text-[11px]">Nomor SIPP</span>
                    <p id="det-sipp" class="mt-1 text-sm font-mono text-plum">-</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="block font-bold text-plum tracking-wide text-[11px]">Bidang / Spesialisasi</span>
                    <p id="det-keahlian" class="mt-1 text-sm text-plum font-medium">-</p>
                </div>
                <div>
                    <span class="block font-bold text-plum tracking-wide text-[11px]">Status Verifikasi</span>
                    <p id="det-status" class="mt-1 text-sm font-bold text-mauve-dark">-</p>
                </div>
            </div>
            <div>
                <span class="block font-bold text-plum tracking-wide text-[11px] mb-2">Dokumen Legalitas (STR / SIPP)</span>
                <div id="det-dokumen-wrapper" class="p-4 bg-page rounded-2xl border border-line text-center">
                    <!-- Dynamic Document Link -->
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-line/70 text-right">
            <button type="button" onclick="closeDetailModal()" class="px-5 py-2.5 bg-soft hover:bg-line text-plum rounded-xl text-xs font-bold transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Pop-up Alasan Penolakan (Vanilla JS) -->
<div id="modalTolakKonselor" class="fixed inset-0 z-50 flex items-center justify-center bg-plum/50 backdrop-blur-xs hidden p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 sm:p-8 relative border border-line">
        <div class="flex justify-between items-center pb-4 border-b border-line/70 mb-5">
            <h3 class="text-lg font-serif font-bold text-plum">Tolak Verifikasi Konselor</h3>
            <button type="button" onclick="closeTolakModal()" class="text-muted hover:text-plum text-base font-bold p-1"><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
        </div>

        <form id="formTolakKonselor" method="POST" action="" class="space-y-4">
            @csrf
            <div>
                <label for="alasan_penolakan" class="block text-xs font-bold text-plum mb-1.5">
                    Alasan Penolakan <span class="text-rose-500">*</span>
                </label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" rows="4" required
                          placeholder="Jelaskan alasan penolakan berkas (misal: dokumen STR kedaluwarsa, resolusi scan blur, dsb.)..."
                          class="w-full text-xs p-3.5 rounded-2xl border border-line focus:outline-none focus:ring-1 focus:ring-mauve focus:border-mauve transition"></textarea>
                <p class="text-[11px] text-muted mt-1">Alasan ini akan ditampilkan ke konselor terkait pada dashboard mereka.</p>
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeTolakModal()" 
                        class="px-4 py-2.5 bg-soft hover:bg-line text-plum rounded-xl text-xs font-semibold transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold transition">
                    Kirim Penolakan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openDetailModal(data) {
    document.getElementById('det-nama').innerText = data.nama;
    document.getElementById('det-email').innerText = data.email;
    document.getElementById('det-str').innerText = data.no_str;
    document.getElementById('det-sipp').innerText = data.no_sipp;
    document.getElementById('det-keahlian').innerText = data.bidang_keahlian;
    document.getElementById('det-status').innerText = data.status_verifikasi;

    const persentaseEl = document.getElementById('det-persentase');
    const missingBox = document.getElementById('det-missing-box');

    if (data.is_lengkap) {
        persentaseEl.innerHTML = `<span class="text-emerald-700">Lengkap (100%)</span>`;
        missingBox.innerHTML = `<p class="text-emerald-700">Semua data identitas, spesialisasi, dan kredensial legalitas telah terisi lengkap.</p>`;
    } else {
        persentaseEl.innerHTML = `<span class="text-amber-800">Terisi ${data.persentase}%</span>`;
        let itemsHtml = '<p class="text-rose-700 font-semibold mb-1">Data belum lengkap:</p><ul class="list-disc list-inside space-y-0.5">';
        (data.missing || []).forEach(item => {
            itemsHtml += `<li>${item}</li>`;
        });
        itemsHtml += '</ul>';
        missingBox.innerHTML = itemsHtml;
    }

    const docWrapper = document.getElementById('det-dokumen-wrapper');
    if (data.dokumen_url) {
        docWrapper.innerHTML = `
            <a href="${data.dokumen_url}" target="_blank" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                <span>Lihat Dokumen Legalitas (PDF/Gambar)</span>
            </a>
        `;
    } else {
        docWrapper.innerHTML = `<span class="text-xs text-muted italic">Belum mengunggah dokumen verifikasi.</span>`;
    }

    document.getElementById('modalDetailKonselor').classList.remove('hidden');
}

function closeDetailModal() {
    document.getElementById('modalDetailKonselor').classList.add('hidden');
}

function openTolakModal(url) {
    document.getElementById('formTolakKonselor').action = url;
    document.getElementById('modalTolakKonselor').classList.remove('hidden');
}

function closeTolakModal() {
    document.getElementById('modalTolakKonselor').classList.add('hidden');
}
</script>
@endsection
