@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-line p-8 my-10 text-center">
    <h1 class="text-2xl font-bold text-plum mb-3">Verifikasi Email Anda</h1>
    <p class="text-sm text-muted mb-6">
        Terima kasih telah mendaftar! Sebelum mulai, silakan verifikasi alamat email Anda melalui tautan yang baru saja kami kirimkan.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 bg-success-100 border border-success-600 text-success-600 p-3 rounded-xl text-sm">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="flex items-center justify-between mt-4">
        <form method="POST" action="{{ route('verification.send') }}" onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerText = 'Mengirim...';">
            @csrf
            <button type="submit" class="py-2 px-4 bg-plum-dark hover:bg-plum text-white font-medium rounded-full text-sm transition disabled:opacity-50 disabled:cursor-not-allowed">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-muted hover:text-mauve-dark underline">
                Keluar
            </button>
        </form>
    </div>
</div>
@endsection
