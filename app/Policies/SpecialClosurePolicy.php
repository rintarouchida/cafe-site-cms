<?php

namespace App\Policies;

use App\Models\SpecialClosure;
use App\Models\User;

class SpecialClosurePolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, SpecialClosure $specialClosure): bool
    {
        return $user->isAdmin();
    }
}
