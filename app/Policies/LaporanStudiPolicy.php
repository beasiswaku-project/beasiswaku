<?php

namespace App\Policies;

use App\Models\LaporanStudi;
use App\Models\User;

/**
 * Recipients may only manage their own progress reports; admins may read any
 * of them (including the proof file) when reviewing.
 */
class LaporanStudiPolicy
{
    /**
     * Determine whether the user can view the report and its proof file.
     */
    public function view(User $user, LaporanStudi $laporanStudi): bool
    {
        return $user->isAdmin() || $this->isOwner($user, $laporanStudi);
    }

    /**
     * Determine whether the user can revise the report.
     */
    public function update(User $user, LaporanStudi $laporanStudi): bool
    {
        return $this->isOwner($user, $laporanStudi);
    }

    /**
     * Determine whether the user can delete the report.
     */
    public function delete(User $user, LaporanStudi $laporanStudi): bool
    {
        return $this->isOwner($user, $laporanStudi);
    }

    private function isOwner(User $user, LaporanStudi $laporanStudi): bool
    {
        return $user->mahasiswa !== null
            && $user->mahasiswa->penerima()->whereKey($laporanStudi->penerima_id)->exists();
    }
}
