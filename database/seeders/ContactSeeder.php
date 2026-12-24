<?php

namespace Database\Seeders;

use App\Enums\ContactStatus;
use App\Models\Contact;
use Illuminate\Database\Seeder;

/**
 * 人物と連絡先は、すべて架空のもの。
 */
class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            ['見本 一郎', 40, ContactStatus::Done, '店内でパソコンを使えますか。電源のある席があれば教えてください。', []],
            ['例田 桜', 12, ContactStatus::Done, "忘れ物をしたかもしれません。\n紺色の折りたたみ傘です。", ['phone' => '00-0000-0001']],
            ['架空 健', 5, ContactStatus::InProgress, "10名ほどで、午後に貸し切りはできますか。\n日程は相談できます。", ['phone' => '00-0000-0002']],
            ['見本 花子', 2, ContactStatus::New, 'アレルギーがあります。卵を使っていない焼き菓子はありますか。', ['auto_replied_at' => null]],
            ['例田 誠', 1, ContactStatus::New, 'コーヒー豆の挽き方は選べますか。', []],
        ];

        foreach ($contacts as $index => [$name, $daysAgo, $status, $body, $extra]) {
            $receivedAt = now()->subDays($daysAgo)->setTime(14, 0);

            Contact::factory()->create([
                'name' => $name,
                'email' => 'customer'.($index + 1).'@example.com',
                'body' => $body,
                'status' => $status,
                'privacy_agreed_at' => $receivedAt,
                'notified_at' => $receivedAt,
                'auto_replied_at' => $receivedAt,
                'created_at' => $receivedAt,
                ...$extra,
            ]);
        }
    }
}
