<?php

namespace App\Policies;

use App\Models\RepairRequest;
use App\Models\User;

class RepairRequestPolicy
{
    /**
     * Approve / reject a repair request.
     *
     * Rules:
     *  - Kepala Cabang: can approve ANY request (high & low cost)
     *  - Admin: can approve ONLY low-cost requests (requires_approval = false)
     *  - Karyawan: cannot approve anything
     */
    public function approve(User $user, RepairRequest $repair): bool
    {
        if ($user->isKepala()) {
            return true;
        }

        if ($user->isAdmin()) {
            return !$repair->requires_approval;
        }

        return false;
    }

    /**
     * Log service result (only Admin)
     */
    public function logService(User $user, RepairRequest $repair): bool
    {
        return $user->isAdmin() && $repair->isInProgress();
    }
}
