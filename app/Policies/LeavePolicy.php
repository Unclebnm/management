<?php

namespace App\Policies;

use App\Models\Leave;
use App\Models\User;

class LeavePolicy
{
    public function view(User $user, Leave $leave)
    {
        // Staff can view their own leaves
        if ($user->id === $leave->user_id) {
            return true;
        }

        // Managers/Admin can view leaves in their department/company
        if (in_array($user->role->name, ['Manager', 'Admin'])) {
            return true;
        }

        return false;
    }

    public function update(User $user, Leave $leave)
    {
        // Only the owner can update if status is pending
        return $user->id === $leave->user_id && $leave->status === 'pending';
    }

    public function delete(User $user, Leave $leave)
    {
        // Only owner can delete if pending
        return $user->id === $leave->user_id && $leave->status === 'pending';
    }

    public function approve(User $user, Leave $leave)
    {
        // Only Managers or Admins can approve leaves
        return in_array($user->role->name, ['Manager', 'Admin']) && $leave->status === 'pending';
    }
}
