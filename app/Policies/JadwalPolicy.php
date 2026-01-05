<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Jadwal;

class JadwalPolicy
{
    /**
     * Determine if the user can view any jadwals.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view the jadwal.
     */
    public function view(User $user, Jadwal $jadwal): bool
    {
        return $user->id === $jadwal->user_id;
    }

    /**
     * Determine if the user can create jadwals.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can update the jadwal.
     */
    public function update(User $user, Jadwal $jadwal): bool
    {
        return $user->id === $jadwal->user_id;
    }

    /**
     * Determine if the user can delete the jadwal.
     */
    public function delete(User $user, Jadwal $jadwal): bool
    {
        return $user->id === $jadwal->user_id;
    }
}
