<div class="space-y-6" x-data="{ kategori: '{{ old('jenis_kasus', '') }}' }">
    {{-- Section Header --}}
    <div class="flex items-start gap-3.5">
        <div class="w-7 h-7 rounded-full bg-[#EEE7F2] text-[#643B62] text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5 shadow-inner">
            02
        </div>
        <div>
            <h2 class="text-lg font-serif font-bold text-[#3E293F] tracking-tight">Ceritakan kejadian yang kamu alami</h2>
            <p class="text-xs text-[#746B77] mt-0.5">Tuliskan sesuai yang kamu ingat. Tidak harus dengan bahasa formal.</p>
        </div>
    </div>

    {{-- Kategori Kasus --}}
    <div class="space-y-2">
        <div>
            <label class="block text-xs font-bold text-[#3E293F] uppercase tracking-wider">Kategori kasus</label>
            <p class="text-xs text-[#746B77] mt-0.5">Pilih kategori yang paling sesuai.</p>
        </div>

        <div class="flex flex-wrap gap-2.5 pt-1">
            @php
                $kategoriList = [
                    'kekerasan_fisik' => 'Kekerasan fisik',
                    'kekerasan_psikis' => 'Kekerasan psikis',
                    'kekerasan_seksual' => 'Kekerasan seksual',
                    'kdrt' => 'KDRT',
                    'kekerasan_online' => 'Kekerasan berbasis online',
                ];
            @endphp

            @foreach($kategoriList as $key => $label)
                <label 
                    @click="kategori = '{{ $key }}'"
                    :class="kategori === '{{ $key }}' ? 'border-[#643B62] ring-1 ring-[#643B62] bg-[#EEE7F2]/40 text-[#3E293F] font-semibold' : 'border-[#DCD5DD] bg-[#FCFAF8] text-[#746B77] hover:border-[#746B77]/50 hover:bg-white'"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full border text-xs cursor-pointer transition-all duration-150 shadow-2xs">
                    <input type="radio" name="jenis_kasus" value="{{ $key }}" x-model="kategori" class="sr-only">
                    <div class="flex-shrink-0">
                        <template x-if="kategori === '{{ $key }}'">
                            <div class="w-3.5 h-3.5 rounded-full border-2 border-[#643B62] flex items-center justify-center">
                                <div class="w-1.5 h-1.5 rounded-full bg-[#643B62]"></div>
                            </div>
                        </template>
                        <template x-if="kategori !== '{{ $key }}'">
                            <div class="w-3.5 h-3.5 rounded-full border border-[#DCD5DD]"></div>
                        </template>
                    </div>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>

        @error('jenis_kasus')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kronologi Kejadian --}}
    <div class="space-y-1.5">
        <label for="kronologi" class="block text-xs font-bold text-[#3E293F] uppercase tracking-wider">Kronologi kejadian</label>
        <textarea 
            id="kronologi" 
            name="kronologi" 
            rows="6" 
            required
            placeholder="Mulai dari apa yang terjadi, siapa yang terlibat, dan bagaimana urutan kejadiannya. Ceritakan sejauh yang kamu nyaman bagikan..."
            class="w-full rounded-2xl border @error('kronologi') border-rose-600 ring-1 ring-rose-600 @else border-[#DCD5DD] @enderror bg-[#FCFAF8] p-4 text-sm text-[#3E293F] placeholder-[#746B77]/50 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] transition focus:outline-none resize-y leading-relaxed shadow-inner">{{ old('kronologi') }}</textarea>
        
        <p class="text-xs text-[#746B77]">Kamu boleh berhenti sejenak saat menulis.</p>
        
        @error('kronologi')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal & Waktu Kejadian (2 Kolom) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        {{-- Tanggal Kejadian --}}
        <div class="space-y-1.5">
            <label for="tanggal_kejadian" class="block text-xs font-bold text-[#3E293F] uppercase tracking-wider">Tanggal kejadian</label>
            <div class="relative">
                <input 
                    id="tanggal_kejadian" 
                    type="date" 
                    name="tanggal_kejadian" 
                    value="{{ old('tanggal_kejadian') }}"
                    required
                    placeholder="Pilih tanggal"
                    onclick="this.showPicker && this.showPicker()"
                    class="w-full rounded-2xl border @error('tanggal_kejadian') border-rose-600 ring-1 ring-rose-600 @else border-[#DCD5DD] @enderror bg-[#FCFAF8] px-4 py-3 pr-10 text-xs sm:text-sm text-[#3E293F] placeholder-[#746B77]/50 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] transition focus:outline-none cursor-pointer shadow-inner">
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#746B77]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            @error('tanggal_kejadian')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Waktu Kejadian --}}
        <div class="space-y-1.5">
            <label for="waktu_kejadian" class="block text-xs font-bold text-[#3E293F] uppercase tracking-wider">Waktu kejadian</label>
            <div class="relative">
                <input 
                    id="waktu_kejadian" 
                    type="text" 
                    name="waktu_kejadian" 
                    value="{{ old('waktu_kejadian') }}"
                    placeholder="Contoh: sekitar pukul 14.00"
                    class="w-full rounded-2xl border @error('waktu_kejadian') border-rose-600 ring-1 ring-rose-600 @else border-[#DCD5DD] @enderror bg-[#FCFAF8] px-4 py-3 pr-10 text-xs sm:text-sm text-[#3E293F] placeholder-[#746B77]/50 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] transition focus:outline-none shadow-inner">
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#746B77]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            @error('waktu_kejadian')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Lokasi Kejadian Terstruktur (Dropdown Berantai Provinsi -> Kota -> Kecamatan + Alamat Detail) --}}
    <div class="space-y-4 pt-2 border-t border-[#DCD5DD]/50"
         x-data="{
             provinsis: [],
             kotas: [],
             kecamatans: [],
             selectedProvinsi: '{{ old('provinsi_kode', '') }}',
             selectedKota: '{{ old('kota_kode', '') }}',
             selectedKecamatan: '{{ old('kecamatan_kode', '') }}',
             loadingProvinsi: false,
             loadingKota: false,
             loadingKecamatan: false,

             async init() {
                 await this.fetchProvinsi();
                 if (this.selectedProvinsi) {
                     await this.fetchKota(this.selectedProvinsi, false);
                     if (this.selectedKota) {
                         await this.fetchKecamatan(this.selectedKota, false);
                     }
                 }
             },

             async fetchProvinsi() {
                 this.loadingProvinsi = true;
                 try {
                     const res = await fetch('{{ route('api.wilayah.provinsi') }}');
                     this.provinsis = await res.json();
                 } catch (e) {
                     console.error('Gagal memuat provinsi', e);
                 } finally {
                     this.loadingProvinsi = false;
                 }
             },

             async onProvinsiChange() {
                 this.selectedKota = '';
                 this.selectedKecamatan = '';
                 this.kotas = [];
                 this.kecamatans = [];
                 if (!this.selectedProvinsi) return;
                 await this.fetchKota(this.selectedProvinsi, true);
             },

             async fetchKota(provKode, reset = true) {
                 this.loadingKota = true;
                 try {
                     const res = await fetch(`{{ route('api.wilayah.kota') }}?provinsi_kode=${provKode}`);
                     this.kotas = await res.json();
                     if (reset) {
                         this.selectedKota = '';
                         this.selectedKecamatan = '';
                         this.kecamatans = [];
                     }
                 } catch (e) {
                     console.error('Gagal memuat kota', e);
                 } finally {
                     this.loadingKota = false;
                 }
             },

             async onKotaChange() {
                 this.selectedKecamatan = '';
                 this.kecamatans = [];
                 if (!this.selectedKota) return;
                 await this.fetchKecamatan(this.selectedKota, true);
             },

             async fetchKecamatan(kotaKode, reset = true) {
                 this.loadingKecamatan = true;
                 try {
                     const res = await fetch(`{{ route('api.wilayah.kecamatan') }}?kota_kode=${kotaKode}`);
                     this.kecamatans = await res.json();
                     if (reset) {
                         this.selectedKecamatan = '';
                     }
                 } catch (e) {
                     console.error('Gagal memuat kecamatan', e);
                 } finally {
                     this.loadingKecamatan = false;
                 }
             }
         }">

        <div>
            <label class="block text-xs font-bold text-[#3E293F] uppercase tracking-wider">
                Lokasi Kejadian Terstruktur <span class="text-rose-500">*</span>
            </label>
            <p class="text-xs text-[#746B77] mt-0.5">Informasi wilayah digunakan sistem untuk merekomendasikan instansi rujukan terdekat.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            {{-- Dropdown Provinsi --}}
            <div class="space-y-1">
                <label for="provinsi_kode" class="block text-[11px] font-bold text-[#746B77]">Provinsi <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <select 
                        id="provinsi_kode" 
                        name="provinsi_kode" 
                        required
                        x-model="selectedProvinsi" 
                        @change="onProvinsiChange()"
                        class="w-full rounded-2xl border @error('provinsi_kode') border-rose-600 ring-1 ring-rose-600 @else border-[#DCD5DD] @enderror bg-[#FCFAF8] px-3.5 py-3 text-xs sm:text-sm text-[#3E293F] focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] transition focus:outline-none shadow-inner cursor-pointer">
                        <option value="">-- Pilih Provinsi --</option>
                        <template x-for="prov in provinsis" :key="prov.kode">
                            <option :value="prov.kode" x-text="prov.nama" :selected="prov.kode == selectedProvinsi"></option>
                        </template>
                    </select>
                </div>
                @error('provinsi_kode')
                    <p class="text-xs text-rose-600 mt-0.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Dropdown Kota / Kabupaten --}}
            <div class="space-y-1">
                <label for="kota_kode" class="block text-[11px] font-bold text-[#746B77]">Kota / Kabupaten <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <select 
                        id="kota_kode" 
                        name="kota_kode" 
                        required
                        x-model="selectedKota" 
                        @change="onKotaChange()"
                        :disabled="!selectedProvinsi || loadingKota"
                        class="w-full rounded-2xl border @error('kota_kode') border-rose-600 ring-1 ring-rose-600 @else border-[#DCD5DD] @enderror bg-[#FCFAF8] px-3.5 py-3 text-xs sm:text-sm text-[#3E293F] focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] transition focus:outline-none shadow-inner disabled:bg-stone-100 disabled:cursor-not-allowed cursor-pointer">
                        <option value="">-- Pilih Kota / Kab --</option>
                        <template x-for="kota in kotas" :key="kota.kode">
                            <option :value="kota.kode" x-text="kota.nama" :selected="kota.kode == selectedKota"></option>
                        </template>
                    </select>
                </div>
                @error('kota_kode')
                    <p class="text-xs text-rose-600 mt-0.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Dropdown Kecamatan --}}
            <div class="space-y-1">
                <label for="kecamatan_kode" class="block text-[11px] font-bold text-[#746B77]">Kecamatan (Opsional)</label>
                <div class="relative">
                    <select 
                        id="kecamatan_kode" 
                        name="kecamatan_kode" 
                        x-model="selectedKecamatan"
                        :disabled="!selectedKota || loadingKecamatan"
                        class="w-full rounded-2xl border @error('kecamatan_kode') border-rose-600 ring-1 ring-rose-600 @else border-[#DCD5DD] @enderror bg-[#FCFAF8] px-3.5 py-3 text-xs sm:text-sm text-[#3E293F] focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] transition focus:outline-none shadow-inner disabled:bg-stone-100 disabled:cursor-not-allowed cursor-pointer">
                        <option value="">-- Pilih Kecamatan --</option>
                        <template x-for="kec in kecamatans" :key="kec.kode">
                            <option :value="kec.kode" x-text="kec.nama" :selected="kec.kode == selectedKecamatan"></option>
                        </template>
                    </select>
                </div>
                @error('kecamatan_kode')
                    <p class="text-xs text-rose-600 mt-0.5">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Alamat Detail / Patokan Tempat --}}
        <div class="space-y-1.5">
            <label for="alamat_detail" class="block text-[11px] font-bold text-[#746B77]">
                Alamat Detail / Tempat Spesifik <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <textarea 
                    id="alamat_detail" 
                    name="alamat_detail" 
                    rows="2" 
                    required
                    placeholder="Contoh: Jl. Mangga No. 12, RT 02 / RW 05, atau di area kantor / sekolah / rumah"
                    class="w-full rounded-2xl border @error('alamat_detail') border-rose-600 ring-1 ring-rose-600 @else border-[#DCD5DD] @enderror bg-[#FCFAF8] px-4 py-3 text-xs sm:text-sm text-[#3E293F] placeholder-[#746B77]/50 focus:border-[#643B62] focus:ring-1 focus:ring-[#643B62] transition focus:outline-none resize-y shadow-inner leading-relaxed">{{ old('alamat_detail') }}</textarea>
            </div>
            <p class="text-[11px] text-[#746B77]">Tuliskan nama jalan, gedung, atau patokan tempat yang kamu ingat sebisanya.</p>
            @error('alamat_detail')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>