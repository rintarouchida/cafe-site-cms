<?php

use App\Enums\ContactStatus;
use App\Mail\ContactAutoReply;
use App\Mail\ContactReceived;
use App\Models\Contact;
use Database\Seeders\ShopSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->input = [
        'name' => '見本 花子',
        'email' => 'hanako@example.com',
        'phone' => '',
        'body' => "席の予約はできますか。\r\n2名です。",
        'privacy' => '1',
    ];
});

/** 入力して確認画面まで進み、送信に使うトークンを返す */
function toConfirm(array $input): string
{
    test()->post('/contact/confirm', $input)->assertSessionHasNoErrors()->assertRedirect('/contact/confirm');

    return session('contact_draft')['submission_token'];
}

test('入力、確認、送信、完了まで進める', function () {
    Mail::fake();
    $this->get('/contact')->assertOk();
    $token = toConfirm($this->input);

    $this->get('/contact/confirm')->assertOk()
        ->assertSee('見本 花子')->assertSee('2名です。')->assertSee('(入力なし)')
        ->assertHeader('Cache-Control', 'no-store, private');
    $this->assertDatabaseEmpty('contacts');

    $this->post('/contact', ['submission_token' => $token])->assertRedirect('/contact/complete');
    $this->get('/contact/complete')->assertOk()->assertSee('受け付けました');

    $contact = Contact::sole();
    expect($contact->only(['name', 'email', 'phone', 'body', 'status']))->toBe([
        'name' => '見本 花子', 'email' => 'hanako@example.com', 'phone' => null,
        'body' => "席の予約はできますか。\n2名です。", 'status' => ContactStatus::New,
    ])->and($contact->privacy_agreed_at)->not->toBeNull()
        ->and($contact->notified_at)->not->toBeNull()
        ->and($contact->auto_replied_at)->not->toBeNull()
        ->and($contact->completed_at)->toBeNull()
        ->and(session()->has('contact_draft'))->toBeFalse();

    Mail::assertSent(ContactReceived::class, 'shop@example.com');
    Mail::assertSent(ContactAutoReply::class, 'hanako@example.com');
});

test('確認画面から戻っても、入力内容が残る', function () {
    toConfirm($this->input);

    $this->get('/contact')->assertSee('value="見本 花子"', false)->assertSee('2名です。')->assertSee('checked', false);
});

test('正しくない入力は確認画面へ進めず、入力内容を残す', function (string $field, mixed $value) {
    $this->from('/contact')->post('/contact/confirm', [...$this->input, $field => $value])
        ->assertRedirect('/contact')->assertSessionHasErrors($field)->assertSessionMissing('contact_draft');

    $this->followingRedirects()->from('/contact')->post('/contact/confirm', [...$this->input, $field => $value])
        ->assertSee('入力内容をご確認ください')->assertSee('2名です。');
})->with([
    ['name', ''],
    ['name', str_repeat('あ', 51)],
    ['email', ''],
    ['email', 'not-an-email'],
    ['phone', '電話'],
    ['privacy', null],
]);

test('本文は必須で、改行を1文字と数えて2000字まで', function () {
    $this->post('/contact/confirm', [...$this->input, 'body' => ''])->assertSessionHasErrors('body');
    $this->post('/contact/confirm', [...$this->input, 'body' => str_repeat('あ', 2001)])->assertSessionHasErrors('body');
    $this->post('/contact/confirm', [...$this->input, 'body' => str_repeat("あ\r\n", 999).'ああ'])->assertSessionHasNoErrors();
});

test('同じトークンで再送しても、問い合わせもメールも増えない', function () {
    Mail::fake();
    $token = toConfirm($this->input);
    $draft = session('contact_draft');

    $this->post('/contact', ['submission_token' => $token])->assertRedirect('/contact/complete');
    $this->post('/contact', ['submission_token' => $token])->assertRedirect('/contact/complete');
    // 1回目の処理中に届いた2回目(入力内容がまだセッションに残っている)
    $this->withSession(['contact_draft' => $draft])->post('/contact', ['submission_token' => $token])->assertRedirect('/contact/complete');

    $this->assertDatabaseCount('contacts', 1);
    expect(session()->has('contact_draft'))->toBeFalse();
    Mail::assertSentCount(2);
});

