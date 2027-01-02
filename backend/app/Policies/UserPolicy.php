<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function view(User $user, User $target): bool
    {
        return $user->isSuperAdmin()
            || $user->id === $target->id
            || ($user->isAdmin() && $target->isUser() && $user->inDivision($target->division_id));
    }

    // Super Admin membuat akun semua peran.
    // Admin hanya boleh membuat User, dan divisinya diisi server (dicek di controller).
    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function update(User $user, User $target): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdmin() && $target->isUser() && $user->inDivision($target->division_id));
    }

    // Mengubah peran: hanya Super Admin, dan Super Admin terakhir tidak boleh diturunkan
    public function updateRole(User $user, User $target): bool
    {
        return $user->isSuperAdmin() && ! $target->isLastSuperAdmin();
    }

    // Pindah divisi: Super Admin, atau Admin untuk User di divisinya
    public function moveDivision(User $user, User $target): bool
    {
        return $this->update($user, $target);
    }

    // Hapus akun: hanya Super Admin, dan Super Admin terakhir tidak boleh dihapus
    public function delete(User $user, User $target): bool
    {
        return $user->isSuperAdmin() && ! $target->isLastSuperAdmin();
    }
}
