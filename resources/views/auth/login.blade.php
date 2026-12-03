<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Ruang Puan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|newsreader:400,500,600,400i&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-heading { font-family: 'Manrope', system-ui, sans-serif; font-weight: 700; }
        body { font-family: 'Manrope', system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-page text-plum antialiased">

<div class="min-h-screen flex flex-col lg:flex-row p-3 sm:p-4">

    {{-- PANEL KIRI (ILUSTRASI & NARASI) --}}
    <div class="hidden lg:flex lg:w-1/2 bg-soft rounded-2xl p-10 xl:p-12 flex-col justify-between">
        <div>
            <div class="flex items-center gap-3 mb-14">
                <x-logo />
            </div>

            <h2 class="font-heading text-4xl xl:text-5xl leading-[1.12] mb-5 text-plum">Kamu tidak<br>sendiri.</h2>
            <p class="text-xs text-muted max-w-xs leading-relaxed">
                Apa pun yang sedang kamu lalui, ada ruang untuk bercerita, belajar, dan melangkah bersama.
            </p>
        </div>

        <div class="mt-8">
            <div class="rounded-2xl overflow-hidden h-48 xl:h-56 bg-white/60 border border-line mb-8">
                <img src="{{ asset('images/gambar_login.jpg') }}" alt="Ilustrasi dua perempuan bercerita"
                     class="w-full h-full object-cover">
            </div>

            <p class="font-heading text-sm font-medium mb-4 text-plum">Untuk setiap langkahmu.</p>
            <ul class="space-y-3">
                <li class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-xl bg-white flex items-center justify-center shrink-0 text-mauve-dark border border-line">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-9 8l3-3h11a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14z"/></svg>
                    </span>
                    <span><span class="block text-xs font-bold text-plum">Pelaporan</span><span class="block text-[11px] text-muted">Sampaikan pengalamanmu tanpa penghakiman.</span></span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-xl bg-white flex items-center justify-center shrink-0 text-mauve-dark border border-line">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25v13m0-13C10.8 5.5 9.2 5 7.5 5S4.2 5.5 3 6.25v13C4.2 18.5 5.8 18 7.5 18s3.3.5 4.5 1.25m0-13C13.2 5.5 14.8 5 16.5 5c1.7 0 3.3.5 4.5 1.25v13C19.8 18.5 18.2 18 16.5 18c-1.7 0-3.3.5-4.5 1.25"/></svg>
                    </span>
                    <span><span class="block text-xs font-bold text-plum">Edukasi</span><span class="block text-[11px] text-muted">Kenali hakmu dan temukan pengetahuan baru.</span></span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-xl bg-white flex items-center justify-center shrink-0 text-mauve-dark border border-line">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6l3-3h11a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v14z"/></svg>
                    </span>
                    <span><span class="block text-xs font-bold text-plum">Konsultasi</span><span class="block text-[11px] text-muted">Bicarakan kebutuhanmu bersama konselor.</span></span>
                </li>
            </ul>
        </div>
    </div>

    {{-- PANEL KANAN (FORM LOGIN) --}}
    <div class="w-full lg:w-1/2 flex flex-col px-6 sm:px-12 lg:px-16 xl:px-24 py-6"
         x-data="{
            email: '{{ old('email') }}',
            password: '',
            role: '{{ old('role', 'pengguna') }}',
            show: false,
            loading: false,
            emailError() {
                if (!this.email) return '';
                if (!this.email.includes('@') || !this.email.includes('.')) return 'Format email belum valid.';
                return '';
            }
         }">

        {{-- Bar Atas --}}
        <div class="flex items-center justify-between">
            <div class="flex lg:hidden items-center gap-3">
                <x-logo size="sm" :tagline="false" />
            </div>
            <a href="{{ route('direktori.index') }}" class="ml-auto inline-flex items-center gap-1.5 text-[11px] font-semibold text-mauve-dark hover:underline">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9.5a2.5 2.5 0 114 2c-.8.6-1.5 1-1.5 2M12 17h.01"/></svg>
                Butuh bantuan?
            </a>
        </div>

        <div class="flex-1 flex flex-col justify-center max-w-md w-full mx-auto py-10">
            <p class="text-[9px] tracking-[0.2em] font-bold text-mauve-dark mb-3 ">RUANG UNTUKMU</p>
            <h1 class="font-heading text-3xl sm:text-4xl leading-[1.12] mb-3 text-plum">Selamat datang<br>kembali.</h1>
            <p class="text-xs text-muted mb-8 max-w-xs leading-relaxed">
                Masuk untuk mengakses dukungan dan informasi yang kamu butuhkan.
            </p>

            @if(session('status'))
                <div class="mb-6 bg-line border border-line-strong text-mauve-dark p-3.5 rounded-xl text-sm">
                    {{ session('status') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 bg-[#F6DEDC] border border-[#B3261E]/30 text-[#B3261E] p-4 rounded-2xl text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" @submit="loading = true" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-plum mb-1.5">Email</label>
                    <input id="email" type="email" name="email" x-model="email" required autofocus autocomplete="username"
                           placeholder="Masukkan email kamu"
                           class="w-full rounded-xl border border-line bg-white px-4 py-3 text-xs text-plum placeholder-muted/50 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none transition">
                    <p x-show="emailError()" x-text="emailError()" x-cloak class="text-xs text-[#B3261E] mt-1.5"></p>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-plum mb-1.5">Kata sandi</label>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" name="password" x-model="password" required autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               class="w-full rounded-xl border border-line bg-white px-4 py-3 pr-10 text-xs text-plum placeholder-muted/50 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none transition">
                        <button type="button" @click="show = !show" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted hover:text-plum" aria-label="Tampilkan kata sandi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-xs font-bold text-plum mb-1.5">Masuk sebagai</label>
                    <select id="role" name="role" x-model="role"
                            class="w-full rounded-xl border border-line bg-white px-4 py-3 text-xs text-plum focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none transition">
                        <option value="pengguna">Pengguna / Pelapor</option>
                        <option value="konselor">Konselor / Psikolog</option>
                        <option value="instansi">Instansi Mitra / Pendamping</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-line text-mauve-dark focus:ring-mauve w-4 h-4">
                        <span class="text-xs text-muted">Ingat saya</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-plum hover:underline">Lupa kata sandi?</a>
                </div>

                <button type="submit" :disabled="loading"
                        class="w-full py-3.5 px-4 bg-plum hover:bg-plum-dark text-white text-xs font-bold rounded-full transition-all duration-200 active:scale-[0.98] disabled:opacity-70 flex items-center justify-center gap-2 mt-2">
                    <span x-show="!loading" class="inline-flex items-center gap-2">
                        Masuk
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                    </span>
                    <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    </span>
                </button>

                <p class="text-center text-xs text-muted pt-2">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-plum underline underline-offset-2">Daftar di sini</a>
                </p>
            </form>
        </div>

        <p class="flex items-center justify-center gap-1.5 text-center text-[11px] text-muted/80">
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="9" rx="2"/><path stroke-linecap="round" d="M8 11V8a4 4 0 118 0v3"/></svg>
            Jaga ruang pribadimu. Jangan bagikan kata sandi kepada siapa pun.
        </p>
    </div>
</div>

</body>
</html>