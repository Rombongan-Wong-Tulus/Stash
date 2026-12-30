<?php

namespace App\Policies;

use App\Enums\ChangeStatus;
use App\Models\ChangeRequest;
use App\Models\User;

class ChangeRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function view(User $user, ChangeRequest $changeRequest): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdmin() && $user->inDivision($changeRequest->division_id))
            || (int) $changeRequest->requested_by === $user->id;
    }

    public function approve(User $user, ChangeRequest $changeRequest): bool
    {
        return $this->review($user, $changeRequest);
    }

    public function reject(User $user, ChangeRequest $changeRequest): bool
    {
        return $this->review($user, $changeRequest);
    }

    // Pemilik pengajuan membatalkan sendiri, selama masih PENDING
    public function cancel(User $user, ChangeRequest $changeRequest): bool
    {
        return (int) $changeRequest->requested_by === $user->id
            && $this->isPending($changeRequest);
    }

    private function review(User $user, ChangeRequest $changeRequest): bool
    {
        $boleh = $user->isSuperAdmin()
            || ($user->isAdmin() && $user->inDivision($changeRequest->division_id));

        return $boleh && $this->isPending($changeRequest);
    }

    private function isPending(ChangeRequest $changeRequest): bool
    {
        return $changeRequest->status === ChangeStatus::Pending;
    }
}
