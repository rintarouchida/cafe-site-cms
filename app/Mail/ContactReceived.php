<?php

namespace App\Mail;

use App\Models\ShopSetting;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * 店舗への通知。お客様の情報は載せず、管理画面で確認してもらう。
 */
class ContactReceived extends Mailable
{
    public function __construct(public ShopSetting $shop) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '新しいお問い合わせが届きました');
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact.received', with: ['url' => route('admin.contacts.index')]);
    }
}
