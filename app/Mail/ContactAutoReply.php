<?php

namespace App\Mail;

use App\Models\ShopSetting;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;

/**
 * お客様への自動返信。他人のアドレスを使った迷惑メールに悪用されないよう、
 * 入力された内容(名前と本文)は載せない。
 */
class ContactAutoReply extends Mailable
{
    public function __construct(public ShopSetting $shop) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), $this->shop->name),
            subject: "お問い合わせを受け付けました({$this->shop->name})",
        );
    }

    public function headers(): Headers
    {
        // 相手側の自動返信と、送り合いにならないようにする
        return new Headers(text: ['Auto-Submitted' => 'auto-replied']);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact.auto-reply');
    }
}
