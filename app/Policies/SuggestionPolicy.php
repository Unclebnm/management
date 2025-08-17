<?php

namespace App\Policies;

use App\Models\Suggestion;
use App\Models\User;

class SuggestionPolicy
{
    public function view(User $user, Suggestion $suggestion)
    {
        // Private suggestions only viewable by manager/admin or owner
        if ($suggestion->is_private) {
            return $user->id === $suggestion->user_id || in_array($user->role->name, ['Manager', 'Admin']);
        }

        return true;
    }

    public function create(User $user)
    {
        // Any authenticated user can create suggestions
        return true;
    }
}
