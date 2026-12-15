<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Pengguna\LaporanController;
use App\Http\Controllers\Admin\AdminLaporanController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\DirektoriController;
use App\Http\Controllers\Admin\AdminEdukasiController;
use App\Http\Controllers\Admin\AdminDirektoriController;
use App\Http\Controllers\Admin\AdminKonselorController;
use App\Http\Controllers\Admin\VerifikasiKonselorController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Pengguna\KonsultasiController;
use App\Http\Controllers\Konselor\JadwalKonsultasiController;
use App\Http\Controllers\ChatKonsultasiController;
use App\Http\Controllers\Konselor\BerandaKonselorController;
use App\Http\Controllers\Konselor\RiwayatSesiController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:web,admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::match(['get', 'post'], 'logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profil/password', [\App\Http\Controllers\ProfilePasswordController::class, 'update'])->name('profile.password');
    Route::delete('profil/sesi', [\App\Http\Controllers\ProfileSessionController::class, 'destroyOthers'])->name('profile.sessions.destroy');
    Route::delete('/profil/akun', [\App\Http\Controllers\ProfileAccountController::class, 'deactivate'])->name('profile.deactivate');
    Route::post('profil/foto', [\App\Http\Controllers\ProfilePhotoController::class, 'update'])->name('profile.photo.update');
    Route::delete('profil/foto', [\App\Http\Controllers\ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');

    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth'])->prefix('konsultasi')->name('konsultasi.')->group(function () {
    Route::get('/', [KonsultasiController::class, 'index'])->name('index');
    Route::get('/pilih/{konselor}', [KonsultasiController::class, 'pilihJadwal'])->name('jadwal');
    Route::get('/konselor/{konselor}', [\App\Http\Controllers\KonselorPublikController::class, 'show'])->name('konselor.profil');
    Route::post('/store', [KonsultasiController::class, 'store'])->name('store');
    
    Route::get('/{id}/tagihan', [KonsultasiController::class, 'showTagihan'])->name('tagihan');
    Route::post('/{id}/bayar', [KonsultasiController::class, 'bayar'])->name('bayar');
});

Route::middleware(['auth', 'verified'])->prefix('konsultasi')->name('konsultasi.')->group(function () {
    Route::get('/{konsultasi}/chat', [ChatKonsultasiController::class, 'show'])->name('chat');
    Route::get('/{konsultasi}/chat/pesan', [ChatKonsultasiController::class, 'pesan'])->name('chat.pesan');
    Route::post('/{konsultasi}/chat/kirim', [ChatKonsultasiController::class, 'kirim'])->name('chat.kirim');
});

Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');
Route::get('/edukasi/{id}', [EdukasiController::class, 'show'])->name('edukasi.show');
Route::get('/direktori', [DirektoriController::class, 'index'])->name('direktori.index');

// Endpoint data wilayah Indonesia (JSON untuk dropdown berantai)
Route::prefix('api/wilayah')->name('api.wilayah.')->group(function () {
    Route::get('/provinsi', [\App\Http\Controllers\WilayahController::class, 'provinsi'])->name('provinsi');
    Route::get('/kota', [\App\Http\Controllers\WilayahController::class, 'kota'])->name('kota');
    Route::get('/kecamatan', [\App\Http\Controllers\WilayahController::class, 'kecamatan'])->name('kecamatan');
});

Route::middleware(['auth', 'role:pengguna'])->prefix('pelaporan')->name('pelaporan.')->group(function () {
    Route::get('/buat', [LaporanController::class, 'create'])->name('buat');
    Route::post('/', [LaporanController::class, 'store'])->name('store');
    Route::get('/riwayat', [LaporanController::class, 'index'])->name('riwayat');
    Route::get('/cek', [LaporanController::class, 'cek'])->name('cek');
    Route::get('/bukti/{id}', [LaporanController::class, 'unduhBukti'])->name('bukti');
});

Route::middleware(['auth'])->get('/pelaporan/lacak/{kode}', [LaporanController::class, 'lacak'])->name('pelaporan.lacak');

