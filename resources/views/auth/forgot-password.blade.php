<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pulihkan Kata Sandi — Ruang Puan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|newsreader:400,500,600,400i&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-heading { font-family: 'Manrope', system-ui, sans-serif; font-weight: 700; }
        body { font-family: 'Manrope', system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-page text-plum antialiased flex items-center justify-center p-4 sm:p-6">

<div class="max-w-md w-full bg-white rounded-2xl border border-line p-8 sm:p-10">
    <div class="flex items-center gap-3 mb-8">
        <x-logo :tagline="false" />
        <span class="text-xs text-muted ml-1">Pemulihan akun</span>
    </div>

    <h1 class="font-heading text-2xl sm:text-3xl mb-3 text-plum">Lupa kata sandi?</h1>
    <p class="text-xs text-muted mb-6 leading-relaxed">
        Masukkan alamat email terdaftar kamu, dan kami akan menyiapkan tautan untuk mengatur ulang kata sandi kamu.
    </p>

    @if (session('status'))
        <div class="mb-6 bg-soft border border-line text-mauve-dark p-4 rounded-xl text-xs font-medium leading-relaxed">
            <p>{{ session('status') }}</p>
            @if (session('reset_url'))
                <a href="{{ session('reset_url') }}" class="mt-2.5 inline-flex items-center gap-1 font-bold underline text-plum hover:text-mauve-dark transition">
                    Reset Kata Sandi Sekarang
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @endif
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 bg-[#F6DEDC] border border-[#B3261E]/30 text-[#B3261E] p-4 rounded-2xl text-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-xs font-bold text-plum mb-1.5">Email Terdaftar</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-line bg-white px-4 py-3 text-xs text-plum placeholder-muted/50 focus:border-mauve focus:ring-1 focus:ring-mauve focus:outline-none transition">
        </div>

        <button type="submit"
                class="w-full py-3.5 px-4 bg-plum hover:bg-plum-dark text-white text-xs font-bold rounded-full transition-all duration-200 active:scale-[0.98] flex items-center justify-center gap-2 mt-2">
            Kirim Tautan Reset Sandi
        </button>

        <div class="text-center pt-4">
            <a href="{{ route('login') }}" class="text-xs font-bold text-mauve-dark hover:underline inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke halaman masuk
            </a>
        </div>
    </form>
</div>

</body>
</html>