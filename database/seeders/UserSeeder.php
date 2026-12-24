<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * 確認用のアカウント。人物は架空で、パスワードはどちらも「password」。
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => '見本 管理者',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => '見本 スタッフ',
            'email' => 'staff@example.com',
        ]);
    }
}
