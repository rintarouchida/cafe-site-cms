<?php

namespace App\Policies;

use App\Models\User;

class ShopSettingPolicy
{
    public function update(User $user): bool
    {
        return $user->isAdmin();
    }
}
