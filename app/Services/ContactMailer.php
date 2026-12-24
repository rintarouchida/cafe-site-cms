<?php

namespace App\Services;

use App\Mail\ContactAutoReply;
use App\Mail\ContactReceived;
use App\Mail\ContactReplyMail;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Models\ShopSetting;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * 問い合わせに関するメールを送る。失敗しても例外にせず、個人情報を除いてログに残す。
 */
class ContactMailer
{
    /**
     * 受付の直後に、店舗への通知とお客様への自動返信を送る。片方に失敗しても、もう一方は送る。
     */
    public function send(Contact $contact): void
    {
        $shop = ShopSetting::current();

        if ($this->deliver($contact, $shop->notification_email, new ContactReceived($shop))) {
            $contact->notified_at = now()->toImmutable();
        }

        if ($this->deliver($contact, $contact->email, new ContactAutoReply($shop))) {
            $contact->auto_replied_at = now()->toImmutable();
        }

        $contact->save();
    }

    public function sendReply(ContactReply $reply): bool
    {
        return $this->deliver($reply->contact, $reply->contact->email, new ContactReplyMail(ShopSetting::current(), $reply));
    }

    private function deliver(Contact $contact, string $to, Mailable $mail): bool
    {
        try {
            Mail::to($to)->send($mail);

            return true;
        } catch (Throwable $e) {
            // 例外の文面には宛先が入り得るため、種類だけを記録する
            Log::error('問い合わせのメールを送信できませんでした。', [
                'contact_id' => $contact->id,
                'mail' => $mail::class,
                'exception' => $e::class,
            ]);

            return false;
        }
    }
}
