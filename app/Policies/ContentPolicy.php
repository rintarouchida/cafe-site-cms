<?php

namespace App\Policies;

use App\Models\User;

/**
 * 画像、メニュー、ギャラリーなど、スタッフも管理者も編集できるもの。
 */
class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user): bool
    {
        return true;
    }

    public function delete(User $user): bool
    {
        return true;
    }
}
