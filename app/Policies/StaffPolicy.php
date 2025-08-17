<?php

namespace App\Policies;

use App\Models\User;

class StaffPolicy
{
    public function viewAny(User $user)
    {
        return in_array(optional($user->role)->name, ['Manager', 'Admin']);
    }

    public function view(User $user, User $staff)
    {
        return in_array(optional($user->role)->name, ['Manager', 'Admin']);
    }

    public function create(User $user)
    {
        return in_array(optional($user->role)->name, ['Manager', 'Admin']);
    }

    public function update(User $user, User $staff)
    {
        return in_array(optional($user->role)->name, ['Manager', 'Admin']);
    }

    public function delete(User $user, User $staff)
    {
        return optional($user->role)->name === 'Admin'; // Only Admin can delete
    }
}