test('存在確認をすり抜けた同時送信も、DBの制約で1件にする', function () {
    Mail::fake();
    $token = toConfirm($this->input);
    Contact::creating(function (Contact $contact) use ($token) {
        if (Contact::query()->doesntExist()) {
            DB::table('contacts')->insert([
                ...Contact::factory()->raw(['submission_token' => $token, 'status' => 'new']),
            ]);
        }
    });

    $this->post('/contact', ['submission_token' => $token])->assertRedirect('/contact/complete');

    $this->assertDatabaseCount('contacts', 1);
    Mail::assertNothingSent();
});

test('入力を経ていない送信は受け付けない', function (?string $token) {
    $this->post('/contact', ['submission_token' => $token])->assertRedirect('/contact')->assertSessionHasErrors('send');
    $this->get('/contact/confirm')->assertRedirect('/contact');
    $this->get('/contact/complete')->assertRedirect('/contact');

    $this->assertDatabaseEmpty('contacts');
})->with([null, 'invalid', '3f0f6a4e-6a55-4d0e-9d2b-0d3f0a1b2c3d']);

test('ハニーポット欄に入力があれば、保存も送信もせず完了画面を見せる', function () {
    Mail::fake();

    $this->post('/contact/confirm', [...$this->input, 'website' => 'https://spam.example.com'])->assertRedirect('/contact/complete');
    $this->get('/contact/complete')->assertOk();

    $this->assertDatabaseEmpty('contacts');
    Mail::assertNothingSent();
});

test('同じIPからの送信は1分に3回までで、超えても入力内容を残す', function () {
    Mail::fake();
    foreach (range(1, 3) as $i) {
        $this->post('/contact', ['submission_token' => toConfirm($this->input)])->assertRedirect('/contact/complete');
    }

    $token = toConfirm($this->input);
    $this->post('/contact', ['submission_token' => $token])->assertRedirect('/contact/confirm')->assertSessionHasErrors('send');
    $this->followingRedirects()->post('/contact', ['submission_token' => $token])
        ->assertSee('見本 花子')->assertSee('1分ほどおいて');
    $this->assertDatabaseCount('contacts', 3);

    $this->travel(61)->seconds();
    $this->post('/contact', ['submission_token' => $token])->assertRedirect('/contact/complete');
    $this->assertDatabaseCount('contacts', 4);
});

test('メールに、お客様の入力内容を載せない', function () {
    $mailer = Mail::getSymfonyTransport();
    $this->post('/contact', ['submission_token' => toConfirm($this->input)]);

    $messages = $mailer->messages();
    expect($messages)->toHaveCount(2);

    foreach ($messages as $message) {
        $email = $message->getOriginalMessage();
        expect($email->getTextBody())->not->toBeEmpty()->not->toContain('花子')->not->toContain('予約')
            ->and($email->getSubject())->not->toContain('花子')
            ->and($email->getHtmlBody())->toBeNull();
    }
    expect($messages[0]->getOriginalMessage()->getTextBody())->not->toContain('hanako@example.com')->toContain('/admin/contacts')
        ->and($messages[1]->getOriginalMessage()->toString())->not->toContain('shop@example.com')
        ->and($messages[1]->getOriginalMessage()->getHeaders()->get('Auto-Submitted')->getBody())->toBe('auto-replied');
});

test('メールの送信に失敗しても、問い合わせを残して完了画面を見せ、個人情報をログに出さない', function () {
    Log::spy();
    Mail::shouldReceive('to')->andThrow(new TransportException('rejected hanako@example.com'));

    $this->post('/contact', ['submission_token' => toConfirm($this->input)])->assertRedirect('/contact/complete');

    $contact = Contact::sole();
    expect($contact->notified_at)->toBeNull()->and($contact->auto_replied_at)->toBeNull();
    Log::shouldHaveReceived('error')->twice()->withArgs(
        fn (string $message, array $context) => ! str_contains(json_encode([$message, $context]), 'hanako'),
    );
});

test('店舗への通知だけに失敗しても、自動返信は送る', function () {
    $real = Mail::getFacadeRoot();
    Mail::partialMock()->shouldReceive('to')->andReturnUsing(function (string $to) use ($real) {
        return $to === 'shop@example.com' ? throw new TransportException('down') : $real->to($to);
    });

    $this->post('/contact', ['submission_token' => toConfirm($this->input)])->assertRedirect('/contact/complete');

    expect(Contact::sole()->notified_at)->toBeNull()->and(Contact::sole()->auto_replied_at)->not->toBeNull();
});
