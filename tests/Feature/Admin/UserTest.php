<?php

use App\Enums\UserRole;
use App\Models\Post;
use App\Models\User;
use App\Notifications\StaffInvitation;
use Database\Seeders\ShopSeeder;
use Illuminate\Contracts\Mail\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;
use Symfony\Component\Mailer\Exception\TransportException;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->admin = User::factory()->admin()->create();
    $this->input = ['name' => '見本 太郎', 'email' => 'taro@example.com', 'role' => 'staff'];
});

test('未ログインはログイン画面へ、スタッフは403になる', function (string $method, string $path) {
    $target = User::factory()->create();
    $path = str_replace('{id}', (string) $target->id, $path);

    $this->{$method}($path, $this->input)->assertRedirect('/login');
    $this->actingAs(User::factory()->create())->{$method}($path, $this->input)->assertForbidden();

    $this->assertModelExists($target);
    $this->assertDatabaseMissing('users', ['email' => 'taro@example.com']);
})->with([
    ['get', '/admin/users'],
    ['get', '/admin/users/create'],
    ['post', '/admin/users'],
    ['get', '/admin/users/{id}/edit'],
    ['put', '/admin/users/{id}'],
    ['delete', '/admin/users/{id}'],
]);

test('一覧を表示し、自分は削除できないと分かる', function () {
    $staff = User::factory()->create();

    $this->actingAs($this->admin)->get('/admin/users')->assertInertia(fn (Assert $page) => $page
        ->component('admin/users/Index')
        ->has('users.data', 2)
        ->where('users.data.0.id', $this->admin->id)->where('users.data.0.can_delete', false)
        ->where('users.data.1.id', $staff->id)->where('users.data.1.can_delete', true)
        ->missing('users.data.0.password'));
});

test('追加すると本人にメールが届き、パスワードを設定してログインできる', function () {
    Notification::fake();

    $this->actingAs($this->admin)->post('/admin/users', $this->input)->assertRedirect('/admin/users');

    $user = User::query()->firstWhere('email', 'taro@example.com');
    expect($user->only(['name', 'role']))->toBe(['name' => '見本 太郎', 'role' => UserRole::Staff]);
    auth()->logout();

    Notification::assertSentTo($user, StaffInvitation::class, function (StaffInvitation $invitation) use ($user) {
        $url = $invitation->toMail($user)->actionUrl;
        $this->get($url)->assertOk();
        $this->post('/reset-password', [
            'token' => $invitation->token, 'email' => $user->email,
            'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors()->assertRedirect('/login');

        return true;
    });

    $this->post('/login', ['email' => 'taro@example.com', 'password' => 'new-password'])->assertRedirect('/admin');
    $this->assertAuthenticatedAs($user);
});

test('メールを送れなくても登録は残り、送り直し方を示し、アドレスをログに出さない', function () {
    Log::spy();
    Mail::shouldReceive('mailer')->andThrow(new TransportException('rejected taro@example.com'));
    $this->app->instance(Factory::class, Mail::getFacadeRoot());

    $this->actingAs($this->admin)->followingRedirects()->post('/admin/users', $this->input)
        ->assertInertia(fn (Assert $page) => $page->where('invitationFailed', '見本 太郎'));

    $this->assertDatabaseHas('users', ['email' => 'taro@example.com']);
    Log::shouldHaveReceived('error')->once()->withArgs(
        fn (string $message, array $context) => ! str_contains($message.json_encode($context), 'taro@'),
    );
});

test('正しくない内容では追加できない', function (string $field, string $value) {
    Notification::fake();

    $this->actingAs($this->admin)->post('/admin/users', [...$this->input, $field => $value])->assertSessionHasErrors($field);

    $this->assertDatabaseCount('users', 1);
    Notification::assertNothingSent();
})->with([
    ['name', ''], ['email', 'invalid'], ['role', 'owner'],
]);

test('同じメールアドレスは登録できないが、本人の編集では使える', function () {
    $staff = User::factory()->create(['email' => 'taro@example.com']);

    $this->actingAs($this->admin)->post('/admin/users', $this->input)->assertSessionHasErrors('email');
    $this->put("/admin/users/{$staff->id}", [...$this->input, 'role' => 'admin'])->assertSessionHasNoErrors();

    expect($staff->fresh()->only(['name', 'role']))->toBe(['name' => '見本 太郎', 'role' => UserRole::Admin]);
});

test('自分の名前は変えられるが、権限の変更と削除はできない', function () {
    User::factory()->admin()->create();
    $this->actingAs($this->admin);

    $this->put("/admin/users/{$this->admin->id}", [...$this->input, 'role' => 'admin'])->assertSessionHasNoErrors();
    $this->put("/admin/users/{$this->admin->id}", $this->input)->assertSessionHasErrors('role');
    $this->delete("/admin/users/{$this->admin->id}")->assertForbidden();

    expect($this->admin->fresh()->only(['name', 'role']))->toBe(['name' => '見本 太郎', 'role' => UserRole::Admin]);
});

test('ほかに管理者がいれば、管理者を降格・削除できる', function () {
    [$first, $second] = User::factory()->admin()->count(2)->create();
    $this->actingAs($this->admin);

    $this->put("/admin/users/{$first->id}", $this->input)->assertSessionHasNoErrors();
    $this->delete("/admin/users/{$second->id}")->assertRedirect('/admin/users');

    expect($first->fresh()->role)->toBe(UserRole::Staff);
    $this->assertModelMissing($second);
});

test('最後の管理者は、降格も削除もできない', function () {
    // 権限の確認を通った直後に、操作した本人が管理者から外された状況
    $last = User::factory()->admin()->create();
    DB::table('users')->where('id', $this->admin->id)->update(['role' => 'staff']);
    $this->actingAs($this->admin);

    $this->put("/admin/users/{$last->id}", $this->input)->assertSessionHasErrors('role');
    $this->delete("/admin/users/{$last->id}")->assertRedirect('/admin/users');

    expect($last->fresh()?->role)->toBe(UserRole::Admin);
});

test('スタッフを削除しても、書いたお知らせは残る', function () {
    $staff = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $staff->id]);

    $this->actingAs($this->admin)->delete("/admin/users/{$staff->id}")->assertRedirect('/admin/users');

    $this->assertModelMissing($staff);
    expect($post->fresh()->user_id)->toBeNull();
});

test('パスワードが変わると、ログイン中のほかの端末はログアウトする', function () {
    $this->post('/login', ['email' => $this->admin->email, 'password' => 'password'])->assertRedirect('/admin');
    $this->get('/admin')->assertOk();

    User::query()->findOrFail($this->admin->id)->forceFill(['password' => Hash::make('changed-password')])->save();
    auth()->forgetGuards();

    $this->get('/admin')->assertRedirect('/login');
    $this->assertGuest();
});
