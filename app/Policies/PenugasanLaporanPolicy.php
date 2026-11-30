<?php

namespace App\Policies;

use App\Models\PenugasanLaporan;
use App\Models\User;

class PenugasanLaporanPolicy
{
    public function view(User $user, PenugasanLaporan $penugasan): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'instansi' && $user->instansi) {
            return $penugasan->instansi_id === $user->instansi->id;
        }

        return false;
    }

    public function update(User $user, PenugasanLaporan $penugasan): bool
    {
        if ($user->role === 'instansi' && $user->instansi) {
            return $penugasan->instansi_id === $user->instansi->id;
        }

        return false;
    }
}
