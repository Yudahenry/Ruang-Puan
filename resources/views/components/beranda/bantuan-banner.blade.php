@props(['wilayahList', 'layananList'])

{{-- Section: Bantuan + Jejak Langkahmu --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        {{-- Banner Kiri: Temukan bantuan di sekitarmu (3/5 width) --}}
        <div class="lg:col-span-3 bg-plum rounded-2xl p-7 lg:p-8 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="relative z-10 space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-white font-bold text-xl backdrop-blur-md">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <h3 class="text-xl font-serif font-medium">Temukan bantuan di sekitarmu</h3>
                <p class="text-xs text-soft/80 font-light leading-relaxed max-w-md">
                    Cari lembaga pendampingan sesuai wilayah dan layanan yang kamu butuhkan.
                </p>

                {{-- Form Filter Direktori --}}
                <form action="{{ route('direktori.index') }}" method="GET" class="pt-2">
                    <div class="flex flex-col sm:flex-row items-stretch gap-3">
                        <div class="flex-1">
                            <select name="wilayah" class="w-full bg-plum/60 border border-white/20 rounded-xl px-4 py-3 text-xs text-white focus:outline-none focus:ring-2 focus:ring-white/40 appearance-none" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%23EEE7F2%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22M6 8l4 4 4-4%22/></svg>'); background-repeat: no-repeat; background-position: right 0.8rem center; background-size: 1.2em 1.2em; padding-right: 2.5rem;">
                                <option value="" class="text-plum">Pilih wilayah</option>
                                @foreach($wilayahList ?? [] as $wilayah)
                                    <option value="{{ $wilayah }}" class="text-plum">{{ $wilayah }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <select name="jenis_layanan" class="w-full bg-plum/60 border border-white/20 rounded-xl px-4 py-3 text-xs text-white focus:outline-none focus:ring-2 focus:ring-white/40 appearance-none" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%23EEE7F2%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22M6 8l4 4 4-4%22/></svg>'); background-repeat: no-repeat; background-position: right 0.8rem center; background-size: 1.2em 1.2em; padding-right: 2.5rem;">
                                <option value="" class="text-plum">Jenis layanan</option>
                                @foreach($layananList ?? [] as $layanan)
                                    <option value="{{ $layanan }}" class="text-plum">{{ $layanan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="px-5 py-3 bg-white hover:bg-soft text-mauve-dark rounded-xl text-xs font-semibold transition flex items-center justify-center space-x-2 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            <span>Cari bantuan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Banner Kanan: Jejak Langkahmu (2/5 width) --}}
        <div class="lg:col-span-2 bg-white rounded-2xl p-7 lg:p-8 flex flex-col justify-between border border-line relative overflow-hidden">
            <div class="space-y-4 relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-soft flex items-center justify-center text-mauve-dark font-bold text-lg">
                    <svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3 class="text-xl font-serif font-medium text-plum">Jejak langkahmu</h3>
                <p class="text-xs text-muted font-light leading-relaxed">
                    Tinjau laporan, sesi konsultasi, dan pembayaranmu dalam satu tempat.
                </p>
            </div>

            <div class="pt-6 relative z-10">
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('pelaporan.riwayat') }}" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition group">
                        <span><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4M10 9H8M16 13H8M16 17H8"/></svg> Riwayat Laporan</span>
                        </a>

                    <a href="{{ route('pengguna.riwayat-konsultasi') }}" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-plum hover:bg-plum-dark text-white rounded-full text-xs font-semibold transition group">
                        <span><svg class="inline-block w-[1.15em] h-[1.15em] align-[-0.2em] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg> Riwayat Konsultasi</span>
                        </a>
                </div>
            </div>
        </div>
    </div>
</section>