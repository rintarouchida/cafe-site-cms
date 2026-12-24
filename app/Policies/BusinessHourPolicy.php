<?php

namespace App\Policies;

use App\Models\User;

class BusinessHourPolicy
{
    public function update(User $user): bool
    {
        return $user->isAdmin();
    }
}