Route::middleware(['auth:web,admin', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [AdminLaporanController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminLaporanController::class, 'show'])->name('show');
        Route::patch('/{id}', [AdminLaporanController::class, 'updateStatus'])->name('update');
        Route::post('/{id}/verifikasi-awal', [AdminLaporanController::class, 'verifikasiAwal'])->name('verifikasi-awal');
        Route::post('/{id}/teruskan', [AdminLaporanController::class, 'teruskanKeInstansi'])->name('teruskan');
        Route::post('/penugasan/{penugasanId}/setujui-bukti', [AdminLaporanController::class, 'setujuiBukti'])->name('setujui-bukti');
        Route::post('/penugasan/{penugasanId}/tolak-bukti', [AdminLaporanController::class, 'tolakBukti'])->name('tolak-bukti');
        Route::get('/bukti-penanganan/{buktiId}', [AdminLaporanController::class, 'unduhBuktiPenanganan'])->name('bukti-penanganan');
    });

    Route::get('/edukasi', [AdminEdukasiController::class, 'index'])->name('edukasi.index');
    Route::get('/edukasi/create', [AdminEdukasiController::class, 'createMateri'])->name('edukasi.create');
    Route::post('/edukasi', [AdminEdukasiController::class, 'storeMateri'])->name('edukasi.store');
    Route::post('/edukasi/kategori', [AdminEdukasiController::class, 'storeKategori'])->name('edukasi.kategori.store');
    Route::delete('/edukasi/{id}', [AdminEdukasiController::class, 'destroyMateri'])->name('edukasi.destroy');
    Route::get('/edukasi/{id}/edit', [AdminEdukasiController::class, 'editMateri'])->name('edukasi.edit');
    Route::put('/edukasi/{id}', [AdminEdukasiController::class, 'updateMateri'])->name('edukasi.update');

    Route::get('/direktori', [AdminDirektoriController::class, 'index'])->name('direktori.index');
    Route::get('/direktori/create', [AdminDirektoriController::class, 'create'])->name('direktori.create');
    Route::post('/direktori', [AdminDirektoriController::class, 'store'])->name('direktori.store');
    Route::get('/direktori/{id}/edit', [AdminDirektoriController::class, 'edit'])->name('direktori.edit');
    Route::put('/direktori/{id}', [AdminDirektoriController::class, 'update'])->name('direktori.update');
    Route::patch('/direktori/{id}/toggle-status', [AdminDirektoriController::class, 'toggleStatus'])->name('direktori.toggle-status');
    Route::delete('/direktori/{id}', [AdminDirektoriController::class, 'destroy'])->name('direktori.destroy');

    Route::resource('instansi', \App\Http\Controllers\Admin\AdminInstansiController::class)->except(['show']);
    Route::patch('/instansi/{id}/toggle-status', [\App\Http\Controllers\Admin\AdminInstansiController::class, 'toggleStatus'])->name('instansi.toggle-status');

    Route::get('/konselor', [AdminKonselorController::class, 'index'])->name('konselor.index');
    Route::post('/konselor/{id}/verifikasi', [AdminKonselorController::class, 'verifikasi'])->name('konselor.verifikasi');
    Route::post('/konselor/{id}/tolak', [AdminKonselorController::class, 'tolak'])->name('konselor.tolak');
    Route::get('/verifikasi-konselor', [AdminKonselorController::class, 'index'])->name('verifikasi.index');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{id}/status', [AdminUserController::class, 'toggleStatus'])->name('users.status');
});
Route::redirect('/verifikasi-konselor', '/admin/konselor');

Route::middleware(['auth', 'verified', 'role:pengguna'])->prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Pengguna\BerandaController::class, 'index'])->name('dashboard');
    Route::get('/riwayat-konsultasi', [\App\Http\Controllers\Pengguna\RiwayatKonsultasiController::class, 'index'])->name('riwayat-konsultasi');
    
    // Tambahan route khusus untuk melihat & mencetak invoice booking
    Route::get('/riwayat-konsultasi/{id}/invoice', [\App\Http\Controllers\Pengguna\RiwayatKonsultasiController::class, 'invoice'])->name('riwayat-konsultasi.invoice');

    Route::get('/chat/{id}', [\App\Http\Controllers\Pengguna\ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{id}', [\App\Http\Controllers\Pengguna\ChatController::class, 'store'])->name('chat.store');
});

