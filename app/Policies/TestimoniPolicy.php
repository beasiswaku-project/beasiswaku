<?php

namespace App\Policies;

use App\Models\Testimoni;
use App\Models\User;

/**
 * Recipients may edit their own testimonial; the owner or an admin may delete it.
 */
class TestimoniPolicy
{
    /**
     * Determine whether the user can edit the testimonial.
     */
    public function update(User $user, Testimoni $testimoni): bool
    {
        return $this->isOwner($user, $testimoni);
    }

    /**
     * Determine whether the user can delete the testimonial.
     */
    public function delete(User $user, Testimoni $testimoni): bool
    {
        return $user->isAdmin() || $this->isOwner($user, $testimoni);
    }

    private function isOwner(User $user, Testimoni $testimoni): bool
    {
        return $user->mahasiswa !== null
            && $user->mahasiswa->penerima()->whereKey($testimoni->penerima_id)->exists();
    }
}
