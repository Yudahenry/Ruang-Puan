<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Mendukung autentikasi via guard admin maupun guard web dengan role admin
        if ($role === 'admin' && (auth()->guard('admin')->check() || ($request->user() && $request->user()->role === 'admin'))) {
            return $next($request);
        }

        if (! $request->user() || $request->user()->role !== $role) {
            abort(403, 'Unauthorized action.');
        }

        // Akun instansi harus berstatus aktif baik di tabel users maupun instansis
        if ($role === 'instansi') {
            $user = $request->user();
            $instansi = $user->instansi;
            if (!$instansi || $instansi->status_verifikasi !== 'aktif' || $user->status !== 'aktif') {
                abort(403, 'Akun instansi Anda belum diverifikasi atau dinonaktifkan.');
            }
        }

        return $next($request);
    }
}