Route::middleware(['auth', 'verified', 'role:konselor'])->prefix('konselor')->name('konselor.')->group(function () {
    Route::get('/profil', [\App\Http\Controllers\Konselor\ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/{bagian}', [\App\Http\Controllers\Konselor\ProfilController::class, 'update'])->where('bagian', 'identitas|kredensial|layanan|rekening|kode-etik')->name('profil.update');
    
    Route::get('/dashboard', [BerandaKonselorController::class, 'index'])->name('dashboard');

    // Rute operasional yang membutuhkan profil & kredensial terisi lengkap
    Route::middleware('konselor.profil_lengkap')->group(function () {
        Route::get('/jadwal', [JadwalKonsultasiController::class, 'index'])->name('jadwal');
        Route::post('/jadwal', [JadwalKonsultasiController::class, 'store'])->name('jadwal.store');
        Route::delete('/jadwal/{id}', [JadwalKonsultasiController::class, 'destroy'])->name('jadwal.destroy');

        Route::post('/booking/{id}/konfirmasi', [BerandaKonselorController::class, 'konfirmasiBooking'])->name('booking.konfirmasi');
        Route::post('/booking/{id}/tolak', [BerandaKonselorController::class, 'tolakBooking'])->name('booking.tolak');
        Route::post('/chat/kirim', [BerandaKonselorController::class, 'kirimPesan'])->name('chat.kirim');

        Route::get('/chat/{id}', [\App\Http\Controllers\Konselor\ChatController::class, 'show'])->whereNumber('id')->name('chat.show');
        Route::post('/chat/{id}', [\App\Http\Controllers\Konselor\ChatController::class, 'store'])->whereNumber('id')->name('chat.store');

        // 🌟 Rute Booking Masuk diarahkan ke method bookingMasuk di BerandaKonselorController
        Route::get('/booking', [BerandaKonselorController::class, 'bookingMasuk'])->name('booking');

        Route::get('/chat', function () {
            return redirect()->route('konselor.dashboard', ['modal' => 'chat']);
        })->name('chat');
        Route::get('/riwayat', [RiwayatSesiController::class, 'index'])->name('riwayat');
        Route::post('/riwayat/{id}/kesimpulan', [\App\Http\Controllers\Konselor\KesimpulanController::class, 'simpan'])->whereNumber('id')->name('riwayat.kesimpulan');
    });
});

Route::middleware(['auth', 'verified', 'role:instansi'])->prefix('instansi')->name('instansi.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Instansi\InstansiDashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [\App\Http\Controllers\Instansi\InstansiLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{id}', [\App\Http\Controllers\Instansi\InstansiLaporanController::class, 'show'])->name('laporan.show');
    Route::post('/laporan/{id}/terima', [\App\Http\Controllers\Instansi\InstansiLaporanController::class, 'terima'])->name('laporan.terima');
    Route::post('/laporan/{id}/tolak', [\App\Http\Controllers\Instansi\InstansiLaporanController::class, 'tolak'])->name('laporan.tolak');
    Route::post('/laporan/{id}/update-penanganan', [\App\Http\Controllers\Instansi\InstansiLaporanController::class, 'updatePenanganan'])->name('laporan.update-penanganan');
    Route::post('/laporan/{id}/tandai-selesai', [\App\Http\Controllers\Instansi\InstansiLaporanController::class, 'tandaiSelesai'])->name('laporan.tandai-selesai');
    Route::get('/riwayat', [\App\Http\Controllers\Instansi\InstansiLaporanController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil', [\App\Http\Controllers\Instansi\InstansiProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [\App\Http\Controllers\Instansi\InstansiProfilController::class, 'update'])->name('profil.update');
    Route::get('/bukti/{id}', [\App\Http\Controllers\Instansi\InstansiBuktiController::class, 'unduh'])->name('bukti.unduh');
});

Route::middleware(['auth:web,admin', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    if ($user->role === 'konselor') {
        return redirect()->route('konselor.dashboard');
    }
    if ($user->role === 'instansi') {
        return redirect()->route('instansi.dashboard');
    }

    return redirect()->route('pengguna.dashboard');
})->name('dashboard');

Route::middleware(['auth', 'verified'])->get('/beranda', function () {
    return redirect()->route('pengguna.dashboard');
})->name('beranda');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $exists = DB::table('users')->where('email', $request->email)->exists();

    if (!$exists && Schema::hasTable('admins') && Schema::hasColumn('admins', 'email')) {
        $exists = DB::table('admins')->where('email', $request->email)->exists();
    }

    if (!$exists) {
        return back()->withErrors(['email' => 'Email tidak terdaftar di sistem.']);
    }

    $token = Str::random(64);
    
    DB::table('password_reset_tokens')->updateOrInsert(
        ['email' => $request->email],
        ['token' => $token, 'created_at' => now()]
    );

    $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($request->email));

    return back()->with([
        'status' => 'Email terverifikasi! Klik tautan di bawah untuk mengatur ulang kata sandi:',
        'reset_url' => $resetUrl
    ]);
})->name('password.email');

Route::get('/reset-password/{token}', function (Request $request, $token) {
    return view('auth.reset-password', [
        'token' => $token,
        'email' => $request->query('email')
    ]);
})->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $record = DB::table('password_reset_tokens')
        ->where('email', $request->email)
        ->where('token', $request->token)
        ->first();

    if (!$record) {
        return back()->withErrors(['email' => 'Token reset kata sandi tidak valid atau sudah kedaluwarsa.']);
    }

    if (DB::table('users')->where('email', $request->email)->exists()) {
        DB::table('users')->where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);
    } elseif (Schema::hasTable('admins') && Schema::hasColumn('admins', 'email')) {
        DB::table('admins')->where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);
    }

    DB::table('password_reset_tokens')->where('email', $request->email)->delete();

    return redirect()->route('login')->with('status', 'Kata sandi berhasil diubah! Silakan login dengan sandi baru.');
})->name('password.update');