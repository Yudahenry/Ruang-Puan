<?php

namespace App\Policies;

use App\Models\BuktiPenanganan;
use App\Models\User;

class BuktiPenangananPolicy
{
    public function view(User $user, BuktiPenanganan $bukti): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'instansi' && $user->instansi) {
            return $bukti->penugasan?->instansi_id === $user->instansi->id;
        }

        return false;
    }

    public function download(User $user, BuktiPenanganan $bukti): bool
    {
        return $this->view($user, $bukti);
    }
}
