<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserProfile;

class UserProfilePolicy
{
    /**
     * Admin bisa semua, user hanya bisa miliknya sendiri
     */
    public function before(User $user, string $ability): ?bool
    {
        // Kalau user punya role admin, bebas akses semua
        if ($user->role === 'admin') {
            return true;
        }

        return null; // lanjut ke pengecekan biasa
    }

    /**
     * User hanya bisa lihat profilnya sendiri
     */
    public function view(User $user, UserProfile $userProfile): bool
    {
        return $user->id === $userProfile->user_id;
    }

    /**
     * User hanya bisa update profilnya sendiri
     */
    public function update(User $user, UserProfile $userProfile): bool
    {
        return $user->id === $userProfile->user_id;
    }

    /**
     * Buat keamanan tambahan, sisanya false
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, UserProfile $userProfile): bool
    {
        return false;
    }

    public function restore(User $user, UserProfile $userProfile): bool
    {
        return false;
    }

    public function forceDelete(User $user, UserProfile $userProfile): bool
    {
        return false;
    }
}
