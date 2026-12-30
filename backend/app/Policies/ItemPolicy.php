<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    // Daftar barang tetap dibatasi per divisi di query controller
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->division_id !== null;
    }

    public function view(User $user, Item $item): bool
    {
        return $user->isSuperAdmin() || $user->inDivision($item->division_id);
    }

    // Admin divisi dan Super Admin mengubah langsung, tanpa pengajuan
    public function update(User $user, Item $item): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdmin() && $user->inDivision($item->division_id));
    }

    public function delete(User $user, Item $item): bool
    {
        return $this->update($user, $item);
    }

    public function updateStatus(User $user, Item $item): bool
    {
        return $this->update($user, $item);
    }

    public function updateVisibility(User $user, Item $item): bool
    {
        return $this->update($user, $item);
    }

    // User hanya bisa mengajukan perubahan untuk barang divisinya
    public function requestChange(User $user, Item $item): bool
    {
        return $user->isUser() && $user->inDivision($item->division_id);
    }

    // Pindah barang antar divisi hanya oleh Super Admin
    public function moveDivision(User $user, Item $item): bool
    {
        return $user->isSuperAdmin();
    }
}
