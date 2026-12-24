<?php

namespace App\Policies;

use App\Models\User;

/**
 * 確認、状況の変更、返信は全員、削除は管理者だけ。
 */
class ContactPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user): bool
    {
        return true;
    }

    public function update(User $user): bool
    {
        return true;
    }

    public function reply(User $user): bool
    {
        return true;
    }

    public function delete(User $user): bool
    {
        return $user->isAdmin();
    }
}
