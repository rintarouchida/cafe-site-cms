<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * 追加されたスタッフ本人に、パスワードを設定してもらうためのメール。
 */
class StaffInvitation extends Notification
{
    public function __construct(#[\SensitiveParameter] public string $token) {}

    /**
     * @return array<int, string>
     */
    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(User $user): MailMessage
    {
        return (new MailMessage)
            ->subject('管理画面のパスワードを設定してください')
            ->line('お店の管理画面に、あなたのアカウントが追加されました。')
            ->line('下のボタンからパスワードを設定すると、ログインできるようになります。')
            ->action('パスワードを設定する', route('password.reset', ['token' => $this->token, 'email' => $user->email]))
            ->line('このリンクの有効期限は'.config('auth.passwords.users.expire').'分です。')
            ->line('期限が切れた場合は、次の画面にこのメールアドレスを入力すると、新しいリンクが届きます。')
            ->line(route('password.request'))
            ->line('お心当たりがない場合は、このメールを破棄してください。');
    }
}
