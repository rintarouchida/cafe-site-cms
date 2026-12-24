<?php

use App\Models\User;

function attemptLogin(User $user, string $password)
{
    return test()->from('/login')->post('/login', ['email' => $user->email, 'password' => $password]);
}

test('正しいパスワードでログインすると管理画面へ移る', function () {
    $user = User::factory()->create();

    $this->get('/login')->assertOk();
    attemptLogin($user, 'password')->assertRedirect('/admin');
    $this->assertAuthenticatedAs($user);
    $this->get('/login')->assertRedirect('/admin');
});

test('誤ったパスワードではログインできない', function () {
    attemptLogin(User::factory()->create(), 'wrong')->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('ログアウトできる', function () {
    $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

test('5回失敗すると1分間は正しいパスワードでも制限される', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $i) {
        attemptLogin($user, 'wrong');
    }

    attemptLogin($user, 'password')->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->travel(61)->seconds();
    attemptLogin($user, 'password')->assertRedirect('/admin');
});

test('成功したログインは制限の回数に数えない', function () {
    $user = User::factory()->create();

    foreach (range(1, 6) as $i) {
        attemptLogin($user, 'password')->assertRedirect('/admin');
        $this->post('/logout');
    }
});

test('一般向けの登録や、対象外の認証機能の画面は存在しない', function (string $path) {
    $this->actingAs(User::factory()->admin()->create())->get($path)->assertNotFound();
})->with(['/register', '/settings/profile', '/settings/security', '/two-factor-challenge', '/email/verify', '/passkeys/login/options']);
