<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Notifications\StaffInvitation;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property UserRole $role
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    /**
     * メールを送れなくても、画面をエラーにしない。
     * 例外の文面にはメールアドレスが入り得るため、記録しない。
     *
     * @param  string  $token
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        try {
            parent::sendPasswordResetNotification($token);
        } catch (TransportExceptionInterface $e) {
            Log::error('パスワード再設定メールを送信できませんでした。', [
                'user_id' => $this->id,
                'exception' => $e::class,
            ]);
        }
    }

    /**
     * 追加された本人に、パスワード設定用のメールを送る。送れたかどうかを返す。
     */
    public function sendInvitation(): bool
    {
        try {
            $this->notify(new StaffInvitation(Password::broker()->createToken($this)));

            return true;
        } catch (TransportExceptionInterface $e) {
            Log::error('スタッフの招待メールを送信できませんでした。', [
                'user_id' => $this->id,
                'exception' => $e::class,
            ]);

            return false;
        }
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }
}
