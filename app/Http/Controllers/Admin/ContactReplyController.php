<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendContactReplyRequest;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Models\User;
use App\Services\ContactMailer;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

/**
 * 先に履歴へ保存し、送信に成功したときだけ sent_at を記録する。
 */
class ContactReplyController extends Controller
{
    public function __construct(private readonly ContactMailer $mailer) {}

    public function store(SendContactReplyRequest $request, Contact $contact, #[CurrentUser] User $user): RedirectResponse
    {
        $reply = new ContactReply($request->validated());
        $reply->contact()->associate($contact);
        $reply->setAuthor($user);

        try {
            $reply->save();
        } catch (UniqueConstraintViolationException) {
            return $this->back($contact, 'info', 'この返信は受け付け済みです。結果は返信の履歴でご確認ください。');
        }

        return $this->send($reply, $user);
    }

    public function resend(Contact $contact, ContactReply $reply, #[CurrentUser] User $user): RedirectResponse
    {
        Gate::authorize('reply', $contact);

        return $this->send($reply, $user);
    }

    private function send(ContactReply $reply, User $user): RedirectResponse
    {
        // 送信中に再送ボタンが押されても、2通目を送らない
        $lock = Cache::lock("contact-reply-{$reply->id}", 60);

        if (! $lock->get()) {
            return $this->back($reply->contact, 'info', 'この返信は送信中です。少し待ってから画面を開き直してください。');
        }

        try {
            if ($reply->refresh()->sent_at !== null) {
                return $this->back($reply->contact, 'info', 'この返信は送信済みです。');
            }

            if (! $this->mailer->sendReply($reply)) {
                return $this->back($reply->contact, 'error', '返信を送信できませんでした。内容は履歴に残っています。');
            }

            $reply->setAuthor($user);
            $reply->sent_at = now()->toImmutable();
            $reply->save();
        } finally {
            $lock->release();
        }

        // 同じころに「完了」へ変えられていても、上書きしない
        Contact::query()->whereKey($reply->contact_id)->where('status', ContactStatus::New)
            ->update(['status' => ContactStatus::InProgress]);

        return $this->back($reply->contact, 'success', config('app.demo')
            ? '返信を記録しました。デモのため、メールは送信していません。'
            : '返信を送信しました。');
    }

    private function back(Contact $contact, string $type, string $message): RedirectResponse
    {
        Inertia::flash('toast', ['type' => $type, 'message' => $message]);

        return to_route('admin.contacts.show', $contact);
    }
}
