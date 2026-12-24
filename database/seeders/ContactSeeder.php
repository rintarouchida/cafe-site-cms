<?php

namespace Database\Seeders;

use App\Enums\ContactStatus;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * 人物と連絡先は、すべて架空のもの。
 */
class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $staff = User::query()->firstWhere('email', 'staff@example.com');

        // [名前, 何日前, 状況, 内容, 追加の項目, 返信]
        $contacts = [
            ['見本 一郎', 40, ContactStatus::Done, '店内でパソコンを使えますか。電源のある席があれば教えてください。', [], '窓際の4席に電源がございます。'],
            ['例田 桜', 12, ContactStatus::Done, "忘れ物をしたかもしれません。\n紺色の折りたたみ傘です。", ['phone' => '00-0000-0001'], '紺色の傘をお預かりしております。'],
            ['架空 健', 5, ContactStatus::InProgress, "10名ほどで、午後に貸し切りはできますか。\n日程は相談できます。", ['phone' => '00-0000-0002'], 'ご希望の日程を2つほどお知らせください。'],
            ['見本 花子', 2, ContactStatus::New, 'アレルギーがあります。卵を使っていない焼き菓子はありますか。', ['auto_replied_at' => null], null],
            ['例田 誠', 1, ContactStatus::New, 'コーヒー豆の挽き方は選べますか。', [], null],
        ];

        foreach ($contacts as $index => [$name, $daysAgo, $status, $body, $extra, $reply]) {
            $receivedAt = now()->toImmutable()->subDays($daysAgo)->setTime(14, 0);

            $contact = Contact::query()->forceCreate([
                'name' => $name,
                'email' => 'customer'.($index + 1).'@example.com',
                'body' => $body,
                'status' => $status,
                'submission_token' => (string) Str::uuid(),
                'privacy_agreed_at' => $receivedAt,
                'notified_at' => $receivedAt,
                'auto_replied_at' => $receivedAt,
                'created_at' => $receivedAt,
                ...$extra,
            ]);

            if ($status !== ContactStatus::New) {
                ContactReply::query()->forceCreate([
                    'contact_id' => $contact->id,
                    'submission_token' => (string) Str::uuid(),
                    'user_id' => $staff?->id,
                    'author_name' => $staff->name ?? '見本 スタッフ',
                    'subject' => 'お問い合わせの件(サンプル珈琲店)',
                    'body' => "{$name} 様\n\nお問い合わせありがとうございます。\n{$reply}",
                    'sent_at' => $receivedAt->addHours(2),
                    'created_at' => $receivedAt->addHours(2),
                ]);
            }
        }
    }
}
