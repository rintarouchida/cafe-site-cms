<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * 確認用のアカウント。人物は架空で、パスワードはどちらも「password」。
 * 公開するデモではパスワードを使わないため、誰も知らない値にする。
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['見本 管理者', 'admin@example.com', UserRole::Admin],
            ['見本 スタッフ', 'staff@example.com', UserRole::Staff],
        ] as [$name, $email, $role]) {
            User::query()->forceCreate([
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'password' => config('app.demo') ? Str::random(40) : 'password',
            ]);
        }
    }
}
