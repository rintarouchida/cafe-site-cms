<?php

use App\Models\Contact;
use Illuminate\Database\QueryException;

test('DBのエラー文に、問い合わせの入力値が入らない', function () {
    // 保存できない長さの電話番号で、わざとエラーにする
    $save = fn () => Contact::factory()->create([
        'name' => '秘密の名前', 'email' => 'secret@example.com', 'body' => '秘密の本文', 'phone' => str_repeat('9', 30),
    ]);

    expect($save)->toThrow(function (QueryException $e) {
        expect((string) $e)->toContain('insert into')
            ->not->toContain('秘密')->not->toContain('secret@example.com')->not->toContain('99999');
    });
});

test('セッションを暗号化し、メールの待ち時間に上限がある', function () {
    expect(config('session.encrypt'))->toBeTrue()->and(config('mail.mailers.smtp.timeout'))->toBe(10);
});
