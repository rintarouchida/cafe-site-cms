<?php

use App\Enums\ContactStatus;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Models\User;
use Database\Seeders\ShopSeeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Symfony\Component\Mailer\Exception\TransportException;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->staff = User::factory()->create(['name' => '担当 次郎']);
    $this->contact = Contact::factory()->create(['email' => 'hanako@example.com', 'body' => '元の問い合わせ文']);
    $this->url = "/admin/contacts/{$this->contact->id}";
    $this->input = ['subject' => 'ご予約の件', 'body' => "見本 様\n\n<承りました> & お待ちしています", 'submission_token' => (string) Str::uuid()];
});

test('未ログインでは返信も再送もできない', function () {
    Mail::fake();
    $reply = ContactReply::factory()->unsent()->for($this->contact)->create();

    $this->post("{$this->url}/replies", $this->input)->assertRedirect('/login');
    $this->post("{$this->url}/replies/{$reply->id}/resend")->assertRedirect('/login');

    $this->assertDatabaseCount('contact_replies', 1);
    Mail::assertNothingSent();
});

test('返信が届き、履歴に残り、「対応中」になる', function () {
    $this->freezeSecond();
    $this->actingAs($this->staff)->post("{$this->url}/replies", $this->input)
        ->assertSessionHasNoErrors()->assertRedirect($this->url)->assertInertiaFlash('toast.type', 'success');

    $email = Mail::getSymfonyTransport()->messages()->sole()->getOriginalMessage();
    expect($email->getTo()[0]->getAddress())->toBe('hanako@example.com')
        ->and($email->getReplyTo()[0]->getAddress())->toBe('shop@example.com')
        ->and($email->getSubject())->toBe('ご予約の件')
        ->and($email->getHtmlBody())->toBeNull()
        ->and($email->getTextBody())->toContain("見本 様\n\n<承りました> & お待ちしています")->toContain('サンプル珈琲店')->toContain('00-0000-0000')
        ->not->toContain('担当 次郎')->not->toContain('元の問い合わせ文');

    $reply = ContactReply::sole();
    expect($reply->only(['contact_id', 'user_id', 'author_name', 'subject']))->toBe([
        'contact_id' => $this->contact->id, 'user_id' => $this->staff->id, 'author_name' => '担当 次郎', 'subject' => 'ご予約の件',
    ])->and($reply->sent_at->equalTo(now()))->toBeTrue()
        ->and($this->contact->fresh()->status)->toBe(ContactStatus::InProgress);

    $this->get($this->url)->assertInertia(fn (Assert $page) => $page
        ->has('replies', 1)->where('replies.0.sent', true)->where('replies.0.author_name', '担当 次郎'));
});

test('完了した問い合わせに返信しても、状況と完了日時は変わらない', function () {
    $this->contact->update(['status' => ContactStatus::Done]);
    $completedAt = $this->contact->fresh()->completed_at;

    $this->travel(1)->days();
    $this->actingAs($this->staff)->post("{$this->url}/replies", $this->input);

    expect($this->contact->fresh()->status)->toBe(ContactStatus::Done)
        ->and($this->contact->fresh()->completed_at->equalTo($completedAt))->toBeTrue();
});

test('送信に失敗したら、送信済みとせず内容を残し、再送できる', function () {
    Log::spy();
    $real = Mail::getFacadeRoot();
    Mail::shouldReceive('to')->once()->andThrow(new TransportException('rejected hanako@example.com'));

    $this->actingAs($this->staff)->post("{$this->url}/replies", $this->input)->assertRedirect($this->url)->assertInertiaFlash('toast.type', 'error');

    $reply = ContactReply::sole();
    expect($reply->sent_at)->toBeNull()->and($reply->body)->toBe($this->input['body'])
        ->and($this->contact->fresh()->status)->toBe(ContactStatus::New);
    Log::shouldHaveReceived('error')->once()->withArgs(
        fn (string $message, array $context) => Str::doesntContain($message.json_encode($context, JSON_UNESCAPED_UNICODE), ['hanako', '承りました']),
    );

    // 別のスタッフが再送すると、その人が送信者になる
    Mail::swap($real);
    $other = User::factory()->create();
    $this->actingAs($other)->post("{$this->url}/replies/{$reply->id}/resend")->assertInertiaFlash('toast.type', 'success');

    expect($reply->fresh()->sent_at)->not->toBeNull()->and($reply->fresh()->user_id)->toBe($other->id)
        ->and($this->contact->fresh()->status)->toBe(ContactStatus::InProgress);
    $this->assertDatabaseCount('contact_replies', 1);
});

test('同じ返信を2回送っても、メールも履歴も1件だけ', function () {
    Mail::fake();
    $this->actingAs($this->staff);

    $this->post("{$this->url}/replies", $this->input)->assertInertiaFlash('toast.type', 'success');
    $this->post("{$this->url}/replies", $this->input)->assertInertiaFlash('toast.type', 'info');

    $this->assertDatabaseCount('contact_replies', 1);
    Mail::assertSentCount(1);
});

test('送信済みと送信中の返信は、再送しない', function () {
    Mail::fake();
    $this->actingAs($this->staff);
    $sent = ContactReply::factory()->for($this->contact)->create();
    $sending = ContactReply::factory()->unsent()->for($this->contact)->create();
    Cache::lock("contact-reply-{$sending->id}", 60)->get();

    $this->post("{$this->url}/replies/{$sent->id}/resend")->assertInertiaFlash('toast.message', 'この返信は送信済みです。');
    $this->post("{$this->url}/replies/{$sending->id}/resend")->assertInertiaFlash('toast.type', 'info');

    Mail::assertNothingSent();
    expect($sending->fresh()->sent_at)->toBeNull();
});

test('別の問い合わせの返信は再送できない', function () {
    Mail::fake();
    $reply = ContactReply::factory()->unsent()->create();

    $this->actingAs($this->staff)->post("{$this->url}/replies/{$reply->id}/resend")->assertNotFound();
    Mail::assertNothingSent();
});

test('正しくない入力では送らない', function (string $field, string $value) {
    Mail::fake();

    $this->actingAs($this->staff)->post("{$this->url}/replies", [...$this->input, $field => $value])->assertSessionHasErrors($field);

    $this->assertDatabaseEmpty('contact_replies');
    Mail::assertNothingSent();
})->with([
    ['subject', ''], ['subject', "件名\nBcc: x@example.com"], ['body', ''], ['submission_token', 'invalid'],
    '件名が長い' => ['subject', str_repeat('あ', 201)],
    '本文が長い' => ['body', str_repeat('あ', 5001)],
]);

test('問い合わせを削除すると返信も消え、スタッフを削除しても履歴の名前は残る', function () {
    $reply = ContactReply::factory()->for($this->contact)->create(['user_id' => $this->staff->id, 'author_name' => '担当 次郎']);

    $this->staff->delete();
    expect($reply->fresh()->only(['user_id', 'author_name']))->toBe(['user_id' => null, 'author_name' => '担当 次郎']);

    $this->actingAs(User::factory()->admin()->create())->delete($this->url)->assertRedirect('/admin/contacts');
    $this->assertModelMissing($reply);
});
