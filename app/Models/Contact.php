<?php

namespace App\Models;

use App\Enums\ContactStatus;
use App\Models\Concerns\BelongsToDemoVisitor;
use App\Policies\ContactPolicy;
use Carbon\CarbonImmutable;
use Database\Factories\ContactFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * 問い合わせ。
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string $body
 * @property ContactStatus $status
 * @property CarbonImmutable|null $completed_at 自動削除の起点
 * @property string $submission_token 二重送信の防止
 * @property CarbonImmutable $privacy_agreed_at
 * @property CarbonImmutable|null $notified_at 店舗への通知に成功した日時
 * @property CarbonImmutable|null $auto_replied_at 自動返信に成功した日時
 * @property CarbonImmutable $created_at
 */
#[Fillable(['name', 'email', 'phone', 'body', 'status', 'submission_token', 'privacy_agreed_at'])]
#[UsePolicy(ContactPolicy::class)]
class Contact extends Model
{
    use BelongsToDemoVisitor;

    /** @use HasFactory<ContactFactory> */
    use HasFactory;

    /** @var array<string, mixed> */
    protected $attributes = ['status' => ContactStatus::New->value];

    protected static function booted(): void
    {
        // 完了にした日時を記録する。別の状況に戻したら空にし、自動削除の対象から外す
        static::saving(function (self $contact) {
            $contact->completed_at = $contact->status === ContactStatus::Done
                ? $contact->completed_at ?? CarbonImmutable::now()
                : null;
        });
    }

    /**
     * @return HasMany<ContactReply, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(ContactReply::class);
    }

    /**
     * 一覧に出す項目。連絡先と本文は含めない。
     *
     * @return array<string, mixed>
     */
    public function toSummary(): array
    {
        return [
            ...$this->only(['id', 'name', 'status']),
            'status_label' => $this->status->label(),
            'created_at' => $this->created_at->isoFormat('YYYY年M月D日 HH:mm'),
            'notified' => $this->notified_at !== null,
            'auto_replied' => $this->auto_replied_at !== null,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ContactStatus::class,
            'completed_at' => 'immutable_datetime',
            'privacy_agreed_at' => 'immutable_datetime',
            'notified_at' => 'immutable_datetime',
            'auto_replied_at' => 'immutable_datetime',
        ];
    }
}
