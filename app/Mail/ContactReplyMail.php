<?php

namespace App\Mail;

use App\Models\ContactReply;
use App\Models\ShopSetting;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * スタッフが書いた返信。お客様からの再返信は、店舗の通知先メールに届く。
 */
class ContactReplyMail extends Mailable
{
    public function __construct(public ShopSetting $shop, public ContactReply $reply) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), $this->shop->name),
            replyTo: [new Address($this->shop->notification_email, $this->shop->name)],
            subject: $this->reply->subject,
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact.reply');
    }
}
