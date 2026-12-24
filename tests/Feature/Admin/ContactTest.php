<?php

use App\Enums\ContactStatus;
use App\Models\Contact;
use App\Models\User;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->staff = User::factory()->create();
});

test('未ログインでは、問い合わせを見ることも変えることもできない', function () {
    $contact = Contact::factory()->create();

    $this->get('/admin/contacts')->assertRedirect('/login');
    $this->get("/admin/contacts/{$contact->id}")->assertRedirect('/login');
    $this->put("/admin/contacts/{$contact->id}", ['status' => 'done'])->assertRedirect('/login');
    $this->delete("/admin/contacts/{$contact->id}")->assertRedirect('/login');

    expect($contact->fresh()->status)->toBe(ContactStatus::New);
});

test('新しい順に20件ずつ表示し、一覧には連絡先と本文を渡さない', function () {
    Contact::factory()->count(20)->create(['created_at' => now()->subDay()]);
    $latest = Contact::factory()->create(['notified_at' => null]);

    $this->actingAs($this->staff)->get('/admin/contacts')->assertInertia(fn (Assert $page) => $page
        ->component('admin/contacts/Index')
        ->has('contacts.data', 20)
        ->where('contacts.last_page', 2)
        ->where('contacts.data.0.id', $latest->id)
        ->where('contacts.data.0.notified', false)
        ->where('contacts.data.0.auto_replied', true)
        ->missing('contacts.data.0.email')
        ->missing('contacts.data.0.body'));
});

test('状況で絞り込め、次のページにも条件が引き継がれる', function () {
    Contact::factory()->count(21)->create(['status' => ContactStatus::InProgress]);
    Contact::factory()->create();

    $this->actingAs($this->staff)->get('/admin/contacts?status=in_progress')->assertInertia(fn (Assert $page) => $page
        ->where('contacts.total', 21)->where('status', 'in_progress')
        ->where('contacts.next_page_url', fn (string $url) => str_contains($url, 'status=in_progress')));
    $this->get('/admin/contacts?status=unknown')->assertInertia(fn (Assert $page) => $page
        ->where('contacts.total', 22)->where('status', null));
});

test('詳細で内容を確認でき、削除できるのは管理者だけと分かる', function (bool $isAdmin) {
    $contact = Contact::factory()->create(['phone' => '00-0000-0001']);
    $user = $isAdmin ? User::factory()->admin()->create() : $this->staff;

    $this->actingAs($user)->get("/admin/contacts/{$contact->id}")->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/contacts/Show')
        ->where('contact.email', $contact->email)
        ->where('contact.phone', '00-0000-0001')
        ->where('contact.body', $contact->body)
        ->where('canDelete', $isAdmin)
        ->missing('contact.submission_token'));
})->with(['管理者' => true, 'スタッフ' => false]);

test('状況を変えると完了日時が記録され、戻すと空になる', function () {
    $this->freezeSecond();
    $contact = Contact::factory()->create();
    $change = fn (string $status) => $this->actingAs($this->staff)
        ->put("/admin/contacts/{$contact->id}", ['status' => $status])
        ->assertRedirect("/admin/contacts/{$contact->id}")->assertSessionHasNoErrors();

    $change('done');
    $completedAt = now()->toImmutable();
    expect($contact->fresh()->completed_at->equalTo($completedAt))->toBeTrue();

    // もう一度「完了」で保存しても、自動削除の時期は延びない
    $this->travel(3)->days();
    $change('done');
    expect($contact->fresh()->completed_at->equalTo($completedAt))->toBeTrue();

    $change('in_progress');
    expect($contact->fresh()->completed_at)->toBeNull()
        ->and($contact->fresh()->status)->toBe(ContactStatus::InProgress);
});

test('状況以外は変えられず、決まった状況以外は保存できない', function () {
    $contact = Contact::factory()->create(['body' => '元の内容']);
    $this->actingAs($this->staff);

    $this->put("/admin/contacts/{$contact->id}", ['status' => 'in_progress', 'body' => '書き換え', 'name' => '別人']);
    expect($contact->fresh()->only(['name', 'body']))->toBe(['name' => $contact->name, 'body' => '元の内容']);

    $this->put("/admin/contacts/{$contact->id}", ['status' => 'closed'])->assertSessionHasErrors('status');
    $this->put("/admin/contacts/{$contact->id}", [])->assertSessionHasErrors('status');
    expect($contact->fresh()->status)->toBe(ContactStatus::InProgress);
});

test('管理者は削除でき、スタッフが削除すると403になる', function () {
    $contact = Contact::factory()->create();

    $this->actingAs($this->staff)->delete("/admin/contacts/{$contact->id}")->assertForbidden();
    $this->assertModelExists($contact);

    $this->actingAs(User::factory()->admin()->create())->delete("/admin/contacts/{$contact->id}")->assertRedirect('/admin/contacts');
    $this->assertModelMissing($contact);
});
