<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Contracts\Mail\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportException;

test('再設定メールのリンクから新しいパスワードを設定できる', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->get('/forgot-password')->assertOk();
    $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        $this->get("/reset-password/{$notification->token}?email={$user->email}")->assertOk();
        $this->post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors()->assertRedirect('/login');

        return true;
    });

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});

test('未登録のアドレスでも、登録済みと同じ応答を返す', function () {
    Notification::fake();
    $user = User::factory()->create();

    $responses = collect([$user->email, 'unknown@example.com', $user->email])->map(function (string $email) {
        $response = $this->from('/forgot-password')->post('/forgot-password', ['email' => $email]);
        $response->assertRedirect('/forgot-password')->assertSessionHasNoErrors();

        return session('status');
    });

    expect($responses->unique())->toHaveCount(1)->and($responses[0])->not->toBeEmpty();
    Notification::assertCount(1);
});

test('無効なリンクの文言から、登録の有無が分からない', function () {
    $user = User::factory()->create();

    $messages = collect([$user->email, 'unknown@example.com'])->map(function (string $email) {
        $this->post('/reset-password', [
            'token' => 'invalid',
            'email' => $email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasErrors('email');

        return session('errors')->first('email');
    });

    expect($messages->unique())->toHaveCount(1);
});

test('メールを送れなくても同じ応答を返し、アドレスをログに出さない', function () {
    Log::spy();
    $user = User::factory()->create();
    Mail::shouldReceive('mailer')->andThrow(new TransportException("rejected {$user->email}"));
    $this->app->instance(Factory::class, Mail::getFacadeRoot());

    $this->post('/forgot-password', ['email' => $user->email])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', trans(Password::RESET_LINK_SENT));

    Log::shouldHaveReceived('error')->once()->withArgs(
        fn (string $message, array $context) => $context['user_id'] === $user->id
            && ! str_contains($message.json_encode($context), $user->email),
    );
});
