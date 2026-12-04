<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi - Ruang Puan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800|newsreader:400,500,600,400i&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-soft/50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl border border-soft p-8">
        <h2 class="text-2xl font-bold text-plum mb-2">Buat Kata Sandi Baru</h2>
        <p class="text-sm text-muted mb-6">Masukkan kata sandi baru untuk akun <strong>{{ $email }}</strong>.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-sm text-red-600">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label for="password" class="block text-sm font-medium text-plum mb-1">Kata Sandi Baru</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-2.5 rounded-xl border border-line focus:border-mauve focus:ring-2 focus:ring-line outline-none transition">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-plum mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    class="w-full px-4 py-2.5 rounded-xl border border-line focus:border-mauve focus:ring-2 focus:ring-line outline-none transition">
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-plum hover:bg-plum-dark text-white font-semibold rounded-full transition cursor-pointer">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>
</body>
</html>